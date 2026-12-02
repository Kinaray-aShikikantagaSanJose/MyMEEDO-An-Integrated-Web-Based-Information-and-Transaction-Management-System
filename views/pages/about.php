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

    <section class="hero-bg min-h-screen flex items-center relative pt-24 pb-16">
        <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-black/60 to-black/70"></div>
        <div class="relative max-w-screen-2xl mx-auto px-6 text-center text-white z-10 animate-fade-in-up">
            <div class="max-w-4xl mx-auto">
                <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold tracking-tighter leading-none mb-6">
                    About MEEDO San Jose
                </h1>
                <p class="text-xl sm:text-2xl text-sky-200 font-light">
                    Municipal Economic Enterprise Development Office
                </p>
            </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-white to-transparent"></div>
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
                            <div class="w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center text-white text-3xl flex-shrink-0">📍</div>
                            <div>
                                <h4 class="font-semibold text-blue-900">Location</h4>
                                <p class="text-gray-600 mt-1">Tradetown Dalipe, Funda Dalipe<br>San Jose de Buenavista, Antique 5700</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-sky-50 border border-sky-100 rounded-3xl p-8">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-sky-500 rounded-2xl flex items-center justify-center text-white text-3xl flex-shrink-0">🏛️</div>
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

    <section class="py-20 bg-gray-50">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center mb-16 reveal-on-scroll">
                <span class="inline-block px-4 py-2 bg-blue-100 text-blue-700 text-sm font-semibold rounded-3xl mb-4">OUR GUIDING PRINCIPLES</span>
                <h2 class="text-3xl sm:text-4xl font-semibold text-gray-900">Empowering Antiqueño Businesses</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto reveal-on-scroll">
                <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-md transition-all duration-300 text-center group">
                    <div class="text-5xl mb-6 text-emerald-500 group-hover:scale-110 transition">🌱</div>
                    <h3 class="text-2xl font-semibold text-blue-900 mb-3">Empowering Local MSMEs</h3>
                    <p class="text-gray-600 leading-relaxed">Actively supporting local micro, small, and medium enterprises by promoting homegrown products and providing trading opportunities.</p>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-md transition-all duration-300 text-center group">
                    <div class="text-5xl mb-6 text-amber-500 group-hover:scale-110 transition">🤝</div>
                    <h3 class="text-2xl font-semibold text-blue-900 mb-3">Inclusive Growth</h3>
                    <p class="text-gray-600 leading-relaxed">Fostering sustainable local development that brings together various sectors for the benefit of all Antiqueños.</p>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-md transition-all duration-300 text-center group">
                    <div class="text-5xl mb-6 text-blue-500 group-hover:scale-110 transition">🏛️</div>
                    <h3 class="text-2xl font-semibold text-blue-900 mb-3">Service-Oriented Management</h3>
                    <p class="text-gray-600 leading-relaxed">Enhancing the economic and social well-being of the people by managing functional, high-quality public enterprises, including the San Jose Business Park and Tradetown.</p>
                </div>

                <div class="md:col-start-1 md:col-span-3 grid grid-cols-1 md:grid-cols-2 gap-8 max-w-2xl mx-auto mt-2">
                    <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-md transition-all duration-300 text-center group">
                        <div class="text-5xl mb-6 text-purple-500 group-hover:scale-110 transition">🪡</div>
                        <h3 class="text-2xl font-semibold text-blue-900 mb-3">Innovation and Tradition</h3>
                        <p class="text-gray-600 leading-relaxed">Uplifting local artisans while showcasing the best of Antiqueño craftsmanship and innovation.</p>
                    </div>

                    <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-md transition-all duration-300 text-center group">
                        <div class="text-5xl mb-6 text-rose-500 group-hover:scale-110 transition">📈</div>
                        <h3 class="text-2xl font-semibold text-blue-900 mb-3">Commitment to Progress</h3>
                        <p class="text-gray-600 leading-relaxed">Continuously striving for excellence in public service delivery and economic development initiatives for a prosperous San Jose.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
