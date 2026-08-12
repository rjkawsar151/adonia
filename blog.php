<?php
$pageTitle = 'Blog – Adonia Beauty Salon';
$pageDesc  = 'Beauty tips, salon news, and lifestyle updates from Adonia Beauty Salon. Stay updated with the latest trends.';
require_once 'includes/header.php';
require_once 'includes/navbar.php';
require_once 'config/db.php';

// Fetch all active blogs
$blogs = $pdo->query("SELECT * FROM blogs WHERE is_active = 1 ORDER BY created_at DESC")->fetchAll();
?>

<!-- ===== BLOG HEADER ===== -->
<section class="pt-32 pb-16 px-4 bg-gradient-to-br from-pink-50 to-white">
    <div class="max-w-7xl mx-auto text-center">
        <h1 class="font-playfair text-5xl font-bold text-pink-900 mb-4">Our Blog</h1>
        <p class="text-pink-600 max-w-2xl mx-auto">Discover beauty secrets, expert tips, and the latest trends from our professional stylists and therapists.</p>
        <div class="pink-divider mt-6 mx-auto"><span>🌸</span></div>
    </div>
</section>

<!-- ===== BLOG LIST ===== -->
<section class="py-20 px-4 sm:px-6 lg:px-8 bg-white">
    <div class="max-w-7xl mx-auto">
        <?php if (empty($blogs)): ?>
            <div class="text-center py-20">
                <i class="fa-solid fa-newspaper text-pink-100 text-6xl mb-4"></i>
                <p class="text-gray-400 italic">No blog posts available at the moment. Please check back later!</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                <?php foreach ($blogs as $i => $b): ?>
                <article class="group fade-in" style="transition-delay: <?= $i * 0.1 ?>s">
                    <div class="glass-card overflow-hidden">
                        <!-- Image Container -->
                        <div class="relative h-64 overflow-hidden">
                            <?php if ($b['image']): ?>
                                <img src="<?= htmlspecialchars($b['image']) ?>" alt="<?= htmlspecialchars($b['title']) ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            <?php else: ?>
                                <div class="w-full h-full bg-pink-100 flex items-center justify-center">
                                    <i class="fa-solid fa-image text-pink-200 text-4xl"></i>
                                </div>
                            <?php endif; ?>
                            <div class="absolute top-4 right-4 glass-nav px-3 py-1 rounded-full text-[10px] font-bold text-pink-700 uppercase tracking-widest">
                                <?= date('M d, Y', strtotime($b['created_at'])) ?>
                            </div>
                        </div>
                        
                        <!-- Content -->
                        <div class="p-6">
                            <h2 class="font-playfair text-2xl font-bold text-pink-900 mb-3 group-hover:text-pink-600 transition-colors">
                                <a href="blog_single?slug=<?= $b['slug'] ?>"><?= htmlspecialchars($b['title']) ?></a>
                            </h2>
                            <p class="text-pink-700/70 text-sm line-clamp-3 mb-6">
                                <?= strip_tags($b['content']) ?>
                            </p>
                            <a href="blog_single?slug=<?= $b['slug'] ?>" class="inline-flex items-center gap-2 text-pink-600 font-bold text-sm group-hover:gap-3 transition-all">
                                Read Full Article <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
