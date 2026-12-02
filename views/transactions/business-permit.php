<?php

declare(strict_types=1);

use MyMEEDO\Support\Response;

$e = static fn (?string $val): string => Response::e($val);
$extraHeadStyles = "
    .hero-bg {
        background-image: url('/images2/image (3).webp');
        background-size: cover;
        background-position: center 30%;
        filter: brightness(1.13) contrast(1.08) saturate(1.04);
    }
";
$bodyClass = 'bg-gray-50 font-sans';
require dirname(__DIR__) . '/layouts/header.php';
?>

    <section class="hero-bg min-h-screen flex items-center relative pt-24 pb-16">
        <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-black/50 to-black/70"></div>
        <div class="relative max-w-screen-2xl mx-auto px-6 text-center text-white z-10 animate-fade-in-up">
            <div class="max-w-3xl mx-auto">
                <div class="text-7xl sm:text-8xl mb-6">📋</div>
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-bold tracking-tighter">Business Permit Assistance</h1>
                <p class="text-lg sm:text-xl text-sky-200 mt-4">One-stop support for new, renewal, and amendment of business permits</p>
            </div>
        </div>
    </section>

    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="bg-white border border-gray-100 rounded-3xl shadow-sm p-6 sm:p-8 md:p-12">
                <p class="text-gray-600 text-base sm:text-lg mb-10 text-center max-w-2xl mx-auto">
                    Guidance for new applications, annual renewals, amendments, and business closures.
                </p>

                <div class="grid lg:grid-cols-12 gap-10 lg:gap-12">
                    <div class="lg:col-span-5">
                        <div class="mb-8">
                            <h3 class="text-xl font-semibold text-blue-900 mb-4">Services Offered</h3>
                            <ul class="space-y-3 text-gray-600">
                                <li class="flex items-start gap-3"><span class="text-emerald-500 text-lg">✔</span> New Business Permit Application</li>
                                <li class="flex items-start gap-3"><span class="text-emerald-500 text-lg">✔</span> Annual Permit Renewal</li>
                                <li class="flex items-start gap-3"><span class="text-emerald-500 text-lg">✔</span> Business Amendment</li>
                                <li class="flex items-start gap-3"><span class="text-emerald-500 text-lg">✔</span> Business Closure Processing</li>
                            </ul>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-blue-900 mb-4">Online Filing Notes</h3>
                            <ul class="space-y-3 text-gray-600 text-sm">
                                <li class="flex items-start gap-3"><span class="text-blue-600">ℹ️</span> Submit your assistance request using the fields below — <strong>no PDF uploads required</strong>.</li>
                                <li class="flex items-start gap-3"><span class="text-blue-600">ℹ️</span> Include your DTI/SEC/CDA registration number if already registered.</li>
                                <li class="flex items-start gap-3"><span class="text-blue-600">ℹ️</span> A confirmation copy with your Reference Number will be emailed to your account.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="lg:col-span-7 bg-gray-50 rounded-2xl p-6 sm:p-8 border border-gray-100">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-6">
                            <h3 class="text-2xl font-semibold text-blue-900">Assistance Request Form</h3>
                            <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full">No File Upload Needed</span>
                        </div>

                        <div class="p-3.5 bg-blue-50/70 border border-blue-100 rounded-xl mb-6 text-xs text-blue-900">
                            <strong>Submitting as:</strong> <?= $e((string) $user['full_name']) ?> (<?= $e((string) $user['email']) ?>)
                        </div>

                        <form action="/api/transactions/business_permit_assistance" method="POST" data-transaction-form class="space-y-5" novalidate>
                            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                            <div data-form-error-summary class="hidden p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm"></div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="applicant_name" class="block mb-2 text-sm font-medium text-gray-900">Authorized Contact Person <span class="text-red-500">*</span></label>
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
                                    <label for="business_name" class="block mb-2 text-sm font-medium text-gray-900">Business Name <span class="text-red-500">*</span></label>
                                    <input type="text" id="business_name" name="business_name" required
                                           class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="Registered Business Name">
                                    <p data-field-error="business_name" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                                <div>
                                    <label for="owner_full_name" class="block mb-2 text-sm font-medium text-gray-900">Owner's Full Name <span class="text-red-500">*</span></label>
                                    <input type="text" id="owner_full_name" name="owner_full_name" required value="<?= $e((string) $user['full_name']) ?>"
                                           class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="Juan Dela Cruz">
                                    <p data-field-error="owner_full_name" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="application_type" class="block mb-2 text-sm font-medium text-gray-900">Application Type <span class="text-red-500">*</span></label>
                                    <select id="application_type" name="application_type" required class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                        <option value="" disabled selected>Select application type</option>
                                        <option value="New Application">New Application</option>
                                        <option value="Annual Renewal">Annual Renewal</option>
                                        <option value="Business Amendment">Business Amendment</option>
                                        <option value="Business Closure">Business Closure</option>
                                    </select>
                                    <p data-field-error="application_type" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                                <div>
                                    <label for="business_type" class="block mb-2 text-sm font-medium text-gray-900">Business Organization Type <span class="text-red-500">*</span></label>
                                    <select id="business_type" name="business_type" required class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                        <option value="" disabled selected>Select business type</option>
                                        <option value="Sole Proprietorship">Sole Proprietorship</option>
                                        <option value="Partnership">Partnership</option>
                                        <option value="Corporation">Corporation</option>
                                        <option value="Cooperative">Cooperative</option>
                                        <option value="Micro-Enterprise / Home-Based">Micro-Enterprise / Home-Based</option>
                                    </select>
                                    <p data-field-error="business_type" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="dti_sec_registration_no" class="block mb-2 text-sm font-medium text-gray-900">DTI / SEC / CDA Registration No.</label>
                                    <input type="text" id="dti_sec_registration_no" name="dti_sec_registration_no"
                                           class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="Optional for new applicants">
                                </div>
                                <div>
                                    <label for="barangay" class="block mb-2 text-sm font-medium text-gray-900">Barangay <span class="text-red-500">*</span></label>
                                    <input type="text" id="barangay" name="barangay" required value="<?= $e((string) ($user['barangay'] ?? '')) ?>"
                                           class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="e.g. Funda Dalipe">
                                    <p data-field-error="barangay" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                            </div>

                            <div>
                                <label for="business_address" class="block mb-2 text-sm font-medium text-gray-900">Complete Business Address <span class="text-red-500">*</span></label>
                                <input type="text" id="business_address" name="business_address" required
                                       class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="Street, Barangay, San Jose de Buenavista, Antique">
                                <p data-field-error="business_address" class="hidden text-xs text-red-600 mt-1"></p>
                            </div>

                            <div>
                                <label for="additional_notes" class="block mb-2 text-sm font-medium text-gray-900">Additional Notes / Assistance Needed</label>
                                <textarea id="additional_notes" name="additional_notes" rows="3" maxlength="800"
                                          class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                          placeholder="Optional: specify amendment details or questions for MEEDO staff"></textarea>
                            </div>

                            <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3.5 rounded-xl text-lg btn-interactive cursor-pointer mt-2">
                                Submit Assistance Request
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
