<?php

declare(strict_types=1);

use MyMEEDO\Support\Response;

$e = static fn (?string $val): string => Response::e($val);
$extraHeadStyles = "
    .hero-bg {
        background-image: url('/images2/672672657_1362784662535352_4494947105273364063_n.webp');
        background-size: cover;
        background-position: center 20%;
        filter: brightness(1.13) contrast(1.08);
    }
";
$bodyClass = 'bg-gray-50 font-sans';
require dirname(__DIR__) . '/layouts/header.php';
?>

    <section class="hero-bg min-h-screen flex items-center relative pt-24 pb-16">
        <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-black/50 to-black/70"></div>
        <div class="relative max-w-screen-2xl mx-auto px-6 text-center text-white z-10 animate-fade-in-up">
            <div class="max-w-3xl mx-auto">
                <div class="text-7xl sm:text-8xl mb-6">📢</div>
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-bold tracking-tighter">Economic Programs &amp; Events</h1>
                <p class="text-lg sm:text-xl text-sky-200 mt-4">Free and subsidized trainings, seminars, and livelihood workshops</p>
            </div>
        </div>
    </section>

    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="bg-white border border-gray-100 rounded-3xl shadow-sm p-6 sm:p-8 md:p-12">
                <p class="text-gray-600 text-base sm:text-lg mb-10 text-center max-w-2xl mx-auto">
                    Skills training, entrepreneurship seminars, trade fairs, and job fairs for San Jose residents.
                </p>

                <div class="grid lg:grid-cols-12 gap-10 lg:gap-12">
                    <div class="lg:col-span-5">
                        <div class="mb-8">
                            <h3 class="text-xl font-semibold text-blue-900 mb-4">Program Types</h3>
                            <ul class="space-y-3 text-gray-600">
                                <li class="flex items-start gap-3"><span class="text-emerald-500 text-lg">✔</span> Livelihood &amp; Skills Training</li>
                                <li class="flex items-start gap-3"><span class="text-emerald-500 text-lg">✔</span> Entrepreneurship Seminars</li>
                                <li class="flex items-start gap-3"><span class="text-emerald-500 text-lg">✔</span> Trade Fairs &amp; Market Expo</li>
                                <li class="flex items-start gap-3"><span class="text-emerald-500 text-lg">✔</span> Job &amp; Livelihood Fairs</li>
                            </ul>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-blue-900 mb-4">Registration Information</h3>
                            <ul class="space-y-3 text-gray-600 text-sm">
                                <li class="flex items-start gap-3"><span class="text-blue-600">ℹ️</span> Register online in minutes — <strong>no PDF or file uploads required</strong>.</li>
                                <li class="flex items-start gap-3"><span class="text-blue-600">ℹ️</span> Open to San Jose de Buenavista residents, MSMEs, and aspiring entrepreneurs.</li>
                                <li class="flex items-start gap-3"><span class="text-blue-600">ℹ️</span> Confirmation details and your Reference Number will be sent to your email.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="lg:col-span-7 bg-gray-50 rounded-2xl p-6 sm:p-8 border border-gray-100">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-6">
                            <h3 class="text-2xl font-semibold text-blue-900">Program Registration</h3>
                            <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full">No File Upload Needed</span>
                        </div>

                        <div class="p-3.5 bg-blue-50/70 border border-blue-100 rounded-xl mb-6 text-xs text-blue-900">
                            <strong>Submitting as:</strong> <?= $e((string) $user['full_name']) ?> (<?= $e((string) $user['email']) ?>)
                        </div>

                        <form action="/api/transactions/economic_program_registration" method="POST" data-transaction-form class="space-y-5" novalidate>
                            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                            <div data-form-error-summary class="hidden p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm"></div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="applicant_name" class="block mb-2 text-sm font-medium text-gray-900">Registrant Full Name <span class="text-red-500">*</span></label>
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
                                    <label for="participant_name" class="block mb-2 text-sm font-medium text-gray-900">Participant Full Name <span class="text-red-500">*</span></label>
                                    <input type="text" id="participant_name" name="participant_name" required value="<?= $e((string) $user['full_name']) ?>"
                                           class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                    <p data-field-error="participant_name" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                                <div>
                                    <label for="barangay" class="block mb-2 text-sm font-medium text-gray-900">Barangay <span class="text-red-500">*</span></label>
                                    <input type="text" id="barangay" name="barangay" required value="<?= $e((string) ($user['barangay'] ?? '')) ?>"
                                           class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="e.g. Funda Dalipe">
                                    <p data-field-error="barangay" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="program_type" class="block mb-2 text-sm font-medium text-gray-900">Program of Interest <span class="text-red-500">*</span></label>
                                    <select id="program_type" name="program_type" required class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                        <option value="" disabled selected>Choose a program...</option>
                                        <option value="Livelihood & Skills Training">Livelihood &amp; Skills Training</option>
                                        <option value="Entrepreneurship Seminars">Entrepreneurship Seminars</option>
                                        <option value="Trade Fairs & Market Expo">Trade Fairs &amp; Market Expo</option>
                                        <option value="Job & Livelihood Fairs">Job &amp; Livelihood Fairs</option>
                                    </select>
                                    <p data-field-error="program_type" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                                <div>
                                    <label for="preferred_schedule" class="block mb-2 text-sm font-medium text-gray-900">Preferred Schedule <span class="text-red-500">*</span></label>
                                    <select id="preferred_schedule" name="preferred_schedule" required class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                        <option value="" disabled selected>Select schedule...</option>
                                        <option value="Weekday Morning (8:00 AM – 12:00 PM)">Weekday Morning (8:00 AM – 12:00 PM)</option>
                                        <option value="Weekday Afternoon (1:00 PM – 5:00 PM)">Weekday Afternoon (1:00 PM – 5:00 PM)</option>
                                        <option value="Weekend Session">Weekend Session</option>
                                        <option value="Any Available Schedule">Any Available Schedule</option>
                                    </select>
                                    <p data-field-error="preferred_schedule" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                            </div>

                            <div>
                                <label for="employment_status" class="block mb-2 text-sm font-medium text-gray-900">Current Sector / Status <span class="text-red-500">*</span></label>
                                <select id="employment_status" name="employment_status" required class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                    <option value="" disabled selected>Select sector or status...</option>
                                    <option value="MSME Owner / Local Vendor">MSME Owner / Local Vendor</option>
                                    <option value="Aspiring Entrepreneur">Aspiring Entrepreneur</option>
                                    <option value="Employed">Employed</option>
                                    <option value="Unemployed / Job Seeker">Unemployed / Job Seeker</option>
                                    <option value="Student / Youth">Student / Youth</option>
                                    <option value="Cooperative / Association Member">Cooperative / Association Member</option>
                                </select>
                                <p data-field-error="employment_status" class="hidden text-xs text-red-600 mt-1"></p>
                            </div>

                            <div>
                                <label for="business_interest" class="block mb-2 text-sm font-medium text-gray-900">Specific Livelihood or Business Interest</label>
                                <input type="text" id="business_interest" name="business_interest"
                                       class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                       placeholder="e.g. Food Processing, Handloom Weaving, Digital Marketing">
                            </div>

                            <div>
                                <label for="special_notes" class="block mb-2 text-sm font-medium text-gray-900">Additional Notes</label>
                                <textarea id="special_notes" name="special_notes" rows="2" maxlength="800"
                                          class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                          placeholder="Optional: accessibility needs or preferred topics"></textarea>
                            </div>

                            <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3.5 rounded-xl text-lg btn-interactive cursor-pointer mt-2">
                                Register Now
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
