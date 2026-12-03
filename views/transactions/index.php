<?php

declare(strict_types=1);

use MyMEEDO\Support\Response;

/**
 * My Transactions — citizen/client transaction dashboard.
 *
 * @var array<int, array<string, mixed>> $transactions
 * @var array<string, array<string, mixed>> $catalog
 * @var string $filterCode
 * @var string $filterStatus
 */
$e = static fn (?string $val): string => Response::e($val);
$bodyClass = 'bg-white font-sans';

/**
 * Keep this page visually aligned with the shared MyMEEDO public layout:
 * Manrope headings, Source Sans 3 body text, navy/blue/amber palette,
 * flat surfaces, simple dividers, and no pill-shaped status badges.
 */


require dirname(__DIR__) . '/layouts/header.php';

$statusLabels = [
    'submitted' => 'Submitted',
    'under_review' => 'Under review',
    'approved' => 'Approved',
    'completed' => 'Completed',
    'cancelled' => 'Cancelled',
    'rejected' => 'Rejected',
];

$statusClass = static fn (string $status): string => match ($status) {
    'submitted' => 'is-submitted',
    'under_review' => 'is-review',
    'approved' => 'is-approved',
    'completed' => 'is-completed',
    'cancelled' => 'is-cancelled',
    'rejected' => 'is-rejected',
    default => '',
};

$emailMeta = static fn (string $status): array => match ($status) {
    'sent' => ['label' => 'Sent', 'class' => 'is-sent', 'icon' => 'fa-circle-check'],
    'failed' => ['label' => 'Failed', 'class' => 'is-failed', 'icon' => 'fa-circle-exclamation'],
    'skipped' => ['label' => 'Skipped', 'class' => '', 'icon' => 'fa-circle-minus'],
    default => ['label' => 'Pending', 'class' => '', 'icon' => 'fa-clock'],
};

$visibleCount = count($transactions);
$awaitingCount = 0;
$completedCount = 0;

foreach ($transactions as $transaction) {
    if (in_array((string) $transaction['status'], ['submitted', 'under_review'], true)) {
        $awaitingCount++;
    }
    if ((string) $transaction['status'] === 'completed') {
        $completedCount++;
    }
}
?>

