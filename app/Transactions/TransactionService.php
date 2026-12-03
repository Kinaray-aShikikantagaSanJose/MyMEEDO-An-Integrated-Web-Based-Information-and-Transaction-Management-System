<?php

declare(strict_types=1);

namespace MyMEEDO\Transactions;

use MyMEEDO\Config\Database;
use MyMEEDO\Mail\MailerService;
use MyMEEDO\Support\Validator;
use PDO;

final class TransactionService
{
    /**
     * Validate, persist to Supabase PostgreSQL, and send confirmation email via PHPMailer.
     *
     * @param array<string, mixed> $user
     * @param array<string, mixed> $input
     * @return array{ok: bool, transaction?: array<string, mixed>, email?: array{status: string, message: string}, errors?: array<string, string>}
     */
    public static function submit(array $user, string $transactionKey, array $input): array
    {
        // Strictly reject any file uploads (PDF/document uploads are completely disabled)
        if (!empty($_FILES)) {
            foreach ($_FILES as $fileInfo) {
                if (!empty($fileInfo['name']) && (!is_array($fileInfo['name']) || implode('', $fileInfo['name']) !== '')) {
                    return [
                        'ok' => false,
                        'errors' => ['form' => 'File and PDF uploads are not accepted. Please complete all required form fields directly.'],
                    ];
                }
            }
        }

        $catalogItem = TransactionCatalog::find($transactionKey);
        if ($catalogItem === null) {
            return [
                'ok' => false,
                'errors' => ['form' => 'Invalid transaction type selected.'],
            ];
        }

        $validation = Validator::validate($input, $catalogItem['rules']);
        $errors = $validation['errors'];
        $data = $validation['data'];

        // Additional time-order validation for conference rooms and atrium hall
        if (isset($data['start_time'], $data['end_time']) && $data['start_time'] !== '' && $data['end_time'] !== '') {
            if ($data['end_time'] <= $data['start_time']) {
                $errors['end_time'] = 'End Time must be later than Start Time.';
            }
        }

        if (!empty($errors)) {
            return ['ok' => false, 'errors' => $errors];
        }

        $userId = (int) $user['id'];
        $txCode = (string) $catalogItem['code'];
        $txName = (string) $catalogItem['name'];
        // Confirmation receipts always go to the authenticated account email, not a form-supplied address.
        $applicantEmail = trim((string) ($user['email'] ?? ''));
        if (!filter_var($applicantEmail, FILTER_VALIDATE_EMAIL)) {
            return [
                'ok' => false,
                'errors' => ['email' => 'Your account email address is invalid. Please update your account email before submitting a transaction.'],
            ];
        }
        $applicantName = (string) $data['applicant_name'];
        $applicantContact = (string) $data['applicant_contact'];

        $detailFields = [];
        foreach (array_keys($catalogItem['field_labels']) as $fieldKey) {
            $detailFields[$fieldKey] = $data[$fieldKey] ?? '';
        }

        ksort($detailFields);
        $fingerprint = hash('sha256', json_encode([
            'user_id' => $userId,
            'code' => $txCode,
            'details' => $detailFields,
        ], JSON_UNESCAPED_UNICODE));

        $pdo = Database::connection();
        Database::setRlsUserContext($userId);

        // 24-hour duplicate submission guard (prevents accidental double submissions)
        $cutoff = (new \DateTimeImmutable('now', new \DateTimeZone('UTC')))
            ->modify('-24 hours')
            ->format('Y-m-d H:i:sP');

        $dupStmt = $pdo->prepare(
            "SELECT reference_number
             FROM transactions
             WHERE user_id = :uid
               AND transaction_code = :code
               AND submission_fingerprint = :fp
               AND status NOT IN ('cancelled', 'rejected')
               AND submitted_at >= :cutoff
             LIMIT 1"
        );
        $dupStmt->execute([
            ':uid' => $userId,
            ':code' => $txCode,
            ':fp' => $fingerprint,
            ':cutoff' => $cutoff,
        ]);
        $existingRef = $dupStmt->fetchColumn();
        if ($existingRef !== false) {
            return [
                'ok' => false,
                'errors' => [
                    'duplicate' => "A matching {$txName} request ({$existingRef}) was already submitted within the last 24 hours. Please view it in My Transactions instead of creating a duplicate.",
                ],
            ];
        }

        $referenceNumber = self::generateReferenceNumber();
        $nowUtc = new \DateTimeImmutable('now', new \DateTimeZone('UTC'));
        $nowManila = $nowUtc->setTimezone(new \DateTimeZone('Asia/Manila'));
        $nowIso = $nowUtc->format('Y-m-d H:i:sP');
        $payloadJson = (string) json_encode($detailFields, JSON_UNESCAPED_UNICODE);

        $pdo->beginTransaction();
        try {
            if (Database::driver() === 'pgsql') {
                $txStmt = $pdo->prepare(
                    'INSERT INTO transactions
                        (reference_number, user_id, transaction_code, transaction_name, applicant_name, applicant_email, applicant_contact, status, submission_fingerprint, form_payload, email_status, submitted_at)
                     VALUES
                        (:ref, :uid, :code, :name, :aname, :aemail, :acontact, :status, :fp, CAST(:payload AS jsonb), :estatus, :submitted_at)
                     RETURNING id'
                );
                $txStmt->execute([
                    ':ref' => $referenceNumber,
                    ':uid' => $userId,
                    ':code' => $txCode,
                    ':name' => $txName,
                    ':aname' => $applicantName,
                    ':aemail' => $applicantEmail,
                    ':acontact' => $applicantContact,
                    ':status' => 'submitted',
                    ':fp' => $fingerprint,
                    ':payload' => $payloadJson,
                    ':estatus' => 'pending',
                    ':submitted_at' => $nowIso,
                ]);
                $transactionId = (int) $txStmt->fetchColumn();
            } else {
                $txStmt = $pdo->prepare(
                    'INSERT INTO transactions
                        (reference_number, user_id, transaction_code, transaction_name, applicant_name, applicant_email, applicant_contact, status, submission_fingerprint, form_payload, email_status, submitted_at)
                     VALUES
                        (:ref, :uid, :code, :name, :aname, :aemail, :acontact, :status, :fp, :payload, :estatus, :submitted_at)'
                );
                $txStmt->execute([
                    ':ref' => $referenceNumber,
                    ':uid' => $userId,
                    ':code' => $txCode,
                    ':name' => $txName,
                    ':aname' => $applicantName,
                    ':aemail' => $applicantEmail,
                    ':acontact' => $applicantContact,
                    ':status' => 'submitted',
                    ':fp' => $fingerprint,
                    ':payload' => $payloadJson,
                    ':estatus' => 'pending',
                    ':submitted_at' => $nowIso,
                ]);
                $transactionId = (int) $pdo->lastInsertId();
            }

            self::insertTransactionDetails($pdo, $txCode, $transactionId, $userId, $data);

            $histStmt = $pdo->prepare(
                'INSERT INTO transaction_status_history (transaction_id, user_id, from_status, to_status, remarks)
                 VALUES (:tx_id, :uid, NULL, :to_status, :remarks)'
            );
            $histStmt->execute([
                ':tx_id' => $transactionId,
                ':uid' => $userId,
                ':to_status' => 'submitted',
                ':remarks' => 'Transaction submitted online via MyMEEDO.',
            ]);

            $pdo->commit();
        } catch (\Throwable $e) {
            $pdo->rollBack();
            error_log('[MyMEEDO Transaction Persist Error] ' . $e->getMessage());
            return [
                'ok' => false,
                'errors' => ['form' => 'Unable to save your transaction right now. Please try again.'],
            ];
        }

        $transactionRecord = [
            'id' => $transactionId,
            'reference_number' => $referenceNumber,
            'transaction_code' => $txCode,
            'transaction_name' => $txName,
            'applicant_name' => $applicantName,
            'applicant_email' => $applicantEmail,
            'applicant_contact' => $applicantContact,
            'status' => 'submitted',
            'submitted_at' => $nowIso,
            'submitted_at_formatted' => $nowManila->format('F j, Y \a\t g:i A') . ' (PHT)',
            'form_payload' => $detailFields,
        ];

        $displayFields = [];
        foreach ($catalogItem['field_labels'] as $fieldKey => $label) {
            $displayFields[$label] = (string) ($detailFields[$fieldKey] ?? '');
        }

        // Send confirmation email AFTER DB commit so email issues never rollback or duplicate records
        $emailResult = MailerService::sendTransactionConfirmation(
            $transactionId,
            $userId,
            $transactionRecord,
            $displayFields
        );

        $transactionRecord['email_status'] = $emailResult['status'];

        return [
            'ok' => true,
            'transaction' => $transactionRecord,
            'email' => $emailResult,
        ];
    }

