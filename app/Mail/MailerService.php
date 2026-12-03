<?php

declare(strict_types=1);

namespace MyMEEDO\Mail;

use MyMEEDO\Config\Database;
use MyMEEDO\Config\Env;
use PHPMailer\PHPMailer\Exception as PHPMailerException;
use PHPMailer\PHPMailer\PHPMailer;

final class MailerService
{
    /**
     * Send transaction confirmation email via PHPMailer and log delivery result.
     * Never throws to callers so email failures do not cause duplicate transactions.
     *
     * @param array<string, mixed> $transaction
     * @param array<string, string> $displayFields
     * @return array{status: string, message: string}
     */
    public static function sendTransactionConfirmation(
        int $transactionId,
        int $userId,
        array $transaction,
        array $displayFields
    ): array {
        $recipientEmail = trim((string) ($transaction['applicant_email'] ?? ''));
        $recipientName = (string) ($transaction['applicant_name'] ?? 'Applicant');
        $refNumber = (string) ($transaction['reference_number'] ?? '');
        $txName = (string) ($transaction['transaction_name'] ?? 'MEEDO Service');
        $subject = "[MyMEEDO] Transaction Confirmation: {$txName} ({$refNumber})";

        $smtpHost = Env::get('SMTP_HOST');
        $smtpPort = (int) Env::get('SMTP_PORT', '587');
        $smtpUser = Env::get('SMTP_USERNAME');
        $smtpPass = Env::get('SMTP_PASSWORD');
        $smtpEnc = strtolower((string) Env::get('SMTP_ENCRYPTION', 'tls'));
        $fromAddress = Env::get('MAIL_FROM_ADDRESS') ?? $smtpUser ?? 'no-reply@mymeedo.local';
        $fromName = Env::get('MAIL_FROM_NAME', 'MyMEEDO San Jose');
        $appUrl = Env::get('APP_URL', 'https://mymeedo.vercel.app');

        if (!filter_var($recipientEmail, FILTER_VALIDATE_EMAIL)) {
            $msg = 'The authenticated account email address is missing or invalid; the confirmation email could not be sent.';
            self::recordEmailLog($transactionId, $userId, $recipientEmail, $subject, 'failed', $msg);
            self::updateTransactionEmailStatus($transactionId, 'failed', null);
            return ['status' => 'failed', 'message' => $msg];
        }

        if (!$smtpHost || !$smtpUser || !$smtpPass) {
            $msg = 'SMTP credentials are not configured; transaction was saved, but confirmation email was skipped.';
            self::recordEmailLog($transactionId, $userId, $recipientEmail, $subject, 'skipped', $msg);
            self::updateTransactionEmailStatus($transactionId, 'skipped', null);
            return ['status' => 'skipped', 'message' => $msg];
        }

        $htmlBody = self::renderTemplate($transaction, $displayFields, $appUrl);
        $plainBody = self::buildPlainText($transaction, $displayFields, $appUrl);

        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = $smtpHost;
            $mail->SMTPAuth = true;
            $mail->Username = $smtpUser;
            $mail->Password = $smtpPass;
            $mail->Port = $smtpPort;
            $mail->Timeout = 15;
            $mail->CharSet = PHPMailer::CHARSET_UTF8;

            if ($smtpEnc === 'ssl' || $smtpPort === 465) {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            } elseif ($smtpEnc === 'tls' || $smtpEnc === 'starttls') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            }

            $mail->setFrom($fromAddress, $fromName);
            $mail->addAddress($recipientEmail, $recipientName);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $htmlBody;
            $mail->AltBody = $plainBody;

            $mail->send();

