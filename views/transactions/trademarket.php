<?php

declare(strict_types=1);

use MyMEEDO\Support\Response;

$e = static fn (?string $val): string => Response::e($val);
$extraHeadStyles = "
    .hero-bg {
        background-image: url('/images2/ilo-dalipe-town-market.webp');
        background-size: cover;
        background-position: center 30%;
        filter: brightness(1.12) contrast(1.08) saturate(1.05);
    }
";
$bodyClass = 'bg-gray-50 font-sans';
require dirname(__DIR__) . '/layouts/header.php';
?>

    <section class="hero-bg min-h-screen flex items-center relative pt-24 pb-16">
        <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-black/50 to-black/70"></div>
        <div class="relative max-w-screen-2xl mx-auto px-6 text-center text-white z-10 animate-fade-in-up">
            <div class="max-w-3xl mx-auto">
                <div class="text-7xl sm:text-8xl mb-6">🛍️</div>
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-bold tracking-tighter">Tradetown Dalipe Market</h1>
                <p class="text-lg sm:text-xl text-sky-200 mt-4">Prime stalls for vendors and local entrepreneurs</p>
            </div>
        </div>
    </section>

    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="bg-white border border-gray-100 rounded-3xl shadow-sm p-6 sm:p-8 md:p-12">
                <p class="text-gray-600 text-base sm:text-lg mb-10 text-center max-w-2xl mx-auto">
                    Fixed indoor stalls, open-air booths, and vendor slots available for San Jose entrepreneurs.
                </p>

                <div class="grid lg:grid-cols-12 gap-10 lg:gap-12">
                    <div class="lg:col-span-5">
                        <div class="mb-8">
                            <h3 class="text-xl font-semibold text-blue-900 mb-4">Stall Types</h3>
                            <ul class="space-y-3 text-gray-600">
                                <li class="flex items-start gap-3"><span class="text-emerald-500 text-lg">✔</span> Fixed indoor stall (monthly/annual)</li>
                                <li class="flex items-start gap-3"><span class="text-emerald-500 text-lg">✔</span> Open-air market booth (daily)</li>
                                <li class="flex items-start gap-3"><span class="text-emerald-500 text-lg">✔</span> Mobile vendor slot</li>
                            </ul>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-blue-900 mb-4">Application Process</h3>
                            <ul class="space-y-3 text-gray-600 text-sm">
                                <li class="flex items-start gap-3"><span class="text-blue-600">ℹ️</span> Enter your valid Government ID number and business details directly — <strong>no PDF upload needed</strong>.</li>
                                <li class="flex items-start gap-3"><span class="text-blue-600">ℹ️</span> MEEDO market supervisors will review stall availability in your chosen section.</li>
                                <li class="flex items-start gap-3"><span class="text-blue-600">ℹ️</span> Your official reference number will be emailed immediately upon submission.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="lg:col-span-7 bg-gray-50 rounded-2xl p-6 sm:p-8 border border-gray-100">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-6">
                            <h3 class="text-2xl font-semibold text-blue-900">Stall Application Form</h3>
                            <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full">No File Upload Needed</span>
                        </div>

                        <div class="p-3.5 bg-blue-50/70 border border-blue-100 rounded-xl mb-6 text-xs text-blue-900">
                            <strong>Submitting as:</strong> <?= $e((string) $user['full_name']) ?> (<?= $e((string) $user['email']) ?>)
                        </div>

                        <form action="/api/transactions/tradetown_market_stall" method="POST" data-transaction-form class="space-y-5" novalidate>
                            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                            <div data-form-error-summary class="hidden p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm"></div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="applicant_name" class="block mb-2 text-sm font-medium text-gray-900">Applicant Name <span class="text-red-500">*</span></label>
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
                                    <label for="request_subtype" class="block mb-2 text-sm font-medium text-gray-900">Market Request Type <span class="text-red-500">*</span></label>
                                    <select id="request_subtype" name="request_subtype" required class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                        <option value="" disabled selected>Select request type</option>
                                        <option value="Stall Application">Stall Application</option>
                                        <option value="Stall Rental Inquiry">Stall Rental Inquiry</option>
                                        <option value="Tenant Registration">Tenant Registration</option>
                                        <option value="Stall Lease Renewal">Stall Lease Renewal</option>
                                        <option value="Stall Transfer Request">Stall Transfer Request</option>
                                    </select>
                                    <p data-field-error="request_subtype" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                                <div>
                                    <label for="government_id_number" class="block mb-2 text-sm font-medium text-gray-900">Valid Government ID Number <span class="text-red-500">*</span></label>
                                    <input type="text" id="government_id_number" name="government_id_number" required
                                           class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="e.g. PhilSys / Driver's License No.">
                                    <p data-field-error="government_id_number" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="business_name" class="block mb-2 text-sm font-medium text-gray-900">Business Name <span class="text-red-500">*</span></label>
                                    <input type="text" id="business_name" name="business_name" required
                                           class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="e.g. Dela Cruz Dry Goods">
                                    <p data-field-error="business_name" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                                <div>
                                    <label for="business_commodity_type" class="block mb-2 text-sm font-medium text-gray-900">Products / Commodities to Sell <span class="text-red-500">*</span></label>
                                    <input type="text" id="business_commodity_type" name="business_commodity_type" required
                                           class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="e.g. Fresh Produce, Clothing, Eatery">
                                    <p data-field-error="business_commodity_type" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="stall_type_preference" class="block mb-2 text-sm font-medium text-gray-900">Stall Type Preference <span class="text-red-500">*</span></label>
                                    <select id="stall_type_preference" name="stall_type_preference" required class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                        <option value="" disabled selected>Select a stall type</option>
                                        <option value="Fixed Indoor Stall (Monthly / Annual)">Fixed Indoor Stall (Monthly / Annual)</option>
                                        <option value="Open-Air Market Booth (Daily)">Open-Air Market Booth (Daily)</option>
                                        <option value="Mobile Vendor Slot">Mobile Vendor Slot</option>
                                    </select>
                                    <p data-field-error="stall_type_preference" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                                <div>
                                    <label for="preferred_location" class="block mb-2 text-sm font-medium text-gray-900">Preferred Market Section <span class="text-red-500">*</span></label>
                                    <select id="preferred_location" name="preferred_location" required class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                        <option value="" disabled selected>Select market section</option>
                                        <option value="Tradetown Dalipe Dry Goods Section">Tradetown Dalipe Dry Goods Section</option>
                                        <option value="Vegetable & Fruit Section">Vegetable &amp; Fruit Section</option>
                                        <option value="Fish & Seafood Section">Fish &amp; Seafood Section</option>
                                        <option value="Meat & Poultry Section">Meat &amp; Poultry Section</option>
                                        <option value="Fastfood & Eatery Section">Fastfood &amp; Eatery Section</option>
                                        <option value="Rice & Corn Section">Rice &amp; Corn Section</option>
                                        <option value="Pasalubong Center">Pasalubong Center</option>
                                    </select>
                                    <p data-field-error="preferred_location" class="hidden text-xs text-red-600 mt-1"></p>
                                </div>
                            </div>

                            <div>
                                <label for="preferred_stall_number" class="block mb-2 text-sm font-medium text-gray-900">Preferred / Current Stall Number (Optional)</label>
                                <input type="text" id="preferred_stall_number" name="preferred_stall_number"
                                       class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="e.g. Stall B-12 (if renewing or preferred)">
                            </div>

                            <div>
                                <label for="additional_details" class="block mb-2 text-sm font-medium text-gray-900">Additional Details</label>
                                <textarea id="additional_details" name="additional_details" rows="3" maxlength="800"
                                          class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                          placeholder="Optional notes about your stall request or operating hours..."></textarea>
                            </div>

                            <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3.5 rounded-xl text-lg btn-interactive cursor-pointer mt-2">
                                Submit Stall Application
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
