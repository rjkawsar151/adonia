<?php
$pageTitle = 'Adonia Beauty Salon – Women\'s Parlour in Bashundhara R/A';
$pageDesc  = 'Adonia Beauty Salon – Premium women\'s parlour in Bashundhara R/A, Dhaka. Hair, Skin, Nails, Makeup & Spa services. Book your appointment today!';
require_once 'includes/header.php';
require_once 'includes/navbar.php';
require_once 'config/db.php';

// Fetch service categories (6)
$catStmt = $pdo->query("SELECT * FROM service_categories WHERE is_active = 1 LIMIT 6");
$categories = $catStmt->fetchAll();

// Fetch gallery (latest 8)
$galleryStmt = $pdo->query("SELECT * FROM gallery WHERE is_active = 1 ORDER BY created_at DESC LIMIT 8");
$galleryItems = $galleryStmt->fetchAll();

// Fetch active offers for carousel
$activeOffers = $pdo->query("SELECT * FROM offers WHERE is_active = 1 ORDER BY created_at DESC")->fetchAll();

// Fetch testimonials
$testStmt = $pdo->query("SELECT * FROM testimonials WHERE is_active = 1 ORDER BY created_at DESC LIMIT 5");
$testimonials = $testStmt->fetchAll();

// Fetch services for booking dropdown
$servicesStmt = $pdo->query("SELECT id, name FROM services WHERE is_active = 1 ORDER BY name");
$allServices = $servicesStmt->fetchAll();
?>

<!-- WhatsApp Float -->
<?php $wa = getSetting($pdo, 'whatsapp'); ?>
<a href="https://wa.me/<?= preg_replace('/\D/', '', $wa) ?>" target="_blank" class="whatsapp-float" title="Chat on WhatsApp">
    <i class="fa-brands fa-whatsapp text-white text-2xl"></i>
</a>


