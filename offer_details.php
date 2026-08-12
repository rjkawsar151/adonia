<?php
require_once 'config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM offers WHERE id = ? AND is_active = 1");
$stmt->execute([$id]);
$offer = $stmt->fetch();

if (!$offer) {
    header('Location: offers');
    exit;
}

// Set dynamic SEO metadata for the page header
$pageTitle = htmlspecialchars($offer['title']) . ' – Special Offer | Adonia Beauty Salon';
$pageDesc  = htmlspecialchars(mb_strimwidth(strip_tags($offer['description']), 0, 160, "..."));

require_once 'includes/header.php';
require_once 'includes/navbar.php';

// Parse description for styled presentation
$paragraphs = preg_split("/(\r?\n){2,}/", $offer['description']);
$parsedParagraphs = [];
$disclaimer = 'Offer valid for a limited time. Prior booking is recommended. Terms and conditions apply.';

foreach ($paragraphs as $para) {
    $para = trim($para);
    if (empty($para)) continue;
    
    // Extract disclaimer/validity line
    if (stripos($para, 'Offer valid') !== false || stripos($para, 'Terms and conditions') !== false) {
        $disclaimer = $para;
        continue;
    }
    
    // Strip raw booking URLs and text pointing to them since we have a prominent call-to-action button
    if (stripos($para, 'Book now') !== false || stripos($para, 'Book your appointment') !== false || preg_match('/https?:\/\/\S+/', $para)) {
        $para = preg_replace('/https?:\/\/\S+/', '', $para);
        $para = trim(preg_replace('/(Book now:?|Book your appointment now:?)/i', '', $para));
        if (empty($para)) continue;
    }
    
    $parsedParagraphs[] = $para;
}

// Extract discount percentage for badge styling
preg_match('/\b\d+%\s*Off\b/i', $offer['title'], $badgeMatches);
$discount = !empty($badgeMatches[0]) ? $badgeMatches[0] : 'Special Price';

// Extract validity day
preg_match('/(Sunday|Monday|Tuesday|Wednesday|Thursday|Friday|Saturday)/i', $offer['title'], $dayMatches);
$validity = !empty($dayMatches[0]) ? 'Every ' . $dayMatches[0] : 'Weekly Promo';

// Generate customized benefits list based on keywords in title
$bullets = [];
$titleLower = strtolower($offer['title']);
if (strpos($titleLower, 'hair') !== false && strpos($titleLower, 'treatment') !== false) {
    $bullets = [
        'Get smoother, shinier, and more manageable hair.',
        'Applies to all permanent hair treatments including Botox, Kerasilk, and Brazilian.',
        'Repairs damaged hair follicles, reduces frizz, and restores strength.',
        'Tailored care and consultation by certified expert stylists.'
    ];
} elseif (strpos($titleLower, 'facial') !== false || strpos($titleLower, 'glow') !== false) {
    $bullets = [
        'Deep skin cleansing, exfoliation, and rejuvenation.',
        'Restores skin hydration and brings out a radiant natural glow.',
        'Specifically targets dullness, acne, dryness, and signs of aging.',
        'Customized facial process using premium, skin-safe products.'
    ];
} elseif (strpos($titleLower, 'color') !== false) {
    $bullets = [
        'Vibrant, long-lasting global color or highlights/balayage.',
        'Personalized consultation to match your skin tone and style.',
        'High-quality, nourishing products to protect hair health.',
        'Flawless grey coverage and shiny, professional finish.'
    ];
} elseif (strpos($titleLower, 'pedicure') !== false || strpos($titleLower, 'manicure') !== false) {
    $bullets = [
        'Complete grooming, nail shaping, and cuticle care.',
        'Relaxing hand and foot massage to improve blood circulation.',
        'Deep cleansing and exfoliation for soft, hydrated skin.',
        'Highest hygiene standards with sterilized tools.'
    ];
} else {
    $bullets = [
        'Exclusive seasonal discount on premium salon services.',
        'Performed by certified, highly experienced beauty artists.',
        'Tailored to your personal beauty goals and preferences.',
        'Relaxing, luxury experience in a comfortable women-only space.'
    ];
}
?>

<!-- Breadcrumbs -->
<div class="max-w-4xl mx-auto px-4 pt-24 mt-6">
    <nav class="flex text-pink-800/60 text-[10px] uppercase font-bold tracking-widest" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2">
            <li class="inline-flex items-center">
                <a href="/" class="hover:text-pink-600 transition-colors">Home</a>
            </li>
            <li>
                <div class="flex items-center">
                    <span class="mx-2">/</span>
                    <a href="offers" class="hover:text-pink-600 transition-colors">Offers</a>
                </div>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <span class="mx-2 text-pink-400">/</span>
                    <span class="text-pink-600 truncate max-w-[150px] sm:max-w-none"><?= htmlspecialchars($offer['title']) ?></span>
                </div>
            </li>
        </ol>
    </nav>
</div>

