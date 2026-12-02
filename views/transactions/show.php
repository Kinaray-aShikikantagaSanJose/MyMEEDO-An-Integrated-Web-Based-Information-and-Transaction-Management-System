<?php

declare(strict_types=1);

use MyMEEDO\Support\Response;

/**
 * @var array<string, mixed> $transaction
 * @var array<string, mixed>|null $serviceMeta
 * @var string $csrfToken
 */
$e = static fn (?string $val): string => Response::e($val);
$bodyClass = 'bg-gray-50 font-sans';
require dirname(__DIR__) . '/layouts/header.php';

$payload = $transaction['form_payload_array'] ?? [];
$labels = $serviceMeta['field_labels'] ?? [];
?>

    <section class="pt-32 sm:pt-36 pb-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6">
            <div class="mb-6">
                <a href="/my-transactions" class="inline-flex items-center gap-2 text-sm font-semibold text-blue-700 hover:text-blue-900">
                    ← Back to My Transactions
                </a>
            </div>

            <div class="bg-white border border-gray-100 rounded-3xl shadow-sm overflow-hidden animate-fade-in-up">
                <div class="bg-gradient-to-r from-blue-900 via-blue-800 to-sky-700 text-white p-6 sm:p-8">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <div class="text-xs uppercase tracking-widest text-sky-200 font-bold">MyMEEDO Transaction Receipt</div>
                            <h1 class="text-2xl sm:text-3xl font-bold mt-1"><?= $e((string) $transaction['transaction_name']) ?></h1>
                            <div class="font-mono text-sky-200 text-sm sm:text-base mt-1"><?= $e((string) $transaction['reference_number']) ?></div>
                        </div>
                        <div class="sm:text-right">
                            <span class="inline-block px-4 py-1.5 rounded-full bg-white/20 backdrop-blur-sm text-white text-xs font-bold uppercase tracking-wider">
                                <?= $e(str_replace('_', ' ', (string) $transaction['status'])) ?>
                            </span>
                            <div class="text-xs text-sky-100 mt-2">
                                Submitted <?= $e(date('F j, Y \a\t g:i A', strtotime((string) $transaction['submitted_at']))) ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8 space-y-8">
                    <!-- Applicant Details -->
                    <div>
                        <h2 class="text-sm font-bold uppercase tracking-wider text-blue-900 mb-3">Applicant Information</h2>
                        <div class="grid sm:grid-cols-3 gap-4 bg-blue-50/60 border border-blue-100 rounded-2xl p-4 text-sm">
                            <div>
                                <div class="text-xs text-gray-500">Full Name</div>
                                <div class="font-semibold text-gray-900 mt-0.5"><?= $e((string) $transaction['applicant_name']) ?></div>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500">Account Email</div>
                                <div class="font-semibold text-gray-900 mt-0.5 break-all"><?= $e((string) $transaction['applicant_email']) ?></div>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500">Contact Number</div>
                                <div class="font-semibold text-gray-900 mt-0.5"><?= $e((string) $transaction['applicant_contact']) ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- Submitted Form Fields -->
                    <div>
                        <h2 class="text-sm font-bold uppercase tracking-wider text-blue-900 mb-3">Submitted Details</h2>
                        <div class="divide-y divide-gray-100 border border-gray-100 rounded-2xl overflow-hidden">
                            <?php foreach ($payload as $key => $val): ?>
                                <?php $label = $labels[$key] ?? ucwords(str_replace('_', ' ', (string) $key)); ?>
                                <div class="grid sm:grid-cols-12 gap-2 px-5 py-3.5 text-sm bg-white">
                                    <div class="sm:col-span-4 text-gray-500 font-medium"><?= $e($label) ?></div>
                                    <div class="sm:col-span-8 text-gray-900 font-semibold"><?= nl2br($e((string) ($val !== '' ? $val : '—'))) ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Email Notification Log -->
                    <div>
                        <h2 class="text-sm font-bold uppercase tracking-wider text-blue-900 mb-3">Email Confirmation Status</h2>
                        <?php if (!empty($transaction['email_logs'])): ?>
                            <div class="space-y-2">
                                <?php foreach ($transaction['email_logs'] as $log): ?>
                                    <div class="p-4 rounded-2xl border text-sm <?= $log['status'] === 'sent' ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-amber-50 border-amber-200 text-amber-900' ?>">
                                        <div class="font-semibold">
                                            Status: <?= $e(ucfirst((string) $log['status'])) ?> — <?= $e((string) $log['recipient_email']) ?>
                                        </div>
                                        <?php if (!empty($log['error_message'])): ?>
                                            <div class="text-xs mt-1 opacity-85"><?= $e((string) $log['error_message']) ?></div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Actions -->
                    <div class="pt-4 border-t border-gray-100 flex flex-wrap items-center justify-between gap-4">
                        <button type="button" onclick="window.print()"
                                class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold text-sm rounded-xl transition-all cursor-pointer">
                            🖨️ Print Receipt
                        </button>

                        <?php if (in_array($transaction['status'], ['submitted', 'under_review'], true)): ?>
                            <form method="POST" action="/my-transactions/<?= rawurlencode((string) $transaction['reference_number']) ?>/cancel"
                                  onsubmit="return confirm('Are you sure you want to cancel this transaction?');">
                                <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                                <button type="submit"
                                        class="px-5 py-2.5 bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 font-semibold text-sm rounded-xl transition-all cursor-pointer">
                                    Cancel Transaction
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