<!-- ===== HERO SECTION ===== -->
<section id="hero" class="hero-bg min-h-screen flex items-center relative overflow-hidden">
    <!-- Decorative blobs -->
    <div class="hero-blob w-96 h-96 bg-pink-300/50 top-10 right-0"></div>
    <div class="hero-blob w-72 h-72 bg-rose-200/60 bottom-20 left-10" style="animation-delay: 3s;"></div>
    <div class="hero-blob w-48 h-48 bg-pink-400/40 top-1/2 right-1/4" style="animation-delay: 6s;"></div>

    <!-- Decorative circles -->
    <div class="absolute top-20 right-10 w-32 h-32 rounded-full border-4 border-pink-300/30 opacity-60"></div>
    <div class="absolute bottom-32 right-20 w-20 h-20 rounded-full border-2 border-pink-400/30"></div>
    <div class="absolute top-1/3 left-5 w-16 h-16 rounded-full bg-pink-200/40 blur-sm"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-20 pt-32">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- Left: Content -->
            <div class="text-center lg:text-left">
                <div class="inline-flex items-center gap-2 glass px-4 py-2 rounded-full mb-6">
                    <span class="text-pink-500 text-sm">✦</span>
                    <span class="text-pink-700 font-medium text-sm">Welcome to Adonia Beauty Salon</span>
                    <span class="text-pink-500 text-sm">✦</span>
                </div>
                <h1 class="section-title mb-4 fade-in">
                    Where Beauty<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-pink-500 to-pink-800">Meets Elegance</span>
                </h1>
                <p class="text-pink-800/70 text-lg leading-relaxed mb-8 fade-in max-w-lg mx-auto lg:mx-0" style="transition-delay:0.2s">
                    Discover a sanctuary of beauty at Bashundhara R/A, Dhaka. We offer premium hair, skin, nail, makeup & spa services designed exclusively for women.
                </p>
                <div class="flex flex-wrap gap-4 justify-center lg:justify-start fade-in" style="transition-delay:0.3s">
                    <a href="book" class="btn-primary text-base">
                        <i class="fa-regular fa-calendar-check"></i> Book Appointment
                    </a>
                    <a href="services" class="btn-outline text-base">
                        <i class="fa-solid fa-list"></i> Our Services
                    </a>
                    <a href="offers" class="btn-outline text-base">
                        <i class="fa-solid fa-tag"></i> Offers
                    </a>
                </div>

                <!-- Quick Stats -->
                <div class="flex gap-8 mt-12 justify-center lg:justify-start fade-in" style="transition-delay:0.4s">
                    <div class="text-center">
                        <div class="section-title text-3xl" data-counter>500</div>
                        <p class="text-pink-600/70 text-xs mt-1">Happy Clients</p>
                    </div>
                    <div class="w-px bg-pink-300/50"></div>
                    <div class="text-center">
                        <div class="section-title text-3xl" data-counter>100</div>
                        <p class="text-pink-600/70 text-xs mt-1">Services</p>
                    </div>
                    <div class="w-px bg-pink-300/50"></div>
                    <div class="text-center">
                        <div class="section-title text-3xl" data-counter>5</div>
                        <p class="text-pink-600/70 text-xs mt-1">Years of Excellence</p>
                    </div>
                </div>
            </div>

            <!-- Right: Image & Glassmorphic Info Card -->
            <div class="flex justify-center lg:justify-end fade-in-right relative mt-16 lg:mt-0">
                <div class="relative w-full max-w-md">
                    <!-- Main Hero Image -->
                    <div class="rounded-3xl overflow-hidden shadow-2xl relative z-10 border-4 border-white/50">
                        <img src="assets/images/interior/executiveLaounge.png" alt="Adonia Salon Interior" class="w-full h-[450px] object-cover transform hover:scale-105 transition-transform duration-700">
                        <!-- Gradient overlay for better contrast -->
                        <div class="absolute inset-0 bg-gradient-to-t from-pink-900/50 via-transparent to-transparent pointer-events-none"></div>
                    </div>
                    
                    <!-- Decorative back glow -->
                    <div class="absolute -top-6 -right-6 w-40 h-40 bg-rose-300 rounded-full mix-blend-multiply filter blur-2xl opacity-60 animate-blob"></div>
                    <div class="absolute -bottom-8 -left-8 w-40 h-40 bg-pink-300 rounded-full mix-blend-multiply filter blur-2xl opacity-60 animate-blob animation-delay-2000"></div>

                    <!-- Overlapping Glass Card -->
                    <div class="absolute -left-4 sm:-left-12 -bottom-10 z-20 glass-card p-5 w-64 shadow-[0_20px_40px_-15px_rgba(236,72,153,0.3)] transform hover:-translate-y-2 transition-transform duration-300">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-pink-400 to-pink-700 flex items-center justify-center flex-shrink-0 shadow-lg">
                                <i class="fa-solid fa-spa text-white text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-playfair font-bold text-pink-900 leading-tight">Adonia Salon</h3>
                                <p class="text-pink-500 text-xs -mt-1 uppercase tracking-wider">Premium Care</p>
                            </div>
                        </div>
                        <div class="space-y-2 mb-4">
                            <?php foreach (['Hair Care', 'Bridal Makeup', 'Spa & Skin'] as $s): ?>
                            <div class="flex items-center gap-2 glass px-3 py-1.5 rounded-lg bg-white/40">
                                <i class="fa-regular fa-circle-check text-pink-500 text-xs"></i>
                                <span class="text-pink-800 text-xs font-semibold"><?= $s ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <a href="book" class="btn-primary w-full justify-center py-2 text-xs">
                            <i class="fa-solid fa-calendar-check me-1"></i> Book Now
                        </a>
                    </div>
                    
                    <!-- Floating badge -->
                    <div class="absolute -right-6 top-16 z-20 glass-card px-4 py-3 text-center animate-bounce shadow-xl border border-white/60">
                        <div class="flex items-center justify-center gap-1 mb-1">
                            <i class="fa-solid fa-star text-yellow-400 text-xs"></i>
                            <i class="fa-solid fa-star text-yellow-400 text-xs"></i>
                            <i class="fa-solid fa-star text-yellow-400 text-xs"></i>
                            <i class="fa-solid fa-star text-yellow-400 text-xs"></i>
                            <i class="fa-solid fa-star text-yellow-400 text-xs"></i>
                        </div>
                        <p class="text-pink-900 font-bold text-sm">5.0 / 5</p>
                        <p class="text-pink-500 text-[10px] uppercase font-semibold">Top Rated</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== SCROLLING MARQUEE ===== -->
