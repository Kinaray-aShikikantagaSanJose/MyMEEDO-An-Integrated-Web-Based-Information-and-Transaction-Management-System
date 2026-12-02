<?php

declare(strict_types=1);

use MyMEEDO\Support\Response;

$e = static fn (?string $val): string => Response::e($val);
$extraHeadStyles = "
    .hero-bg {
        background-image: url('/images2/2510f8e9-689d-40d9-abfb-dce58d15521d.webp');
        background-size: cover;
        background-position: center 20%;
        background-attachment: fixed;
        filter: brightness(1.12) contrast(1.1);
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
                <div class="text-7xl sm:text-8xl mb-6">🏢</div>
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-bold tracking-tighter">Office &amp; Workspace Rental</h1>
                <p class="text-lg sm:text-xl text-sky-200 mt-4">Modern, air-conditioned spaces for businesses and government agencies</p>
            </div>
        </div>
    </section>

    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="bg-white border border-gray-100 rounded-3xl shadow-sm p-6 sm:p-8 md:p-12">
                <p class="text-gray-600 text-base sm:text-lg mb-10 text-center max-w-2xl mx-auto">
                    Professional office spaces and workstations available for short-term or long-term rental.
                </p>

                <div class="grid lg:grid-cols-12 gap-10 lg:gap-12">
                    <div class="lg:col-span-5">
                        <div class="mb-8">
                            <h3 class="text-xl font-semibold text-blue-900 mb-4">Amenities Included</h3>
                            <ul class="space-y-3 text-gray-600">
                                <li class="flex items-start gap-3"><span class="text-emerald-500 text-lg">✔</span> High-speed Wi-Fi</li>
                                <li class="flex items-start gap-3"><span class="text-emerald-500 text-lg">✔</span> Air-conditioning</li>
                                <li class="flex items-start gap-3"><span class="text-emerald-500 text-lg">✔</span> 24/7 Security &amp; CCTV</li>
                                <li class="flex items-start gap-3"><span class="text-emerald-500 text-lg">✔</span> Parking Space</li>
                                <li class="flex items-start gap-3"><span class="text-emerald-500 text-lg">✔</span> Comfort Rooms on every floor</li>
                            </ul>
                        </div>

                        <div class="mb-8">
                            <h3 class="text-xl font-semibold text-blue-900 mb-4">On-Site Verification Reminders</h3>
                            <ul class="space-y-3 text-gray-600 text-sm">
                                <li class="flex items-start gap-3"><span class="text-blue-600">ℹ️</span> Complete this online form directly — <strong>no PDF or file uploads required</strong>.</li>
                                <li class="flex items-start gap-3"><span class="text-blue-600">ℹ️</span> Bring your Valid Government ID and DTI/Business Permit only when signing the lease at MEEDO.</li>
                                <li class="flex items-start gap-3"><span class="text-blue-600">ℹ️</span> A confirmation copy with your Reference Number will be emailed to your account.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="lg:col-span-7 bg-gray-50 rounded-2xl p-6 sm:p-8 border border-gray-100">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-6">
                            <h3 class="text-2xl font-semibold text-blue-900">Rental Inquiry Form</h3>
                            <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full">No File Upload Needed</span>
                        </div>

                        <div class="p-3.5 bg-blue-50/70 border border-blue-100 rounded-xl mb-6 text-xs text-blue-900">
                            <strong>Submitting as:</strong> <?= $e((string) $user['full_name']) ?> (<?= $e((string) $user['email']) ?>)
                        </div>

                        <form action="/api/transactions/office_workspace_rental" method="POST" data-transaction-form class="space-y-5" novalidate>
                            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                            <div data-form-error-summary class="hidden p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm"></div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="applicant_name" class="block mb-2 text-sm font-medium text-gray-900">Full Name / Authorized Person <span class="text-red-500">*</span></label>
                                    <input type="text" id="applicant_name" name="applicant_name" required value="<?= $e((string) $user['full_name']) ?>"
                                           class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="Juan Dela Cruz">
                                    <p data-field-error="applicant_name" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                                <div>
                                    <label for="applicant_contact" class="block mb-2 text-sm font-medium text-gray-900">Contact Number <span class="text-red-500">*</span></label>
                                    <input type="tel" id="applicant_contact" name="applicant_contact" required value="<?= $e((string) ($user['contact_number'] ?? '')) ?>"
                                           class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="09xxxxxxxxx">
                                    <p data-field-error="applicant_contact" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                            </div>

                            <div>
                                <label for="company_agency_name" class="block mb-2 text-sm font-medium text-gray-900">Company / Agency Name <span class="text-red-500">*</span></label>
                                <input type="text" id="company_agency_name" name="company_agency_name" required
                                       class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="e.g. ABC Corporation or LGU Office">
                                <p data-field-error="company_agency_name" class="hidden text-xs text-red-600 mt-1"></p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="workspace_type" class="block mb-2 text-sm font-medium text-gray-900">Workspace Type <span class="text-red-500">*</span></label>
                                    <select id="workspace_type" name="workspace_type" required class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                        <option value="" disabled selected>Select workspace type</option>
                                        <option value="Private Office Suite">Private Office Suite</option>
                                        <option value="Co-Working Workstation">Co-Working Workstation</option>
                                        <option value="Government Satellite Office">Government Satellite Office</option>
                                        <option value="Small Business Unit">Small Business Unit</option>
                                    </select>
                                    <p data-field-error="workspace_type" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                                <div>
                                    <label for="rental_duration" class="block mb-2 text-sm font-medium text-gray-900">Intended Rental Duration <span class="text-red-500">*</span></label>
                                    <select id="rental_duration" name="rental_duration" required class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                        <option value="" disabled selected>Select duration</option>
                                        <option value="Short-term (Daily / Weekly)">Short-term (Daily / Weekly)</option>
                                        <option value="Monthly Lease (1–11 Months)">Monthly Lease (1–11 Months)</option>
                                        <option value="Long-term (Annual Lease)">Long-term (Annual Lease)</option>
                                    </select>
                                    <p data-field-error="rental_duration" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="preferred_start_date" class="block mb-2 text-sm font-medium text-gray-900">Preferred Start Date <span class="text-red-500">*</span></label>
                                    <input type="date" id="preferred_start_date" name="preferred_start_date" min="<?= $today ?>" required
                                           class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                    <p data-field-error="preferred_start_date" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                                <div>
                                    <label for="estimated_occupants" class="block mb-2 text-sm font-medium text-gray-900">Estimated Occupants <span class="text-red-500">*</span></label>
                                    <input type="number" id="estimated_occupants" name="estimated_occupants" min="1" max="200" required
                                           class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="e.g. 5">
                                    <p data-field-error="estimated_occupants" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                            </div>

                            <div>
                                <label for="special_requirements" class="block mb-2 text-sm font-medium text-gray-900">Special Requirements / Notes</label>
                                <textarea id="special_requirements" name="special_requirements" rows="3" maxlength="800"
                                          class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                          placeholder="Optional: floor preference, parking slots, internet setup, etc."></textarea>
                            </div>

                            <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3.5 rounded-xl text-lg btn-interactive cursor-pointer mt-2">
                                Submit Rental Inquiry
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
