<?php

declare(strict_types=1);

use MyMEEDO\Support\Response;

$e = static fn (?string $value): string => Response::e($value);
$statusLabels = [
    'submitted' => 'Submitted', 'under_review' => 'Under review', 'approved' => 'Approved',
    'completed' => 'Completed', 'cancelled' => 'Cancelled', 'rejected' => 'Rejected',
];
$activeNavTitle = 'Transaction management';
?>
<?php require dirname(__DIR__) . '/layouts/admin-header.php'; ?>
<section class="admin-content max-w-screen-2xl mx-auto px-5 sm:px-8 py-8 sm:py-10">
    <div class="admin-page-intro">
        <div><p class="admin-eyebrow">Administration / Requests</p><h1>Transactions</h1><p>Review submitted forms, inspect applicant details, and update request status.</p></div>
        <span class="admin-count-chip"><?= number_format((int) ($result['total'] ?? 0)) ?> records</span>
    </div>

    <form method="GET" action="/admin/transactions" class="admin-filter-bar">
        <label class="admin-search-field"><span class="sr-only">Search transactions</span><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><input type="search" name="q" value="<?= $e($filters['q'] ?? '') ?>" placeholder="Reference, applicant, email, or service"></label>
        <label><span class="sr-only">Filter by status</span><select name="status"><option value="">All statuses</option>
            <?php foreach ($statuses as $status): ?><option value="<?= $e($status) ?>" <?= ($filters['status'] ?? '') === $status ? 'selected' : '' ?>><?= $e($statusLabels[$status] ?? $status) ?></option><?php endforeach; ?>
        </select></label>
        <label><span class="sr-only">Filter by service</span><select name="type"><option value="">All services</option>
            <?php foreach ($catalog as $code => $service): ?><option value="<?= $e($code) ?>" <?= ($filters['type'] ?? '') === $code ? 'selected' : '' ?>><?= $e($service['name']) ?></option><?php endforeach; ?>
        </select></label>
        <button type="submit" class="admin-primary-button">Apply filters</button>
        <a href="/admin/transactions" class="admin-reset-link">Clear</a>
    </form>

    <div class="admin-panel">
        <?php if (empty($result['items'])): ?>
            <div class="admin-empty-state"><i class="fa-regular fa-folder-open" aria-hidden="true"></i><strong>No matching transactions</strong><span>Change the filters or wait for a new service request.</span></div>
        <?php else: ?>
            <div class="admin-transaction-list">
                <?php foreach ($result['items'] as $item): ?>
                    <?php $closed = in_array($item['status'], ['completed', 'cancelled', 'rejected'], true); ?>
                    <article class="admin-transaction-item">
                        <div class="admin-transaction-top">
                            <div><p class="admin-eyebrow"><?= $e($item['reference_number']) ?></p><h2><?= $e($item['transaction_name']) ?></h2><p class="admin-applicant"><?= $e($item['applicant_name']) ?> · <?= $e($item['applicant_email']) ?></p></div>
                            <span class="admin-status status-<?= $e($item['status']) ?>"><?= $e($statusLabels[$item['status']] ?? $item['status']) ?></span>
                        </div>
                        <div class="admin-transaction-meta">
                            <span><i class="fa-regular fa-calendar" aria-hidden="true"></i> <?= $e(date('M j, Y g:i A', strtotime((string) $item['submitted_at']))) ?></span>
                            <span><i class="fa-solid fa-envelope" aria-hidden="true"></i> Email: <?= $e(ucfirst((string) $item['email_status'])) ?></span>
                            <span><i class="fa-solid fa-phone" aria-hidden="true"></i> <?= $e($item['applicant_contact']) ?></span>
                        </div>
                        <details class="admin-submission-details">
                            <summary>View submitted details</summary>
                            <dl>
                                <?php foreach (($item['form_payload_array'] ?? []) as $field => $value): ?>
                                    <div><dt><?= $e(ucwords(str_replace('_', ' ', (string) $field))) ?></dt><dd><?= nl2br($e(is_scalar($value) ? (string) $value : json_encode($value))) ?></dd></div>
                                <?php endforeach; ?>
                            </dl>
                        </details>
                        <form method="POST" action="/admin/transactions/<?= (int) $item['id'] ?>/status" class="admin-status-form">
                            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                            <label><span>Update status</span><select name="status" <?= $closed ? 'disabled' : 'required' ?>>
                                <?php foreach ($statuses as $status): ?>
                                    <option value="<?= $e($status) ?>" <?= $item['status'] === $status ? 'selected' : '' ?>><?= $e($statusLabels[$status] ?? $status) ?></option>
                                <?php endforeach; ?>
                            </select></label>
                            <label class="admin-remarks-field"><span>Internal remarks (optional)</span><input type="text" name="remarks" maxlength="1000" placeholder="Add a note to the transaction history" <?= $closed ? 'disabled' : '' ?>></label>
                            <button class="admin-primary-button" type="submit" <?= $closed ? 'disabled' : '' ?>>Save status</button>
                            <?php if ($closed): ?><span class="admin-closed-note">This transaction is closed.</span><?php endif; ?>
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
