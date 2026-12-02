<?php

declare(strict_types=1);

use MyMEEDO\Support\Response;

$e = static fn (?string $val): string => Response::e($val);
$extraHeadStyles = "
    .hero-bg {
        background-image: url('/images/518357488_1084239693811032_5053833010897814394_n.webp');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }
";
$bodyClass = 'bg-white font-sans';
require dirname(__DIR__) . '/layouts/header.php';
?>

    <section class="hero-bg min-h-screen flex items-center relative pt-24 pb-20">
        <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-black/60 to-black/70"></div>
        <div class="relative max-w-screen-2xl mx-auto px-6 text-center text-white z-10 animate-fade-in-up">
            <div class="max-w-5xl mx-auto">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-sky-200 text-xs sm:text-sm font-semibold mb-6">
                    <span>Welcome, <?= $e((string) ($user['full_name'] ?? 'Guest')) ?></span>
                    <span class="opacity-60">•</span>
                    <span>MyMEEDO Online Portal</span>
                </div>
                <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold tracking-tighter leading-none mb-6">
                    Your Gateway to<br>
                    <span class="text-sky-300">Economic Growth</span> in San Jose
                </h1>
                <p class="text-lg sm:text-xl md:text-2xl text-white/90 mb-10 max-w-3xl mx-auto">
                    MyMEEDO: An Integrated Web-Based Information and Transaction Management System — Modern facilities • Prime market spaces • Community empowerment
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/services"
                       class="px-8 sm:px-10 py-4 sm:py-5 bg-blue-700 hover:bg-blue-800 text-white font-semibold text-base sm:text-lg rounded-2xl transition-all shadow-2xl shadow-blue-900/40 btn-interactive">
                        Explore Our Services
                    </a>
                    <a href="/my-transactions"
                       class="px-8 sm:px-10 py-4 sm:py-5 border-2 border-white/80 hover:bg-white hover:text-blue-900 text-white font-semibold text-base sm:text-lg rounded-2xl transition-all btn-interactive">
                        My Transactions (<?= (int) ($recentCount ?? 0) ?>)
                    </a>
                </div>
            </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-white to-transparent"></div>
    </section>

    <section class="py-10 bg-blue-50 border-b border-blue-100">
        <div class="max-w-screen-2xl mx-auto px-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center reveal-on-scroll">
                <div>
                    <p class="stat-number font-bold text-blue-700">2009</p>
                    <p class="text-sm text-gray-600 font-medium mt-1">Serving San Jose</p>
                </div>
                <div>
                    <p class="stat-number font-bold text-blue-700">500+</p>
                    <p class="text-sm text-gray-600 font-medium mt-1">Local Vendors</p>
                </div>
                <div>
                    <p class="stat-number font-bold text-blue-700">100+</p>
                    <p class="text-sm text-gray-600 font-medium mt-1">Events Hosted</p>
                </div>
                <div>
                    <p class="stat-number font-bold text-blue-700">Daily</p>
                    <p class="text-sm text-gray-600 font-medium mt-1">Market Access for All</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-white">
        <div class="max-w-screen-2xl mx-auto px-6">
            <div class="grid md:grid-cols-3 gap-10 text-center reveal-on-scroll">
                <div class="group p-6 rounded-3xl hover:bg-blue-50/50 transition-all">
                    <div class="text-6xl mb-6 text-blue-600 transition-transform duration-300 group-hover:scale-110">🏛️</div>
                    <h3 class="text-2xl font-semibold text-blue-900 mb-3">Office &amp; Conference Rooms</h3>
                    <p class="text-gray-600">Professional spaces for meetings, trainings, and government services.</p>
                </div>
                <div class="group p-6 rounded-3xl hover:bg-blue-50/50 transition-all">
                    <div class="text-6xl mb-6 text-sky-500 transition-transform duration-300 group-hover:scale-110">🛍️</div>
                    <h3 class="text-2xl font-semibold text-blue-900 mb-3">Tradetown Market</h3>
                    <p class="text-gray-600">Supporting local vendors and entrepreneurs with prime market spaces.</p>
                </div>
                <div class="group p-6 rounded-3xl hover:bg-blue-50/50 transition-all">
                    <div class="text-6xl mb-6 text-blue-600 transition-transform duration-300 group-hover:scale-110">🎉</div>
                    <h3 class="text-2xl font-semibold text-blue-900 mb-3">Atrium Hall</h3>
                    <p class="text-gray-600">Spacious venue for weddings, graduations, and community events.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Integrated 6 Services Quick Access -->
    <section class="py-20 bg-gray-50 border-t border-gray-100">
        <div class="max-w-screen-2xl mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto mb-14 reveal-on-scroll">
                <span class="inline-block px-4 py-1.5 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full uppercase tracking-wider mb-3">
                    Available Online Transactions
                </span>
                <h2 class="text-3xl sm:text-4xl font-bold text-blue-900 mb-4">Submit Your MEEDO Transactions Online</h2>
                <p class="text-gray-600 text-base sm:text-lg">
                    Complete any of our six core services directly online without uploading PDF files. Receive an instant reference number and an email confirmation copy.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 reveal-on-scroll">
                <?php foreach ($catalog as $svc): ?>
                    <div class="service-card bg-white border border-gray-100 rounded-3xl overflow-hidden shadow-sm flex flex-col h-full">
                        <div class="h-44 <?= $e($svc['accent_bg']) ?> flex items-center justify-center text-7xl icon-wrapper">
                            <?= $svc['icon'] ?>
                        </div>
                        <div class="p-7 flex-1 flex flex-col">
                            <h3 class="text-xl font-semibold text-blue-900 mb-3"><?= $e($svc['name']) ?></h3>
                            <p class="text-gray-600 text-sm mb-6"><?= $e($svc['description']) ?></p>
                            <div class="mt-auto">
                                <a href="/services/<?= $e($svc['slug']) ?>" class="inline-flex items-center gap-2 text-blue-600 font-semibold hover:text-blue-800 transition-colors">
                                    <?= $e($svc['cta_label']) ?> <span>→</span>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
