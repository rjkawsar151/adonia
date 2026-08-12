<?php
$currentAdminPage = basename($_SERVER['PHP_SELF']);
$unreadContacts = 0;
$pendingAppts = 0;
if (isset($pdo)) {
    $unreadContacts = $pdo->query("SELECT COUNT(*) FROM contacts WHERE is_read = 0")->fetchColumn();
    $pendingAppts   = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status = 'pending'")->fetchColumn();
}
?>
<aside class="admin-sidebar flex flex-col overflow-hidden" id="adminSidebar">
    <!-- Logo -->
    <div class="px-6 py-6 border-b border-white/10 flex items-center justify-between sidebar-logo-container relative">
        <a href="dashboard.php" class="flex items-center gap-3 group">
            <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center overflow-hidden flex-shrink-0">
                <?php if (isset($pdo) && ($logo = getSetting($pdo, 'site_logo'))): ?>
                    <img src="../<?= htmlspecialchars($logo) ?>" class="w-full h-full object-contain p-1">
                <?php else: ?>
                    <i class="fa-solid fa-spa text-pink-200 text-lg"></i>
                <?php endif; ?>
            </div>
            <div class="sidebar-logo-text">
                <p class="text-white font-playfair font-bold text-lg leading-none truncate"><?= htmlspecialchars(getSetting($pdo, 'site_name') ?: 'Adonia') ?></p>
                <p class="text-pink-300 text-xs mt-1">Admin Panel</p>
            </div>
        </a>
        <button id="sidebarToggle" class="absolute -right-3 top-6 w-6 h-6 bg-pink-600 rounded-full text-white flex items-center justify-center hover:bg-pink-500 transition-colors z-50">
            <i class="fa-solid fa-chevron-left text-[10px] transition-transform duration-300" id="toggleIcon"></i>
        </button>
    </div>

    <!-- Nav Links (Scrollable Area) -->
    <nav class="py-6 flex-1 overflow-y-auto scrollbar-hide">
        <?php
        $navItems = [
            ['dashboard',    'fa-gauge-high',           'Dashboard', '', 'dashboard'],
            ['appointments', 'fa-calendar-check',       'Appointments', $pendingAppts ? "<span class='sidebar-badge ms-auto bg-yellow-400 text-yellow-900 text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold'>$pendingAppts</span>" : '', 'bookings'],
            ['services',     'fa-scissors',             'Services', '', 'services'],
            ['gallery',      'fa-images',               'Gallery', '', 'gallery'],
            ['user_images',  'fa-user-check',           'User Submissions', '', 'user_images'],
            ['offers',       'fa-tags',                 'Offers', '', 'offers'],
            ['blogs',        'fa-newspaper',            'Blogs', '', 'blogs'],
            ['testimonials', 'fa-star',                 'Testimonials', '', 'testimonials'],
            ['users',        'fa-users',                'Users', '', 'users'],
            ['contacts',     'fa-envelope',             'Contacts', $unreadContacts ? "<span class='sidebar-badge ms-auto bg-pink-400 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold'>$unreadContacts</span>" : '', 'submissions'],
            ['settings',     'fa-gear',                 'Settings', '', 'settings'],
        ];
        foreach ($navItems as [$page, $icon, $label, $badge, $perm]):
            if (!hasPermission($perm) && $perm !== 'dashboard') continue;
            $isActive = $currentAdminPage === $page . '.php';
        ?>
        <a href="<?= $page ?>" class="sidebar-link <?= $isActive ? 'active' : '' ?>">
            <i class="fa-solid <?= $icon ?>"></i>
            <span class="sidebar-text"><?= $label ?></span>
            <?= $badge ?>
        </a>
        <?php endforeach; ?>

        <div class="border-t border-white/10 mt-4 pt-4 mx-4">
            <a href="../" target="_blank" class="sidebar-link">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span class="sidebar-text">View Website</span>
            </a>
            <a href="../ajax/logout_user" class="sidebar-link text-red-300 hover:text-red-200">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span class="sidebar-text">Logout</span>
            </a>
        </div>
    </nav>

    <!-- Admin Info -->
    <div class="mt-auto px-4 py-4 border-t border-white/10 sidebar-admin-container bg-pink-900/50 w-full shrink-0">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-pink-400/30 flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-user text-pink-200 text-sm"></i>
            </div>
            <div class="sidebar-admin-info truncate">
                <p class="text-white text-sm font-medium truncate"><?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?></p>
                <p class="text-pink-300 text-xs"><?= ucwords(str_replace('_', ' ', $_SESSION['user_role'] ?? 'Administrator')) ?></p>
            </div>
        </div>
    </div>
</aside>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('adminSidebar');
    // ... rest of the script ...
    const toggleBtn = document.getElementById('sidebarToggle');
    const toggleIcon = document.getElementById('toggleIcon');
    const contents = document.querySelectorAll('.admin-content');
    
    // Check local storage for preference
    if(localStorage.getItem('sidebarCollapsed') === 'true') {
        sidebar.classList.add('collapsed');
        contents.forEach(c => c.classList.add('expanded'));
        toggleIcon.classList.add('rotate-180');
    }
    
    toggleBtn.addEventListener('click', (e) => {
        e.preventDefault();
        sidebar.classList.toggle('collapsed');
        toggleIcon.classList.toggle('rotate-180');
        contents.forEach(c => c.classList.toggle('expanded'));
        
        // Save preference
        localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
    });
});
</script>