    /**
     * Fetch only the authenticated user's own transactions.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function listForUser(int $userId, ?string $filterCode = null, ?string $filterStatus = null): array
    {
        $pdo = Database::connection();
        Database::setRlsUserContext($userId);

        $sql = 'SELECT id, reference_number, transaction_code, transaction_name, applicant_name,
                       applicant_email, applicant_contact, status, email_status, submitted_at
                FROM transactions
                WHERE user_id = :uid AND deleted_at IS NULL';
        $params = [':uid' => $userId];

        if ($filterCode !== null && $filterCode !== '') {
            $sql .= ' AND transaction_code = :code';
            $params[':code'] = $filterCode;
        }
        if ($filterStatus !== null && $filterStatus !== '') {
            $sql .= ' AND status = :status';
            $params[':status'] = $filterStatus;
        }

        $sql .= ' ORDER BY submitted_at DESC LIMIT 100';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Fetch a single transaction strictly scoped to its owner.
     *
     * @return array<string, mixed>|null
     */
    public static function findOwnedByReference(int $userId, string $referenceNumber): ?array
    {
        $pdo = Database::connection();
        Database::setRlsUserContext($userId);

        $stmt = $pdo->prepare(
            'SELECT * FROM transactions WHERE reference_number = :ref AND user_id = :uid AND deleted_at IS NULL LIMIT 1'
        );
        $stmt->execute([
            ':ref' => trim($referenceNumber),
            ':uid' => $userId,
        ]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }

        $payload = $row['form_payload'] ?? '{}';
        $row['form_payload_array'] = is_string($payload) ? (json_decode($payload, true) ?: []) : (is_array($payload) ? $payload : []);

        $histStmt = $pdo->prepare(
            'SELECT from_status, to_status, remarks, created_at
             FROM transaction_status_history
             WHERE transaction_id = :tx_id AND user_id = :uid
             ORDER BY created_at DESC'
        );
        $histStmt->execute([':tx_id' => (int) $row['id'], ':uid' => $userId]);
        $row['history'] = $histStmt->fetchAll(PDO::FETCH_ASSOC);

        $mailStmt = $pdo->prepare(
            'SELECT recipient_email, subject, status, error_message, sent_at, created_at
             FROM email_notification_logs
             WHERE transaction_id = :tx_id AND user_id = :uid
             ORDER BY created_at DESC'
        );
        $mailStmt->execute([':tx_id' => (int) $row['id'], ':uid' => $userId]);
        $row['email_logs'] = $mailStmt->fetchAll(PDO::FETCH_ASSOC);

        return $row;
    }

