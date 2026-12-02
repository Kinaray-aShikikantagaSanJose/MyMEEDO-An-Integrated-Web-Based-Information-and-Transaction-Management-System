<?php

declare(strict_types=1);

$extraHeadStyles = "
    .hero-bg {
        background-image: url('/images2/475748091_589033427440330_3343333556077110134_n.webp');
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
                    Our Gallery
                </h1>
                <p class="text-xl sm:text-2xl text-sky-200 font-light">
                    Showcasing our facilities and vibrant community activities
                </p>
            </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-white to-transparent"></div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-screen-2xl mx-auto px-6">
            <div class="text-center mb-12 reveal-on-scroll">
                <h2 class="text-3xl sm:text-4xl font-bold text-blue-900 mb-3">Featured Highlights</h2>
                <p class="text-gray-600 max-w-xl mx-auto">Explore the best views of MEEDO San Jose facilities and events</p>
            </div>

            <div id="default-carousel" class="relative w-full reveal-on-scroll" data-carousel="slide">
                <div class="relative h-[360px] sm:h-[480px] md:h-[600px] overflow-hidden rounded-3xl shadow-2xl">
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="/images2/image (4).webp" class="carousel-img" alt="Tradetown Fastfood Section">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
                        <div class="absolute bottom-8 left-6 sm:left-8 text-white">
                            <h3 class="text-2xl sm:text-3xl font-bold">Tradetown Fastfood Section</h3>
                            <p class="text-sky-200 mt-2">Daily eatery for our customers</p>
                        </div>
                    </div>

                    <div class="hidden duration-700 ease-in-out" data-carousel-item="active">
                        <img src="/images2/image (1).webp" class="carousel-img" alt="Vegetable Section">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
                        <div class="absolute bottom-8 left-6 sm:left-8 text-white">
                            <h3 class="text-2xl sm:text-3xl font-bold">Vegetable Section</h3>
                            <p class="text-sky-200 mt-2">Fresh produce and organic options</p>
                        </div>
                    </div>

                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="/images2/image (2).webp" class="carousel-img" alt="Market Stalls">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
                        <div class="absolute bottom-8 left-6 sm:left-8 text-white">
                            <h3 class="text-2xl sm:text-3xl font-bold">Market Stalls</h3>
                            <p class="text-sky-200 mt-2">Vibrant stalls for local vendors</p>
                        </div>
                    </div>

                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="/images2/ilo-dalipe-town-market.webp" class="carousel-img" alt="Fish Section">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
                        <div class="absolute bottom-8 left-6 sm:left-8 text-white">
                            <h3 class="text-2xl sm:text-3xl font-bold">Fish Section</h3>
                            <p class="text-sky-200 mt-2">Fresh seafood daily</p>
                        </div>
                    </div>

                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="/images2/ac15f751-702d-40f7-9f2f-96cf39cb57bc.webp" class="carousel-img" alt="Drop-off Area">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
                        <div class="absolute bottom-8 left-6 sm:left-8 text-white">
                            <h3 class="text-2xl sm:text-3xl font-bold">Produce Drop-off</h3>
                            <p class="text-sky-200 mt-2">Fresh fruits and vegetables</p>
                        </div>
                    </div>
                </div>

                <div class="absolute z-30 flex -translate-x-1/2 bottom-6 left-1/2 space-x-3">
                    <button type="button" class="w-3 h-3 rounded-full bg-white/70 hover:bg-white" data-carousel-slide-to="0"></button>
                    <button type="button" class="w-3 h-3 rounded-full bg-white/70 hover:bg-white" data-carousel-slide-to="1"></button>
                    <button type="button" class="w-3 h-3 rounded-full bg-white/70 hover:bg-white" data-carousel-slide-to="2"></button>
                    <button type="button" class="w-3 h-3 rounded-full bg-white/70 hover:bg-white" data-carousel-slide-to="3"></button>
                    <button type="button" class="w-3 h-3 rounded-full bg-white/70 hover:bg-white" data-carousel-slide-to="4"></button>
                </div>

                <button type="button" class="absolute top-1/2 -translate-y-1/2 left-4 z-40 flex items-center justify-center w-11 h-11 bg-white/30 hover:bg-white/70 rounded-full transition-all" data-carousel-prev>
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
                <button type="button" class="absolute top-1/2 -translate-y-1/2 right-4 z-40 flex items-center justify-center w-11 h-11 bg-white/30 hover:bg-white/70 rounded-full transition-all" data-carousel-next>
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>
        </div>
    </section>

    <section class="py-20 bg-white">
        <div class="max-w-screen-2xl mx-auto px-6">
            <div class="text-center mb-12 reveal-on-scroll">
                <h2 class="text-3xl sm:text-4xl font-bold text-blue-900">More Photos</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 reveal-on-scroll">
                <?php
                $photos = [
                    ['src' => '/images2/672669874_4425882254400121_6596484060803288271_n.webp', 'title' => 'Fruit Section', 'sub' => 'Fresh produce area'],
                    ['src' => '/images2/672672657_1362784662535352_4494947105273364063_n.webp', 'title' => 'Pasalubong Center', 'sub' => 'Local products and souvenirs'],
                    ['src' => '/images2/671731160_1395949469244394_231800237231365432_n.webp', 'title' => 'Fresh Local Produce', 'sub' => 'Support our local farmers'],
                    ['src' => '/images2/514725308_705413869135618_63355146314864332_n.webp', 'title' => 'Atrium Hall Events', 'sub' => 'Community gatherings and celebrations'],
                    ['src' => '/images2/2c4943eb-810c-4d11-b14e-29d7fb1a9d5c.webp', 'title' => 'Rice & Corn Section', 'sub' => 'Direct from local farmers'],
                    ['src' => '/images2/image (3).webp', 'title' => 'Daily Market Scene', 'sub' => 'Bustling with local vendors'],
                ];
                foreach ($photos as $photo):
                ?>
                    <div class="group overflow-hidden rounded-3xl shadow-sm border border-gray-100">
                        <div class="overflow-hidden">
                            <img src="<?= $photo['src'] ?>" alt="<?= $photo['title'] ?>" class="gallery-img w-full h-72 sm:h-80 object-cover" loading="lazy">
                        </div>
                        <div class="p-6 bg-white">
                            <h3 class="font-semibold text-blue-900 text-xl"><?= $photo['title'] ?></h3>
                            <p class="text-gray-500 text-sm mt-1"><?= $photo['sub'] ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
