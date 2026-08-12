<?php
$pageTitle = 'Special Offers – Adonia Beauty Salon';
require_once 'includes/header.php';
require_once 'includes/navbar.php';
require_once 'config/db.php';

$offers = $pdo->query("SELECT * FROM offers WHERE is_active = 1 ORDER BY created_at DESC")->fetchAll();
?>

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
                        <span class="text-pink-900">Special Offers</span>
                    </div>
                </li>
            </ol>
        </nav>
        <span class="section-subtitle fade-in">Limited Time</span>
        <div class="pink-divider my-3 fade-in"><span>🎁</span></div>
        <h1 class="section-title fade-in" style="transition-delay:0.1s">Special Offers</h1>
        <p class="section-desc mx-auto mt-4 fade-in" style="transition-delay:0.2s">Treat yourself with our exclusive beauty packages and seasonal discounts. Beauty shouldn't break the bank.</p>
    </div>
</section>

<!-- Offers Grid -->
<section class="py-16 px-4 sm:px-6 lg:px-8 bg-white/30">
    <div class="max-w-7xl mx-auto">
        <?php if (empty($offers)): ?>
            <div class="text-center py-20 glass-card max-w-lg mx-auto">
                <i class="fa-solid fa-gift text-6xl text-pink-200 mb-4 block"></i>
                <h2 class="text-2xl font-playfair text-pink-900 font-bold mb-2">No active offers right now</h2>
                <p class="text-pink-500">Check back soon for exciting new deals! 🌸</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($offers as $i => $o): ?>
                <div class="offer-card glass-card flex flex-col h-full fade-in" style="transition-delay:<?= ($i % 6) * 0.1 ?>s">
                    <div class="relative h-64 overflow-hidden rounded-t-2xl">
                        <?php if ($o['image']): ?>
                            <img src="<?= htmlspecialchars($o['image']) ?>" alt="<?= htmlspecialchars($o['title']) ?>" class="w-full h-full object-cover transition-transform duration-700 hover:scale-110">
                        <?php else: ?>
                            <div class="w-full h-full bg-pink-100 flex items-center justify-center text-pink-300">
                                <i class="fa-solid fa-gift text-5xl"></i>
                            </div>
                        <?php endif; ?>
                        <div class="absolute top-4 right-4">
                            <span class="bg-pink-600 text-white text-[10px] uppercase font-bold px-3 py-1 rounded-full shadow-lg">Active Now</span>
                        </div>
                    </div>
                    <div class="p-6 flex flex-col flex-1">
                        <h3 class="font-playfair text-xl font-bold text-pink-900 mb-3"><?= htmlspecialchars($o['title']) ?></h3>
                        <p class="text-pink-700/70 text-sm leading-relaxed mb-6 flex-1 line-clamp-3">
                            <?= htmlspecialchars($o['description']) ?>
                        </p>
                        <a href="offer_details?id=<?= $o['id'] ?>" target="_blank" class="btn-primary w-full justify-center text-sm py-2.5">
                            Explore Offer <i class="fa-solid fa-arrow-right ms-2 text-xs"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