<!-- Main Layout Container -->
<section class="py-10 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto">
    
    <!-- 1. Image of Offer -->
    <div class="relative w-full h-[300px] sm:h-[400px] overflow-hidden rounded-3xl shadow-xl border-4 border-white/50 mb-8">
        <?php if ($offer['image']): ?>
            <img src="<?= htmlspecialchars($offer['image']) ?>" alt="<?= htmlspecialchars($offer['title']) ?>" class="w-full h-full object-cover">
        <?php else: ?>
            <div class="w-full h-full bg-pink-100 flex items-center justify-center text-pink-300">
                <i class="fa-solid fa-gift text-9xl"></i>
            </div>
        <?php endif; ?>
        <div class="absolute top-4 left-4">
            <span class="bg-gradient-to-r from-pink-500 to-pink-700 text-white text-xs uppercase font-bold px-4 py-2 rounded-full shadow-lg">
                Limited Time Promo
            </span>
        </div>
    </div>

    <!-- 2. Important Info in Grid with Icon -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <!-- Status -->
        <div class="glass-card p-4 flex items-center gap-4 bg-white/70 border border-pink-200/40">
            <div class="w-12 h-12 rounded-full bg-green-50 flex items-center justify-center text-green-500 flex-shrink-0">
                <i class="fa-solid fa-circle-check text-xl"></i>
            </div>
            <div>
                <p class="text-[10px] text-pink-800/60 uppercase font-bold tracking-wider leading-none mb-1">Status</p>
                <p class="text-sm font-extrabold text-pink-900 leading-tight">Active Now</p>
            </div>
        </div>
        
        <!-- Validity -->
        <div class="glass-card p-4 flex items-center gap-4 bg-white/70 border border-pink-200/40">
            <div class="w-12 h-12 rounded-full bg-pink-50 flex items-center justify-center text-pink-500 flex-shrink-0">
                <i class="fa-solid fa-calendar-days text-xl"></i>
            </div>
            <div>
                <p class="text-[10px] text-pink-800/60 uppercase font-bold tracking-wider leading-none mb-1">Validity</p>
                <p class="text-sm font-extrabold text-pink-900 leading-tight"><?= htmlspecialchars($validity) ?></p>
            </div>
        </div>
        
        <!-- Value / Discount -->
        <div class="glass-card p-4 flex items-center gap-4 bg-white/70 border border-pink-200/40">
            <div class="w-12 h-12 rounded-full bg-pink-50 flex items-center justify-center text-pink-500 flex-shrink-0">
                <i class="fa-solid fa-tag text-xl"></i>
            </div>
            <div>
                <p class="text-[10px] text-pink-800/60 uppercase font-bold tracking-wider leading-none mb-1">Discount</p>
                <p class="text-sm font-extrabold text-pink-900 leading-tight"><?= htmlspecialchars($discount) ?></p>
            </div>
        </div>
    </div>

    <!-- 3. Title and Description -->
    <div class="glass-card p-6 sm:p-10 mb-8 bg-white/60 border border-pink-200/50">
        <h1 class="font-playfair text-2xl sm:text-3.5xl font-bold text-pink-900 mb-4 leading-tight">
            <?= htmlspecialchars($offer['title']) ?>
        </h1>
        <div class="pink-divider mb-6 mx-0 justify-start"><span>🌸</span></div>
        
        <div class="text-pink-950/80 text-sm sm:text-base leading-relaxed space-y-4 mb-8">
            <?php foreach ($parsedParagraphs as $para): ?>
                <p><?= nl2br(htmlspecialchars($para)) ?></p>
            <?php endforeach; ?>
        </div>

        <!-- 4. Benefits in Bullet -->
        <div class="mb-8">
            <h3 class="font-playfair text-lg sm:text-xl font-bold text-pink-900 mb-4 border-b border-pink-100 pb-2">
                Key Benefits
            </h3>
            <ul class="space-y-3">
                <?php foreach ($bullets as $bullet): ?>
                <li class="flex items-start text-pink-950/80 text-sm sm:text-base leading-relaxed">
                    <span class="text-pink-500 text-sm me-3 mt-1 flex-shrink-0"><i class="fa-solid fa-circle-check"></i></span>
                    <span><?= htmlspecialchars($bullet) ?></span>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- 5. Disclaimer -->
        <?php if (!empty($disclaimer)): ?>
        <div class="bg-amber-50/50 border border-amber-200/40 rounded-2xl p-4 flex gap-3.5 items-start text-xs sm:text-sm text-amber-800 leading-relaxed">
            <i class="fa-solid fa-triangle-exclamation text-amber-500 text-lg mt-0.5 flex-shrink-0"></i>
            <div>
                <span class="font-bold uppercase tracking-wider block mb-1">Disclaimer / Terms</span>
                <?= htmlspecialchars($disclaimer) ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- 6. Book, Contact Buttons as CTA -->
    <div class="flex flex-col sm:flex-row gap-4 max-w-xl mx-auto">
        <a href="book?offer=<?= urlencode($offer['title']) ?>" class="btn-primary flex-1 justify-center py-4 text-base font-semibold shadow-xl shadow-pink-200 hover:scale-[1.02] transition-transform">
            <i class="fa-regular fa-calendar-check text-lg me-2"></i>Book This Offer
        </a>
        <a href="contact" class="btn-outline flex-1 justify-center py-4 text-base font-semibold">
            <i class="fa-solid fa-envelope me-2"></i>Contact Us
        </a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
