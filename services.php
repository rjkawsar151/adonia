<?php
$pageTitle = 'Our Services – Adonia Beauty Salon';
require_once 'includes/header.php';
require_once 'includes/navbar.php';
require_once 'config/db.php';

$categories = $pdo->query("SELECT * FROM service_categories WHERE is_active = 1 ORDER BY sort_order")->fetchAll();
$services   = $pdo->query("SELECT s.*, sc.name AS cat_name, sc.icon AS cat_icon FROM services s JOIN service_categories sc ON s.category_id = sc.id WHERE s.is_active = 1 ORDER BY sc.sort_order, s.name")->fetchAll();
$wa = getSetting($pdo, 'whatsapp');
?>
<a href="https://wa.me/<?= preg_replace('/\D/', '', $wa) ?>" target="_blank" class="whatsapp-float">
    <i class="fa-brands fa-whatsapp text-white text-2xl"></i>
</a>

<!-- Page Hero -->
<section class="hero-bg py-20 text-center relative overflow-hidden">
    <div class="hero-blob w-64 h-64 bg-pink-300/40 top-0 right-0"></div>
    <div class="hero-blob w-48 h-48 bg-rose-200/40 bottom-0 left-10" style="animation-delay:3s"></div>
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
                        <span class="text-pink-900">Services</span>
                    </div>
                </li>
            </ol>
        </nav>
        <span class="section-subtitle fade-in">What We Offer</span>
        <div class="pink-divider my-3 fade-in"><span>✂️</span></div>
        <h1 class="section-title fade-in" style="transition-delay:0.1s">Our Services</h1>
        <p class="section-desc mx-auto mt-4 fade-in" style="transition-delay:0.2s">Explore our full range of beauty services crafted exclusively for women. Premium quality, every time.</p>
    </div>
</section>

<!-- Search & Filter Container -->
<div class="relative bg-white/80 backdrop-blur-md border-b border-pink-100 py-4 px-4 shadow-sm z-10">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row gap-6 items-center justify-between">
            <!-- Filter Tabs -->
            <div class="flex flex-wrap gap-2 justify-center">
                <button class="filter-tab active" data-cat="all">All Services</button>
                <?php foreach ($categories as $cat): ?>
                <button class="filter-tab" data-cat="<?= $cat['id'] ?>">
                    <i class="fa-solid <?= htmlspecialchars($cat['icon']) ?> me-1"></i>
                    <?= htmlspecialchars($cat['name']) ?>
                </button>
                <?php endforeach; ?>
            </div>
 
            <!-- Search Bar -->
            <div class="relative w-full md:w-80">
                <input type="text" id="serviceSearch" placeholder="Search services..." 
                       class="w-full pl-11 pr-4 py-2.5 bg-pink-50/50 border border-pink-200 rounded-full focus:outline-none focus:ring-2 focus:ring-pink-400 focus:border-transparent transition-all">
                <i class="fa-solid fa-search absolute left-4 top-1/2 -translate-y-1/2 text-pink-400"></i>
            </div>
        </div>
    </div>
</div>

<!-- Services Grid -->
<section class="py-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($services as $i => $svc): ?>
            <div class="service-item glass-card p-6 fade-in" data-cat="<?= $svc['category_id'] ?>" style="transition-delay:<?= ($i % 6) * 0.07 ?>s">
                <div class="flex items-start justify-between mb-4">
                    <div class="service-icon">
                        <i class="fa-solid <?= htmlspecialchars($svc['cat_icon']) ?>"></i>
                    </div>
                    <?php if ($svc['is_featured']): ?>
                    <span class="badge-pink text-xs">⭐ Popular</span>
                    <?php endif; ?>
                </div>
                <span class="badge-pink text-xs mb-3 inline-block"><?= htmlspecialchars($svc['cat_name']) ?></span>
                <h3 class="font-playfair text-lg font-bold text-pink-900 mb-2"><?= htmlspecialchars($svc['name']) ?></h3>
                <p class="text-pink-700/70 text-sm leading-relaxed mb-5"><?= htmlspecialchars($svc['description'] ?? '') ?></p>
                <div class="flex items-center justify-between pt-4 border-t border-pink-100">
                    <span class="price-tag">৳<?= number_format($svc['price'], 0) ?></span>
                    <span class="text-pink-500 text-xs flex items-center gap-1">
                        <i class="fa-regular fa-clock"></i> <?= htmlspecialchars($svc['duration']) ?>
                    </span>
                </div>
                <a href="book?service=<?= $svc['id'] ?>" class="btn-primary w-full justify-center mt-4 text-sm py-2.5">
                    Book This Service
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