            $sentAt = (new \DateTimeImmutable('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:sP');
            self::recordEmailLog($transactionId, $userId, $recipientEmail, $subject, 'sent', '', $sentAt);
            self::updateTransactionEmailStatus($transactionId, 'sent', $sentAt);

            return [
                'status' => 'sent',
                'message' => "A confirmation email has been sent to {$recipientEmail}.",
            ];
        } catch (PHPMailerException|\Throwable $e) {
            $errorDetail = substr($e->getMessage(), 0, 500);
            error_log('[MyMEEDO PHPMailer Error] ' . $errorDetail);

            self::recordEmailLog($transactionId, $userId, $recipientEmail, $subject, 'failed', $errorDetail);
            self::updateTransactionEmailStatus($transactionId, 'failed', null);

            return [
                'status' => 'failed',
                'message' => 'Your transaction was saved successfully, but the confirmation email could not be delivered right now.',
            ];
        }
    }


    /**
     * Notify a customer when an administrator changes their transaction status.
     * Private administrator remarks are deliberately not included in this email.
     *
     * @param array<string, mixed> $transaction
     * @return array{status: string, message: string, recipient: string}
     */
    public static function sendTransactionStatusUpdate(
        int $transactionId,
        int $userId,
        array $transaction,
        string $newStatus
    ): array {
        $recipientEmail = trim((string) (
            $transaction['account_email'] ?? $transaction['applicant_email'] ?? ''
        ));
        $recipientName = (string) ($transaction['applicant_name'] ?? 'Applicant');
        $reference = (string) ($transaction['reference_number'] ?? '');
        $serviceName = (string) ($transaction['transaction_name'] ?? 'MEEDO Service');

        $statusLabels = [
            'submitted' => 'Submitted',
            'under_review' => 'Under review',
            'approved' => 'Approved',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            'rejected' => 'Rejected',
        ];
        $statusMessages = [
            'submitted' => 'Your request has been received by the Municipal Economic Enterprise Development Office.',
            'under_review' => 'Your request is currently under review by the Municipal Economic Enterprise Development Office.',
            'approved' => 'Your request has been marked as approved.',
            'completed' => 'Your request has been marked as completed.',
            'cancelled' => 'Your request has been marked as cancelled.',
            'rejected' => 'Your request has been marked as rejected.',
        ];

        $statusLabel = $statusLabels[$newStatus] ?? ucwords(str_replace('_', ' ', $newStatus));
        $statusMessage = $statusMessages[$newStatus] ?? 'The status of your request has been updated.';
        $subject = "[MyMEEDO] Transaction Status: {$statusLabel} ({$reference})";
        $appUrl = rtrim((string) Env::get('APP_URL', 'https://mymeedo.vercel.app'), '/');
        $transactionUrl = $appUrl . '/my-transactions/' . rawurlencode($reference);

        if (!filter_var($recipientEmail, FILTER_VALIDATE_EMAIL)) {
            $message = 'The customer account email is missing or invalid; the status notification could not be sent.';
            self::recordEmailLog($transactionId, $userId, $recipientEmail, $subject, 'failed', $message);
            return ['status' => 'failed', 'message' => $message, 'recipient' => $recipientEmail];
        }

        $smtpHost = Env::get('SMTP_HOST');
        $smtpPort = (int) Env::get('SMTP_PORT', '587');
        $smtpUser = Env::get('SMTP_USERNAME');
        $smtpPass = Env::get('SMTP_PASSWORD');
        $smtpEnc = strtolower((string) Env::get('SMTP_ENCRYPTION', 'tls'));
        $fromAddress = Env::get('MAIL_FROM_ADDRESS') ?? $smtpUser ?? 'no-reply@mymeedo.local';
        $fromName = Env::get('MAIL_FROM_NAME', 'MyMEEDO San Jose');

        if (!$smtpHost || !$smtpUser || !$smtpPass) {
            $message = 'SMTP credentials are not configured; the status was updated, but the customer notification was skipped.';
            self::recordEmailLog($transactionId, $userId, $recipientEmail, $subject, 'skipped', $message);
            return ['status' => 'skipped', 'message' => $message, 'recipient' => $recipientEmail];
        }

        $safeName = htmlspecialchars($recipientName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $safeService = htmlspecialchars($serviceName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $safeReference = htmlspecialchars($reference, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $safeStatus = htmlspecialchars($statusLabel, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $safeMessage = htmlspecialchars($statusMessage, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $safeUrl = htmlspecialchars($transactionUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        $htmlBody = '<!doctype html><html lang="en"><head><meta charset="UTF-8"></head>'
            . '<body style="margin:0;padding:28px 12px;background:#f3f6f7;font-family:Arial,sans-serif;color:#1d2d3a;">'
            . '<div style="max-width:620px;margin:0 auto;padding:30px;background:#fff;border:1px solid #dce4e9;">'
            . '<p style="margin:0 0 8px;color:#c48a32;font-size:12px;font-weight:bold;letter-spacing:1px;">MYMEEDO · SAN JOSE, ANTIQUE</p>'
            . '<h1 style="margin:0 0 22px;color:#17364d;font-size:25px;">Transaction status update</h1>'
            . '<p>Hello ' . $safeName . ',</p>'
            . '<p>' . $safeMessage . '</p>'
            . '<table role="presentation" style="width:100%;border-collapse:collapse;margin:22px 0;">'
            . '<tr><td style="padding:10px;border-bottom:1px solid #dce4e9;color:#5c6d79;">Service</td><td style="padding:10px;border-bottom:1px solid #dce4e9;font-weight:bold;">' . $safeService . '</td></tr>'
            . '<tr><td style="padding:10px;border-bottom:1px solid #dce4e9;color:#5c6d79;">Reference number</td><td style="padding:10px;border-bottom:1px solid #dce4e9;font-weight:bold;">' . $safeReference . '</td></tr>'
            . '<tr><td style="padding:10px;border-bottom:1px solid #dce4e9;color:#5c6d79;">Current status</td><td style="padding:10px;border-bottom:1px solid #dce4e9;font-weight:bold;color:#245b86;">' . $safeStatus . '</td></tr>'
            . '</table>'
            . '<p>You can sign in to MyMEEDO to review your transaction details and any further updates.</p>'
            . '<p style="margin:25px 0;"><a href="' . $safeUrl . '" style="display:inline-block;padding:12px 18px;background:#245b86;color:#fff;text-decoration:none;font-weight:bold;">View transaction</a></p>'
            . '<p style="margin:26px 0 0;color:#71818e;font-size:12px;">This is an automated notification from the Municipal Economic Enterprise Development Office, San Jose de Buenavista, Antique. Please do not reply to this email.</p>'
            . '</div></body></html>';

        $plainBody = implode("\n", [
            'MyMEEDO — San Jose, Antique',
            'Transaction status update',
            '',
            'Hello ' . $recipientName . ',',
            $statusMessage,
            '',
            'Service: ' . $serviceName,
            'Reference number: ' . $reference,
            'Current status: ' . $statusLabel,
            '',
            'Review your transaction: ' . $transactionUrl,
            '',
            'This is an automated notification from the Municipal Economic Enterprise Development Office.',
        ]);

        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = $smtpHost;
            $mail->SMTPAuth = true;
            $mail->Username = $smtpUser;
            $mail->Password = $smtpPass;
            $mail->Port = $smtpPort;
            $mail->Timeout = 15;
            $mail->CharSet = PHPMailer::CHARSET_UTF8;

            if ($smtpEnc === 'ssl' || $smtpPort === 465) {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            } elseif ($smtpEnc === 'tls' || $smtpEnc === 'starttls') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            }

            $mail->setFrom($fromAddress, $fromName);
            $mail->addAddress($recipientEmail, $recipientName);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $htmlBody;
            $mail->AltBody = $plainBody;
            $mail->send();

            $sentAt = (new \DateTimeImmutable('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:sP');
            self::recordEmailLog($transactionId, $userId, $recipientEmail, $subject, 'sent', '', $sentAt);

            return [
                'status' => 'sent',
                'message' => "A status update email has been sent to {$recipientEmail}.",
                'recipient' => $recipientEmail,
            ];
        } catch (PHPMailerException|\Throwable $e) {
            $detail = substr($e->getMessage(), 0, 500);
            error_log('[MyMEEDO Status Notification Error] ' . $detail);
            self::recordEmailLog($transactionId, $userId, $recipientEmail, $subject, 'failed', $detail);
            return [
                'status' => 'failed',
                'message' => 'The transaction status was saved, but the customer notification could not be sent.',
                'recipient' => $recipientEmail,
            ];
        }
    }

    /**
     * @param array<string, mixed> $transaction
     * @param array<string, string> $displayFields
     */
    public static function renderTemplate(array $transaction, array $displayFields, string $appUrl): string
    {
        ob_start();
        require __DIR__ . DIRECTORY_SEPARATOR . 'Templates' . DIRECTORY_SEPARATOR . 'transaction_confirmation.php';
        return (string) ob_get_clean();
    }

    /**
     * @param array<string, mixed> $transaction
     * @param array<string, string> $displayFields
     */
    private static function buildPlainText(array $transaction, array $displayFields, string $appUrl): string
    {
        $lines = [
            'MyMEEDO: An Integrated Web-Based Information and Transaction Management System',
            'Municipal Economic Enterprise Development Office — San Jose, Antique',
            str_repeat('=', 64),
            'Transaction Confirmation Receipt',
            'Reference Number: ' . ($transaction['reference_number'] ?? ''),
            'Service: ' . ($transaction['transaction_name'] ?? ''),
            'Date Submitted: ' . ($transaction['submitted_at_formatted'] ?? ''),
            'Status: ' . ucwords(str_replace('_', ' ', (string) ($transaction['status'] ?? 'submitted'))),
            '',
            'Applicant Information:',
            '  Full Name: ' . ($transaction['applicant_name'] ?? ''),
            '  Email: ' . ($transaction['applicant_email'] ?? ''),
            '  Contact: ' . ($transaction['applicant_contact'] ?? ''),
            '',
            'Submitted Details:',
        ];

        foreach ($displayFields as $label => $value) {
            $lines[] = "  {$label}: " . ($value !== '' ? $value : '—');
        }

        $lines[] = '';
        $lines[] = 'View your transaction: ' . rtrim($appUrl, '/') . '/my-transactions/' . rawurlencode((string) ($transaction['reference_number'] ?? ''));

        return implode("\n", $lines);
    }

    private static function recordEmailLog(
        int $transactionId,
        int $userId,
        string $recipientEmail,
        string $subject,
        string $status,
        string $errorMessage,
        ?string $sentAt = null
    ): void {
        try {
            $pdo = Database::connection();
            Database::setRlsUserContext($userId);
            $stmt = $pdo->prepare(
                'INSERT INTO email_notification_logs (transaction_id, user_id, recipient_email, subject, status, error_message, sent_at)
                 VALUES (:tx_id, :uid, :email, :subject, :status, :err, :sent_at)'
            );
            $stmt->execute([
                ':tx_id' => $transactionId,
                ':uid' => $userId,
                ':email' => $recipientEmail,
                ':subject' => $subject,
                ':status' => $status,
                ':err' => $errorMessage,
                ':sent_at' => $sentAt,
            ]);
        } catch (\Throwable $e) {
            error_log('[MyMEEDO EmailLog Insert Error] ' . $e->getMessage());
        }
    }

    private static function updateTransactionEmailStatus(int $transactionId, string $status, ?string $sentAt): void
    {
        try {
            $pdo = Database::connection();
            $stmt = $pdo->prepare(
                'UPDATE transactions SET email_status = :status, email_sent_at = :sent_at WHERE id = :id'
            );
            $stmt->execute([
                ':status' => $status,
                ':sent_at' => $sentAt,
                ':id' => $transactionId,
            ]);
        } catch (\Throwable $e) {
            error_log('[MyMEEDO Tx EmailStatus Update Error] ' . $e->getMessage());
        }
    }
}
