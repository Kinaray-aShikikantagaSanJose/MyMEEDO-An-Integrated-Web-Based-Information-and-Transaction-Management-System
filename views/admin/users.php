<?php

declare(strict_types=1);

use MyMEEDO\Support\Response;

$e = static fn (?string $value): string => Response::e($value);
?>
<?php require dirname(__DIR__) . '/layouts/admin-header.php'; ?>

<section class="transactions-page portal-admin-page pt-32 sm:pt-36 pb-16">
    <div class="transactions-shell">
        <header class="transactions-heading">
            <div>
                <p class="transactions-eyebrow">Administration · Access control</p>
                <h1 class="transactions-title">User accounts</h1>
                <p class="transactions-description">Review citizen accounts, assign staff access, and activate or suspend portal accounts.</p>
            </div>
            <p class="admin-result-count"><strong><?= number_format(count($accounts)) ?></strong> accounts shown</p>
        </header>

        <form method="GET" action="/admin/users" class="transactions-filters admin-user-filters">
            <div class="transactions-filter-field admin-search-field">
                <label for="user-search">Search accounts</label>
                <input id="user-search" type="search" name="q" value="<?= $e($filters['q'] ?? '') ?>" placeholder="Name, email, contact, or barangay">
            </div>
            <div class="transactions-filter-field">
                <label for="user-role-filter">Account role</label>
                <select id="user-role-filter" name="role">
                    <option value="">All account types</option>
                    <option value="citizen" <?= ($filters['role'] ?? '') === 'citizen' ? 'selected' : '' ?>>Citizen</option>
                    <option value="staff" <?= ($filters['role'] ?? '') === 'staff' ? 'selected' : '' ?>>Staff</option>
                </select>
            </div>
            <div class="transactions-filter-actions">
                <button type="submit" class="transactions-filter-button">Apply filters</button>
                <a href="/admin/users" class="transactions-reset-button">Reset</a>
            </div>
        </form>

        <div class="transactions-list-heading">
            <div>
                <p class="transactions-eyebrow">Portal access</p>
                <h2>Registered accounts</h2>
            </div>
            <p>Administrator accounts are managed separately.</p>
        </div>

        <div class="admin-user-list">
            <?php foreach ($accounts as $account): ?>
                <article class="admin-user-row">
                    <div class="admin-user-identity">
                        <span class="admin-user-avatar" aria-hidden="true"><?= $e(strtoupper(mb_substr((string) $account['full_name'], 0, 1))) ?></span>
                        <div>
                            <strong><?= $e((string) $account['full_name']) ?></strong>
                            <span><?= $e((string) $account['email']) ?></span>
                            <small><?= $e((string) ($account['barangay'] ?: 'No barangay recorded')) ?> · <?= $e((string) ($account['contact_number'] ?: 'No contact number')) ?></small>
                        </div>
                    </div>
                    <form method="POST" action="/admin/users/<?= (int) $account['id'] ?>/update" class="admin-user-controls">
                        <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                        <label>
                            <span>Role</span>
                            <select name="role">
                                <option value="citizen" <?= $account['role'] === 'citizen' ? 'selected' : '' ?>>Citizen</option>
                                <option value="staff" <?= $account['role'] === 'staff' ? 'selected' : '' ?>>Staff</option>
                            </select>
                        </label>
                        <label class="admin-active-toggle">
                            <input type="checkbox" name="is_active" value="1" <?= !empty($account['is_active']) ? 'checked' : '' ?>>
                            <span>Active account</span>
                        </label>
                        <button type="submit" class="transactions-reset-button admin-save-access-button">Save access</button>
                    </form>
                </article>
            <?php endforeach; ?>

            <?php if (empty($accounts)): ?>
                <div class="transactions-empty">
                    <span class="transactions-empty-icon" aria-hidden="true"><i class="fa-solid fa-users"></i></span>
                    <div><h2>No accounts found</h2><p>Try a different search or account type.</p></div>
                </div>
            <?php endif; ?>
        </div>

        <p class="admin-editorial-note"><i class="fa-solid fa-lock" aria-hidden="true"></i> Administrator accounts are intentionally excluded from this screen. Promoting another account to administrator must be done manually by an authorized database administrator in Supabase SQL Editor.</p>
    </div>
</section>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
