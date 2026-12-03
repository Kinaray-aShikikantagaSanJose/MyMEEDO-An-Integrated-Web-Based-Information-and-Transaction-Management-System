<?php

declare(strict_types=1);

$extraHeadStyles = "
    .hero-bg {
        background-image: url('/images/image_2026-04-21_061608756.webp');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }
";
$bodyClass = 'bg-white font-sans';
require dirname(__DIR__) . '/layouts/header.php';
?>

    <section class="hero-bg page-hero relative flex items-center">
        <div class="hero-overlay absolute inset-0"></div>
        <div class="relative z-10 w-full max-w-screen-2xl mx-auto px-6">
            <div class="page-hero-layout">
                <div><p class="eyebrow mb-4">San Jose de Buenavista, Antique</p><h1 class="page-title text-white">About the Municipal Economic Enterprise Development Office</h1></div>
                <p class="page-hero-summary">MEEDO oversees municipal economic facilities and services, including Tradetown Dalipe Market, and provides support for local business activity.</p>
            </div>
        </div>
    </section>

    <section class="py-20 bg-white">
        <div class="max-w-screen-2xl mx-auto px-6">
            <div class="grid lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                <div class="lg:col-span-7 space-y-8 reveal-on-scroll">
                    <div class="text-gray-700 space-y-5">
                        <p class="text-lg sm:text-xl leading-relaxed">
                            The Municipal Economic Enterprise Development Office (MEEDO) of San Jose de Buenavista, Antique
                            is committed to fostering local economic growth through efficient management of public facilities
                            and support for businesses and entrepreneurs.
                        </p>
                        <p class="leading-relaxed">
                            Established to enhance public service delivery, MEEDO oversees the operation and maintenance of
                            key facilities including the Municipal Office Building, Conference Rooms, Atrium Hall, and the
                            Tradetown Dalipe Market. Through <strong>MyMEEDO</strong>, citizens and business owners can submit
                            service transactions online and review their email confirmation status.
                        </p>
                    </div>

                    <div class="pt-6 border-t border-gray-200">
                        <h3 class="text-2xl font-semibold text-blue-900 mb-4">Our Mission</h3>
                        <p class="text-gray-600 text-lg leading-relaxed">
                            To strengthen the delivery of economic enterprise services in the municipality through efficient management systems, sustainable operations, and strategic learning exchanges to improve market operations.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-2xl font-semibold text-blue-900 mb-4">Our Vision</h3>
                        <p class="text-gray-600 text-lg leading-relaxed">
                            To establish the Municipality of San Jose de Buenavista as a thriving center for economic activity in the province of Antique through professionally managed, viable, and modern public enterprises that serve the constituency.
                        </p>
                    </div>
                </div>

                <div class="lg:col-span-5 space-y-6 reveal-on-scroll">
                    <div class="bg-blue-50 border border-blue-100 rounded-3xl p-8">
                        <div class="flex items-center gap-4">
                            <span class="about-symbol"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
                            <div>
                                <h4 class="font-semibold text-blue-900">Location</h4>
                                <p class="text-gray-600 mt-1">Tradetown Dalipe, Funda Dalipe<br>San Jose de Buenavista, Antique 5700</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-sky-50 border border-sky-100 rounded-3xl p-8">
                        <div class="flex items-start gap-4">
                            <span class="about-symbol"><i class="fa-solid fa-building-columns" aria-hidden="true"></i></span>
                            <div>
                                <h4 class="font-semibold text-blue-900">Key Facilities</h4>
                                <ul class="text-gray-600 space-y-2 mt-3">
                                    <li>• Municipal Office Spaces</li>
                                    <li>• Conference and Meeting Rooms</li>
                                    <li>• Atrium Hall</li>
                                    <li>• Tradetown Dalipe Market</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 rounded-3xl p-8 shadow-sm">
                        <h4 class="font-semibold text-blue-900 mb-2">Online Service Access</h4>
                        <p class="text-gray-600 leading-relaxed">Use MyMEEDO to submit service requests, receive a reference number, and review your transaction history.</p>
                        <a href="/services" class="inline-flex items-center gap-2 mt-4 text-sm font-semibold text-blue-700 hover:text-blue-900">Explore services <span aria-hidden="true">→</span></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 sm:py-20 bg-gray-50">
        <div class="max-w-screen-2xl mx-auto px-6">
            <div class="about-principles-layout">
                <div><p class="eyebrow mb-4">How the office serves</p><h2 class="section-title mb-5">Public facilities and local enterprise</h2>
                    <p class="section-copy">MEEDO's work connects public facilities, market activity, and enterprise support. These responsibilities shape the services presented through MyMEEDO.</p>
                </div>
                <div class="principle-list">
                    <article class="principle-row"><h3>Support for local MSMEs</h3><p>Support local micro, small, and medium enterprises by providing trading opportunities and promoting products made in the province.</p></article>
                    <article class="principle-row"><h3>Inclusive local development</h3><p>Bring together businesses, vendors, organizations, and community sectors through municipal economic programs and activities.</p></article>
                    <article class="principle-row"><h3>Management of public facilities</h3><p>Oversee municipal facilities and services such as office spaces, conference rooms, Atrium Hall, and Tradetown Dalipe Market.</p></article>
                    <article class="principle-row"><h3>Local products and craftsmanship</h3><p>Provide opportunities to showcase Antiqueño products, local artisans, and the work of community entrepreneurs.</p></article>
                </div>
            </div>
        </div>
    </section>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
