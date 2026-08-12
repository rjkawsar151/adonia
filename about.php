<?php
$pageTitle = 'About Us – Adonia Beauty Salon';
require_once 'includes/header.php';
require_once 'includes/navbar.php';
require_once 'config/db.php';
$wa = getSetting($pdo, 'whatsapp');
$address = getSetting($pdo, 'site_address');
$phone   = getSetting($pdo, 'site_phone');
?>
<a href="https://wa.me/<?= preg_replace('/\D/', '', $wa) ?>" target="_blank" class="whatsapp-float">
    <i class="fa-brands fa-whatsapp text-white text-2xl"></i>
</a>

<!-- Page Hero -->
<section class="hero-bg py-20 text-center relative overflow-hidden">
    <div class="hero-blob w-64 h-64 bg-pink-300/40 top-0 right-0"></div>
    <div class="relative max-w-7xl mx-auto px-4">
        <!-- Breadcrumbs -->
        <nav class="flex justify-center text-pink-700/60 text-xs font-semibold uppercase tracking-wider mb-4" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2">
                <li class="inline-flex items-center">
                    <a href="/" class="hover:text-pink-900 transition-colors">Home</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <span class="mx-2 text-pink-400">/</span>
                        <span class="text-pink-900">About Us</span>
                    </div>
                </li>
            </ol>
        </nav>
        <span class="section-subtitle fade-in">Our Story</span>
        <div class="pink-divider my-3 fade-in"><span>💄</span></div>
        <h1 class="section-title fade-in">About Adonia</h1>
        <p class="section-desc mx-auto mt-4 fade-in">A sanctuary of beauty and elegance in Bashundhara R/A, Dhaka.</p>
    </div>
</section>

