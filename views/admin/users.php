<?php

declare(strict_types=1);

use MyMEEDO\Support\Response;

$e = static fn (?string $value): string => Response::e($value);
?>
<?php require dirname(__DIR__) . '/layouts/admin-header.php'; ?>
<section class="admin-content max-w-screen-2xl mx-auto px-5 sm:px-8 py-8 sm:py-10">
    <div class="admin-page-intro">
        <div><p class="admin-eyebrow">Administration / Access control</p><h1>User accounts</h1><p>Review citizen accounts, assign staff access, and suspend or reactivate portal accounts.</p></div>
        <span class="admin-count-chip"><?= number_format(count($accounts)) ?> accounts shown</span>
    </div>

    <form method="GET" action="/admin/users" class="admin-filter-bar">
        <label class="admin-search-field"><span class="sr-only">Search user accounts</span><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><input type="search" name="q" value="<?= $e($filters['q'] ?? '') ?>" placeholder="Name, email, contact, or barangay"></label>
        <label><span class="sr-only">Filter by role</span><select name="role"><option value="">All account types</option><option value="citizen" <?= ($filters['role'] ?? '') === 'citizen' ? 'selected' : '' ?>>Citizen</option><option value="staff" <?= ($filters['role'] ?? '') === 'staff' ? 'selected' : '' ?>>Staff</option></select></label>
        <button type="submit" class="admin-primary-button">Apply filters</button>
        <a href="/admin/users" class="admin-reset-link">Clear</a>
    </form>

    <div class="admin-panel">
        <div class="admin-user-list">
            <?php foreach ($accounts as $account): ?>
                <article class="admin-user-row">
                    <div class="admin-user-identity">
                        <span class="admin-user-avatar"><?= $e(strtoupper(mb_substr((string) $account['full_name'], 0, 1))) ?></span>
                        <div><strong><?= $e($account['full_name']) ?></strong><span><?= $e($account['email']) ?></span><small><?= $e($account['barangay'] ?: 'No barangay recorded') ?> · <?= $e($account['contact_number'] ?: 'No contact number') ?></small></div>
                    </div>
                    <form method="POST" action="/admin/users/<?= (int) $account['id'] ?>/update" class="admin-user-controls">
                        <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                        <label><span>Role</span><select name="role"><option value="citizen" <?= $account['role'] === 'citizen' ? 'selected' : '' ?>>Citizen</option><option value="staff" <?= $account['role'] === 'staff' ? 'selected' : '' ?>>Staff</option></select></label>
                        <label class="admin-active-toggle"><input type="checkbox" name="is_active" value="1" <?= !empty($account['is_active_bool']) ? 'checked' : '' ?>><span>Active account</span></label>
                        <button type="submit" class="admin-secondary-button">Save access</button>
                    </form>
                </article>
            <?php endforeach; ?>
            <?php if (empty($accounts)): ?>
                <div class="admin-empty-state"><i class="fa-solid fa-users" aria-hidden="true"></i><strong>No accounts found</strong><span>Try a different search or account type.</span></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="admin-notice">
        <i class="fa-solid fa-lock" aria-hidden="true"></i>
        <p>Administrator accounts are intentionally excluded from this screen. Promoting another account to administrator must be done manually by an authorized database administrator in Supabase SQL Editor.</p>
    </div>
</section>
<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