<main class="transactions-page pt-32 sm:pt-36 pb-16">
    <div class="transactions-shell">
        <header class="transactions-heading">
            <div>
                <p class="transactions-eyebrow">Your account · Service records</p>
                <h1 class="transactions-title">My Transactions</h1>
                <p class="transactions-description">
                    Review your MEEDO service requests, follow their progress, and check the recorded email-notification status.
                </p>
            </div>
            <a href="/services" class="transactions-primary-action">
                <i class="fa-solid fa-plus" aria-hidden="true"></i>
                New transaction
            </a>
        </header>

        <section class="transactions-overview" aria-label="Transaction summary">
            <div class="transactions-overview-item">
                <span class="transactions-overview-value"><?= number_format($visibleCount) ?></span>
                <span class="transactions-overview-label">Requests in this view</span>
            </div>
            <div class="transactions-overview-item">
                <span class="transactions-overview-value"><?= number_format($awaitingCount) ?></span>
                <span class="transactions-overview-label">Awaiting review</span>
            </div>
            <div class="transactions-overview-item">
                <span class="transactions-overview-value"><?= number_format($completedCount) ?></span>
                <span class="transactions-overview-label">Completed</span>
            </div>
        </section>

        <form method="GET" action="/my-transactions" class="transactions-filters">
            <div class="transactions-filter-field">
                <label for="type">Service type</label>
                <select id="type" name="type">
                    <option value="">All six services</option>
                    <?php foreach ($catalog as $code => $item): ?>
                        <option value="<?= $e($code) ?>" <?= $filterCode === $code ? 'selected' : '' ?>>
                            <?= $e($item['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="transactions-filter-field">
                <label for="status">Request status</label>
                <select id="status" name="status">
                    <option value="">All statuses</option>
                    <?php foreach ($statusLabels as $status => $label): ?>
                        <option value="<?= $e($status) ?>" <?= $filterStatus === $status ? 'selected' : '' ?>>
                            <?= $e($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="transactions-filter-actions">
                <button type="submit" class="transactions-filter-button">Apply filters</button>
                <a href="/my-transactions" class="transactions-reset-button">Reset</a>
            </div>
        </form>

        <div class="transactions-list-heading">
            <h2>Submitted requests</h2>
            <p><?= number_format($visibleCount) ?> <?= $visibleCount === 1 ? 'record' : 'records' ?> shown</p>
        </div>

        <?php if ($visibleCount === 0): ?>
            <section class="transactions-empty">
                <span class="transactions-empty-icon" aria-hidden="true">
                    <i class="fa-regular fa-folder-open"></i>
                </span>
                <div>
                    <h2>No matching transactions</h2>
                    <p>
                        <?= $filterCode !== '' || $filterStatus !== ''
                            ? 'No requests match the selected filters. Reset the filters to see your other requests.'
                            : 'You have not submitted a service request yet. Browse the MEEDO services to get started.' ?>
                    </p>
                </div>
                <div class="transactions-empty-action">
                    <?php if ($filterCode !== '' || $filterStatus !== ''): ?>
                        <a href="/my-transactions" class="transactions-view-link">Clear filters <span aria-hidden="true">→</span></a>
                    <?php else: ?>
                        <a href="/services" class="transactions-view-link">Browse services <span aria-hidden="true">→</span></a>
                    <?php endif; ?>
                </div>
            </section>
        <?php else: ?>
            <div class="transactions-table-wrap" role="region" aria-label="Your submitted transactions">
                <table class="transactions-table">
                    <thead>
                        <tr>
                            <th scope="col">Reference</th>
                            <th scope="col">Service</th>
                            <th scope="col">Date submitted</th>
                            <th scope="col">Status</th>
                            <th scope="col">Email notice</th>
                            <th scope="col">Details</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $tx): ?>
                            <?php
                            $status = (string) $tx['status'];
                            $email = $emailMeta((string) ($tx['email_status'] ?? 'pending'));
                            ?>
                            <tr>
                                <td data-label="Reference">
                                    <span class="transactions-reference"><?= $e((string) $tx['reference_number']) ?></span>
                                </td>
                                <td data-label="Service">
                                    <span class="transactions-service"><?= $e((string) $tx['transaction_name']) ?></span>
                                </td>
                                <td data-label="Date submitted">
                                    <time class="transactions-date" datetime="<?= $e(date(DATE_ATOM, strtotime((string) $tx['submitted_at']))) ?>">
                                        <?= $e(date('M j, Y · g:i A', strtotime((string) $tx['submitted_at']))) ?>
                                    </time>
                                </td>
                                <td data-label="Status">
                                    <span class="transaction-state">
                                        <span class="transaction-state-dot <?= $e($statusClass($status)) ?>" aria-hidden="true"></span>
                                        <?= $e($statusLabels[$status] ?? ucwords(str_replace('_', ' ', $status))) ?>
                                    </span>
                                </td>
                                <td data-label="Email notice">
                                    <span class="transaction-email <?= $e($email['class']) ?>">
                                        <i class="fa-solid <?= $e($email['icon']) ?>" aria-hidden="true"></i>
                                        <?= $e($email['label']) ?>
                                    </span>
                                </td>
                                <td data-label="Details">
                                    <a href="/my-transactions/<?= rawurlencode((string) $tx['reference_number']) ?>"
                                       class="transactions-view-link">
                                        View receipt <span aria-hidden="true">→</span>
                                    </a>
                                </td>
                                <td data-label="Action">
                                    <?php if ($status === 'submitted'): ?>
                                        <form method="POST" action="/my-transactions/<?= rawurlencode((string) $tx['reference_number']) ?>/delete"
                                              data-swal-confirm data-swal-title="Delete this request?"
                                              data-swal-text="Only unreviewed submitted requests can be removed. The official record is retained for audit."
                                              data-swal-confirm-text="Delete request" data-swal-icon="warning">
                                            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                                            <button type="submit" class="transactions-delete-link">
                                                <i class="fa-regular fa-trash-can" aria-hidden="true"></i> Delete
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="transactions-action-note">Managed by MEEDO</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>