    /**
     * Customers can remove only their own unreviewed requests.
     * Soft deletion retains the official record and audit trail.
     */
    public static function deleteOwnedByReference(int $userId, string $referenceNumber): bool
    {
        if ($userId <= 0 || trim($referenceNumber) === '') {
            return false;
        }

        Database::setRlsUserContext($userId);
        $stmt = Database::connection()->prepare(
            "UPDATE transactions
             SET deleted_at = CURRENT_TIMESTAMP, deleted_by_user_id = :uid
             WHERE reference_number = :ref
               AND user_id = :uid
               AND status = 'submitted'
               AND deleted_at IS NULL"
        );
        $stmt->execute([':uid' => $userId, ':ref' => trim($referenceNumber)]);
        return $stmt->rowCount() === 1;
    }

    public static function cancelOwned(int $userId, string $referenceNumber): bool
    {
        $tx = self::findOwnedByReference($userId, $referenceNumber);
        if ($tx === null || !in_array($tx['status'], ['submitted', 'under_review'], true)) {
            return false;
        }

        $pdo = Database::connection();
        Database::setRlsUserContext($userId);

        $pdo->beginTransaction();
        try {
            $upd = $pdo->prepare(
                "UPDATE transactions SET status = 'cancelled' WHERE id = :id AND user_id = :uid"
            );
            $upd->execute([':id' => (int) $tx['id'], ':uid' => $userId]);

            $hist = $pdo->prepare(
                "INSERT INTO transaction_status_history (transaction_id, user_id, from_status, to_status, remarks)
                 VALUES (:tx_id, :uid, :from_s, 'cancelled', 'Cancelled by applicant.')"
            );
            $hist->execute([
                ':tx_id' => (int) $tx['id'],
                ':uid' => $userId,
                ':from_s' => $tx['status'],
            ]);
            $pdo->commit();
            return true;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            error_log('[MyMEEDO Cancel Tx Error] ' . $e->getMessage());
            return false;
        }
    }

