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
$extraHeadStyles = <<<'CSS'
.transactions-page {
    --tx-navy: #17364d;
    --tx-blue: #245b86;
    --tx-amber: #c48a32;
    --tx-ink: #1d2d3a;
    --tx-muted: #5c6d79;
    --tx-line: #dce4e9;
    background: #f3f6f7;
    color: var(--tx-ink);
    min-height: 65vh;
}
.transactions-shell {
    width: min(100% - 2.5rem, 88rem);
    margin-inline: auto;
}
.transactions-heading {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 2rem;
    padding-bottom: 1.8rem;
    border-bottom: 1px solid var(--tx-line);
}
.transactions-eyebrow {
    margin-bottom: .65rem;
    color: var(--tx-amber);
    font-size: .73rem;
    font-weight: 800;
    letter-spacing: .13em;
    text-transform: uppercase;
}
.transactions-title {
    color: var(--tx-navy);
    font-family: "Manrope", sans-serif;
    font-size: clamp(2rem, 4vw, 3.1rem);
    font-weight: 800;
    letter-spacing: -.045em;
    line-height: 1.08;
}
.transactions-description {
    max-width: 42rem;
    margin-top: .65rem;
    color: var(--tx-muted);
    font-size: 1rem;
    line-height: 1.65;
}
.transactions-primary-action {
    display: inline-flex;
    min-height: 2.9rem;
    flex: 0 0 auto;
    align-items: center;
    justify-content: center;
    gap: .55rem;
    padding: .7rem 1.1rem;
    border: 1px solid var(--tx-blue);
    background: var(--tx-blue);
    color: #fff;
    font-size: .9rem;
    font-weight: 750;
    text-decoration: none;
    transition: background-color 150ms ease, border-color 150ms ease;
}
.transactions-primary-action:hover {
    border-color: var(--tx-navy);
    background: var(--tx-navy);
}
.transactions-overview {
    display: flex;
    align-items: stretch;
    gap: 0;
    padding: 1.2rem 0 1.35rem;
    border-bottom: 1px solid var(--tx-line);
}
.transactions-overview-item {
    min-width: 10rem;
    padding: .1rem 2rem .1rem 0;
}
.transactions-overview-item + .transactions-overview-item {
    padding-left: 2rem;
    border-left: 1px solid var(--tx-line);
}
.transactions-overview-value {
    display: block;
    color: var(--tx-navy);
    font-family: "Manrope", sans-serif;
    font-size: 1.55rem;
    font-weight: 800;
    line-height: 1.2;
    font-variant-numeric: tabular-nums;
}
.transactions-overview-label {
    display: block;
    margin-top: .25rem;
    color: var(--tx-muted);
    font-size: .82rem;
}
.transactions-filters {
    display: grid;
    grid-template-columns: minmax(15rem, 1.2fr) minmax(13rem, 1fr) auto;
    align-items: end;
    gap: 1rem;
    padding: 1.15rem 0;
    border-bottom: 1px solid var(--tx-line);
}
.transactions-filter-field {
    display: grid;
    gap: .4rem;
}
.transactions-filter-field label {
    color: #536a7a;
    font-size: .73rem;
    font-weight: 800;
    letter-spacing: .06em;
    text-transform: uppercase;
}
.transactions-filter-field select {
    width: 100%;
    min-height: 2.75rem;
    padding: .55rem .75rem;
    border: 1px solid #cbd7df;
    border-radius: 3px;
    background: #fff;
    color: var(--tx-ink);
    font: inherit;
    font-size: .9rem;
}
.transactions-filter-field select:focus {
    border-color: #6e9ab5;
    outline: 3px solid rgb(36 91 134 / 13%);
}
.transactions-filter-actions {
    display: flex;
    gap: .55rem;
}
.transactions-filter-button,
.transactions-reset-button {
    display: inline-flex;
    min-height: 2.75rem;
    align-items: center;
    justify-content: center;
    padding: .55rem 1rem;
    border: 1px solid var(--tx-blue);
    border-radius: 3px;
    background: var(--tx-blue);
    color: #fff;
    font-size: .88rem;
    font-weight: 750;
    text-decoration: none;
    cursor: pointer;
}
.transactions-filter-button:hover {
    background: var(--tx-navy);
}
.transactions-reset-button {
    border-color: #cbd7df;
    background: #fff;
    color: #435b6d;
}
.transactions-reset-button:hover {
    background: #edf2f5;
}
.transactions-list-heading {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 1rem;
    padding: 1.55rem 0 .75rem;
}
.transactions-list-heading h2 {
    color: var(--tx-navy);
    font-family: "Manrope", sans-serif;
    font-size: 1.2rem;
    font-weight: 800;
}
.transactions-list-heading p {
    color: var(--tx-muted);
    font-size: .82rem;
}
.transactions-table-wrap {
    overflow-x: auto;
    border-top: 2px solid var(--tx-navy);
}
.transactions-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}
.transactions-table th {
    padding: .85rem .8rem;
    border-bottom: 1px solid var(--tx-line);
    color: #617585;
    font-size: .7rem;
    font-weight: 800;
    letter-spacing: .07em;
    text-transform: uppercase;
    white-space: nowrap;
}
.transactions-table td {
    padding: 1rem .8rem;
    border-bottom: 1px solid var(--tx-line);
    color: #3d5261;
    font-size: .88rem;
    vertical-align: middle;
}
.transactions-table tbody tr {
    transition: background-color 130ms ease;
}
.transactions-table tbody tr:hover {
    background: #edf3f6;
}
.transactions-reference {
    color: var(--tx-navy);
    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    font-size: .83rem;
    font-weight: 750;
    white-space: nowrap;
}
.transactions-service {
    color: var(--tx-ink);
    font-weight: 700;
}
.transactions-date {
    color: var(--tx-muted);
    white-space: nowrap;
}
.transaction-state {
    display: inline-flex;
    align-items: center;
    gap: .48rem;
    color: #42596a;
    font-size: .84rem;
    font-weight: 700;
    white-space: nowrap;
}
.transaction-state-dot {
    width: .48rem;
    height: .48rem;
    flex: 0 0 auto;
    border-radius: 50%;
    background: #8595a0;
}
.transaction-state-dot.is-submitted { background: #3b82a5; }
.transaction-state-dot.is-review { background: #c48a32; }
.transaction-state-dot.is-approved,
.transaction-state-dot.is-completed,
.transaction-state-dot.is-sent { background: #32835e; }
.transaction-state-dot.is-cancelled,
.transaction-state-dot.is-rejected,
.transaction-state-dot.is-failed { background: #b94a48; }
.transaction-state-dot.is-pending { background: #c48a32; }
.transaction-email {
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    color: #536b7a;
    font-size: .83rem;
    white-space: nowrap;
}
.transaction-email i {
    color: #718797;
    font-size: .8rem;
}
.transaction-email.is-sent { color: #28704e; }
.transaction-email.is-sent i { color: #32835e; }
.transaction-email.is-failed { color: #a33e3e; }
.transaction-email.is-failed i { color: #b94a48; }
.transactions-view-link {
    display: inline-flex;
    min-height: 2rem;
    align-items: center;
    gap: .4rem;
    color: var(--tx-blue);
    font-size: .86rem;
    font-weight: 750;
    text-decoration: none;
    white-space: nowrap;
}
.transactions-view-link:hover {
    color: var(--tx-navy);
    text-decoration: underline;
    text-underline-offset: 3px;
}
.transactions-empty {
    display: grid;
    grid-template-columns: 3rem minmax(0, 1fr) auto;
    align-items: center;
    gap: 1.1rem;
    padding: 2.1rem 0;
    border-top: 2px solid var(--tx-navy);
    border-bottom: 1px solid var(--tx-line);
}
.transactions-empty-icon {
    display: grid;
    width: 2.65rem;
    height: 2.65rem;
    place-items: center;
    color: var(--tx-blue);
    font-size: 1.45rem;
}
.transactions-empty h2 {
    color: var(--tx-navy);
    font-family: "Manrope", sans-serif;
    font-size: 1.1rem;
    font-weight: 800;
}
.transactions-empty p {
    margin-top: .25rem;
    color: var(--tx-muted);
    font-size: .9rem;
}
@media (max-width: 900px) {
    .transactions-shell { width: min(100% - 2rem, 88rem); }
    .transactions-filters {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .transactions-filter-actions {
        grid-column: 1 / -1;
        justify-content: flex-end;
    }
}
@media (max-width: 680px) {
    .transactions-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 1.1rem;
    }
    .transactions-overview-item {
        min-width: 0;
        flex: 1 1 0;
        padding-right: .8rem;
    }
    .transactions-overview-item + .transactions-overview-item {
        padding-left: .8rem;
    }
    .transactions-overview-value { font-size: 1.3rem; }
    .transactions-overview-label { font-size: .72rem; }
    .transactions-filters { grid-template-columns: 1fr; }
    .transactions-filter-actions { grid-column: auto; }
    .transactions-filter-actions > * { flex: 1; }
    .transactions-list-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: .2rem;
    }
    .transactions-table-wrap {
        overflow: visible;
        border-top: 2px solid var(--tx-navy);
    }
    .transactions-table,
    .transactions-table tbody {
        display: block;
        width: 100%;
    }
    .transactions-table thead {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
    }
    .transactions-table tbody tr {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .25rem .9rem;
        padding: .85rem 0;
        border-bottom: 1px solid var(--tx-line);
    }
    .transactions-table tbody tr:hover { background: transparent; }
    .transactions-table td {
        display: block;
        min-width: 0;
        padding: .35rem 0;
        border: 0;
        white-space: normal;
    }
    .transactions-table td::before {
        display: block;
        margin-bottom: .2rem;
        color: #738592;
        content: attr(data-label);
        font-size: .66rem;
        font-weight: 800;
        letter-spacing: .06em;
        text-transform: uppercase;
    }
    .transactions-table td:last-child {
        grid-column: 1 / -1;
        padding-top: .5rem;
    }
    .transactions-empty {
        grid-template-columns: 2.4rem minmax(0, 1fr);
        gap: .75rem;
        padding: 1.5rem 0;
    }
    .transactions-empty-icon {
        width: 2.2rem;
        height: 2.2rem;
        font-size: 1.2rem;
    }
    .transactions-empty-action { grid-column: 2; }
}
@media (prefers-reduced-motion: reduce) {
    .transactions-table tbody tr,
    .transactions-primary-action { transition: none; }
}
CSS;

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
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>