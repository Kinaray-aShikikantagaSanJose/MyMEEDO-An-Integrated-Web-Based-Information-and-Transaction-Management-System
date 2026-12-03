<?php

declare(strict_types=1);

namespace MyMEEDO\Admin;

use MyMEEDO\Config\Database;
use MyMEEDO\Mail\MailerService;
use PDO;

final class AdminService
{
    public const STATUSES = ['submitted', 'under_review', 'approved', 'completed', 'cancelled', 'rejected'];

    /** @return array<string, int> */
    public static function dashboardSummary(int $adminId): array
    {
        Database::setRlsUserContext($adminId);
        $pdo = Database::connection();
        $row = $pdo->query(
            "SELECT
                (SELECT COUNT(*) FROM users) AS total_users,
                (SELECT COUNT(*) FROM users WHERE role = 'citizen') AS citizen_users,
                (SELECT COUNT(*) FROM users WHERE role = 'staff') AS staff_users,
                (SELECT COUNT(*) FROM transactions WHERE deleted_at IS NULL) AS total_transactions,
                (SELECT COUNT(*) FROM transactions WHERE deleted_at IS NULL AND status = 'submitted') AS submitted_transactions,
                (SELECT COUNT(*) FROM transactions WHERE deleted_at IS NULL AND status = 'under_review') AS under_review_transactions,
                (SELECT COUNT(*) FROM transactions WHERE deleted_at IS NULL AND status = 'approved') AS approved_transactions,
                (SELECT COUNT(*) FROM transactions WHERE deleted_at IS NULL AND status = 'completed') AS completed_transactions,
                (SELECT COUNT(*) FROM transactions WHERE deleted_at IS NULL AND status IN ('cancelled', 'rejected')) AS closed_transactions,
                (SELECT COUNT(*) FROM transactions WHERE deleted_at IS NULL AND email_status = 'failed') AS failed_email_notifications"
        )->fetch(PDO::FETCH_ASSOC) ?: [];

        $summary = [];
        foreach ($row as $key => $value) {
            $summary[$key] = (int) $value;
        }
        return $summary;
    }

