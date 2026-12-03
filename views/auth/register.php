<?php

declare(strict_types=1);

use MyMEEDO\Support\Response;

/**
 * @var string $csrfToken
 * @var array<string, string> $errors
 * @var array<string, string> $old
 * @var array{type: string, message: string}|null $flash
 */
$e = static fn (?string $val): string => Response::e($val);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | MyMEEDO San Jose</title>
    <link rel="icon" type="image/webp" href="/images/image_2026-04-21_054313277-removebg-preview.webp">
    <link href="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/app.css">
    <style>
        .auth-hero-bg {
            background-image: url('/images2/12f15c7d-bdc6-479f-b170-66e6dbc8bbed.webp');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans min-h-screen flex flex-col">

    <main class="flex-1 grid lg:grid-cols-12 min-h-screen">
        <!-- Left Brand Panel -->
        <section class="auth-hero-bg lg:col-span-5 relative flex items-center justify-center p-8 sm:p-12 text-white">
            <div class="auth-overlay absolute inset-0"></div>
            <div class="relative z-10 max-w-md w-full animate-fade-in-up">
                <div class="flex items-center gap-4 mb-6">
                    <img src="/images/image_2026-04-21_054313277-removebg-preview.webp"
                         alt="MEEDO San Jose Logo"
                         class="w-16 h-16 object-contain bg-white/95 rounded-2xl p-2 shadow-lg">
                    <div>
                        <div class="text-3xl font-bold tracking-tighter text-white leading-none">MyMEEDO</div>
                        <div class="text-xs text-sky-300 font-semibold mt-1">SAN JOSE • ANTIQUE</div>
                    </div>
                </div>

                <h1 class="text-3xl sm:text-4xl font-bold tracking-tight leading-tight mb-4">
                    Create Your Official <span class="text-sky-300">MyMEEDO Account</span>
                </h1>
                <p class="text-sky-100/90 leading-relaxed text-sm sm:text-base mb-6">
                    Use an email address you can access. My Transactions shows your saved requests and the recorded status of their email notifications.
                </p>
                <ul class="space-y-2.5 text-sm text-sky-100">
                    <li class="flex items-center gap-2.5"><span class="text-sky-300 font-bold">✓</span> Office &amp; Workspace Rental</li>
                    <li class="flex items-center gap-2.5"><span class="text-sky-300 font-bold">✓</span> Conference &amp; Meeting Rooms</li>
                    <li class="flex items-center gap-2.5"><span class="text-sky-300 font-bold">✓</span> Atrium Hall Rental</li>
                    <li class="flex items-center gap-2.5"><span class="text-sky-300 font-bold">✓</span> Tradetown Dalipe Market Stalls</li>
                    <li class="flex items-center gap-2.5"><span class="text-sky-300 font-bold">✓</span> Business Permit Assistance</li>
                    <li class="flex items-center gap-2.5"><span class="text-sky-300 font-bold">✓</span> Economic Programs &amp; Events</li>
                </ul>
            </div>
        </section>

        <!-- Right Registration Form -->
        <section class="lg:col-span-7 flex items-center justify-center p-6 sm:p-12 bg-gray-50">
            <div class="w-full max-w-lg bg-white border border-gray-100 rounded-3xl shadow-xl shadow-blue-900/5 p-8 sm:p-10 animate-fade-in-up">
                <div class="mb-6">
                    <span class="inline-block px-3 py-1 bg-blue-50 text-blue-700 text-xs font-semibold rounded-full mb-3">
                        NEW USER REGISTRATION
                    </span>
                    <h2 class="text-3xl font-bold text-blue-900 tracking-tight">Register Account</h2>
                    <p class="text-gray-600 text-sm mt-1">Fill in your details below to start submitting MEEDO transactions.</p>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="mb-5 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-sm">
                        <ul class="list-disc pl-5 space-y-1">
                            <?php foreach ($errors as $err): ?>
                                <li><?= $e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/register" class="space-y-4" data-loading-form>
                    <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">

                    <div>
                        <label for="full_name" class="block mb-1.5 text-sm font-semibold text-gray-800">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" id="full_name" name="full_name" value="<?= $e($old['full_name'] ?? '') ?>" required placeholder="Juan Dela Cruz"
                               class="bg-white border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block w-full p-3">
                    </div>

                    <div>
                        <label for="email" class="block mb-1.5 text-sm font-semibold text-gray-800">Email Address <span class="text-red-500">*</span></label>
                        <input type="email" id="email" name="email" value="<?= $e($old['email'] ?? '') ?>" required autocomplete="email" placeholder="you@example.com"
                               class="bg-white border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block w-full p-3">
                        <p class="text-xs text-gray-500 mt-1">Transaction confirmations will be sent to this email address.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="contact_number" class="block mb-1.5 text-sm font-semibold text-gray-800">Contact Number <span class="text-red-500">*</span></label>
                            <input type="tel" id="contact_number" name="contact_number" value="<?= $e($old['contact_number'] ?? '') ?>" required placeholder="09171234567"
                                   class="bg-white border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block w-full p-3">
                        </div>
                        <div>
                            <label for="barangay" class="block mb-1.5 text-sm font-semibold text-gray-800">Barangay <span class="text-red-500">*</span></label>
                            <input type="text" id="barangay" name="barangay" value="<?= $e($old['barangay'] ?? '') ?>" required placeholder="e.g. Funda Dalipe"
                                   class="bg-white border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block w-full p-3">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block mb-1.5 text-sm font-semibold text-gray-800">Password <span class="text-red-500">*</span></label>
                            <input type="password" id="password" name="password" required minlength="8" autocomplete="new-password" placeholder="Min. 8 characters"
                                   class="bg-white border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block w-full p-3">
                        </div>
                        <div>
                            <label for="password_confirmation" class="block mb-1.5 text-sm font-semibold text-gray-800">Confirm Password <span class="text-red-500">*</span></label>
                            <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8" autocomplete="new-password" placeholder="Re-enter password"
                                   class="bg-white border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block w-full p-3">
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-4 rounded-2xl text-base btn-interactive cursor-pointer mt-2">
                        Create MyMEEDO Account
                    </button>
                </form>

                <div class="mt-6 pt-5 border-t border-gray-100 text-center text-sm text-gray-600">
                    Already have an account?
                    <a href="/login" class="text-blue-700 font-semibold hover:underline ml-1">Sign In</a>
                </div>
            </div>
        </section>
    </main>

    <script src="/assets/js/app.js"></script>
</body>
</html>