    /**
     * @param array<string, mixed> $data
     */
    private static function insertTransactionDetails(
        PDO $pdo,
        string $txCode,
        int $transactionId,
        int $userId,
        array $data
    ): void {
        match ($txCode) {
            'office_workspace_rental' => $pdo->prepare(
                'INSERT INTO tx_office_workspace_rentals
                    (transaction_id, user_id, company_agency_name, workspace_type, rental_duration, preferred_start_date, estimated_occupants, special_requirements)
                 VALUES (:tx_id, :uid, :company, :wtype, :dur, :sdate, :occ, :req)'
            )->execute([
                ':tx_id' => $transactionId,
                ':uid' => $userId,
                ':company' => $data['company_agency_name'],
                ':wtype' => $data['workspace_type'],
                ':dur' => $data['rental_duration'],
                ':sdate' => $data['preferred_start_date'],
                ':occ' => (int) $data['estimated_occupants'],
                ':req' => $data['special_requirements'] ?? '',
            ]),

            'conference_room_booking' => $pdo->prepare(
                'INSERT INTO tx_conference_room_bookings
                    (transaction_id, user_id, organization_name, meeting_purpose, room_preference, booking_date, start_time, end_time, number_of_attendees, equipment_needed, additional_notes)
                 VALUES (:tx_id, :uid, :org, :purpose, :room, :bdate, :stime, :etime, :att, :equip, :notes)'
            )->execute([
                ':tx_id' => $transactionId,
                ':uid' => $userId,
                ':org' => $data['organization_name'],
                ':purpose' => $data['meeting_purpose'],
                ':room' => $data['room_preference'],
                ':bdate' => $data['booking_date'],
                ':stime' => $data['start_time'],
                ':etime' => $data['end_time'],
                ':att' => (int) $data['number_of_attendees'],
                ':equip' => $data['equipment_needed'] ?? '',
                ':notes' => $data['additional_notes'] ?? '',
            ]),

            'atrium_hall_reservation' => $pdo->prepare(
                'INSERT INTO tx_atrium_hall_reservations
                    (transaction_id, user_id, organizer_name, event_name, event_type, requested_hall, event_date, start_time, end_time, expected_guests, equipment_addons, event_description)
                 VALUES (:tx_id, :uid, :org, :ename, :etype, :hall, :edate, :stime, :etime, :guests, :addons, :desc)'
            )->execute([
                ':tx_id' => $transactionId,
                ':uid' => $userId,
                ':org' => $data['organizer_name'],
                ':ename' => $data['event_name'],
                ':etype' => $data['event_type'],
                ':hall' => $data['requested_hall'],
                ':edate' => $data['event_date'],
                ':stime' => $data['start_time'],
                ':etime' => $data['end_time'],
                ':guests' => (int) $data['expected_guests'],
                ':addons' => $data['equipment_addons'] ?? '',
                ':desc' => $data['event_description'],
            ]),

            'tradetown_market_stall' => $pdo->prepare(
                'INSERT INTO tx_tradetown_market_stalls
                    (transaction_id, user_id, request_subtype, business_name, business_commodity_type, stall_type_preference, preferred_location, preferred_stall_number, government_id_number, additional_details)
                 VALUES (:tx_id, :uid, :sub, :bname, :comm, :stype, :loc, :stall, :govid, :details)'
            )->execute([
                ':tx_id' => $transactionId,
                ':uid' => $userId,
                ':sub' => $data['request_subtype'],
                ':bname' => $data['business_name'],
                ':comm' => $data['business_commodity_type'],
                ':stype' => $data['stall_type_preference'],
                ':loc' => $data['preferred_location'],
                ':stall' => $data['preferred_stall_number'] ?? '',
                ':govid' => $data['government_id_number'],
                ':details' => $data['additional_details'] ?? '',
            ]),

            'business_permit_assistance' => $pdo->prepare(
                'INSERT INTO tx_business_permit_assistance
                    (transaction_id, user_id, business_name, owner_full_name, application_type, business_type, dti_sec_registration_no, barangay, business_address, additional_notes)
                 VALUES (:tx_id, :uid, :bname, :owner, :atype, :btype, :regno, :brgy, :addr, :notes)'
            )->execute([
                ':tx_id' => $transactionId,
                ':uid' => $userId,
                ':bname' => $data['business_name'],
                ':owner' => $data['owner_full_name'],
                ':atype' => $data['application_type'],
                ':btype' => $data['business_type'],
                ':regno' => $data['dti_sec_registration_no'] ?? '',
                ':brgy' => $data['barangay'],
                ':addr' => $data['business_address'],
                ':notes' => $data['additional_notes'] ?? '',
            ]),

            'economic_program_registration' => $pdo->prepare(
                'INSERT INTO tx_economic_program_registrations
                    (transaction_id, user_id, participant_name, barangay, program_type, preferred_schedule, employment_status, business_interest, special_notes)
                 VALUES (:tx_id, :uid, :pname, :brgy, :ptype, :sched, :emp, :interest, :notes)'
            )->execute([
                ':tx_id' => $transactionId,
                ':uid' => $userId,
                ':pname' => $data['participant_name'],
                ':brgy' => $data['barangay'],
                ':ptype' => $data['program_type'],
                ':sched' => $data['preferred_schedule'],
                ':emp' => $data['employment_status'],
                ':interest' => $data['business_interest'] ?? '',
                ':notes' => $data['special_notes'] ?? '',
            ]),

            default => throw new \InvalidArgumentException("Unsupported transaction code: {$txCode}"),
        };
    }

    private static function generateReferenceNumber(): string
    {
        $date = (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Manila')))->format('Ymd');
        $rand = strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
        return "MYMEEDO-{$date}-{$rand}";
    }
}
