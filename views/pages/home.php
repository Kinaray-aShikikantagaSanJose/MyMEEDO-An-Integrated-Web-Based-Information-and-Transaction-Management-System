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
        background-image: url('/images/518357488_1084239693811032_5053833010897814394_n.webp');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }
";
$bodyClass = 'bg-white font-sans';
require dirname(__DIR__) . '/layouts/header.php';
?>

    <section class="hero-bg home-hero relative">
        <div class="hero-overlay absolute inset-0"></div>
        <div class="relative z-10 w-full max-w-screen-2xl mx-auto px-6">
            <div class="home-hero-layout">
                <div class="home-hero-copy animate-fade-in-up">
                    <p class="eyebrow mb-5">Municipal Economic Enterprise Development Office</p>
                    <h1 class="home-hero-title">Request MEEDO services <span>online</span></h1>
                    <p class="home-hero-description">Submit facility and venue requests, apply for a Tradetown market stall, or ask for business permit and economic program assistance in San Jose de Buenavista.</p>
                    <div class="home-hero-actions"><a href="/services">Browse the six services</a><a href="/my-transactions">Track a request</a></div>
                </div>
                <aside class="home-quickstart" aria-label="How to use MyMEEDO">
                    <h2 class="home-quickstart-title">How a request works</h2>
                    <div class="home-quickstart-step"><i class="fa-solid fa-list-check" aria-hidden="true"></i><div><strong>Choose a service</strong><span>Open the service that matches the request you need to make.</span></div></div>
                    <div class="home-quickstart-step"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i><div><strong>Complete the online form</strong><span>Provide the details requested for that service.</span></div></div>
                    <div class="home-quickstart-step"><i class="fa-solid fa-clipboard-check" aria-hidden="true"></i><div><strong>Review your request</strong><span>Use My Transactions to check its status and email-delivery record.</span></div></div>
                </aside>
            </div>
        </div>
    </section>

    <section class="py-8 sm:py-9 bg-blue-50/80 border-y border-blue-100">
        <div class="max-w-screen-2xl mx-auto px-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 sm:gap-8 text-center">
                <div class="trust-strip-item">
                    <p class="trust-strip-title">6 online services</p>
                    <p class="trust-strip-copy">Submit MEEDO service requests from one portal</p>
                </div>
                <div class="trust-strip-item">
                    <p class="trust-strip-title">Email confirmation</p>
                    <p class="trust-strip-copy">Check the email delivery status with each saved transaction</p>
                </div>
                <div class="trust-strip-item">
                    <p class="trust-strip-title">Transaction tracking</p>
                    <p class="trust-strip-copy">Review your submitted requests in your account</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-screen-2xl mx-auto px-6">
            <div class="home-what-grid">
                <div class="home-what-intro">
                    <p class="eyebrow mb-4">MyMEEDO service directory</p>
                    <h2 class="section-title mb-5">Start with the service you need</h2>
                    <p class="section-copy mb-6">The portal brings six MEEDO request types into one place. Select a service to read its requirements and open the matching form.</p>
                    <a href="/services" class="editorial-link">View all services <span aria-hidden="true">→</span></a>
                </div>
                <div class="home-service-groups">
                    <?php
                    $serviceGroups = [
                        ['title' => 'Facilities and venue requests', 'description' => 'For workspace rentals, meetings, and events', 'services' => ['office_workspace_rental', 'conference_room_booking', 'atrium_hall_reservation']],
                        ['title' => 'Market and enterprise support', 'description' => 'For market stall requests, permit assistance, and local programs', 'services' => ['tradetown_market_stall', 'business_permit_assistance', 'economic_program_registration']],
                    ];
                    foreach ($serviceGroups as $group):
                    ?>
                        <div class="home-service-group"><h3><?= $e($group['title']) ?></h3><p><?= $e($group['description']) ?></p>
                            <?php foreach ($group['services'] as $serviceCode): ?>
                                <?php if (!isset($catalog[$serviceCode])) continue; ?>
                                <?php $svc = $catalog[$serviceCode]; ?>
                                <a href="/services/<?= $e($svc['slug']) ?>" class="home-service-link">
                                    <span class="home-service-symbol"><i class="fa-solid <?= $e($serviceIcons[$serviceCode] ?? 'fa-file-lines') ?>" aria-hidden="true"></i></span>
                                    <span><strong><?= $e($svc['name']) ?></strong><small><?= $e($svc['description']) ?></small></span>
                                    <span class="service-open-label"><?= $e($svc['cta_label']) ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
