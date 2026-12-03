<?php

declare(strict_types=1);

use MyMEEDO\Support\Response;

/**
 * Shared Navigation Header (Preserves Cabañero_WS101FinalProject Layout + Auth Controls)
 * @var string $pageTitle
 * @var string $activeNav
 * @var array<string, mixed> $user
 * @var string $csrfToken
 * @var array{type: string, message: string}|null $flash
 * @var string|null $extraHeadStyles
 */
$e = static fn (?string $val): string => Response::e($val);
$activeNav = $activeNav ?? '';
$bodyClass = $bodyClass ?? 'bg-white font-sans';

$navLinkClass = static function (string $key) use ($activeNav): string {
    return $activeNav === $key ? 'site-nav-link is-active' : 'site-nav-link';
};

$mobileLinkClass = static function (string $key) use ($activeNav): string {
    return $activeNav === $key ? 'mobile-nav-link is-active' : 'mobile-nav-link';
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $e($pageTitle ?? 'MyMEEDO San Jose') ?></title>
    <link rel="icon" type="image/webp" href="/images/image_2026-04-21_054313277-removebg-preview.webp">
    <link href="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.css" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="/assets/css/app.css">
    <?php if (!empty($extraHeadStyles)): ?>
        <style><?= $extraHeadStyles ?></style>
    <?php endif; ?>
</head>
<body class="<?= $e($bodyClass) ?>">

    <nav class="site-nav bg-white/95 backdrop-blur-md border-b border-gray-100 fixed w-full z-50 shadow-sm transition-all">
        <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 py-3 sm:py-4">
            <div class="flex items-center justify-between gap-4">
                <a href="/home" class="flex items-center gap-3 sm:gap-4 group min-w-0">
                    <img src="/images/image_2026-04-21_054313277-removebg-preview.webp"
                         alt="MEEDO San Jose Logo"
                         class="w-14 h-14 sm:w-16 sm:h-16 md:w-20 md:h-20 object-contain flex-shrink-0 transition-transform duration-300 group-hover:scale-110">
                    <div class="leading-none truncate">
                        <span class="text-2xl sm:text-3xl md:text-4xl font-bold tracking-tighter text-blue-900">MyMEEDO</span>
                        <span class="text-xs sm:text-sm text-blue-600 font-semibold block mt-0.5">SAN JOSE • ANTIQUE</span>
                    </div>
                </a>

                <div class="hidden xl:flex items-center gap-x-7 text-gray-700 font-medium text-base">
                    <a href="/home" class="<?= $navLinkClass('home') ?>">Home</a>
                    <a href="/about" class="<?= $navLinkClass('about') ?>">About</a>
                    <a href="/services" class="<?= $navLinkClass('services') ?>">Services</a>
                    <a href="/gallery" class="<?= $navLinkClass('gallery') ?>">Gallery</a>
                    <a href="/contact" class="<?= $navLinkClass('contact') ?>">Contact</a>
                    <a href="/my-transactions" class="<?= $navLinkClass('transactions') ?>">My Transactions</a>
                </div>

                <div class="hidden xl:flex items-center gap-3">
                    <div class="text-right leading-tight">
                        <div class="text-sm font-semibold text-blue-900 max-w-[160px] truncate"><?= $e((string) ($user['full_name'] ?? '')) ?></div>
                        <div class="text-xs text-gray-500 max-w-[160px] truncate"><?= $e((string) ($user['email'] ?? '')) ?></div>
                    </div>
                    <form method="POST" action="/logout" class="m-0">
                        <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                        <button type="submit"
                                class="px-4 py-2 text-sm font-semibold text-blue-700 bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded-xl transition-all cursor-pointer btn-interactive">
                            Sign Out
                        </button>
                    </form>
                </div>

                <button id="mobile-menu-button"
                        type="button"
                        aria-label="Open navigation menu"
                        aria-controls="mobile-menu"
                        aria-expanded="false"
                        class="site-menu-toggle xl:hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path data-menu-icon stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobile-menu" aria-hidden="true" class="mobile-menu-panel hidden xl:hidden bg-white border-t border-gray-100 shadow-lg py-6 px-6">
            <div class="flex flex-col gap-y-4 text-lg font-medium text-gray-700">
                <a href="/home" class="<?= $mobileLinkClass('home') ?>">Home</a>
                <a href="/about" class="<?= $mobileLinkClass('about') ?>">About</a>
                <a href="/services" class="<?= $mobileLinkClass('services') ?>">Services</a>
                <a href="/gallery" class="<?= $mobileLinkClass('gallery') ?>">Gallery</a>
                <a href="/contact" class="<?= $mobileLinkClass('contact') ?>">Contact</a>
                <a href="/my-transactions" class="<?= $mobileLinkClass('transactions') ?>">My Transactions</a>

                <div class="pt-4 mt-2 border-t border-gray-100 flex items-center justify-between gap-4">
                    <div class="min-w-0">
                        <div class="text-sm font-semibold text-blue-900 truncate"><?= $e((string) ($user['full_name'] ?? '')) ?></div>
                        <div class="text-xs text-gray-500 truncate"><?= $e((string) ($user['email'] ?? '')) ?></div>
                    </div>
                    <form method="POST" action="/logout" class="m-0 flex-shrink-0">
                        <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                        <button type="submit"
                                class="px-4 py-2 text-sm font-semibold text-white bg-blue-700 hover:bg-blue-800 rounded-xl transition-all btn-interactive">
                            Sign Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <?php if (!empty($flash)): ?>
        <div class="fixed top-24 right-4 left-4 sm:left-auto sm:w-96 z-40 animate-fade-in-up" role="status">
            <div class="rounded-2xl px-5 py-3.5 shadow-xl border text-sm font-medium flex items-center justify-between gap-3 <?= $flash['type'] === 'error' ? 'bg-red-50 border-red-200 text-red-800' : 'bg-emerald-50 border-emerald-200 text-emerald-800' ?>">
                <span><?= $e($flash['message']) ?></span>
                <button type="button" onclick="this.parentElement.parentElement.remove()" class="text-current opacity-60 hover:opacity-100 font-bold text-lg leading-none">&times;</button>
            </div>
        </div>
    <?php endif; ?>
