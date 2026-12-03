<?php

declare(strict_types=1);

use MyMEEDO\Support\Response;

$e = static fn (?string $value): string => Response::e($value);
$cards = [
    ['label' => 'Registered accounts', 'value' => $summary['total_users'] ?? 0],
    ['label' => 'All transactions', 'value' => $summary['total_transactions'] ?? 0],
    ['label' => 'Awaiting review', 'value' => ($summary['submitted_transactions'] ?? 0) + ($summary['under_review_transactions'] ?? 0)],
    ['label' => 'Failed email notices', 'value' => $summary['failed_email_notifications'] ?? 0],
];
$statusLabels = [
    'submitted' => 'Submitted',
    'under_review' => 'Under review',
    'approved' => 'Approved',
    'completed' => 'Completed',
    'cancelled' => 'Cancelled',
    'rejected' => 'Rejected',
];
$statusTone = static fn (string $status): string => match ($status) {
    'submitted' => 'is-submitted',
    'under_review' => 'is-review',
    'approved' => 'is-approved',
    'completed' => 'is-completed',
    'cancelled' => 'is-cancelled',
    'rejected' => 'is-rejected',
    default => '',
};
?>
<?php require dirname(__DIR__) . '/layouts/admin-header.php'; ?>

<section class="transactions-page portal-admin-page pt-32 sm:pt-36 pb-16">
    <div class="transactions-shell">
        <header class="transactions-heading">
            <div>
                <p class="transactions-eyebrow">Administration · MyMEEDO portal</p>
                <h1 class="transactions-title">Overview</h1>
                <p class="transactions-description">Monitor service requests, review the transaction queue, and manage citizen and staff access.</p>
            </div>
            <a href="/admin/transactions" class="transactions-primary-action">
                Open transaction queue <span aria-hidden="true">→</span>
            </a>
        </header>

        <section class="transactions-overview admin-overview-metrics" aria-label="Portal summary">
            <?php foreach ($cards as $card): ?>
                <div class="transactions-overview-item">
                    <span class="transactions-overview-value"><?= number_format((int) $card['value']) ?></span>
                    <span class="transactions-overview-label"><?= $e($card['label']) ?></span>
                </div>
            <?php endforeach; ?>
        </section>

        <div class="admin-overview-layout">
            <section class="admin-flat-section">
                <div class="transactions-list-heading">
                    <div>
                        <p class="transactions-eyebrow">Request queue</p>
                        <h2>Recent transactions</h2>
                    </div>
                    <a class="transactions-view-link" href="/admin/transactions">View all requests <span aria-hidden="true">→</span></a>
                </div>

                <?php if (empty($recentTransactions)): ?>
                    <div class="transactions-empty">
                        <span class="transactions-empty-icon" aria-hidden="true"><i class="fa-regular fa-folder-open"></i></span>
                        <div>
                            <h2>No transactions yet</h2>
                            <p>Submitted service requests will appear here.</p>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="transactions-table-wrap">
                        <table class="transactions-table">
                            <thead>
                                <tr>
                                    <th scope="col">Reference</th>
                                    <th scope="col">Applicant</th>
                                    <th scope="col">Service</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Submitted</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentTransactions as $item): ?>
                                    <?php $status = (string) $item['status']; ?>
                                    <tr>
                                        <td data-label="Reference"><span class="transactions-reference"><?= $e((string) $item['reference_number']) ?></span></td>
                                        <td data-label="Applicant">
                                            <span class="transactions-service"><?= $e((string) $item['applicant_name']) ?></span>
                                            <small class="admin-table-secondary"><?= $e((string) $item['applicant_email']) ?></small>
                                        </td>
                                        <td data-label="Service"><span class="transactions-service"><?= $e((string) $item['transaction_name']) ?></span></td>
                                        <td data-label="Status">
                                            <span class="transaction-state">
                                                <span class="transaction-state-dot <?= $e($statusTone($status)) ?>" aria-hidden="true"></span>
                                                <?= $e($statusLabels[$status] ?? ucwords(str_replace('_', ' ', $status))) ?>
                                            </span>
                                        </td>
                                        <td data-label="Submitted"><time class="transactions-date" datetime="<?= $e(date(DATE_ATOM, strtotime((string) $item['submitted_at']))) ?>"><?= $e(date('M j, Y', strtotime((string) $item['submitted_at']))) ?></time></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>

            <aside class="admin-flat-section admin-queue-summary">
                <p class="transactions-eyebrow">Transaction status</p>
                <h2>Queue summary</h2>
                <dl class="admin-queue-list">
                    <div><dt><span class="transaction-state-dot is-submitted" aria-hidden="true"></span>Submitted</dt><dd><?= number_format((int) ($summary['submitted_transactions'] ?? 0)) ?></dd></div>
                    <div><dt><span class="transaction-state-dot is-review" aria-hidden="true"></span>Under review</dt><dd><?= number_format((int) ($summary['under_review_transactions'] ?? 0)) ?></dd></div>
                    <div><dt><span class="transaction-state-dot is-approved" aria-hidden="true"></span>Approved</dt><dd><?= number_format((int) ($summary['approved_transactions'] ?? 0)) ?></dd></div>
                    <div><dt><span class="transaction-state-dot is-completed" aria-hidden="true"></span>Completed</dt><dd><?= number_format((int) ($summary['completed_transactions'] ?? 0)) ?></dd></div>
                    <div><dt><span class="transaction-state-dot is-cancelled" aria-hidden="true"></span>Cancelled / rejected</dt><dd><?= number_format((int) ($summary['closed_transactions'] ?? 0)) ?></dd></div>
                </dl>
                <a href="/admin/users" class="admin-inline-action"><i class="fa-solid fa-user-gear" aria-hidden="true"></i> Manage user accounts <span aria-hidden="true">→</span></a>
            </aside>
        </div>

        <p class="admin-editorial-note"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> Administrative actions are recorded with the transaction history. Completed, cancelled, and rejected transactions are treated as closed in the current workflow.</p>
    </div>
</section>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
