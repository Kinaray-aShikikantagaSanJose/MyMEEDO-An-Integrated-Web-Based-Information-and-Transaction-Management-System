<?php

declare(strict_types=1);

use MyMEEDO\Support\Response;

$e = static fn (?string $val): string => Response::e($val);
$serviceIcons = [
    'office_workspace_rental' => 'fa-building',
    'conference_room_booking' => 'fa-people-group',
    'atrium_hall_reservation' => 'fa-landmark',
    'tradetown_market_stall' => 'fa-store',
    'business_permit_assistance' => 'fa-file-signature',
    'economic_program_registration' => 'fa-chalkboard-user',
];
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

    <section class="hero-bg page-hero relative flex items-center">
        <div class="hero-overlay absolute inset-0"></div>
        <div class="relative z-10 w-full max-w-screen-2xl mx-auto px-6">
            <div class="page-hero-layout">
                <div><p class="eyebrow mb-4">MyMEEDO service directory</p><h1 class="page-title text-white">Choose a service to start a request</h1></div>
                <p class="page-hero-summary">Select the request that matches your need. Each service has its own form and required details before submission.</p>
            </div>
        </div>
    </section>
    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-screen-2xl mx-auto px-6">
            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-5 mb-8">
                <div><p class="eyebrow mb-3">Six request types</p><h2 class="section-title">Available MEEDO services</h2></div>
                <p class="section-copy lg:max-w-xl">Open a service to review its form. You can return to My Transactions to follow a submitted request.</p>
            </div>
            <div class="service-directory">
                <?php foreach ($catalog as $code => $svc): ?>
                    <article class="service-entry">
                        <span class="service-entry-symbol"><i class="fa-solid <?= $e($serviceIcons[$code] ?? 'fa-file-lines') ?>" aria-hidden="true"></i></span>
                        <div>
                            <h3><a href="/services/<?= $e($svc['slug']) ?>"><?= $e($svc['name']) ?></a></h3>
                            <p><?= $e($svc['description']) ?></p>
                            <a href="/services/<?= $e($svc['slug']) ?>" class="service-entry-action"><?= $e($svc['cta_label']) ?></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <section class="service-help-band py-12 sm:py-14">
        <div class="max-w-screen-2xl mx-auto px-6 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div><p class="eyebrow mb-3">Need guidance?</p><h2 class="section-title text-white">Ask before you submit</h2><p class="mt-2 max-w-2xl">Send a question about a facility, market request, or program through the contact page.</p></div>
            <a href="/contact" class="inline-flex min-h-12 items-center justify-center px-6 py-3 bg-white text-blue-900 font-bold rounded-lg hover:bg-blue-50 transition-colors">Contact MEEDO</a>
        </div>
    </section>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
