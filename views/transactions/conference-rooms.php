<?php

declare(strict_types=1);

use MyMEEDO\Support\Response;

$e = static fn (?string $val): string => Response::e($val);
$extraHeadStyles = "
    .hero-bg {
        background-image: url('/images2/c4658274-6d0b-4e12-ab4f-9445764aa0b1.webp');
        background-size: cover;
        background-position: center;
        filter: brightness(1.14) contrast(1.09) saturate(1.06);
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
                <div class="text-7xl sm:text-8xl mb-6">🏛️</div>
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-bold tracking-tighter">Conference &amp; Meeting Rooms</h1>
                <p class="text-lg sm:text-xl text-sky-200 mt-4">Fully equipped venues for seminars, trainings, and official gatherings</p>
            </div>
        </div>
    </section>

    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="bg-white border border-gray-100 rounded-3xl shadow-sm p-6 sm:p-8 md:p-12">
                <p class="text-gray-600 text-base sm:text-lg mb-10 text-center max-w-2xl mx-auto">Ideal for meetings, seminars, workshops, and government functions.</p>

                <div class="grid lg:grid-cols-12 gap-10 lg:gap-12">
                    <div class="lg:col-span-5">
                        <div class="mb-8">
                            <h3 class="text-xl font-semibold text-blue-900 mb-4">Room Features</h3>
                            <ul class="space-y-3 text-gray-600">
                                <li class="flex items-start gap-3"><span class="text-emerald-500 text-lg">✔</span> LCD Projector &amp; Screen</li>
                                <li class="flex items-start gap-3"><span class="text-emerald-500 text-lg">✔</span> PA System &amp; Microphone</li>
                                <li class="flex items-start gap-3"><span class="text-emerald-500 text-lg">✔</span> Whiteboard &amp; Markers</li>
                                <li class="flex items-start gap-3"><span class="text-emerald-500 text-lg">✔</span> Air-conditioning &amp; Wi-Fi</li>
                            </ul>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-blue-900 mb-4">Booking Guidelines</h3>
                            <ul class="space-y-3 text-gray-600 text-sm">
                                <li class="flex items-start gap-3"><span class="text-blue-600">ℹ️</span> Submit your booking online using the form — <strong>no PDF upload needed</strong>.</li>
                                <li class="flex items-start gap-3"><span class="text-blue-600">ℹ️</span> Book at least 3–5 days in advance for preferred schedules.</li>
                                <li class="flex items-start gap-3"><span class="text-blue-600">ℹ️</span> An email confirmation with your booking details will be sent immediately.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="lg:col-span-7 bg-gray-50 rounded-2xl p-6 sm:p-8 border border-gray-100">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-6">
                            <h3 class="text-2xl font-semibold text-blue-900">Room Booking Request</h3>
                            <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full">No File Upload Needed</span>
                        </div>

                        <div class="p-3.5 bg-blue-50/70 border border-blue-100 rounded-xl mb-6 text-xs text-blue-900">
                            <strong>Submitting as:</strong> <?= $e((string) $user['full_name']) ?> (<?= $e((string) $user['email']) ?>)
                        </div>

                        <form action="/api/transactions/conference_room_booking" method="POST" data-transaction-form class="space-y-5" novalidate>
                            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                            <div data-form-error-summary class="hidden p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm"></div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="applicant_name" class="block mb-2 text-sm font-medium text-gray-900">Requesting Representative <span class="text-red-500">*</span></label>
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
                                    <label for="organization_name" class="block mb-2 text-sm font-medium text-gray-900">Requesting Party / Organization <span class="text-red-500">*</span></label>
                                    <input type="text" id="organization_name" name="organization_name" required
                                           class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="e.g. ABC Agency / Cooperative">
                                    <p data-field-error="organization_name" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                                <div>
                                    <label for="room_preference" class="block mb-2 text-sm font-medium text-gray-900">Preferred Room <span class="text-red-500">*</span></label>
                                    <select id="room_preference" name="room_preference" required class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                        <option value="" disabled selected>Select room...</option>
                                        <option value="Executive Boardroom (Up to 20 pax)">Executive Boardroom (Up to 20 pax)</option>
                                        <option value="Main Conference Room (Up to 60 pax)">Main Conference Room (Up to 60 pax)</option>
                                        <option value="Training & Seminar Room (Up to 120 pax)">Training &amp; Seminar Room (Up to 120 pax)</option>
                                    </select>
                                    <p data-field-error="room_preference" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                            </div>

                            <div>
                                <label for="meeting_purpose" class="block mb-2 text-sm font-medium text-gray-900">Purpose of Meeting <span class="text-red-500">*</span></label>
                                <input type="text" id="meeting_purpose" name="meeting_purpose" required
                                       class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="e.g. Monthly Seminar, LGU Coordination Meeting">
                                <p data-field-error="meeting_purpose" class="hidden text-xs text-red-600 mt-1"></p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label for="booking_date" class="block mb-2 text-sm font-medium text-gray-900">Preferred Date <span class="text-red-500">*</span></label>
                                    <input type="date" id="booking_date" name="booking_date" min="<?= $today ?>" required
                                           class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                    <p data-field-error="booking_date" class="hidden text-xs text-red-600 mt-1"></p>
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
                                <label for="number_of_attendees" class="block mb-2 text-sm font-medium text-gray-900">Number of Attendees <span class="text-red-500">*</span></label>
                                <input type="number" id="number_of_attendees" name="number_of_attendees" min="1" max="300" required
                                       class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="e.g. 25">
                                <p data-field-error="number_of_attendees" class="hidden text-xs text-red-600 mt-1"></p>
                            </div>

                            <div>
                                <span class="block mb-2 text-sm font-medium text-gray-900">Equipment Needed</span>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-sm text-gray-700 bg-white p-3.5 rounded-lg border border-gray-200">
                                    <?php foreach (['LCD Projector & Screen', 'PA System & Microphones', 'Whiteboard & Markers', 'High-Speed Wi-Fi Access'] as $eq): ?>
                                        <label class="inline-flex items-center gap-2 cursor-pointer">
                                            <input type="checkbox" name="equipment_needed[]" value="<?= $e($eq) ?>" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                            <span><?= $e($eq) ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div>
                                <label for="additional_notes" class="block mb-2 text-sm font-medium text-gray-900">Additional Notes</label>
                                <textarea id="additional_notes" name="additional_notes" rows="2" maxlength="800"
                                          class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                          placeholder="Optional seating layout or setup instructions"></textarea>
                            </div>

                            <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3.5 rounded-xl text-lg btn-interactive cursor-pointer mt-2">
                                Book a Room
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
