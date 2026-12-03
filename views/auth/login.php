<?php

declare(strict_types=1);

use MyMEEDO\Support\Response;

/**
 * @var string $csrfToken
 * @var array<string, string> $errors
 * @var array<string, string> $old
 * @var array{type: string, message: string}|null $flash
 * @var string $redirect
 */
$e = static fn (?string $val): string => Response::e($val);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | MyMEEDO San Jose</title>
    <link rel="icon" type="image/webp" href="/images/image_2026-04-21_054313277-removebg-preview.webp">
    <link href="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/app.css">
    <style>
        .auth-hero-bg {
            background-image: url('/images/518357488_1084239693811032_5053833010897814394_n.webp');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans min-h-screen flex flex-col">

    <main class="flex-1 grid lg:grid-cols-12 min-h-screen">
        <!-- Left Brand Panel -->
        <section class="auth-hero-bg lg:col-span-6 relative flex items-center justify-center p-8 sm:p-12 text-white">
            <div class="auth-overlay absolute inset-0"></div>
            <div class="relative z-10 max-w-xl w-full animate-fade-in-up">
                <div class="flex items-center gap-4 mb-8">
                    <img src="/images/image_2026-04-21_054313277-removebg-preview.webp"
                         alt="MEEDO San Jose Logo"
                         class="w-16 h-16 sm:w-20 sm:h-20 object-contain bg-white/95 rounded-2xl p-2 shadow-lg">
                    <div>
                        <div class="text-3xl sm:text-4xl font-bold tracking-tighter text-white leading-none">MyMEEDO</div>
                        <div class="text-xs sm:text-sm text-sky-300 font-semibold mt-1">SAN JOSE • ANTIQUE</div>
                    </div>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight leading-tight mb-5">
                    Submit facility, market, and business service requests online
                </h1>
                <p class="text-base sm:text-lg text-sky-100/90 leading-relaxed mb-8">
                    Use one account to open service forms, submit the required details, and review your saved requests through My Transactions.
                </p>

                <div class="auth-facts">
                    <p><strong>Six request types</strong><span>Facility rentals, market applications, permit assistance, and economic programs.</span></p>
                    <p><strong>One transaction history</strong><span>Review submitted requests and their current status.</span></p>
                </div>
            </div>
        </section>

        <!-- Right Login Form Panel -->
        <section class="lg:col-span-6 flex items-center justify-center p-6 sm:p-12 bg-gray-50">
            <div class="w-full max-w-md bg-white border border-gray-100 rounded-3xl shadow-xl shadow-blue-900/5 p-8 sm:p-10 animate-fade-in-up">
                <div class="mb-8">
                    <span class="inline-block px-3 py-1 bg-blue-50 text-blue-700 text-xs font-semibold rounded-full mb-3">
                        CITIZEN &amp; CLIENT PORTAL
                    </span>
                    <h2 class="text-3xl font-bold text-blue-900 tracking-tight">Sign In</h2>
                    <p class="text-gray-600 text-sm mt-2">Sign in with your MyMEEDO account to access services and track your transactions.</p>
                </div>

                <?php if (!empty($flash) && ($flash['type'] ?? '') === 'error'): ?>
                    <div class="mb-5 p-4 rounded-2xl text-sm font-medium border <?= $flash['type'] === 'error' ? 'bg-red-50 border-red-200 text-red-700' : 'bg-emerald-50 border-emerald-200 text-emerald-700' ?>">
                        <?= $e($flash['message']) ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                    <div class="mb-5 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-sm">
                        <ul class="list-disc pl-5 space-y-1">
                            <?php foreach ($errors as $err): ?>
                                <li><?= $e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/login" class="space-y-5" data-loading-form>
                    <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                    <input type="hidden" name="redirect" value="<?= $e($redirect) ?>">

                    <div>
                        <label for="email" class="block mb-2 text-sm font-semibold text-gray-800">Email Address</label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="<?= $e($old['email'] ?? '') ?>"
                               required
                               autocomplete="email"
                               placeholder="you@example.com"
                               class="bg-white border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block w-full p-3.5 transition-all">
                    </div>

                    <div>
                        <label for="password" class="block mb-2 text-sm font-semibold text-gray-800">Password</label>
                        <input type="password"
                               id="password"
                               name="password"
                               required
                               autocomplete="current-password"
                               placeholder="Enter your password"
                               class="bg-white border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block w-full p-3.5 transition-all">
                    </div>

                    <button type="submit"
                            class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-4 rounded-2xl text-base btn-interactive cursor-pointer">
                        Sign In to MyMEEDO
                    </button>
                </form>

                <div class="mt-8 pt-6 border-t border-gray-100 text-center text-sm text-gray-600">
                    Don't have an account yet?
                    <a href="/register" class="text-blue-700 font-semibold hover:underline ml-1">Create an Account</a>
                </div>
            </div>
        </section>
    </main>

    <script src="/assets/js/app.js"></script>
</body>
</html>
