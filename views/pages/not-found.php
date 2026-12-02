<?php

declare(strict_types=1);

use MyMEEDO\Support\Response;

$e = static fn (?string $val): string => Response::e($val);
$bodyClass = 'bg-gray-50 font-sans';
require dirname(__DIR__) . '/layouts/header.php';
?>

    <section class="pt-36 pb-24 px-6">
        <div class="max-w-xl mx-auto bg-white border border-gray-100 rounded-3xl p-10 text-center shadow-sm">
            <div class="text-6xl mb-4">🔍</div>
            <h1 class="text-3xl font-bold text-blue-900 mb-3">Not Found</h1>
            <p class="text-gray-600 mb-8"><?= $e($errorMessage ?? 'The requested page or record could not be found.') ?></p>
            <div class="flex flex-wrap justify-center gap-3">
                <a href="/home" class="px-6 py-3 bg-blue-700 hover:bg-blue-800 text-white font-semibold rounded-xl transition-all">Back to Home</a>
                <a href="/my-transactions" class="px-6 py-3 bg-blue-50 hover:bg-blue-100 text-blue-700 font-semibold rounded-xl transition-all">My Transactions</a>
            </div>
        </div>
    </section>

<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
