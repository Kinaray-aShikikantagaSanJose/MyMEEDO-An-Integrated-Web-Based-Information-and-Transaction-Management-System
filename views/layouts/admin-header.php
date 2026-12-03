<?php

declare(strict_types=1);

use MyMEEDO\Support\Response;

$e = static fn (?string $value): string => Response::e($value);
$activeAdminNav = $activeAdminNav ?? 'dashboard';
$isAdminPortal = true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $e($pageTitle ?? 'Admin Portal | MyMEEDO') ?></title>
    <link rel="icon" type="image/webp" href="/images/image_2026-04-21_054313277-removebg-preview.webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body class="admin-body">
    <header class="admin-header">
        <div class="admin-header-inner max-w-screen-2xl mx-auto px-5 sm:px-8">
            <a href="/admin" class="admin-brand" aria-label="MyMEEDO administration home">
                <img src="/images/image_2026-04-21_054313277-removebg-preview.webp" alt="" class="admin-brand-logo">
                <span><strong>MyMEEDO</strong><small>ADMINISTRATION</small></span>
            </a>
            <nav class="admin-nav" aria-label="Administration navigation">
                <a href="/admin" class="<?= $activeAdminNav === 'dashboard' ? 'is-active' : '' ?>">Overview</a>
                <a href="/admin/transactions" class="<?= $activeAdminNav === 'transactions' ? 'is-active' : '' ?>">Transactions</a>
                <a href="/admin/users" class="<?= $activeAdminNav === 'users' ? 'is-active' : '' ?>">User Accounts</a>
            </nav>
            <div class="admin-account">
                <span class="admin-account-name"><?= $e((string) ($user['full_name'] ?? 'Administrator')) ?></span>
                <a href="/home" class="admin-public-link">Public portal</a>
                <form method="POST" action="/logout" class="m-0">
                    <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                    <button type="submit" class="admin-signout">Sign out</button>
                </form>
            </div>
        </div>
    </header>

    <?php if (!empty($flash)): ?>
        <div class="admin-flash max-w-screen-2xl mx-auto px-5 sm:px-8" role="status">
            <div class="<?= ($flash['type'] ?? '') === 'error' ? 'is-error' : 'is-success' ?>">
                <span><?= $e($flash['message'] ?? '') ?></span>
                <button type="button" onclick="this.parentElement.parentElement.remove()" aria-label="Dismiss message">&times;</button>
            </div>
        </div>
    <?php endif; ?>

    <main class="admin-main flex-1">