<!-- About Content -->
<section class="py-20 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="grid lg:grid-cols-2 gap-16 items-center mb-20">
            <div class="fade-in-left">
                <div class="glass-card p-8 text-center">
                    <?php 
                    $siteIcon = getSetting($pdo, 'site_icon') ?: getSetting($pdo, 'site_logo');
                    if ($siteIcon): ?>
                        <div class="w-36 h-36 mx-auto mb-6 flex items-center justify-center">
                            <img src="<?= htmlspecialchars($siteIcon) ?>" alt="Adonia Salon Icon" class="w-full h-full object-contain">
                        </div>
                    <?php else: ?>
                        <div class="w-36 h-36 bg-gradient-to-br from-pink-300 to-pink-700 rounded-full mx-auto flex items-center justify-center mb-6 shadow-2xl shadow-pink-300/50">
                            <i class="fa-solid fa-spa text-white text-6xl"></i>
                        </div>
                    <?php endif; ?>
                    <h3 class="font-playfair text-3xl font-bold text-pink-900 mb-2">Adonia Beauty Salon</h3>
                    <p class="text-pink-500 text-sm mb-6">Est. 2019 • Bashundhara R/A, Dhaka</p>
                    <div class="grid grid-cols-3 gap-4">
                        <?php foreach ([['5+','Years'],['1000+','Clients Served'],['18+','Services']] as [$n, $l]): 
                            preg_match('/(\d+)(.*)/', $n, $matches);
                            $target = $matches[1] ?? 0;
                            $suffix = $matches[2] ?? '';
                        ?>
                        <div class="glass py-4 rounded-xl">
                            <p class="font-playfair font-bold text-2xl text-pink-700" data-counter data-target="<?= $target ?>" data-suffix="<?= htmlspecialchars($suffix) ?>">0<?= htmlspecialchars($suffix) ?></p>
                            <p class="text-pink-500 text-xs mt-1"><?= $l ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="fade-in-right">
                <span class="section-subtitle">Who We Are</span>
                <div class="pink-divider my-3 justify-start"><span>🌸</span></div>
                <h2 class="section-title mb-6">Beauty Is Our Passion</h2>
                <p class="section-desc mb-4">
                    Adonia Beauty Salon was founded with a heartfelt vision — to create a luxurious, nurturing space where every woman in Dhaka feels celebrated and beautiful. We believe beauty is not just about appearance; it's about how you feel from within.
                </p>
                <p class="section-desc mb-4">
                    Nestled in the prestigious Bashundhara Residential Area, our salon combines international beauty standards with the warmth of local hospitality. Our team of highly trained professionals brings creativity, precision, and passion to every service.
                </p>
                <p class="section-desc mb-8">
                    From simple cleanups to elaborate bridal makeovers, we use only premium, skin-friendly products to ensure you look and feel your absolute best.
                </p>
                <a href="book" class="btn-primary">
                    <i class="fa-regular fa-calendar-check"></i> Book an Appointment
                </a>
            </div>
        </div>

        <!-- Chairman's Message -->
        <div class="grid lg:grid-cols-2 gap-16 items-center mb-24">
            <div class="fade-in-left order-2 lg:order-1">
                <span class="section-subtitle"><?= getSetting($pdo, 'chairman_title') ?></span>
                <div class="pink-divider my-3 justify-start"><span>📝</span></div>
                <h2 class="section-title mb-6"><?= getSetting($pdo, 'chairman_name') ?>'s Message</h2>
                <div class="glass-card p-8 border-l-4 border-l-pink-500">
                    <p class="text-pink-800 italic text-lg leading-relaxed mb-4">
                        "<?= getSetting($pdo, 'chairman_message') ?>"
                    </p>
                    <div class="h-px bg-pink-100 w-24 mb-4"></div>
                    <p class="font-playfair font-bold text-pink-900"><?= getSetting($pdo, 'chairman_name') ?></p>
                    <p class="text-pink-500 text-sm"><?= getSetting($pdo, 'chairman_title') ?></p>
                </div>
            </div>
            <div class="fade-in-right order-1 lg:order-2">
                <div class="relative">
                    <div class="glass-card p-3 rounded-3xl rotate-3 hover:rotate-0 transition-transform duration-500">
                        <img src="assets/images/chairman.jpg" alt="Chairman" class="rounded-2xl w-full h-[400px] object-cover">
                    </div>
                </div>
            </div>
        </div>

        <!-- MD's Message -->
        <div class="grid lg:grid-cols-2 gap-16 items-center mb-24">
            <div class="fade-in-left">
                <div class="relative">
                    <div class="glass-card p-3 rounded-3xl -rotate-3 hover:rotate-0 transition-transform duration-500">
                        <img src="assets/images/md.jpg" alt="MD" class="rounded-2xl w-full h-[400px] object-cover">
                    </div>
                </div>
            </div>
            <div class="fade-in-right">
                <span class="section-subtitle"><?= getSetting($pdo, 'md_title') ?></span>
                <div class="pink-divider my-3 justify-start"><span>💫</span></div>
                <h2 class="section-title mb-6"><?= getSetting($pdo, 'md_name') ?>'s Message</h2>
                <div class="glass-card p-8 border-r-4 border-r-pink-500">
                    <p class="text-pink-800 italic text-lg leading-relaxed mb-4">
                        "<?= getSetting($pdo, 'md_message') ?>"
                    </p>
                    <div class="h-px bg-pink-100 w-24 mb-4 ml-auto"></div>
                    <div class="text-right">
                        <p class="font-playfair font-bold text-pink-900"><?= getSetting($pdo, 'md_name') ?></p>
                        <p class="text-pink-500 text-sm"><?= getSetting($pdo, 'md_title') ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Values -->
        <div class="text-center mb-14 fade-in">
            <span class="section-subtitle">Our Values</span>
            <div class="pink-divider my-3"><span>✨</span></div>
            <h2 class="section-title">Why Choose Adonia?</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-20">
            <?php foreach ([
                ['fa-crown',       'Premium Quality',     'We use only top-grade, internationally trusted beauty products to ensure the best results.', '#F48FB1'],
                ['fa-user-nurse',  'Expert Stylists',     'Our certified beauticians stay updated with the latest trends and techniques in beauty care.', '#CE93D8'],
                ['fa-shield-heart','Hygienic & Safe',     'Cleanliness is our top priority. All tools are sterilized and our spaces are immaculately maintained.', '#80DEEA'],
                ['fa-heart',       'Personalized Care',   'Every client is unique. We tailor each service to your specific needs and preferences.', '#FFAB91'],
                ['fa-clock',       'Flexible Hours',      'Open Saturday to Thursday 10AM–8PM, Friday 2PM–8PM. We fit your schedule.', '#A5D6A7'],
                ['fa-star',        'Client Satisfaction', 'Your happiness is our greatest achievement. We\'re not done until you love your look!', '#FFF176'],
            ] as $i => [$icon, $title, $desc, $color]): ?>
            <div class="glass-card p-6 text-center fade-in" style="transition-delay:<?= $i * 0.08 ?>s">
                <div class="w-16 h-16 rounded-full mx-auto flex items-center justify-center mb-4" style="background: <?= $color ?>33; border: 2px solid <?= $color ?>66">
                    <i class="fa-solid <?= $icon ?> text-2xl" style="color:<?= $color ?>"></i>
                </div>
                <h3 class="font-playfair text-lg font-bold text-pink-900 mb-3"><?= $title ?></h3>
                <p class="text-pink-600/80 text-sm leading-relaxed"><?= $desc ?></p>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Team Section -->
        <div class="text-center mb-14 fade-in">
            <span class="section-subtitle">The Dream Team</span>
            <div class="pink-divider my-3"><span>👑</span></div>
            <h2 class="section-title">Meet Our Experts</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php
            $team = [
                ['Sadia Rahman',   'Senior Hair Stylist',  'fa-scissors',      '10+ years'],
                ['Nusrat Jahan',   'Skin & Beauty Expert', 'fa-spa',           '8+ years'],
                ['Maliha Ahmed',   'Nail Art Specialist',  'fa-hand-sparkles', '6+ years'],
                ['Tahmina Akter',  'Makeup Artist',        'fa-magic-wand-sparkles', '7+ years'],
            ];
            foreach ($team as $i => $m):
            ?>
            <div class="glass-card p-6 text-center fade-in" style="transition-delay:<?= $i * 0.1 ?>s">
                <div class="w-20 h-20 bg-gradient-to-br from-pink-300 to-pink-600 rounded-full mx-auto flex items-center justify-center mb-4 shadow-lg shadow-pink-200">
                    <i class="fa-solid <?= $m[2] ?> text-white text-2xl"></i>
                </div>
                <h3 class="font-playfair font-bold text-pink-900 text-lg"><?= $m[0] ?></h3>
                <p class="text-pink-500 text-sm mt-1"><?= $m[1] ?></p>
                <span class="badge-pink text-xs mt-3 inline-block"><?= $m[3] ?> experience</span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
