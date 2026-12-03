<?php

declare(strict_types=1);

$isAdminPortal = !empty($isAdminPortal);
$footerLinks = $isAdminPortal
    ? [
        ['label' => 'Overview', 'href' => '/admin'],
        ['label' => 'Transactions', 'href' => '/admin/transactions'],
        ['label' => 'User accounts', 'href' => '/admin/users'],
        ['label' => 'Public portal', 'href' => '/home'],
    ]
    : [
        ['label' => 'Home', 'href' => '/home'],
        ['label' => 'About MEEDO', 'href' => '/about'],
        ['label' => 'Services', 'href' => '/services'],
        ['label' => 'My Transactions', 'href' => '/my-transactions'],
        ['label' => 'Contact', 'href' => '/contact'],
    ];
?>
<?php if ($isAdminPortal): ?>
    </main>
<?php endif; ?>

<footer class="site-footer">
    <div class="footer-shell max-w-screen-2xl mx-auto px-5 sm:px-8">
        <div class="footer-grid">
            <section class="footer-brand-column">
                <a href="<?= $isAdminPortal ? '/admin' : '/home' ?>" class="footer-brand" aria-label="MyMEEDO <?= $isAdminPortal ? 'administration' : 'home' ?>">
                    <img src="/images/image_2026-04-21_054313277-removebg-preview.webp" alt="MEEDO San Jose logo" class="footer-logo">
                    <span><strong>MyMEEDO</strong><small>SAN JOSE • ANTIQUE</small></span>
                </a>
                <p class="footer-description"><?= $isAdminPortal
                    ? 'Administrative workspace for managing MyMEEDO service requests and portal accounts.'
                    : 'An integrated online portal for Municipal Economic Enterprise Development Office services and transactions.' ?></p>
            </section>
            <nav class="footer-navigation" aria-label="Footer navigation">
                <h2><?= $isAdminPortal ? 'Administration' : 'Explore MyMEEDO' ?></h2>
                <ul>
                    <?php foreach ($footerLinks as $link): ?>
                        <li><a href="<?= $link['href'] ?>"><?= $link['label'] ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>
            <section class="footer-location">
                <h2>Office location</h2>
                <p><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span>Tradetown Dalipe, Funda Dalipe<br>San Jose de Buenavista, Antique 5700<br>Philippines</span></p>
                <span class="footer-location-note">Municipal Economic Enterprise Development Office</span>
            </section>
        </div>
        <div class="footer-bottom">
            <span>© <?= date('Y') ?> MEEDO San Jose. All rights reserved.</span>
            <span>MyMEEDO · San Jose de Buenavista, Antique</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
<script src="/assets/js/app.js"></script>
</body>
</html>
