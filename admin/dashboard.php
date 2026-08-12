<?php
require_once '../config/db.php';
require_once '../config/auth.php';
requireAdminLogin();

$adminPageTitle = 'Dashboard';

// Stats
$totalServices     = $pdo->query("SELECT COUNT(*) FROM services WHERE is_active=1")->fetchColumn();
$totalGallery      = $pdo->query("SELECT COUNT(*) FROM gallery WHERE is_active=1")->fetchColumn();
$totalTestimonials = $pdo->query("SELECT COUNT(*) FROM testimonials WHERE is_active=1")->fetchColumn();
$totalContacts     = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
$unreadContacts    = $pdo->query("SELECT COUNT(*) FROM contacts WHERE is_read=0")->fetchColumn();

$apptPending   = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status='pending'")->fetchColumn();
$apptConfirmed = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status='confirmed'")->fetchColumn();
$apptToday     = $pdo->query("SELECT COUNT(*) FROM appointments WHERE appointment_date = CURDATE()")->fetchColumn();
$apptTotal     = $pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn();

// Recent appointments
$recentAppts = $pdo->query("SELECT * FROM appointments ORDER BY created_at DESC LIMIT 7")->fetchAll();

// Recent contacts
$recentContacts = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5")->fetchAll();

require_once 'includes/admin_header.php';
require_once 'includes/sidebar.php';
?>
<div class="admin-content p-6">
    <!-- Top Bar -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="font-playfair text-2xl font-bold text-pink-900">Dashboard</h1>
            <p class="text-pink-500 text-sm">Welcome back, <?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?>! 🌸</p>
        </div>
        <div class="flex items-center gap-4">
            <span class="text-pink-400 text-sm"><?= date('D, d M Y') ?></span>
            <a href="../book.php" target="_blank" class="btn-pink">
                <i class="fa-solid fa-plus"></i> New Booking
            </a>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <?php foreach ([
            ['Today\'s Appts',   $apptToday,   'fa-calendar-day',    'from-pink-500 to-rose-500',    '#FCE4EC'],
            ['Pending',          $apptPending, 'fa-clock',           'from-amber-400 to-orange-500', '#FFF9C4'],
            ['Confirmed',        $apptConfirmed,'fa-circle-check',   'from-green-400 to-emerald-600','#DCFCE7'],
            ['Total Bookings',   $apptTotal,   'fa-calendar-check',  'from-purple-400 to-violet-600','#EDE9FE'],
        ] as [$label, $val, $icon, $gradient, $bg]): ?>
        <div class="stat-card">
            <div class="flex items-center justify-between mb-3">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br <?= $gradient ?> flex items-center justify-center shadow-lg">
                    <i class="fa-solid <?= $icon ?> text-white text-lg"></i>
                </div>
                <span class="text-3xl font-playfair font-bold text-pink-800"><?= $val ?></span>
            </div>
            <p class="text-gray-500 text-sm font-medium"><?= $label ?></p>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Second Row Stats -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <?php 
        $secondRow = [
            ['Active Services',   $totalServices,     'fa-scissors',      'from-sky-400 to-blue-600', 'services'],
            ['Gallery Images',    $totalGallery,      'fa-images',        'from-pink-400 to-pink-600', 'gallery'],
            ['Testimonials',      $totalTestimonials, 'fa-star',          'from-amber-400 to-yellow-500', 'testimonials'],
            ['Unread Messages',   $unreadContacts,    'fa-envelope',      'from-red-400 to-rose-600', 'submissions'],
        ];
        foreach ($secondRow as [$label, $val, $icon, $gradient, $perm]): 
            if (!hasPermission($perm)) continue;
        ?>
        <div class="stat-card">
            <div class="flex items-center justify-between mb-3">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br <?= $gradient ?> flex items-center justify-center shadow-lg">
                    <i class="fa-solid <?= $icon ?> text-white text-lg"></i>
                </div>
                <span class="text-3xl font-playfair font-bold text-pink-800"><?= $val ?></span>
            </div>
            <p class="text-gray-500 text-sm font-medium"><?= $label ?></p>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Quick Actions -->
    <div class="glass-admin p-5 mb-8">
        <h2 class="font-playfair text-lg font-bold text-pink-900 mb-4">Quick Actions</h2>
        <div class="flex flex-wrap gap-3">
            <?php 
            $quickActions = [
                ['/admin/appointments.php', 'fa-calendar-check', 'Manage Appointments', 'bookings'],
                ['/admin/services.php',     'fa-scissors',       'Add Service', 'services'],
                ['/admin/gallery.php',      'fa-upload',         'Upload Photos', 'gallery'],
                ['/admin/contacts.php',     'fa-envelope-open',  'Read Messages', 'submissions'],
                ['/admin/settings.php',     'fa-gear',           'Site Settings', 'settings'],
            ];
            foreach ($quickActions as [$url, $icon, $label, $perm]): 
                if (!hasPermission($perm)) continue;
            ?>
            <a href="<?= $url ?>" class="btn-outline-pink">
                <i class="fa-solid <?= $icon ?>"></i> <?= $label ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Recent Appointments -->
    <div class="grid lg:grid-cols-2 gap-6">
        <div class="glass-admin p-5">
            <div class="flex items-center justify-between mb-5">
                <h2 class="font-playfair text-lg font-bold text-pink-900">Recent Appointments</h2>
                <a href="appointments" class="text-pink-500 hover:text-pink-700 text-sm font-medium">View All →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="admin-table w-full">
                    <thead><tr>
                        <th class="text-left rounded-l-lg">Client</th>
                        <th class="text-left">Service</th>
                        <th class="text-left">Date</th>
                        <th class="text-left rounded-r-lg">Status</th>
                    </tr></thead>
                    <tbody>
                    <?php foreach ($recentAppts as $a): ?>
                    <tr>
                        <td>
                            <p class="font-medium text-pink-900"><?= htmlspecialchars($a['client_name']) ?></p>
                            <p class="text-xs text-gray-400"><?= htmlspecialchars($a['client_phone']) ?></p>
                        </td>
                        <td class="text-gray-600 max-w-28 truncate"><?= htmlspecialchars($a['service_name'] ?: 'N/A') ?></td>
                        <td class="text-gray-600 text-xs"><?= date('d M', strtotime($a['appointment_date'])) ?><br><?= date('h:i A', strtotime($a['appointment_time'])) ?></td>
                        <td>
                            <span class="badge badge-<?= $a['status'] ?>">
                                <?= ucfirst($a['status']) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($recentAppts)): ?>
                    <tr><td colspan="4" class="text-center text-gray-400 py-8">No appointments yet</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Messages -->
        <div class="glass-admin p-5">
            <div class="flex items-center justify-between mb-5">
                <h2 class="font-playfair text-lg font-bold text-pink-900">Recent Messages</h2>
                <a href="contacts" class="text-pink-500 hover:text-pink-700 text-sm font-medium">View All →</a>
            </div>
            <div class="space-y-3">
            <?php foreach ($recentContacts as $c): ?>
            <div class="flex items-start gap-3 p-3 rounded-xl <?= !$c['is_read'] ? 'bg-pink-50 border border-pink-100' : 'bg-white/50' ?>">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-pink-300 to-pink-500 flex items-center justify-center font-bold text-white text-sm flex-shrink-0">
                    <?= strtoupper(substr($c['name'], 0, 1)) ?>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between">
                        <p class="font-medium text-pink-900 text-sm"><?= htmlspecialchars($c['name']) ?></p>
                        <?php if (!$c['is_read']): ?><span class="w-2 h-2 bg-pink-500 rounded-full flex-shrink-0"></span><?php endif; ?>
                    </div>
                    <p class="text-gray-500 text-xs truncate"><?= htmlspecialchars($c['message']) ?></p>
                    <p class="text-pink-300 text-xs mt-1"><?= date('d M h:i A', strtotime($c['created_at'])) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if (empty($recentContacts)): ?>
            <p class="text-center text-gray-400 py-8 text-sm">No messages yet</p>
            <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
// Mobile sidebar toggle
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.createElement('button');
    toggleBtn.className = 'fixed top-4 left-4 z-50 w-10 h-10 bg-pink-700 rounded-full text-white flex items-center justify-center md:hidden';
    toggleBtn.innerHTML = '<i class="fa-solid fa-bars"></i>';
    toggleBtn.onclick = () => document.getElementById('adminSidebar').classList.toggle('open');
    if (window.innerWidth < 768) document.body.appendChild(toggleBtn);
});
</script>
</body></html>
