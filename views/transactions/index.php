<?php

declare(strict_types=1);

use MyMEEDO\Support\Response;

/**
 * @var array<int, array<string, mixed>> $transactions
 * @var array<string, array<string, mixed>> $catalog
 * @var string $filterCode
 * @var string $filterStatus
 */
$e = static fn (?string $val): string => Response::e($val);
$bodyClass = 'bg-gray-50 font-sans';
require dirname(__DIR__) . '/layouts/header.php';

$statusBadge = static function (string $status): string {
    return match ($status) {
        'submitted' => 'bg-blue-100 text-blue-800',
        'under_review' => 'bg-amber-100 text-amber-800',
        'approved', 'completed' => 'bg-emerald-100 text-emerald-800',
        'cancelled', 'rejected' => 'bg-red-100 text-red-800',
        default => 'bg-gray-100 text-gray-800',
    };
};
?>

    <section class="pt-32 sm:pt-36 pb-20">
        <div class="max-w-screen-2xl mx-auto px-4 sm:px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10 animate-fade-in-up">
                <div>
                    <span class="inline-block px-3.5 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full uppercase tracking-wider mb-3">
                        Private Account Records
                    </span>
                    <h1 class="text-3xl sm:text-4xl font-bold text-blue-900">My Transactions</h1>
                    <p class="text-gray-600 mt-1">Track your submitted MEEDO service requests and email confirmation status.</p>
                </div>
                <a href="/services" class="inline-flex items-center justify-center px-6 py-3.5 bg-blue-700 hover:bg-blue-800 text-white font-semibold rounded-2xl transition-all btn-interactive">
                    + New Transaction
                </a>
            </div>

            <!-- Filter Bar -->
            <form method="GET" action="/my-transactions" class="bg-white border border-gray-100 rounded-2xl p-4 sm:p-5 shadow-sm mb-8 grid sm:grid-cols-3 gap-4 items-end">
                <div>
                    <label for="type" class="block text-xs font-semibold text-gray-600 uppercase mb-1.5">Service Type</label>
                    <select id="type" name="type" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                        <option value="">All 6 Services</option>
                        <?php foreach ($catalog as $code => $item): ?>
                            <option value="<?= $e($code) ?>" <?= $filterCode === $code ? 'selected' : '' ?>><?= $e($item['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="status" class="block text-xs font-semibold text-gray-600 uppercase mb-1.5">Status</label>
                    <select id="status" name="status" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                        <option value="">All Statuses</option>
                        <?php foreach (['submitted', 'under_review', 'approved', 'completed', 'cancelled', 'rejected'] as $st): ?>
                            <option value="<?= $e($st) ?>" <?= $filterStatus === $st ? 'selected' : '' ?>><?= $e(ucwords(str_replace('_', ' ', $st))) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white font-semibold text-sm rounded-xl transition-all cursor-pointer">
                        Filter
                    </button>
                    <a href="/my-transactions" class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-sm rounded-xl transition-all">
                        Reset
                    </a>
                </div>
            </form>

            <?php if (empty($transactions)): ?>
                <div class="bg-white border border-gray-100 rounded-3xl p-12 text-center shadow-sm">
                    <div class="text-6xl mb-4">📋</div>
                    <h2 class="text-2xl font-bold text-blue-900 mb-2">No Transactions Yet</h2>
                    <p class="text-gray-600 max-w-md mx-auto mb-6">You haven't submitted any transactions matching this filter. Explore our six MEEDO services to get started.</p>
                    <a href="/services" class="inline-block px-7 py-3.5 bg-blue-700 hover:bg-blue-800 text-white font-semibold rounded-2xl btn-interactive">
                        Browse Services
                    </a>
                </div>
            <?php else: ?>
                <div class="bg-white border border-gray-100 rounded-3xl shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-blue-50/70 border-b border-gray-100 text-xs font-bold uppercase tracking-wider text-blue-900">
                                    <th class="py-4 px-6">Reference No.</th>
                                    <th class="py-4 px-6">Service</th>
                                    <th class="py-4 px-6">Date Submitted</th>
                                    <th class="py-4 px-6">Status</th>
                                    <th class="py-4 px-6">Email Copy</th>
                                    <th class="py-4 px-6 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-sm">
                                <?php foreach ($transactions as $tx): ?>
                                    <tr class="hover:bg-blue-50/30 transition-colors">
                                        <td class="py-4 px-6 font-mono font-bold text-blue-900 whitespace-nowrap">
                                            <?= $e((string) $tx['reference_number']) ?>
                                        </td>
                                        <td class="py-4 px-6 font-medium text-gray-900">
                                            <?= $e((string) $tx['transaction_name']) ?>
                                        </td>
                                        <td class="py-4 px-6 text-gray-600 whitespace-nowrap">
                                            <?= $e(date('M j, Y g:i A', strtotime((string) $tx['submitted_at']))) ?>
                                        </td>
                                        <td class="py-4 px-6 whitespace-nowrap">
                                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold <?= $statusBadge((string) $tx['status']) ?>">
                                                <?= $e(ucwords(str_replace('_', ' ', (string) $tx['status']))) ?>
                                            </span>
                                        </td>
                                        <td class="py-4 px-6 whitespace-nowrap">
                                            <?php if ($tx['email_status'] === 'sent'): ?>
                                                <span class="text-emerald-700 font-medium text-xs">✉️ Sent</span>
                                            <?php elseif ($tx['email_status'] === 'failed'): ?>
                                                <span class="text-red-600 font-medium text-xs">⚠️ Failed</span>
                                            <?php else: ?>
                                                <span class="text-amber-700 font-medium text-xs">⏳ <?= $e(ucfirst((string) $tx['email_status'])) ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="py-4 px-6 text-right whitespace-nowrap">
                                            <a href="/my-transactions/<?= rawurlencode((string) $tx['reference_number']) ?>"
                                               class="inline-flex items-center gap-1 text-blue-700 hover:text-blue-900 font-semibold">
                                                View Receipt <span>→</span>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
