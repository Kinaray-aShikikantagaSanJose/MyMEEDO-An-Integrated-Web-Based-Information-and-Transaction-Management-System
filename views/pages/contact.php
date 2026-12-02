<?php

declare(strict_types=1);

use MyMEEDO\Support\Response;

$e = static fn (?string $val): string => Response::e($val);
$bodyClass = 'bg-gray-50 font-sans';
require dirname(__DIR__) . '/layouts/header.php';
?>

    <section class="pt-32 sm:pt-36 pb-16 bg-white">
        <div class="max-w-screen-2xl mx-auto px-6">
            <div class="text-center mb-12 animate-fade-in-up">
                <h1 class="text-4xl sm:text-5xl font-bold text-blue-900 mb-3">Get In Touch</h1>
                <p class="text-lg sm:text-xl text-gray-600 max-w-lg mx-auto">
                    Have questions about our facilities or services? We'd love to hear from you.
                </p>
            </div>

            <div class="grid lg:grid-cols-12 gap-10 max-w-7xl mx-auto">
                <div class="lg:col-span-5 reveal-on-scroll">
                    <div class="bg-white rounded-3xl p-8 sm:p-10 contact-card border border-gray-100 h-full">
                        <h2 class="text-2xl font-semibold text-blue-900 mb-8">Contact Information</h2>
                        <div class="space-y-8">
                            <div class="flex gap-5">
                                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center text-3xl flex-shrink-0">📍</div>
                                <div>
                                    <h4 class="font-semibold text-blue-900 text-lg">Our Location</h4>
                                    <p class="text-gray-600 mt-1 leading-relaxed">
                                        Tradetown Dalipe, Funda Dalipe<br>
                                        San Jose de Buenavista, Antique 5700<br>
                                        Philippines
                                    </p>
                                </div>
                            </div>
                            <div class="flex gap-5">
                                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center text-3xl flex-shrink-0">📞</div>
                                <div>
                                    <h4 class="font-semibold text-blue-900 text-lg">Phone</h4>
                                    <p class="text-gray-600 mt-1">(036) 123-4567<br>+63 917 123 4567</p>
                                </div>
                            </div>
                            <div class="flex gap-5">
                                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center text-3xl flex-shrink-0">✉️</div>
                                <div>
                                    <h4 class="font-semibold text-blue-900 text-lg">Email</h4>
                                    <p class="text-gray-600 mt-1 break-all">meedo@sanjosedebuenavista.gov.ph</p>
                                </div>
                            </div>
                            <div class="flex gap-5">
                                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center text-3xl flex-shrink-0">🕒</div>
                                <div>
                                    <h4 class="font-semibold text-blue-900 text-lg">Office Hours</h4>
                                    <p class="text-gray-600 mt-1">Monday - Friday<br>8:00 AM - 5:00 PM</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-12 pt-8 border-t border-gray-100">
                            <h4 class="font-semibold text-blue-900 text-lg mb-4">Follow Us</h4>
                            <a href="https://www.facebook.com/MEEDOsanjoseantique/" target="_blank" rel="noopener noreferrer"
                               class="w-12 h-12 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl flex items-center justify-center text-2xl transition-all inline-flex">
                                <i class="fa-brands fa-facebook-f"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7 reveal-on-scroll">
                    <div class="bg-white rounded-3xl p-8 sm:p-10 contact-card border border-gray-100">
                        <h3 class="text-2xl sm:text-3xl font-semibold text-blue-900 mb-6">Send us a Message</h3>
                        <form id="contact-form" class="space-y-6" novalidate>
                            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                            <div data-form-error-summary class="hidden p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-sm"></div>

                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">Full Name <span class="text-red-500">*</span></label>
                                    <input type="text" id="full_name" name="full_name" required
                                           value="<?= $e((string) ($user['full_name'] ?? '')) ?>"
                                           class="w-full px-5 py-3.5 border border-gray-300 rounded-2xl focus:outline-none focus:border-blue-600 transition-all"
                                           placeholder="Juan Dela Cruz">
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address <span class="text-red-500">*</span></label>
                                    <input type="email" id="email" name="email" required
                                           value="<?= $e((string) ($user['email'] ?? '')) ?>"
                                           class="w-full px-5 py-3.5 border border-gray-300 rounded-2xl focus:outline-none focus:border-blue-600 transition-all"
                                           placeholder="your@email.com">
                                </div>
                            </div>
                            <div>
                                <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Subject <span class="text-red-500">*</span></label>
                                <input type="text" id="subject" name="subject" required
                                       class="w-full px-5 py-3.5 border border-gray-300 rounded-2xl focus:outline-none focus:border-blue-600 transition-all"
                                       placeholder="Inquiry about facility rental">
                            </div>
                            <div>
                                <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message <span class="text-red-500">*</span></label>
                                <textarea id="message" name="message" rows="6" required
                                          class="w-full px-5 py-3.5 border border-gray-300 rounded-3xl focus:outline-none focus:border-blue-600 transition-all resize-y"
                                          placeholder="Write your message here..."></textarea>
                            </div>
                            <button type="submit"
                                    class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-4 rounded-2xl transition-all text-lg btn-interactive cursor-pointer">
                                Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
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