<div class="marquee-container">
    <div class="marquee-content">
        <?php
        $marqueeItems = [
            ['fa-shield-heart', 'Hygiene Focused'],
            ['fa-couch', 'Comfortable Space'],
            ['fa-certificate', 'Expert Stylists'],
            ['fa-award', 'Premium Products'],
            ['fa-clock', 'Timely Service'],
            ['fa-face-smile', 'Happy Clients']
        ];
        // Repeat items to ensure smooth loop
        $displayItems = array_merge($marqueeItems, $marqueeItems, $marqueeItems);
        foreach ($displayItems as $item):
        ?>
        <div class="marquee-item">
            <i class="fa-solid <?= $item[0] ?>"></i>
            <span><?= $item[1] ?></span>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- ===== INTERIOR SHOWCASE (MODERN CUTOUT) ===== -->
<section class="py-24 px-4 sm:px-6 lg:px-8 bg-white relative overflow-hidden">
    <!-- Decorative background elements -->
    <div class="absolute top-0 right-0 w-1/3 h-full bg-pink-50/50 -skew-x-12 translate-x-1/2"></div>
    
    <div class="max-w-7xl mx-auto">
        <div class="grid lg:grid-cols-12 gap-16 items-center">
            <!-- Left: Text Content -->
            <div class="lg:col-span-5 fade-in-left">
                <span class="section-subtitle">Our Sanctuary</span>
                <div class="pink-divider my-3 justify-start"><span>🏢</span></div>
                <h2 class="section-title mb-6">Experience Luxury<br>In Every Corner</h2>
                <p class="section-desc mb-8">
                    Step into a world of elegance and comfort designed exclusively for your relaxation. Our salon is more than just a place for beauty — it's a sanctuary for the modern woman.
                </p>
                
                <div class="space-y-6">
                    <?php
                    $zonesFull = [
                        ['Executive Lounge', 'fa-couch', 'Relax in our premium waiting area.'],
                        ['Makeup Room', 'fa-wand-magic-sparkles', 'Professional space for your dream makeover.'],
                        ['Massage Room', 'fa-spa', 'Serene environment for body and soul.'],
                        ['Mani-Pedi Zone', 'fa-hand-sparkles', 'Our dedicated zone for hand & foot care.']
                    ];
                    foreach ($zonesFull as $z):
                    ?>
                    <div class="flex gap-4 group">
                        <div class="w-12 h-12 rounded-xl bg-pink-50 flex items-center justify-center text-pink-500 group-hover:bg-pink-600 group-hover:text-white transition-all">
                            <i class="fa-solid <?= $z[1] ?>"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-pink-900"><?= $z[0] ?></h4>
                            <p class="text-pink-500 text-sm"><?= $z[2] ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Right: Modern Cutout Images -->
            <div class="lg:col-span-7 relative cutout-wrapper">
                <div class="interior-badge">
                    <span>5.0</span>
                    <span class="text-[10px] uppercase font-normal">Rating</span>
                </div>
                
                <div class="grid grid-cols-12 items-center">
                    <div class="col-span-8 cutout-frame large fade-in">
                        <img src="assets/images/interior/executiveLaounge.png" class="w-full h-full object-cover">
                        <div class="cutout-overlay-text">
                            <p class="text-pink-900 font-bold">Executive Lounge</p>
                            <p class="text-pink-500 text-xs">Premium Waiting Area</p>
                        </div>
                    </div>
                    <div class="col-span-10 col-start-3 -mt-32 cutout-frame small fade-in" style="transition-delay: 0.3s">
                        <img src="assets/images/interior/MakeupRoom.png" class="w-full h-full object-cover">
                        <div class="cutout-overlay-text py-2">
                            <p class="text-pink-900 font-bold text-sm">Modern Makeup Zone</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== FEATURES STRIP (LEGACY/BACKUP) ===== -->
