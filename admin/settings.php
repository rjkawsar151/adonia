<?php
require_once '../config/db.php';
require_once '../config/auth.php';
requirePermission('settings');
$adminPageTitle = 'Site Settings';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Standard text settings
    $keys = ['site_name','site_tagline','site_phone','site_phone2','site_email','site_address',
             'working_hours','whatsapp','facebook','instagram','map_embed',
             'chairman_name', 'chairman_title', 'chairman_message',
             'md_name', 'md_title', 'md_message'];
             
    foreach ($keys as $k) {
        if (isset($_POST[$k])) {
            $val = trim($_POST[$k]);
            $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?")
                ->execute([$k, $val, $val]);
        }
    }

    // Logo Upload
    if (!empty($_FILES['site_logo']['name'])) {
        $uploadDir = '../assets/images/logo/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        
        $ext = pathinfo($_FILES['site_logo']['name'], PATHINFO_EXTENSION);
        $logoPath = 'assets/images/logo/logo_' . time() . '.' . $ext;
        
        if (move_uploaded_file($_FILES['site_logo']['tmp_name'], '../' . $logoPath)) {
            $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES ('site_logo', ?) ON DUPLICATE KEY UPDATE setting_value = ?")
                ->execute([$logoPath, $logoPath]);
        }
    }

    // Icon Upload
    if (!empty($_FILES['site_icon']['name'])) {
        $uploadDir = '../assets/images/logo/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        
        $ext = pathinfo($_FILES['site_icon']['name'], PATHINFO_EXTENSION);
        $iconPath = 'assets/images/logo/icon_' . time() . '.' . $ext;
        
        if (move_uploaded_file($_FILES['site_icon']['tmp_name'], '../' . $iconPath)) {
            $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES ('site_icon', ?) ON DUPLICATE KEY UPDATE setting_value = ?")
                ->execute([$iconPath, $iconPath]);
        }
    }

    $message = 'Settings saved successfully!';
}

// Load all settings
$settingsRaw = $pdo->query("SELECT setting_key, setting_value FROM site_settings")->fetchAll();
$settings = [];
foreach ($settingsRaw as $row) $settings[$row['setting_key']] = $row['setting_value'];
function s($k) { global $settings; return htmlspecialchars($settings[$k] ?? ''); }

