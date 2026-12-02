<?php

declare(strict_types=1);

use MyMEEDO\Support\Response;

$e = static fn (?string $val): string => Response::e($val);
$extraHeadStyles = "
    .hero-bg {
        background-image: url('/images2/482214523_617103607966645_6339878086381669614_n.webp');
        background-size: cover;
        background-position: center 25%;
        filter: brightness(1.15) contrast(1.1) saturate(1.05);
    }
";
$bodyClass = 'bg-gray-50 font-sans';
$today = date('Y-m-d');
require dirname(__DIR__) . '/layouts/header.php';
?>

    <section class="hero-bg min-h-screen flex items-center relative pt-24 pb-16">
        <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-black/50 to-black/70"></div>
        <div class="relative max-w-screen-2xl mx-auto px-6 text-center text-white z-10 animate-fade-in-up">
            <div class="max-w-3xl mx-auto">
                <div class="text-7xl sm:text-8xl mb-6">🎉</div>
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-bold tracking-tighter">Atrium Hall Rental</h1>
                <p class="text-lg sm:text-xl text-sky-200 mt-4">Spacious multi-purpose hall for large events and community programs</p>
            </div>
        </div>
    </section>

    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="bg-white border border-gray-100 rounded-3xl shadow-sm p-6 sm:p-8 md:p-12">
                <p class="text-gray-600 text-base sm:text-lg mb-10 text-center max-w-2xl mx-auto">
                    Ideal for weddings, graduations, trade fairs, concerts, and major gatherings.
                </p>

                <div class="grid lg:grid-cols-12 gap-10 lg:gap-12">
                    <div class="lg:col-span-5">
                        <div class="mb-8">
                            <h3 class="text-xl font-semibold text-blue-900 mb-4">Venue Features</h3>
                            <ul class="space-y-3 text-gray-600">
                                <li class="flex items-start gap-3"><span class="text-emerald-500 text-lg">✔</span> Elevated stage with backdrop</li>
                                <li class="flex items-start gap-3"><span class="text-emerald-500 text-lg">✔</span> Professional sound system</li>
                                <li class="flex items-start gap-3"><span class="text-emerald-500 text-lg">✔</span> Event lighting</li>
                                <li class="flex items-start gap-3"><span class="text-emerald-500 text-lg">✔</span> Generator backup power</li>
                            </ul>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-blue-900 mb-4">Reservation Notes</h3>
                            <ul class="space-y-3 text-gray-600 text-sm">
                                <li class="flex items-start gap-3"><span class="text-blue-600">ℹ️</span> Complete all event details below — <strong>no PDF or file uploads required</strong>.</li>
                                <li class="flex items-start gap-3"><span class="text-blue-600">ℹ️</span> Reserve at least 2 weeks prior to your event date when possible.</li>
                                <li class="flex items-start gap-3"><span class="text-blue-600">ℹ️</span> A copy of your reservation details will be emailed to your account.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="lg:col-span-7 bg-gray-50 rounded-2xl p-6 sm:p-8 border border-gray-100">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-6">
                            <h3 class="text-2xl font-semibold text-blue-900">Atrium Reservation Form</h3>
                            <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full">No File Upload Needed</span>
                        </div>

                        <div class="p-3.5 bg-blue-50/70 border border-blue-100 rounded-xl mb-6 text-xs text-blue-900">
                            <strong>Submitting as:</strong> <?= $e((string) $user['full_name']) ?> (<?= $e((string) $user['email']) ?>)
                        </div>

                        <form action="/api/transactions/atrium_hall_reservation" method="POST" data-transaction-form class="space-y-5" novalidate>
                            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                            <div data-form-error-summary class="hidden p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm"></div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="applicant_name" class="block mb-2 text-sm font-medium text-gray-900">Authorized Representative <span class="text-red-500">*</span></label>
                                    <input type="text" id="applicant_name" name="applicant_name" required value="<?= $e((string) $user['full_name']) ?>"
                                           class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                    <p data-field-error="applicant_name" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                                <div>
                                    <label for="applicant_contact" class="block mb-2 text-sm font-medium text-gray-900">Contact Number <span class="text-red-500">*</span></label>
                                    <input type="tel" id="applicant_contact" name="applicant_contact" required value="<?= $e((string) ($user['contact_number'] ?? '')) ?>"
                                           class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="09xxxxxxxxx">
                                    <p data-field-error="applicant_contact" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="organizer_name" class="block mb-2 text-sm font-medium text-gray-900">Organizer / Host Name <span class="text-red-500">*</span></label>
                                    <input type="text" id="organizer_name" name="organizer_name" required value="<?= $e((string) $user['full_name']) ?>"
                                           class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="Host / Organization Name">
                                    <p data-field-error="organizer_name" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                                <div>
                                    <label for="event_name" class="block mb-2 text-sm font-medium text-gray-900">Event Name <span class="text-red-500">*</span></label>
                                    <input type="text" id="event_name" name="event_name" required
                                           class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="e.g. Municipal Livelihood Summit">
                                    <p data-field-error="event_name" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="event_type" class="block mb-2 text-sm font-medium text-gray-900">Event Type <span class="text-red-500">*</span></label>
                                    <select id="event_type" name="event_type" required class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                        <option value="" disabled selected>Select event type</option>
                                        <option value="Wedding / Reception">Wedding / Reception</option>
                                        <option value="Graduation / Recognition">Graduation / Recognition</option>
                                        <option value="Seminar / Convention">Seminar / Convention</option>
                                        <option value="Trade Fair / Exhibit">Trade Fair / Exhibit</option>
                                        <option value="Community / LGU Program">Community / LGU Program</option>
                                        <option value="Concert / Cultural Show">Concert / Cultural Show</option>
                                        <option value="Other Celebration">Other Celebration</option>
                                    </select>
                                    <p data-field-error="event_type" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                                <div>
                                    <label for="requested_hall" class="block mb-2 text-sm font-medium text-gray-900">Requested Hall <span class="text-red-500">*</span></label>
                                    <select id="requested_hall" name="requested_hall" required class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                        <option value="" disabled selected>Select function hall</option>
                                        <option value="Main Atrium Hall (Up to 500 pax)">Main Atrium Hall (Up to 500 pax)</option>
                                        <option value="Atrium Grand Pavilion (Up to 1,000 pax)">Atrium Grand Pavilion (Up to 1,000 pax)</option>
                                        <option value="Atrium Mezzanine Function Area (Up to 200 pax)">Atrium Mezzanine Function Area (Up to 200 pax)</option>
                                    </select>
                                    <p data-field-error="requested_hall" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label for="event_date" class="block mb-2 text-sm font-medium text-gray-900">Event Date <span class="text-red-500">*</span></label>
                                    <input type="date" id="event_date" name="event_date" min="<?= $today ?>" required
                                           class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                    <p data-field-error="event_date" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                                <div>
                                    <label for="start_time" class="block mb-2 text-sm font-medium text-gray-900">Start Time <span class="text-red-500">*</span></label>
                                    <input type="time" id="start_time" name="start_time" value="08:00" required
                                           class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                    <p data-field-error="start_time" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                                <div>
                                    <label for="end_time" class="block mb-2 text-sm font-medium text-gray-900">End Time <span class="text-red-500">*</span></label>
                                    <input type="time" id="end_time" name="end_time" value="17:00" required
                                           class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                    <p data-field-error="end_time" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                            </div>

                            <div>
                                <label for="expected_guests" class="block mb-2 text-sm font-medium text-gray-900">Expected Number of Guests <span class="text-red-500">*</span></label>
                                <input type="number" id="expected_guests" name="expected_guests" min="1" max="2000" required
                                       class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="e.g. 250">
                                <p data-field-error="expected_guests" class="hidden text-xs text-red-600 mt-1"></p>
                            </div>

                            <div>
                                <span class="block mb-2 text-sm font-medium text-gray-900">Equipment / Facility Add-ons</span>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-sm text-gray-700 bg-white p-3.5 rounded-lg border border-gray-200">
                                    <?php foreach (['Elevated Stage & Backdrop', 'Professional Sound System', 'Event Lighting Package', 'Generator Backup Power', 'Banquet Chairs & Tables'] as $addon): ?>
                                        <label class="inline-flex items-center gap-2 cursor-pointer">
                                            <input type="checkbox" name="equipment_addons[]" value="<?= $e($addon) ?>" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                            <span><?= $e($addon) ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div>
                                <label for="event_description" class="block mb-2 text-sm font-medium text-gray-900">Event Description <span class="text-red-500">*</span></label>
                                <textarea id="event_description" name="event_description" rows="3" required minlength="10" maxlength="800"
                                          class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                          placeholder="Describe the program flow, setup requirements, or event objectives..."></textarea>
                                <p data-field-error="event_description" class="hidden text-xs text-red-600 mt-1"></p>
                            </div>

                            <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3.5 rounded-xl text-lg btn-interactive cursor-pointer mt-2">
                                Reserve the Hall
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
