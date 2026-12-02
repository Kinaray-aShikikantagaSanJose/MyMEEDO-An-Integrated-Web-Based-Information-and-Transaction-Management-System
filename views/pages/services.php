<?php

declare(strict_types=1);

use MyMEEDO\Support\Response;

$e = static fn (?string $val): string => Response::e($val);
$extraHeadStyles = "
    .hero-bg {
        background-image: url('/images2/12f15c7d-bdc6-479f-b170-66e6dbc8bbed.webp');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }
";
$bodyClass = 'bg-gray-50 font-sans';
require dirname(__DIR__) . '/layouts/header.php';
?>

    <section class="hero-bg min-h-screen flex items-center relative pt-24 pb-16">
        <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-black/60 to-black/70"></div>
        <div class="relative max-w-screen-2xl mx-auto px-6 text-center text-white z-10 animate-fade-in-up">
            <div class="max-w-4xl mx-auto">
                <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold tracking-tighter leading-none mb-6">
                    Our Services
                </h1>
                <p class="text-lg sm:text-xl md:text-2xl text-sky-100 font-light max-w-2xl mx-auto">
                    Quality facilities and programs supporting local businesses and economic growth in San Jose
                </p>
            </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-gray-50 to-transparent"></div>
    </section>

    <section class="py-20 bg-gray-50">
        <div class="max-w-screen-2xl mx-auto px-6">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 reveal-on-scroll">
                <?php foreach ($catalog as $svc): ?>
                    <div class="service-card bg-white border border-gray-100 rounded-3xl overflow-hidden shadow-sm flex flex-col h-full">
                        <div class="h-64 <?= $e($svc['accent_bg']) ?> flex items-center justify-center text-8xl icon-wrapper">
                            <?= $svc['icon'] ?>
                        </div>
                        <div class="p-8 flex-1 flex flex-col">
                            <h3 class="text-2xl font-semibold text-blue-900 mb-4"><?= $e($svc['name']) ?></h3>
                            <p class="text-gray-600 mb-6"><?= $e($svc['description']) ?></p>
                            <div class="mt-auto flex items-center justify-between">
                                <a href="/services/<?= $e($svc['slug']) ?>" class="inline-flex items-center gap-2 text-blue-600 font-semibold hover:text-blue-700">
                                    <?= $e($svc['cta_label']) ?> <span class="transition">→</span>
                                </a>
                                <span class="text-xs font-medium text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full">Online Form</span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gradient-to-r from-blue-700 to-sky-600 text-white">
        <div class="max-w-screen-2xl mx-auto px-6 text-center reveal-on-scroll">
            <h2 class="text-3xl sm:text-4xl font-bold mb-4">Ready to partner with us?</h2>
            <p class="text-lg sm:text-xl text-blue-100 max-w-xl mx-auto mb-8">
                Contact us today for facility rentals, market stalls, or economic programs.
            </p>
            <a href="/contact"
               class="inline-block px-10 py-5 bg-white text-blue-700 font-semibold text-lg rounded-2xl hover:bg-blue-50 transition-all shadow-xl btn-interactive">
                Get In Touch
            </a>
        </div>
    </section>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