<section class="py-12 bg-gradient-to-r from-pink-600 via-pink-700 to-rose-700 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-1/4 w-64 h-64 bg-white rounded-full blur-3xl"></div>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <?php foreach ([
                ['fa-crown',       'Premium Quality',    'Top-grade products only'],
                ['fa-clock',       'Flexible Timings',   'Sat–Thu 10AM–8PM'],
                ['fa-user-check',  'Expert Stylists',    'Trained professionals'],
                ['fa-shield-heart','Hygienic & Safe',    '100% clean environment'],
            ] as [$icon, $title, $desc]): ?>
            <div class="text-center text-white fade-in">
                <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i class="fa-solid <?= $icon ?> text-xl"></i>
                </div>
                <h3 class="font-semibold text-base mb-1"><?= $title ?></h3>
                <p class="text-pink-200 text-xs"><?= $desc ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if (!empty($activeOffers)): ?>
<!-- ===== SPECIAL OFFERS CAROUSEL ===== -->
<section class="py-20 px-4 sm:px-6 lg:px-8 relative overflow-hidden offers-carousel-section">
    <!-- Animated background -->
    <div class="absolute inset-0" style="background: linear-gradient(135deg, #4a0e29 0%, #880E4F 50%, #C2185B 100%);"></div>
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-10 left-1/4 w-96 h-96 bg-pink-200 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-10 right-1/4 w-64 h-64 bg-rose-200 rounded-full blur-3xl animate-pulse" style="animation-delay:2s"></div>
    </div>

    <div class="max-w-7xl mx-auto relative">
        <!-- Section Header -->
        <div class="text-center mb-12 fade-in">
            <span class="inline-block text-pink-200 text-sm font-semibold tracking-widest uppercase mb-2">Limited Time</span>
            <div class="flex items-center justify-center gap-3 my-2">
                <div class="h-px w-16 bg-pink-400/50"></div>
                <span class="text-2xl">🎁</span>
                <div class="h-px w-16 bg-pink-400/50"></div>
            </div>
            <h2 class="font-playfair text-4xl md:text-5xl font-bold text-white mb-3">Special Offers</h2>
            <p class="text-pink-200/80 max-w-xl mx-auto">Exclusive deals crafted for you. Book now before they're gone!</p>
        </div>

        <!-- Swiper Carousel -->
        <div class="swiper offersSwiper fade-in" style="transition-delay:0.2s; padding-bottom: 50px;">
            <div class="swiper-wrapper">
                <?php foreach ($activeOffers as $offer): ?>
                <div class="swiper-slide">
                    <div class="offer-card group" style="background: rgba(255,255,255,0.08); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.15); border-radius: 1.5rem; overflow: hidden; transition: all 0.4s ease;">
                        <!-- Image -->
                        <div class="relative h-52 overflow-hidden">
                            <?php if ($offer['image']): ?>
                                <img src="<?= htmlspecialchars($offer['image']) ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="<?= htmlspecialchars($offer['title']) ?>">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center" style="background: rgba(233,30,140,0.2);">
                                    <i class="fa-solid fa-tag text-5xl text-pink-200"></i>
                                </div>
                            <?php endif; ?>
                            <!-- Offer badge -->
                            <div class="absolute top-4 left-4">
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold" style="background: linear-gradient(135deg, #E91E8C, #C2185B); color: white;">
                                    <i class="fa-solid fa-fire-flame-curved"></i> Hot Deal
                                </span>
                            </div>
                            <!-- Shine overlay -->
                            <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500" style="background: linear-gradient(135deg, transparent 0%, rgba(233,30,140,0.15) 100%);"></div>
                        </div>
                        <!-- Content -->
                        <div class="p-6">
                            <h3 class="font-playfair text-xl font-bold text-white mb-3 group-hover:text-pink-200 transition-colors">
                                <a href="offer_details?id=<?= $offer['id'] ?>" target="_blank" class="hover:underline">
                                    <?= htmlspecialchars($offer['title']) ?>
                                </a>
                            </h3>
                            <p class="text-pink-200/75 text-sm leading-relaxed mb-6 line-clamp-3"><?= htmlspecialchars($offer['description']) ?></p>
                            <a href="book?offer=<?= urlencode($offer['title']) ?>" 
                               class="inline-flex items-center justify-center gap-2 w-full py-3 px-6 rounded-xl font-semibold text-sm transition-all duration-300"
                               style="background: linear-gradient(135deg, #E91E8C, #C2185B); color: white; box-shadow: 0 4px 20px rgba(233,30,140,0.4);"
                               onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 30px rgba(233,30,140,0.6)';"
                               onmouseout="this.style.transform=''; this.style.boxShadow='0 4px 20px rgba(233,30,140,0.4)';">
                                <i class="fa-regular fa-calendar-check"></i> Book This Offer
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <!-- Navigation -->
            <div class="swiper-button-next offers-swiper-next"></div>
            <div class="swiper-button-prev offers-swiper-prev"></div>
            <!-- Pagination -->
            <div class="swiper-pagination offers-swiper-pagination"></div>
        </div>
    </div>
</section>

<script>
// Initialize Offers Swiper after DOM loads
document.addEventListener('DOMContentLoaded', function() {
    new Swiper('.offersSwiper', {
        loop: true,
        autoplay: {
            delay: 3500,
            disableOnInteraction: false,
        },
        speed: 800,
        grabCursor: true,
        centeredSlides: false,
        slidesPerView: 1,
        spaceBetween: 24,
        navigation: {
            nextEl: '.offers-swiper-next',
            prevEl: '.offers-swiper-prev',
        },
        pagination: {
            el: '.offers-swiper-pagination',
            clickable: true,
        },
        breakpoints: {
            640:  { slidesPerView: 2, spaceBetween: 20 },
            1024: { slidesPerView: 3, spaceBetween: 24 },
        }
    });
});
</script>
<?php endif; ?>

<!-- ===== FEATURED SERVICES ===== -->
<section class="py-20 px-4 sm:px-6 lg:px-8 bg-pink-50/30">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-14 fade-in">
            <span class="section-subtitle">What We Offer</span>
            <div class="pink-divider my-3"><span>🌸</span></div>
            <h2 class="section-title">Our Featured Services</h2>
            <p class="section-desc text-center mx-auto mt-4">From hair transformations to flawless skin — experience luxury beauty services tailored just for you.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($categories as $i => $cat): ?>
            <div class="glass-card p-8 text-center fade-in group" style="transition-delay:<?= $i * 0.1 ?>s">
                <div class="w-20 h-20 bg-gradient-to-br from-pink-400 to-pink-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-xl shadow-pink-200 transition-transform group-hover:rotate-12 group-hover:scale-110">
                    <i class="fa-solid <?= htmlspecialchars($cat['icon']) ?> text-white text-3xl"></i>
                </div>
                <h3 class="font-playfair text-2xl font-bold text-pink-900 mb-4"><?= htmlspecialchars($cat['name']) ?></h3>
                <p class="text-pink-600 text-sm mb-6">Expert treatments and professional care for your <?= strtolower($cat['name']) ?> needs.</p>
                <a href="services#<?= strtolower(str_replace(' ', '-', $cat['name'])) ?>" class="btn-primary w-full justify-center py-3">
                    Explore Services
                </a>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-10">
            <a href="services" class="btn-outline">
                <i class="fa-solid fa-th-large"></i> See All Services
            </a>
        </div>
    </div>
</section>

<!-- ===== ABOUT STRIP ===== -->
<section class="py-20 bg-white relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-10 right-10 w-64 h-64 bg-pink-200 rounded-full blur-3xl"></div>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="grid lg:grid-cols-2 gap-14 items-center">
            <div class="fade-in-left">
                <span class="section-subtitle">Our Story</span>
                <div class="pink-divider my-3 justify-start"><span>💄</span></div>
                <h2 class="section-title mb-6">Beautifully Crafted<br>Just for Women</h2>
                <p class="section-desc mb-6">
                    Adonia Beauty Salon was founded with a single vision — to create a luxurious, welcoming sanctuary where women come to look and feel their absolute best. Located in the heart of Bashundhara R/A, Dhaka, we blend elegance with expertise.
                </p>
                <div class="grid grid-cols-2 gap-4 mb-8">
                    <?php foreach ([
                        ['fa-award',        'Expert Team',       'Certified stylists'],
                        ['fa-leaf',         'Natural Products',  'Skin-friendly formulas'],
                        ['fa-smile',        'Client First',      'Your satisfaction matters'],
                        ['fa-gem',          'Premium Experience','Luxury at every step'],
                    ] as [$icon, $title, $sub]): ?>
                    <div class="glass-card p-4 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-pink-400 to-pink-600 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid <?= $icon ?> text-white text-sm"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-pink-800 text-sm"><?= $title ?></p>
                            <p class="text-pink-500 text-xs"><?= $sub ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <a href="about" class="btn-primary">
                    <i class="fa-solid fa-circle-info"></i> Learn More About Us
                </a>
            </div>
            <div class="fade-in-right">
                <div class="relative p-6">
                    <!-- Modern glass element -->
                    <div class="glass-card p-10 text-center border-2 border-pink-100/50">
                        <?php 
                        $siteIcon = getSetting($pdo, 'site_icon') ?: getSetting($pdo, 'site_logo');
                        if ($siteIcon): ?>
                            <div class="w-32 h-32 mx-auto mb-6 flex items-center justify-center">
                                <img src="<?= htmlspecialchars($siteIcon) ?>" alt="Adonia Salon Icon" class="w-full h-full object-contain">
                            </div>
                        <?php else: ?>
                            <div class="w-32 h-32 bg-gradient-to-br from-pink-300 to-pink-600 rounded-full mx-auto flex items-center justify-center mb-6 shadow-2xl shadow-pink-300/50">
                                <i class="fa-solid fa-spa text-white text-5xl animate-pulse"></i>
                            </div>
                        <?php endif; ?>
                        <h3 class="font-playfair text-2xl font-bold text-pink-900 mb-2">Adonia Beauty Salon</h3>
                        <p class="text-pink-600 text-sm mb-6">Established & Trusted since 2019</p>
                        <div class="grid grid-cols-3 gap-4 mb-6">
                            <?php foreach ([['5+','Years'], ['500+','Clients'], ['100+','Services']] as [$num, $label]): 
                                preg_match('/(\d+)(.*)/', $num, $matches);
                                $target = $matches[1] ?? 0;
                                $suffix = $matches[2] ?? '';
                            ?>
                            <div class="glass py-3 rounded-xl border-pink-100">
                                <p class="font-playfair font-bold text-xl text-pink-700" data-counter data-target="<?= $target ?>" data-suffix="<?= htmlspecialchars($suffix) ?>">0<?= htmlspecialchars($suffix) ?></p>
                                <p class="text-pink-500 text-xs uppercase"><?= $label ?></p>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="stars text-xl mb-1">★★★★★</div>
                        <p class="text-pink-400 text-xs font-medium uppercase tracking-tighter">Premium Rated Salon</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== GALLERY STRIP ===== -->
<?php if (!empty($galleryItems)): ?>
<section class="py-20 px-4 sm:px-6 lg:px-8 bg-pink-50/20">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-14 fade-in">
            <span class="section-subtitle">Our Gallery</span>
            <div class="pink-divider my-3"><span>📸</span></div>
            <h2 class="section-title">Our Beautiful Work</h2>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            <?php foreach ($galleryItems as $i => $item): ?>
            <div class="relative overflow-hidden rounded-2xl group fade-in" style="transition-delay:<?= $i * 0.06 ?>s; aspect-ratio:1">
                <img src="<?= htmlspecialchars($item['image_path']) ?>"
                     alt="<?= htmlspecialchars($item['caption'] ?? 'Gallery') ?>"
                     data-lightbox data-caption="<?= htmlspecialchars($item['caption'] ?? '') ?>"
                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-pink-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4 pointer-events-none">
                    <p class="text-white text-sm font-medium"><?= htmlspecialchars($item['caption'] ?? '') ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-10">
            <a href="gallery" class="btn-outline">
                <i class="fa-solid fa-images"></i> View Full Gallery
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ===== TESTIMONIALS (SWIPER CAROUSEL) ===== -->
<?php if (!empty($testimonials)): ?>
<section class="py-20 bg-gradient-to-br from-pink-700 via-pink-800 to-rose-800 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-pink-200 rounded-full blur-3xl"></div>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="text-center mb-14 fade-in">
            <span class="text-pink-300 uppercase tracking-widest text-sm font-semibold">Client Love</span>
            <div class="pink-divider my-3"><span>💬</span></div>
            <h2 class="font-playfair text-4xl font-bold text-white">Guest Reviews</h2>
        </div>

        <!-- Swiper Container -->
        <div class="swiper testimonials-swiper fade-in">
            <div class="swiper-wrapper">
                <?php foreach ($testimonials as $t): ?>
                <div class="swiper-slide h-auto">
                    <div class="glass-dark p-8 rounded-2xl h-full border-pink-400/20 flex flex-col">
                        <div class="stars text-lg mb-4">
                            <?= str_repeat('★', (int)$t['rating']) ?>
                        </div>
                        <p class="text-white/90 text-sm md:text-base leading-relaxed mb-6 italic flex-grow">"<?= htmlspecialchars($t['review']) ?>"</p>
                        <div class="flex items-center gap-4 pt-4 border-t border-white/10">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-pink-300 to-pink-500 flex items-center justify-center font-bold text-white text-xl">
                                <?= strtoupper(substr($t['client_name'], 0, 1)) ?>
                            </div>
                            <div>
                                <p class="text-white font-semibold text-base"><?= htmlspecialchars($t['client_name']) ?></p>
                                <p class="text-pink-300 text-xs uppercase tracking-wider"><?= htmlspecialchars($t['service'] ?? 'Salon Guest') ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <!-- Pagination -->
            <div class="swiper-pagination"></div>
            <!-- Navigation buttons (Optional - hidden on mobile) -->
            <div class="swiper-button-next hidden md:flex"></div>
            <div class="swiper-button-prev hidden md:flex"></div>
        </div>

        <div class="text-center mt-12 fade-in">
            <a href="https://share.google/fDS2agh4093tWEpUB" class="btn-outline border-white text-white hover:bg-white hover:text-pink-700">
                <i class="fa-solid fa-comments me-2"></i> See All Reviews
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ===== BOOKING CTA SECTION ===== -->
<section class="py-24 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        <div class="glass-card p-10 text-center fade-in border-2 border-pink-100">
            <div class="w-20 h-20 bg-gradient-to-br from-pink-400 to-pink-600 rounded-full flex items-center justify-center mx-auto mb-6 shadow-xl shadow-pink-200 animate-bounce">
                <i class="fa-regular fa-calendar-check text-white text-3xl"></i>
            </div>
            <h2 class="section-title mb-4">Ready for Your Glow-Up?</h2>
            <p class="section-desc mx-auto mb-8">Book your appointment today and let our experts create your perfect look. Experienced, professional, and hygiene-conscious.</p>
            <div class="flex flex-wrap gap-4 justify-center">
                <a href="book" class="btn-primary text-lg py-3.5 px-8">
                    <i class="fa-regular fa-calendar-check"></i> Book Appointment
                </a>
                <a href="tel:+8801770060031" class="btn-outline text-lg py-3.5 px-8 bg-white">
                    <i class="fa-solid fa-phone"></i> Call Us Now
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
