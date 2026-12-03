<?php

declare(strict_types=1);

use MyMEEDO\Support\Response;

$e = static fn (?string $value): string => Response::e($value);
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
$activeNavTitle = 'Transaction management';
?>
<?php require dirname(__DIR__) . '/layouts/admin-header.php'; ?>

<section class="transactions-page portal-admin-page pt-32 sm:pt-36 pb-16">
    <div class="transactions-shell">
        <header class="transactions-heading">
            <div>
                <p class="transactions-eyebrow">Administration · Request management</p>
                <h1 class="transactions-title">Transactions</h1>
                <p class="transactions-description">Review submitted forms, inspect applicant details, and update request status.</p>
            </div>
            <p class="admin-result-count"><strong><?= number_format((int) ($result['total'] ?? 0)) ?></strong> total records</p>
        </header>

        <form method="GET" action="/admin/transactions" class="transactions-filters admin-transactions-filters">
            <div class="transactions-filter-field admin-search-field">
                <label for="admin-search">Search requests</label>
                <input id="admin-search" type="search" name="q" value="<?= $e($filters['q'] ?? '') ?>" placeholder="Reference, applicant, email, or service">
            </div>
            <div class="transactions-filter-field">
                <label for="admin-status-filter">Request status</label>
                <select id="admin-status-filter" name="status">
                    <option value="">All statuses</option>
                    <?php foreach ($statuses as $status): ?>
                        <option value="<?= $e($status) ?>" <?= ($filters['status'] ?? '') === $status ? 'selected' : '' ?>><?= $e($statusLabels[$status] ?? $status) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="transactions-filter-field">
                <label for="admin-service-filter">Service type</label>
                <select id="admin-service-filter" name="type">
                    <option value="">All services</option>
                    <?php foreach ($catalog as $code => $service): ?>
                        <option value="<?= $e($code) ?>" <?= ($filters['type'] ?? '') === $code ? 'selected' : '' ?>><?= $e($service['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="transactions-filter-actions">
                <button type="submit" class="transactions-filter-button">Apply filters</button>
                <a href="/admin/transactions" class="transactions-reset-button">Reset</a>
            </div>
        </form>

        <div class="transactions-list-heading">
            <div>
                <p class="transactions-eyebrow">Request queue</p>
                <h2>Submitted transactions</h2>
            </div>
            <p><?= number_format(count($result['items'] ?? [])) ?> records on this page</p>
        </div>

        <?php if (empty($result['items'])): ?>
            <section class="transactions-empty">
                <span class="transactions-empty-icon" aria-hidden="true"><i class="fa-regular fa-folder-open"></i></span>
                <div>
                    <h2>No matching transactions</h2>
                    <p>Change the filters or wait for a new service request.</p>
                </div>
                <a href="/admin/transactions" class="transactions-view-link">Clear filters <span aria-hidden="true">→</span></a>
            </section>
        <?php else: ?>
            <div class="admin-transaction-list">
                <?php foreach ($result['items'] as $item): ?>
                    <?php
                    $status = (string) $item['status'];
                    $closed = in_array($status, ['completed', 'cancelled', 'rejected'], true);
                    ?>
                    <article class="admin-transaction-entry">
                        <div class="admin-transaction-top">
                            <div class="admin-transaction-title-block">
                                <p class="transactions-reference"><?= $e((string) $item['reference_number']) ?></p>
                                <h2><?= $e((string) $item['transaction_name']) ?></h2>
                                <p class="admin-applicant"><?= $e((string) $item['applicant_name']) ?> · <?= $e((string) $item['applicant_email']) ?></p>
                            </div>
                            <span class="transaction-state">
                                <span class="transaction-state-dot <?= $e($statusTone($status)) ?>" aria-hidden="true"></span>
                                <?= $e($statusLabels[$status] ?? ucwords(str_replace('_', ' ', $status))) ?>
                            </span>
                        </div>

                        <div class="admin-transaction-meta">
                            <span><i class="fa-regular fa-calendar" aria-hidden="true"></i> <?= $e(date('M j, Y g:i A', strtotime((string) $item['submitted_at']))) ?></span>
                            <span><i class="fa-solid fa-envelope" aria-hidden="true"></i> Email notice: <?= $e(ucfirst((string) $item['email_status'])) ?></span>
                            <span><i class="fa-solid fa-phone" aria-hidden="true"></i> <?= $e((string) $item['applicant_contact']) ?></span>
                        </div>

                        <details class="admin-submission-details">
                            <summary>View submitted details <span aria-hidden="true">↓</span></summary>
                            <dl>
                                <?php foreach (($item['form_payload_array'] ?? []) as $field => $value): ?>
                                    <div>
                                        <dt><?= $e(ucwords(str_replace('_', ' ', (string) $field))) ?></dt>
                                        <dd><?= nl2br($e(is_scalar($value) ? (string) $value : json_encode($value))) ?></dd>
                                    </div>
                                <?php endforeach; ?>
                            </dl>
                        </details>

                        <form method="POST" action="/admin/transactions/<?= (int) $item['id'] ?>/status" class="admin-status-form">
                            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                            <label>
                                <span>Update status</span>
                                <select name="status" <?= $closed ? 'disabled' : 'required' ?>>
                                    <?php foreach ($statuses as $nextStatus): ?>
                                        <option value="<?= $e($nextStatus) ?>" <?= $status === $nextStatus ? 'selected' : '' ?>><?= $e($statusLabels[$nextStatus] ?? $nextStatus) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                            <label class="admin-remarks-field">
                                <span>Internal remarks (optional)</span>
                                <input type="text" name="remarks" maxlength="1000" placeholder="Add a note to the transaction history" <?= $closed ? 'disabled' : '' ?>>
                            </label>
                            <button class="transactions-filter-button admin-save-button" type="submit" <?= $closed ? 'disabled' : '' ?>>Save status</button>
                            <?php if ($closed): ?><span class="admin-closed-note">This transaction is closed.</span><?php endif; ?>
                        </form>
                        <form method="POST" action="/admin/transactions/<?= (int) $item['id'] ?>/delete"
                              class="admin-delete-form" data-swal-confirm
                              data-swal-title="Remove this transaction?"
                              data-swal-text="It will disappear from active lists, but the official transaction and audit history will be retained."
                              data-swal-confirm-text="Remove transaction" data-swal-icon="warning">
                            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                            <button type="submit" class="admin-delete-button">
                                <i class="fa-regular fa-trash-can" aria-hidden="true"></i> Delete transaction
                            </button>
                        </form>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if (($result['pages'] ?? 1) > 1): ?>
                <nav class="admin-pagination" aria-label="Transaction pages">
                    <?php for ($p = 1; $p <= (int) $result['pages']; $p++): ?>
                        <a class="<?= $p === (int) $result['page'] ? 'is-current' : '' ?>" href="/admin/transactions?<?= http_build_query(array_merge($filters, ['page' => $p])) ?>"><?= $p ?></a>
                    <?php endfor; ?>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
