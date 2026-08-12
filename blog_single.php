<?php
require_once 'config/db.php';

$slug = $_GET['slug'] ?? '';
if (empty($slug)) {
    header('Location: blog.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM blogs WHERE slug = ? AND is_active = 1");
$stmt->execute([$slug]);
$blog = $stmt->fetch();

if (!$blog) {
    header('Location: blog.php');
    exit;
}

$pageTitle = ($blog['meta_title'] ?: $blog['title']) . ' – Adonia Beauty Salon';
$pageDesc  = $blog['meta_description'] ?: substr(strip_tags($blog['content']), 0, 160);
require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>

<!-- ===== BLOG SINGLE HEADER ===== -->
<div class="pt-32 pb-12 px-4 max-w-4xl mx-auto">
    <a href="blog" class="inline-flex items-center gap-2 text-pink-500 hover:text-pink-700 font-medium mb-8 transition-colors">
        <i class="fa-solid fa-arrow-left"></i> Back to Blog
    </a>
    <div class="text-center mb-10">
        <h1 class="font-playfair text-4xl md:text-5xl font-bold text-pink-900 leading-tight mb-4"><?= htmlspecialchars($blog['title']) ?></h1>
        <div class="flex items-center justify-center gap-4 text-pink-500 text-sm">
            <span><i class="fa-regular fa-calendar me-1"></i> <?= date('M d, Y', strtotime($blog['created_at'])) ?></span>
            <span>•</span>
            <span><i class="fa-regular fa-user me-1"></i> Adonia Experts</span>
        </div>
    </div>
</div>

<!-- ===== FEATURED IMAGE ===== -->
<?php if ($blog['image']): ?>
<div class="max-w-5xl mx-auto px-4 mb-16">
    <div class="rounded-3xl overflow-hidden shadow-2xl shadow-pink-100 h-[300px] md:h-[500px]">
        <img src="<?= htmlspecialchars($blog['image']) ?>" class="w-full h-full object-cover">
    </div>
</div>
<?php endif; ?>

<!-- ===== POST CONTENT ===== -->
<div class="max-w-3xl mx-auto px-4 pb-24">
    <div class="blog-content prose prose-pink max-w-none text-pink-900/80 leading-relaxed text-lg">
        <?= $blog['content'] ?>
    </div>
    
    <!-- Share Section -->
    <div class="mt-16 pt-10 border-t border-pink-100">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-6">
            <h3 class="font-playfair font-bold text-pink-900 italic">"Glow from within, and let your confidence shine."</h3>
            <div class="flex items-center gap-3">
                <span class="text-sm text-pink-400 font-medium">Share:</span>
                <a href="#" class="w-10 h-10 rounded-full border border-pink-100 flex items-center justify-center text-pink-500 hover:bg-pink-500 hover:text-white transition-all"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" class="w-10 h-10 rounded-full border border-pink-100 flex items-center justify-center text-pink-500 hover:bg-pink-500 hover:text-white transition-all"><i class="fa-brands fa-whatsapp"></i></a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
