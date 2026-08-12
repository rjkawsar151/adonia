<?php
$pageTitle = 'Gallery – Adonia Beauty Salon';
require_once 'includes/header.php';
require_once 'includes/navbar.php';
require_once 'config/db.php';

// Regular gallery
$gallery = $pdo->query("SELECT *, 'Admin' as publisher, created_at as date FROM gallery WHERE is_active = 1")->fetchAll();

// Approved user images
$userImages = $pdo->query("SELECT image_path, title, caption, publisher_name as publisher, created_at as date FROM user_images WHERE is_approved = 1")->fetchAll();

// Merge and sort
$allGallery = array_merge($gallery, $userImages);
usort($allGallery, function($a, $b) {
    return strtotime($b['date']) - strtotime($a['date']);
});
$wa = getSetting($pdo, 'whatsapp');
?>
<a href="https://wa.me/<?= preg_replace('/\D/', '', $wa) ?>" target="_blank" class="whatsapp-float">
    <i class="fa-brands fa-whatsapp text-white text-2xl"></i>
</a>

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
                        <span class="text-pink-900">Gallery</span>
                    </div>
                </li>
            </ol>
        </nav>
        <span class="section-subtitle fade-in">Our Portfolio</span>
        <div class="pink-divider my-3 fade-in"><span>📸</span></div>
        <h1 class="section-title fade-in">Our Beautiful Work</h1>
        <p class="section-desc mx-auto mt-4 fade-in">Browse through our collection of stunning transformations and treatments.</p>
    </div>
</section>

<section class="py-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <?php if (empty($gallery)): ?>
        <div class="text-center py-20">
            <div class="w-20 h-20 bg-pink-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-images text-pink-400 text-3xl"></i>
            </div>
            <h3 class="font-playfair text-xl text-pink-700 mb-2">Gallery Coming Soon</h3>
            <p class="text-pink-500 text-sm">We're adding beautiful photos. Check back soon!</p>
        </div>
        <?php else: ?>
        <div class="columns-2 sm:columns-3 lg:columns-4 gap-4 space-y-4">
            <?php foreach ($allGallery as $i => $item): ?>
            <div class="break-inside-avoid fade-in" style="transition-delay:<?= ($i % 8) * 0.06 ?>s">
                <div class="relative overflow-hidden rounded-2xl group glass-card p-0">
                    <img src="<?= htmlspecialchars($item['image_path']) ?>"
                         alt="<?= htmlspecialchars($item['caption'] ?? 'Gallery') ?>"
                         data-lightbox data-caption="<?= htmlspecialchars($item['caption'] ?? '') ?>"
                         class="w-full object-cover transition-transform duration-500 group-hover:scale-110"
                         loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-pink-900/90 via-pink-900/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-4 pointer-events-none">
                        <?php if (!empty($item['title'])): ?>
                        <h4 class="text-white text-base font-bold mb-0.5"><?= htmlspecialchars($item['title']) ?></h4>
                        <?php endif; ?>
                        <?php if (!empty($item['caption'])): ?>
                        <p class="text-pink-100 text-[11px] mb-2 leading-tight"><?= htmlspecialchars($item['caption']) ?></p>
                        <?php endif; ?>
                        <div class="flex items-center justify-between mt-2 pt-2 border-t border-white/20">
                            <?php if (($item['publisher'] ?? 'Admin') !== 'Admin'): ?>
                            <span class="text-[10px] text-pink-100"><i class="fa-solid fa-user me-1"></i> <?= htmlspecialchars($item['publisher']) ?></span>
                            <?php else: ?>
                            <span class="text-[10px] text-pink-100"><i class="fa-solid fa-spa me-1"></i> Adonia Artist</span>
                            <?php endif; ?>
                            <span class="text-[10px] text-pink-100"><?= date('M d, Y', strtotime($item['date'])) ?></span>
                        </div>
                    </div>
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none">
                        <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center mb-12">
                            <i class="fa-solid fa-magnifying-glass-plus text-white text-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- CTA -->
<section class="py-16 px-4 text-center">
    <div class="max-w-2xl mx-auto glass-card p-8 fade-in">
        <h2 class="font-playfair text-2xl font-bold text-pink-900 mb-3">Want This Look for Yourself?</h2>
        <p class="text-pink-600 mb-6 text-sm">Book an appointment and let our experts create your perfect style!</p>
        <a href="book" class="btn-primary">
            <i class="fa-regular fa-calendar-check"></i> Book Appointment
        </a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
