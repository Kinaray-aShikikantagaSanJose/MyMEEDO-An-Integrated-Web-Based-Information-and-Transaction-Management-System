<?php

declare(strict_types=1);

use MyMEEDO\Support\Response;

$bodyClass = 'bg-gray-50 font-sans';
require dirname(__DIR__) . '/layouts/header.php';
?>

<section class="pt-36 pb-24 px-6">
    <div class="max-w-xl mx-auto bg-white border border-gray-200 rounded-2xl p-8 sm:p-10 text-center">
        <span class="inline-flex w-14 h-14 items-center justify-center rounded-full bg-amber-50 text-amber-700 text-2xl mb-5">
            <i class="fa-solid fa-lock" aria-hidden="true"></i>
        </span>
        <p class="eyebrow mb-3">Restricted area</p>
        <h1 class="section-title mb-3">Administrator access required</h1>
        <p class="section-copy mx-auto mb-7">Your account does not have permission to open the administration portal. Sign in with an authorized administrator account to continue.</p>
        <a href="/home" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-blue-800 px-5 py-3 font-semibold text-white hover:bg-blue-900">Return to MyMEEDO</a>
    </div>
</section>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>