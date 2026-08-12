<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';
$siteName = getSetting($pdo, 'site_name');
$sitePhone = getSetting($pdo, 'site_phone');
$whatsapp  = getSetting($pdo, 'whatsapp');
$currentPage = basename($_SERVER['PHP_SELF']);

$user_pfp = null;
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT profile_image FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user_pfp = $stmt->fetchColumn();
}
?>
<!-- NAVBAR -->
<nav id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-500">
    <div class="glass-nav px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto flex items-center justify-between h-20">
            <!-- Logo -->
            <a href="/" class="flex items-center gap-3 group">
                <div class="w-40 h-25 flex items-center justify-center transition-transform duration-300 overflow-hidden">
                    <?php if ($logo = getSetting($pdo, 'site_logo')): ?>
                        <img src="<?= htmlspecialchars($logo) ?>" alt="<?= htmlspecialchars($siteName) ?>" class="w-full h-full object-contain">
                    <?php else: ?>
                        <i class="fa-solid fa-spa text-pink-600 text-4xl"></i>
                    <?php endif; ?>
                </div>
                <!-- <div>
                    <span class="font-playfair text-3xl font-bold text-pink-700 tracking-wide"><?= htmlspecialchars($siteName) ?></span>
                    <p class="text-sm text-pink-500 font-poppins -mt-1 tracking-widest uppercase">Beauty Salon</p>
                </div> -->
            </a>

            <!-- Desktop Menu -->
            <ul class="hidden md:flex items-center gap-2">
                <?php
                $navLinks = [
                    'index.php'    => ['Home',       '/'],
                    'about.php'    => ['About',      'about'],
                    'services.php' => ['Services',   'services'],
                    'gallery.php'  => ['Gallery',    'gallery'],
                    'offers.php'   => ['Offers',     'offers'],
                    'contact.php'  => ['Contact',    'contact'],
                ];
                foreach ($navLinks as $page => [$label, $url]):
                    $active = ($currentPage === $page || ($page === 'index.php' && $currentPage === 'index.php'));
                ?>
                <li>
                    <a href="<?= $url ?>" class="nav-link px-4 py-2 rounded-full text-sm font-medium transition-all duration-300
                        <?= $active ? 'bg-pink-600 text-white shadow-lg shadow-pink-200' : 'text-pink-800 hover:bg-pink-100 hover:text-pink-700' ?>">
                        <?= $label ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>

            <!-- CTA + Hamburger -->
            <div class="flex items-center gap-3">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="user_dashboard" class="hidden sm:inline-flex items-center gap-2 bg-pink-50 text-pink-700 pr-5 pl-1.5 py-1.5 rounded-full text-sm font-semibold hover:bg-pink-100 transition-all border border-pink-100">
                        <div class="w-9 h-9 rounded-full overflow-hidden bg-pink-200 border-2 border-white shadow-sm flex items-center justify-center">
                            <?php if ($user_pfp): ?>
                                <img src="<?= htmlspecialchars($user_pfp) ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <i class="fa-solid fa-user text-xs text-pink-500"></i>
                            <?php endif; ?>
                        </div>
                        Account
                    </a>
                <?php else: ?>
                    <a href="login" class="hidden lg:inline-flex items-center gap-2 text-pink-700 hover:text-pink-900 font-medium text-sm">
                        Login
                    </a>
                <?php endif; ?>

                <a href="book" class="hidden sm:inline-flex items-center gap-2 bg-gradient-to-r from-pink-500 to-pink-700 text-white px-5 py-2.5 rounded-full text-sm font-semibold shadow-lg hover:shadow-pink-300 hover:scale-105 transition-all duration-300">
                    <i class="fa-regular fa-calendar-check"></i> Book Now
                </a>
                <a href="https://wa.me/<?= preg_replace('/\D/', '', $whatsapp) ?>" target="_blank"
                   class="hidden sm:inline-flex items-center justify-center w-10 h-10 bg-green-500 text-white rounded-full hover:scale-110 transition-transform duration-300 shadow-md">
                    <i class="fa-brands fa-whatsapp text-lg"></i>
                </a>
                <!-- Hamburger -->
                <button id="menuBtn" class="md:hidden w-10 h-10 flex flex-col items-center justify-center gap-1.5 rounded-full bg-pink-100 hover:bg-pink-200 transition-colors mr-5">
                    <span class="hamburger-line w-5 h-0.5 bg-pink-700 transition-all duration-300"></span>
                    <span class="hamburger-line w-5 h-0.5 bg-pink-700 transition-all duration-300"></span>
                    <span class="hamburger-line w-5 h-0.5 bg-pink-700 transition-all duration-300"></span>
                </button>
            </div>
        </div>
 
        <!-- Mobile Menu -->
        <div id="mobileMenu" class="md:hidden hidden border-t border-pink-200/50 py-4">
            <ul class="flex flex-col gap-2 px-2">
                <?php foreach ($navLinks as $page => [$label, $url]): ?>
                <li>
                    <a href="<?= $url ?>" class="block px-4 py-3 rounded-xl text-pink-800 font-medium hover:bg-pink-100 transition-colors">
                        <?= $label ?>
                    </a>
                </li>
                <?php endforeach; ?>
                <?php if (isset($_SESSION['user_id'])): ?>
                <li>
                    <a href="user_dashboard" class="flex items-center gap-3 px-4 py-3 rounded-xl text-pink-800 font-medium hover:bg-pink-100 transition-colors">
                        <div class="w-10 h-10 rounded-full overflow-hidden bg-pink-200 border-2 border-white shadow-sm flex items-center justify-center">
                            <?php if ($user_pfp): ?>
                                <img src="<?= htmlspecialchars($user_pfp) ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <i class="fa-solid fa-user text-sm text-pink-500"></i>
                            <?php endif; ?>
                        </div>
                        Account
                    </a>
                </li>
                <?php else: ?>
                <li>
                    <a href="login" class="block px-4 py-3 rounded-xl text-pink-800 font-medium hover:bg-pink-100 transition-colors">
                        <i class="fa-solid fa-right-to-bracket me-2"></i> Login / Register
                    </a>
                </li>
                <?php endif; ?>
                <li class="mt-2">
                    <a href="book" class="block text-center bg-gradient-to-r from-pink-500 to-pink-700 text-white px-4 py-3 rounded-xl font-semibold">
                        <i class="fa-regular fa-calendar-check me-2"></i> Book Appointment
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