require_once 'includes/admin_header.php';
require_once 'includes/sidebar.php';
?>
<div class="admin-content p-6">
    <div class="mb-6">
        <h1 class="font-playfair text-2xl font-bold text-pink-900">Site Settings</h1>
        <p class="text-pink-400 text-sm">Manage your salon's information, branding, and messages</p>
    </div>

    <?php if ($message): ?>
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 flex items-center gap-2">
        <i class="fa-solid fa-check-circle"></i> <?= htmlspecialchars($message) ?>
    </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="grid lg:grid-cols-2 gap-6">
            <!-- Branding -->
            <div class="glass-admin p-6 col-span-full">
                <h2 class="font-playfair text-lg font-bold text-pink-900 mb-5">
                    <i class="fa-solid fa-star text-pink-400 me-2"></i>Branding & Assets
                </h2>
                <div class="grid md:grid-cols-2 gap-8">
                    <!-- Site Logo -->
                    <div class="flex items-center gap-6">
                        <div class="w-24 h-24 glass rounded-2xl flex items-center justify-center overflow-hidden border-2 border-pink-100 flex-shrink-0 bg-white">
                            <?php if (s('site_logo')): ?>
                                <img src="../<?= s('site_logo') ?>" class="w-full h-full object-contain p-2">
                            <?php else: ?>
                                <i class="fa-solid fa-image text-pink-200 text-3xl"></i>
                            <?php endif; ?>
                        </div>
                        <div class="flex-grow">
                            <label class="block text-sm font-medium text-pink-700 mb-2 font-semibold">Upload Website Logo</label>
                            <input type="file" name="site_logo" accept="image/*" class="form-admin">
                            <p class="text-pink-400 text-xs mt-1">Recommended: Rectangular PNG with transparent background</p>
                        </div>
                    </div>
                    
                    <!-- Site Icon -->
                    <div class="flex items-center gap-6">
                        <div class="w-24 h-24 glass rounded-2xl flex items-center justify-center overflow-hidden border-2 border-pink-100 flex-shrink-0 bg-white">
                            <?php if (s('site_icon')): ?>
                                <img src="../<?= s('site_icon') ?>" class="w-full h-full object-contain p-2">
                            <?php else: ?>
                                <i class="fa-solid fa-spa text-pink-400 text-3xl"></i>
                            <?php endif; ?>
                        </div>
                        <div class="flex-grow">
                            <label class="block text-sm font-medium text-pink-700 mb-2 font-semibold">Upload Website Icon / Favicon</label>
                            <input type="file" name="site_icon" accept="image/*" class="form-admin">
                            <p class="text-pink-400 text-xs mt-1">Recommended: Square PNG/ICO for display on headers & tabs</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- General -->
            <div class="glass-admin p-6">
                <h2 class="font-playfair text-lg font-bold text-pink-900 mb-5">
                    <i class="fa-solid fa-circle-info text-pink-400 me-2"></i>General Info
                </h2>
                <div class="space-y-4">
                    <?php foreach ([
                        ['site_name',    'Site Name',    'text',  'Adonia Beauty Salon'],
                        ['site_tagline', 'Tagline',      'text',  'Where Beauty Meets Elegance'],
                        ['site_address', 'Address',      'text',  'Bashundhara R/A, Dhaka'],
                        ['working_hours','Working Hours','text',  'Sat–Thu: 10AM–8PM | Fri: 2PM–8PM'],
                    ] as [$key, $label, $type, $placeholder]): ?>
                    <div>
                        <label class="block text-sm font-medium text-pink-700 mb-1"><?= $label ?></label>
                        <input type="<?= $type ?>" name="<?= $key ?>" value="<?= s($key) ?>"
                               placeholder="<?= $placeholder ?>" class="form-admin">
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Contact -->
            <div class="glass-admin p-6">
                <h2 class="font-playfair text-lg font-bold text-pink-900 mb-5">
                    <i class="fa-solid fa-phone text-pink-400 me-2"></i>Contact Details
                </h2>
                <div class="space-y-4">
                    <?php foreach ([
                        ['site_phone',  'Primary Phone',  '+880 1700-000000'],
                        ['site_email',  'Email Address',  'info@adoniabeauty.com'],
                        ['whatsapp',    'WhatsApp Number', '+8801700000000'],
                    ] as [$key, $label, $placeholder]): ?>
                    <div>
                        <label class="block text-sm font-medium text-pink-700 mb-1"><?= $label ?></label>
                        <input type="text" name="<?= $key ?>" value="<?= s($key) ?>"
                               placeholder="<?= $placeholder ?>" class="form-admin">
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Chairman's Message -->
            <div class="glass-admin p-6">
                <h2 class="font-playfair text-lg font-bold text-pink-900 mb-5">
                    <i class="fa-solid fa-user-tie text-pink-400 me-2"></i>Chairman's Message
                </h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-pink-700 mb-1">Chairman Name</label>
                        <input type="text" name="chairman_name" value="<?= s('chairman_name') ?>" class="form-admin">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-pink-700 mb-1">Title</label>
                        <input type="text" name="chairman_title" value="<?= s('chairman_title') ?>" class="form-admin">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-pink-700 mb-1">Message</label>
                        <textarea name="chairman_message" rows="4" class="form-admin"><?= s('chairman_message') ?></textarea>
                    </div>
                </div>
            </div>

            <!-- MD's Message -->
            <div class="glass-admin p-6">
                <h2 class="font-playfair text-lg font-bold text-pink-900 mb-5">
                    <i class="fa-solid fa-user-gear text-pink-400 me-2"></i>MD's Message
                </h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-pink-700 mb-1">MD Name</label>
                        <input type="text" name="md_name" value="<?= s('md_name') ?>" class="form-admin">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-pink-700 mb-1">Title</label>
                        <input type="text" name="md_title" value="<?= s('md_title') ?>" class="form-admin">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-pink-700 mb-1">Message</label>
                        <textarea name="md_message" rows="4" class="form-admin"><?= s('md_message') ?></textarea>
                    </div>
                </div>
            </div>



            <!-- Social & Maps -->
            <div class="glass-admin p-6 col-span-full">
                <h2 class="font-playfair text-lg font-bold text-pink-900 mb-5">
                    <i class="fa-solid fa-share-nodes text-pink-400 me-2"></i>Socials & Maps
                </h2>
                <div class="grid md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-pink-700 mb-1">Facebook URL</label>
                        <input type="url" name="facebook" value="<?= s('facebook') ?>" class="form-admin">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-pink-700 mb-1">Instagram URL</label>
                        <input type="url" name="instagram" value="<?= s('instagram') ?>" class="form-admin">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-pink-700 mb-1">Map Embed URL (src only)</label>
                        <input type="text" name="map_embed" value="<?= s('map_embed') ?>" class="form-admin">
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-end">
            <button type="submit" class="btn-pink text-base py-3 px-8">
                <i class="fa-solid fa-save"></i> Save All Settings
            </button>
        </div>
    </form>
</div>
</body></html>