    /**
     * @return array{items: array<int, array<string, mixed>>, total: int, pages: int, page: int}
     */
    public static function listTransactions(
        int $adminId,
        string $search = '',
        string $status = '',
        string $type = '',
        int $page = 1,
        int $perPage = 20
    ): array {
        Database::setRlsUserContext($adminId);
        $pdo = Database::connection();

        $where = ['t.deleted_at IS NULL'];
        $params = [];
        if ($status !== '' && in_array($status, self::STATUSES, true)) {
            $where[] = 't.status = :status';
            $params[':status'] = $status;
        }
        if ($type !== '') {
            $where[] = 't.transaction_code = :type';
            $params[':type'] = $type;
        }
        $search = trim($search);
        if ($search !== '') {
            $where[] = "LOWER(CONCAT_WS(' ', t.reference_number, t.transaction_name, t.applicant_name, t.applicant_email, u.full_name, u.email)) LIKE :search";
            $params[':search'] = '%' . strtolower($search) . '%';
        }
        $clause = $where ? ' WHERE ' . implode(' AND ', $where) : '';

        $countStmt = $pdo->prepare(
            'SELECT COUNT(*) FROM transactions t INNER JOIN users u ON u.id = t.user_id' . $clause
        );
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $perPage = max(10, min(50, $perPage));
        $pages = max(1, (int) ceil($total / $perPage));
        $page = max(1, min($pages, $page));
        $offset = ($page - 1) * $perPage;

        $sql = 'SELECT t.id, t.reference_number, t.transaction_code, t.transaction_name,
                       t.applicant_name, t.applicant_email, t.applicant_contact, t.status,
                       t.email_status, t.submitted_at, t.updated_at, t.form_payload,
                       u.full_name AS account_name, u.email AS account_email
                FROM transactions t
                INNER JOIN users u ON u.id = t.user_id' . $clause . '
                ORDER BY t.submitted_at DESC
                LIMIT :limit OFFSET :offset';
        $stmt = $pdo->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($items as &$item) {
            $payload = $item['form_payload'] ?? '{}';
            $item['form_payload_array'] = is_string($payload)
                ? (json_decode($payload, true) ?: [])
                : (is_array($payload) ? $payload : []);
        }
        unset($item);

        return ['items' => $items, 'total' => $total, 'pages' => $pages, 'page' => $page];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function listUsers(int $adminId, string $search = '', string $role = ''): array
    {
        Database::setRlsUserContext($adminId);
        $pdo = Database::connection();
        $where = ["role <> 'admin'"];
        $params = [];

        if (in_array($role, ['citizen', 'staff'], true)) {
            $where[] = 'role = :role';
            $params[':role'] = $role;
        }
        $search = trim($search);
        if ($search !== '') {
            $where[] = 'LOWER(CONCAT_WS(\' \', full_name, email, barangay, contact_number)) LIKE :search';
            $params[':search'] = '%' . strtolower($search) . '%';
        }

        $stmt = $pdo->prepare(
            'SELECT id, full_name, email, contact_number, barangay, role, is_active, last_login_at, created_at
             FROM users WHERE ' . implode(' AND ', $where) . '
             ORDER BY created_at DESC LIMIT 200'
        );
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Update the transaction and email the account holder after the DB commit.
     *
     * @return array{updated: bool, email?: array{status: string, message: string, recipient: string}}
     */
    public static function updateTransactionStatus(
        int $adminId,
        int $transactionId,
        string $newStatus,
        string $remarks
    ): array {
        if (!in_array($newStatus, self::STATUSES, true)) {
            return ['updated' => false];
        }
        $remarks = trim($remarks);
        if (mb_strlen($remarks) > 1000) {
            return ['updated' => false];
        }

        $pdo = Database::connection();
        Database::setRlsUserContext($adminId);
        $pdo->beginTransaction();

        try {
            $lock = $pdo->prepare(
                'SELECT id, user_id, status FROM transactions WHERE id = :id AND deleted_at IS NULL FOR UPDATE'
            );
            $lock->execute([':id' => $transactionId]);
            $transaction = $lock->fetch(PDO::FETCH_ASSOC);
            if (!$transaction) {
                $pdo->rollBack();
                return ['updated' => false];
            }

            $oldStatus = (string) $transaction['status'];
            if ($oldStatus === $newStatus || in_array($oldStatus, ['cancelled', 'completed', 'rejected'], true)) {
                $pdo->rollBack();
                return ['updated' => false];
            }

            $update = $pdo->prepare('UPDATE transactions SET status = :status WHERE id = :id');
            $update->execute([':status' => $newStatus, ':id' => $transactionId]);

            $history = $pdo->prepare(
                'INSERT INTO transaction_status_history
                    (transaction_id, user_id, changed_by_user_id, from_status, to_status, remarks)
                 VALUES (:tx, :owner, :admin, :from_status, :to_status, :remarks)'
            );
            $history->execute([
                ':tx' => $transactionId,
                ':owner' => (int) $transaction['user_id'],
                ':admin' => $adminId,
                ':from_status' => $oldStatus,
                ':to_status' => $newStatus,
                ':remarks' => $remarks !== '' ? $remarks : 'Status updated by MEEDO administrator.',
            ]);

            $pdo->commit();

            // A committed status must remain successful even if notification lookup or SMTP fails.
            try {
                $recipientStmt = $pdo->prepare(
                    'SELECT t.reference_number, t.transaction_name, t.applicant_name,
                            t.applicant_email, COALESCE(NULLIF(u.email, \'\'), t.applicant_email) AS account_email
                     FROM transactions t
                     INNER JOIN users u ON u.id = t.user_id
                     WHERE t.id = :id'
                );
                $recipientStmt->execute([':id' => $transactionId]);
                $notificationData = $recipientStmt->fetch(PDO::FETCH_ASSOC) ?: [];

                $emailResult = MailerService::sendTransactionStatusUpdate(
                    $transactionId,
                    (int) $transaction['user_id'],
                    $notificationData,
                    $newStatus
                );
            } catch (\Throwable $notificationError) {
                error_log('[MyMEEDO Status Notification Lookup] ' . $notificationError->getMessage());
                $emailResult = [
                    'status' => 'failed',
                    'message' => 'The status was saved, but the customer notification could not be prepared or sent.',
                    'recipient' => '',
                ];
            }

            return ['updated' => true, 'email' => $emailResult];
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('[MyMEEDO Admin Status Update] ' . $e->getMessage());
            return ['updated' => false];
        }
    }

    /**
     * Remove a transaction from the active admin queue without deleting its
     * submitted details, status history, or email audit records.
     */
    public static function deleteTransaction(int $adminId, int $transactionId): bool
    {
        if ($transactionId <= 0) {
            return false;
        }

        Database::setRlsUserContext($adminId);
        $stmt = Database::connection()->prepare(
            'UPDATE transactions
             SET deleted_at = CURRENT_TIMESTAMP, deleted_by_user_id = :admin
             WHERE id = :id AND deleted_at IS NULL'
        );
        $stmt->execute([':admin' => $adminId, ':id' => $transactionId]);
        return $stmt->rowCount() === 1;
    }

    public static function updateUserAccount(
        int $adminId,
        int $targetUserId,
        string $role,
        bool $isActive
    ): bool {
        if (!in_array($role, ['citizen', 'staff'], true) || $targetUserId === $adminId) {
            return false;
        }

        Database::setRlsUserContext($adminId);
        $stmt = Database::connection()->prepare(
            "UPDATE users
             SET role = :role, is_active = :active
             WHERE id = :id AND role <> 'admin'"
        );
        $stmt->execute([
            ':role' => $role,
            ':active' => Database::driver() === 'pgsql' ? $isActive : (int) $isActive,
            ':id' => $targetUserId,
        ]);
        return $stmt->rowCount() === 1;
    }
}
