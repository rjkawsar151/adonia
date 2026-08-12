<?php
require_once __DIR__ . '/../config/db.php';
$phone    = getSetting($pdo, 'site_phone');
$email    = getSetting($pdo, 'site_email');
$address  = getSetting($pdo, 'site_address');
$hours    = getSetting($pdo, 'working_hours');
$fb       = getSetting($pdo, 'facebook');
$ig       = getSetting($pdo, 'instagram');
$wa       = getSetting($pdo, 'whatsapp');
$siteName = getSetting($pdo, 'site_name');
?>
<!-- FOOTER -->
<footer class="relative bg-gradient-to-br from-pink-900 via-pink-800 to-rose-900 text-white overflow-hidden">
    <!-- Decorative blobs -->
    <div class="absolute top-0 left-0 w-96 h-96 bg-pink-500/20 rounded-full -translate-x-1/2 -translate-y-1/2 blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-rose-400/20 rounded-full translate-x-1/2 translate-y-1/2 blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">

            <!-- Brand -->
            <div class="lg:col-span-1">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-30 h-16 flex items-center justify-center overflow-hidden">
                        <?php if ($logo = getSetting($pdo, 'site_logo')): ?>
                            <img src="<?= htmlspecialchars($logo) ?>" alt="<?= htmlspecialchars($siteName) ?>" class="w-full h-full object-contain">
                        <?php else: ?>
                            <i class="fa-solid fa-spa text-pink-200 text-2xl"></i>
                        <?php endif; ?>
                    </div>
                    <!-- <div>
                        <h3 class="font-playfair text-2xl font-bold text-white"><?= htmlspecialchars($siteName) ?></h3>
                        <p class="text-xs text-pink-300 tracking-widest uppercase">Beauty Salon</p>
                    </div> -->
                </div>
                <p class="text-pink-200/80 text-sm leading-relaxed mb-6">
                    Where beauty meets elegance. Premium women's salon in the heart of Bashundhara R/A, Dhaka.
                </p>
                <div class="flex gap-3">
                    <a href="<?= htmlspecialchars($fb) ?>" target="_blank" class="w-9 h-9 rounded-full bg-white/10 hover:bg-pink-500 flex items-center justify-center border border-white/20 transition-all duration-300 hover:scale-110">
                        <i class="fa-brands fa-facebook-f text-sm"></i>
                    </a>
                    <a href="<?= htmlspecialchars($ig) ?>" target="_blank" class="w-9 h-9 rounded-full bg-white/10 hover:bg-pink-500 flex items-center justify-center border border-white/20 transition-all duration-300 hover:scale-110">
                        <i class="fa-brands fa-instagram text-sm"></i>
                    </a>
                    <a href="https://wa.me/<?= preg_replace('/\D/', '', $wa) ?>" target="_blank" class="w-9 h-9 rounded-full bg-white/10 hover:bg-green-500 flex items-center justify-center border border-white/20 transition-all duration-300 hover:scale-110">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="font-playfair text-lg font-semibold mb-5 text-white">Quick Links</h4>
                <ul class="space-y-3">
                    <?php foreach ([
                        ['Home',        '/'],
                        ['About Us',    'about'],
                        ['Services',    'services'],
                        ['Gallery',     'gallery'],
                        ['Book Appointment', 'book'],
                        ['Blog',             'blog'],
                        ['Contact',          'contact'],
                    ] as [$label, $url]): ?>
                    <li>
                        <a href="<?= $url ?>" class="text-pink-200/80 hover:text-white flex items-center gap-2 text-sm transition-colors group">
                            <i class="fa-solid fa-chevron-right text-xs text-pink-400 group-hover:translate-x-1 transition-transform duration-300"></i>
                            <?= $label ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Services -->
            <div>
                <h4 class="font-playfair text-lg font-semibold mb-5 text-white">Our Services</h4>
                <ul class="space-y-3">
                    <?php foreach (['Hair Care','Skin Care','Nail Art','Makeup','Waxing & Threading','Spa & Massage'] as $s): ?>
                    <li>
                        <a href="services" class="text-pink-200/80 hover:text-white flex items-center gap-2 text-sm transition-colors">
                            <i class="fa-solid fa-circle text-xs text-pink-400"></i> <?= $s ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h4 class="font-playfair text-lg font-semibold mb-5 text-white">Get In Touch</h4>
                <ul class="space-y-4">
                    <li class="flex items-start gap-3 text-sm text-pink-200/80">
                        <i class="fa-solid fa-location-dot text-pink-400 mt-1 flex-shrink-0"></i>
                        <span><?= htmlspecialchars($address) ?></span>
                    </li>
                    <li class="flex items-center gap-3 text-sm">
                        <i class="fa-solid fa-phone text-pink-400 flex-shrink-0"></i>
                        <a href="tel:<?= htmlspecialchars($phone) ?>" class="text-pink-200/80 hover:text-white transition-colors"><?= htmlspecialchars($phone) ?></a>
                    </li>
                    <li class="flex items-center gap-3 text-sm">
                        <i class="fa-solid fa-envelope text-pink-400 flex-shrink-0"></i>
                        <a href="mailto:<?= htmlspecialchars($email) ?>" class="text-pink-200/80 hover:text-white transition-colors"><?= htmlspecialchars($email) ?></a>
                    </li>
                    <li class="flex items-start gap-3 text-sm text-pink-200/80">
                        <i class="fa-solid fa-clock text-pink-400 mt-1 flex-shrink-0"></i>
                        <span><?= htmlspecialchars($hours) ?></span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="border-t border-white/10 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-pink-300/70 text-sm">
                &copy; <?= date('Y') ?> <?= htmlspecialchars($siteName) ?>. All Rights Reserved.
            </p>
            <div class="flex items-center gap-2 text-pink-300/70 text-sm">
                <i class="fa-solid fa-heart text-pink-400 text-xs animate-pulse"></i>

<span>Designed with Care By <a href="https://www.sinodtech.com" target="_blank" class="font-bold hover:text-white transition-colors">SinodTech</a></span>

            </div>
        </div>
    </div>
</footer>

<!-- Swiper.js -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<!-- Custom JS -->
<script src="assets/js/main.js"></script>
</body>
</html>
