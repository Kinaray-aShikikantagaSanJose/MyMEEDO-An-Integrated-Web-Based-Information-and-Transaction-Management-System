<?php

declare(strict_types=1);

use MyMEEDO\Support\Response;

$e = static fn (?string $value): string => Response::e($value);
$cards = [
    ['label' => 'Registered accounts', 'value' => $summary['total_users'] ?? 0, 'icon' => 'fa-users', 'tone' => 'blue'],
    ['label' => 'All transactions', 'value' => $summary['total_transactions'] ?? 0, 'icon' => 'fa-folder-open', 'tone' => 'navy'],
    ['label' => 'Awaiting review', 'value' => ($summary['submitted_transactions'] ?? 0) + ($summary['under_review_transactions'] ?? 0), 'icon' => 'fa-clock', 'tone' => 'amber'],
    ['label' => 'Failed email notices', 'value' => $summary['failed_email_notifications'] ?? 0, 'icon' => 'fa-envelope-circle-exclamation', 'tone' => 'rose'],
];
$statusLabels = [
    'submitted' => 'Submitted', 'under_review' => 'Under review', 'approved' => 'Approved',
    'completed' => 'Completed', 'cancelled' => 'Cancelled', 'rejected' => 'Rejected',
];
?>
<?php require dirname(__DIR__) . '/layouts/admin-header.php'; ?>
<section class="admin-content max-w-screen-2xl mx-auto px-5 sm:px-8 py-8 sm:py-10">
    <div class="admin-page-intro">
        <div>
            <p class="admin-eyebrow">Administration</p>
            <h1>Overview</h1>
            <p>Monitor service requests and manage citizen and staff access for the MyMEEDO portal.</p>
        </div>
        <span class="admin-role-chip"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Administrator</span>
    </div>

    <div class="admin-stat-grid">
        <?php foreach ($cards as $card): ?>
            <article class="admin-stat-card tone-<?= $e($card['tone']) ?>">
                <span class="admin-stat-icon"><i class="fa-solid <?= $e($card['icon']) ?>" aria-hidden="true"></i></span>
                <div><p><?= $e($card['label']) ?></p><strong><?= number_format((int) $card['value']) ?></strong></div>
            </article>
        <?php endforeach; ?>
    </div>

    <div class="admin-overview-grid">
        <section class="admin-panel">
            <div class="admin-panel-heading">
                <div><p class="admin-eyebrow">Request queue</p><h2>Recent transactions</h2></div>
                <a class="admin-text-link" href="/admin/transactions">Open transaction queue <span aria-hidden="true">→</span></a>
            </div>
            <?php if (empty($recentTransactions)): ?>
                <div class="admin-empty-state"><i class="fa-regular fa-folder-open" aria-hidden="true"></i><strong>No transactions yet</strong><span>Submitted service requests will appear here.</span></div>
            <?php else: ?>
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead><tr><th>Reference</th><th>Applicant</th><th>Service</th><th>Status</th><th>Submitted</th></tr></thead>
                        <tbody>
                        <?php foreach ($recentTransactions as $item): ?>
                            <tr>
                                <td><strong><?= $e($item['reference_number']) ?></strong></td>
                                <td><?= $e($item['applicant_name']) ?><small><?= $e($item['applicant_email']) ?></small></td>
                                <td><?= $e($item['transaction_name']) ?></td>
                                <td><span class="admin-status status-<?= $e($item['status']) ?>"><?= $e($statusLabels[$item['status']] ?? $item['status']) ?></span></td>
                                <td><?= $e(date('M j, Y', strtotime((string) $item['submitted_at']))) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

        <aside class="admin-panel admin-summary-panel">
            <p class="admin-eyebrow">Transaction status</p>
            <h2>Queue summary</h2>
            <dl class="admin-status-list">
                <div><dt>Submitted</dt><dd><?= number_format((int) ($summary['submitted_transactions'] ?? 0)) ?></dd></div>
                <div><dt>Under review</dt><dd><?= number_format((int) ($summary['under_review_transactions'] ?? 0)) ?></dd></div>
                <div><dt>Approved</dt><dd><?= number_format((int) ($summary['approved_transactions'] ?? 0)) ?></dd></div>
                <div><dt>Completed</dt><dd><?= number_format((int) ($summary['completed_transactions'] ?? 0)) ?></dd></div>
                <div><dt>Cancelled / rejected</dt><dd><?= number_format((int) ($summary['closed_transactions'] ?? 0)) ?></dd></div>
            </dl>
            <a href="/admin/users" class="admin-secondary-action"><i class="fa-solid fa-user-gear" aria-hidden="true"></i> Manage user accounts</a>
        </aside>
    </div>

    <div class="admin-notice">
        <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
        <p>Administrative actions are recorded with the transaction history. Completed, cancelled, and rejected transactions are treated as closed in the current workflow.</p>
    </div>
</section>
<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
