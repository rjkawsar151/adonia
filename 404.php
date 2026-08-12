<?php
// Set the 404 response header
header("HTTP/1.1 404 Not Found");

$pageTitle = 'Page Not Found – Adonia Beauty Salon';
require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>

<!-- Main Container -->
<section class="min-h-[75vh] flex items-center justify-center py-16 px-4 relative overflow-hidden">
    <!-- Decorative background blobs -->
    <div class="hero-blob w-80 h-80 bg-pink-300/30 -top-10 -left-10"></div>
    <div class="hero-blob w-72 h-72 bg-rose-200/40 -bottom-10 -right-10" style="animation-delay: 2s;"></div>
    
    <div class="max-w-xl w-full text-center relative z-10 fade-in">
        
        <!-- Large visual icon (uploaded icon/logo or fallback spa icon) -->
        <?php 
        $siteIcon = getSetting($pdo, 'site_icon') ?: getSetting($pdo, 'site_logo');
        if ($siteIcon): ?>
            <div class="w-28 h-28 mx-auto mb-8 mt-[50px] flex items-center justify-center">
                <img src="<?= htmlspecialchars($siteIcon) ?>" alt="Adonia Salon Icon" class="w-full h-full object-contain">
            </div>
        <?php else: ?>
            <div class="w-28 h-28 bg-gradient-to-br from-pink-100 to-pink-200/50 rounded-full flex items-center justify-center mx-auto mb-8 mt-[50px] shadow-xl shadow-pink-100">
                <i class="fa-solid fa-spa text-pink-500 text-5xl animate-spin-slow"></i>
            </div>
        <?php endif; ?>
        
        <!-- Heading & Message -->
        <h1 class="font-playfair text-6xl font-bold text-pink-900 mb-4">404</h1>
        <h2 class="font-playfair text-2xl font-semibold text-pink-850 mb-3">Page Not Found</h2>
        <div class="pink-divider my-4"><span>✨</span></div>
        <p class="text-pink-700/80 text-sm sm:text-base leading-relaxed mb-10 max-w-md mx-auto">
            Oops! The page you are looking for might have been moved, renamed, or is temporarily unavailable. Let us help you find your way back to beauty!
        </p>
        
        <!-- Quick Links Grid -->
        <div class="grid grid-cols-2 gap-3 mb-10 max-w-sm mx-auto">
            <a href="/" class="glass hover:bg-pink-150 text-pink-800 font-medium py-3 px-4 rounded-2xl text-xs sm:text-sm transition-all border border-pink-200/40 shadow-sm flex items-center justify-center gap-2">
                <i class="fa-solid fa-house text-pink-500"></i> Home
            </a>
            <a href="services" class="glass hover:bg-pink-150 text-pink-800 font-medium py-3 px-4 rounded-2xl text-xs sm:text-sm transition-all border border-pink-200/40 shadow-sm flex items-center justify-center gap-2">
                <i class="fa-solid fa-list text-pink-500"></i> Services
            </a>
            <a href="offers" class="glass hover:bg-pink-150 text-pink-800 font-medium py-3 px-4 rounded-2xl text-xs sm:text-sm transition-all border border-pink-200/40 shadow-sm flex items-center justify-center gap-2">
                <i class="fa-solid fa-gift text-pink-500"></i> Offers
            </a>
            <a href="contact" class="glass hover:bg-pink-150 text-pink-800 font-medium py-3 px-4 rounded-2xl text-xs sm:text-sm transition-all border border-pink-200/40 shadow-sm flex items-center justify-center gap-2">
                <i class="fa-solid fa-paper-plane text-pink-500"></i> Contact
            </a>
        </div>
        
        <!-- Main CTA Button -->
        <a href="book" class="btn-primary inline-flex items-center gap-2 text-base shadow-xl shadow-pink-200 py-3.5 px-8">
            <i class="fa-regular fa-calendar-check text-lg"></i> Book Appointment Now
        </a>
        
    </div>
</section>

<!-- Custom slow spinning animation for the spa icon -->
<style>
@keyframes spin-slow {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
.animate-spin-slow {
    animation: spin-slow 12s linear infinite;
}
</style>

<?php require_once 'includes/footer.php'; ?>
