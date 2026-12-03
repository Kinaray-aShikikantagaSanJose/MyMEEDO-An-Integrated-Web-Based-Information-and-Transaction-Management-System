<?php

declare(strict_types=1);

use MyMEEDO\Support\Response;

$e = static fn (?string $val): string => Response::e($val);
$bodyClass = 'bg-gray-50 font-sans';
require dirname(__DIR__) . '/layouts/header.php';
?>

    <section class="pt-32 sm:pt-36 pb-16 bg-white">
        <div class="max-w-screen-2xl mx-auto px-6">
            <div class="contact-page-heading animate-fade-in-up">
                <p class="eyebrow mb-3">Contact MyMEEDO</p>
                <h1 class="page-title page-title--dark">Ask about a service or facility</h1>
                <p class="section-copy mt-4">Use the message form to describe what you need. Include the service name so your inquiry is easier to route.</p>
            </div>

            <div class="contact-layout max-w-7xl mx-auto">
                <aside class="contact-intro">
                    <p class="eyebrow mb-3">Office information</p><h2 class="section-title mb-4">Connect with the office</h2>
                    <p class="section-copy mb-7">For questions about facility rentals, market requests, business permit assistance, or economic programs, send a message using the form.</p>
                    <div class="contact-detail">
                        <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                        <div><strong>Office location</strong><p>Tradetown Dalipe, Funda Dalipe<br>San Jose de Buenavista, Antique 5700<br>Philippines</p></div>
                    </div>
                    <div class="contact-detail">
                        <i class="fa-brands fa-facebook" aria-hidden="true"></i>
                        <div><strong>MEEDO on Facebook</strong><a href="https://www.facebook.com/MEEDOsanjoseantique/" target="_blank" rel="noopener noreferrer">Visit the MEEDO page</a></div>
                    </div>
                    <p class="mt-6 text-sm text-gray-500">For a faster response, include your name, the service you are asking about, and any relevant details.</p>
                </aside>
                <section class="contact-form-panel">
                    <h2 class="section-title mb-2">Send a message</h2><p class="text-sm text-gray-500 mb-6">Fields marked with an asterisk are required.</p>
                    <form id="contact-form" class="space-y-6" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                        <div data-form-error-summary class="hidden p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-sm" role="alert" aria-live="assertive"></div>
                        <div class="grid md:grid-cols-2 gap-6">
                            <div><label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">Full Name <span class="text-red-500">*</span></label><input type="text" id="full_name" name="full_name" required value="<?= $e((string) ($user['full_name'] ?? '')) ?>" class="w-full px-5 py-3.5 border border-gray-300 rounded-2xl" placeholder="Your full name"></div>
                            <div><label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address <span class="text-red-500">*</span></label><input type="email" id="email" name="email" required value="<?= $e((string) ($user['email'] ?? '')) ?>" class="w-full px-5 py-3.5 border border-gray-300 rounded-2xl" placeholder="you@example.com"></div>
                        </div>
                        <div><label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Subject <span class="text-red-500">*</span></label><input type="text" id="subject" name="subject" required class="w-full px-5 py-3.5 border border-gray-300 rounded-2xl" placeholder="Example: Atrium Hall reservation inquiry"></div>
                        <div><label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message <span class="text-red-500">*</span></label><textarea id="message" name="message" rows="6" required class="w-full px-5 py-3.5 border border-gray-300 rounded-2xl" placeholder="Describe your question or request..."></textarea></div>
                        <button type="submit" class="w-full min-h-12 bg-blue-700 hover:bg-blue-800 text-white font-semibold px-5 py-3 rounded-lg btn-interactive cursor-pointer">Send message</button>
                    </form>
                </section>
            </div>
        </div>
    </section>

    <section class="py-14 sm:py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-10 reveal-on-scroll">
                <h2 class="text-3xl sm:text-4xl font-semibold text-gray-900 mb-6">Our Location</h2>
                <div class="bg-white rounded-3xl overflow-hidden shadow-sm border border-gray-200">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1755.6217378195113!2d121.93630046121739!3d10.755287495162989!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33ae39d9dbf3f25b%3A0x14f8cb4b23acb69f!2sMunicipal%20Economic%20Enterprise%20Development%20Office!5e1!3m2!1sen!2sph!4v1776700043550!5m2!1sen!2sph"
                        width="100%"
                        height="460"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
