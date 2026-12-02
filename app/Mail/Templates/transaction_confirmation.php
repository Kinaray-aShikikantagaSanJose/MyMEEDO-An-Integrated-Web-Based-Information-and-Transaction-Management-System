<?php

declare(strict_types=1);

use MyMEEDO\Support\Response;

/**
 * Branded MyMEEDO HTML Email Template for Transaction Confirmation.
 * Variables expected:
 * @var array<string, mixed> $transaction
 * @var array<string, string> $displayFields
 * @var string $appUrl
 */
$e = static fn (?string $val): string => Response::e($val);
$refNo = $e((string) ($transaction['reference_number'] ?? ''));
$txName = $e((string) ($transaction['transaction_name'] ?? ''));
$applicantName = $e((string) ($transaction['applicant_name'] ?? ''));
$applicantEmail = $e((string) ($transaction['applicant_email'] ?? ''));
$applicantContact = $e((string) ($transaction['applicant_contact'] ?? ''));
$submittedAt = $e((string) ($transaction['submitted_at_formatted'] ?? ''));
$statusLabel = $e(ucwords(str_replace('_', ' ', (string) ($transaction['status'] ?? 'submitted'))));
$trackUrl = rtrim($appUrl, '/') . '/my-transactions/' . rawurlencode((string) ($transaction['reference_number'] ?? ''));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyMEEDO Transaction Confirmation</title>
</head>
<body style="margin:0;padding:0;background-color:#f3f6fb;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#1f2937;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f3f6fb;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:640px;background-color:#ffffff;border-radius:18px;overflow:hidden;border:1px solid #e5e7eb;box-shadow:0 10px 30px rgba(30,64,175,0.08);">
                    <!-- Header -->
                    <tr>
                        <td style="background:linear-gradient(135deg,#1e3a8a 0%,#1d4ed8 60%,#0284c7 100%);padding:32px 32px 28px 32px;text-align:left;">
                            <div style="font-size:12px;letter-spacing:1.4px;text-transform:uppercase;color:#bae6fd;font-weight:700;margin-bottom:6px;">
                                Municipal Economic Enterprise Development Office
                            </div>
                            <div style="font-size:26px;font-weight:800;color:#ffffff;letter-spacing:-0.5px;margin:0;">
                                MyMEEDO San Jose
                            </div>
                            <div style="font-size:13px;color:#e0f2fe;margin-top:4px;">
                                An Integrated Web-Based Information and Transaction Management System
                            </div>
                        </td>
                    </tr>

                    <!-- Status Banner -->
                    <tr>
                        <td style="background-color:#eff6ff;border-bottom:1px solid #dbeafe;padding:18px 32px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td style="font-size:15px;font-weight:700;color:#1e3a8a;">
                                        Transaction Confirmation Receipt
                                    </td>
                                    <td align="right">
                                        <span style="display:inline-block;background-color:#1d4ed8;color:#ffffff;font-size:12px;font-weight:700;padding:5px 12px;border-radius:999px;">
                                            <?= $statusLabel ?>
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 16px 0;font-size:15px;line-height:1.6;color:#374151;">
                                Dear <strong><?= $applicantName ?></strong>,
                            </p>
                            <p style="margin:0 0 24px 0;font-size:15px;line-height:1.6;color:#4b5563;">
                                Thank you for submitting your transaction through <strong>MyMEEDO San Jose</strong>. Your request has been securely recorded in our system. Below is a complete copy of your submitted transaction details for your reference.
                            </p>

                            <!-- Reference Box -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f8fafc;border:1px solid #cbd5e1;border-radius:12px;margin-bottom:24px;">
                                <tr>
                                    <td style="padding:18px 20px;">
                                        <div style="font-size:11px;text-transform:uppercase;letter-spacing:1px;color:#64748b;font-weight:700;">Reference Number</div>
                                        <div style="font-size:20px;font-weight:800;color:#1e3a8a;margin-top:4px;font-family:Consolas,Monaco,monospace;"><?= $refNo ?></div>
                                        <div style="font-size:13px;color:#475569;margin-top:8px;">
                                            <strong>Service:</strong> <?= $txName ?><br>
                                            <strong>Date Submitted:</strong> <?= $submittedAt ?>
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <!-- Applicant Details -->
                            <div style="font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:#1e3a8a;margin-bottom:10px;">
                                Applicant Information
                            </div>
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;margin-bottom:24px;font-size:14px;">
                                <tr>
                                    <td style="padding:8px 0;border-bottom:1px solid #f1f5f9;color:#64748b;width:40%;">Full Name</td>
                                    <td style="padding:8px 0;border-bottom:1px solid #f1f5f9;color:#111827;font-weight:600;"><?= $applicantName ?></td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0;border-bottom:1px solid #f1f5f9;color:#64748b;">Account Email</td>
                                    <td style="padding:8px 0;border-bottom:1px solid #f1f5f9;color:#111827;font-weight:600;"><?= $applicantEmail ?></td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0;border-bottom:1px solid #f1f5f9;color:#64748b;">Contact Number</td>
                                    <td style="padding:8px 0;border-bottom:1px solid #f1f5f9;color:#111827;font-weight:600;"><?= $applicantContact ?></td>
                                </tr>
                            </table>

                            <!-- Submitted Transaction Details -->
                            <div style="font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:#1e3a8a;margin-bottom:10px;">
                                Submitted Transaction Details
                            </div>
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;margin-bottom:28px;font-size:14px;">
                                <?php foreach ($displayFields as $label => $value): ?>
                                    <tr>
                                        <td style="padding:9px 0;border-bottom:1px solid #f1f5f9;color:#64748b;width:40%;vertical-align:top;"><?= $e($label) ?></td>
                                        <td style="padding:9px 0;border-bottom:1px solid #f1f5f9;color:#111827;font-weight:500;vertical-align:top;"><?= nl2br($e($value !== '' ? $value : '—')) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </table>

                            <!-- Action Button -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin-bottom:20px;">
                                <tr>
                                    <td align="center">
                                        <a href="<?= $e($trackUrl) ?>" style="display:inline-block;background-color:#1d4ed8;color:#ffffff;text-decoration:none;font-weight:700;font-size:14px;padding:13px 28px;border-radius:12px;">
                                            View Transaction in MyMEEDO
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0;font-size:13px;line-height:1.6;color:#6b7280;">
                                Please keep this reference number for follow-ups at the Municipal Economic Enterprise Development Office (MEEDO), Tradetown Dalipe, Funda Dalipe, San Jose de Buenavista, Antique 5700.
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color:#111827;padding:22px 32px;text-align:center;">
                            <div style="font-size:16px;font-weight:800;color:#ffffff;letter-spacing:-0.3px;">MEEDO • SAN JOSE, ANTIQUE</div>
                            <div style="font-size:12px;color:#9ca3af;margin-top:6px;">
                                Tradetown Dalipe, Funda Dalipe, San Jose de Buenavista, Antique 5700
                            </div>
                            <div style="font-size:11px;color:#6b7280;margin-top:8px;">
                                This is an automated confirmation from MyMEEDO. Please do not reply directly to this message.
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
