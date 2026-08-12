<?php
require_once '../config/db.php';
require_once '../config/auth.php';
requirePermission('submissions');
$adminPageTitle = 'Contact Messages';

// Mark as read
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_read'])) {
    $pdo->prepare("UPDATE contacts SET is_read=1 WHERE id=?")->execute([(int)$_POST['id']]);
    header('Location: contacts.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $pdo->prepare("DELETE FROM contacts WHERE id=?")->execute([(int)$_POST['id']]);
    header('Location: contacts.php');
    exit;
}

$contacts = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC")->fetchAll();
$unread   = array_filter($contacts, fn($c) => !$c['is_read']);

require_once 'includes/admin_header.php';
require_once 'includes/sidebar.php';
?>
<div class="admin-content p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="font-playfair text-2xl font-bold text-pink-900">Contact Messages</h1>
            <p class="text-pink-400 text-sm"><?= count($unread) ?> unread • <?= count($contacts) ?> total</p>
        </div>
    </div>

    <?php if (empty($contacts)): ?>
    <div class="glass-admin rounded-2xl text-center py-20">
        <i class="fa-solid fa-envelope-open text-pink-300 text-5xl mb-4"></i>
        <p class="text-pink-500">No messages yet.</p>
    </div>
    <?php else: ?>
    <div class="space-y-4">
        <?php foreach ($contacts as $c): ?>
        <div class="glass-admin p-5 rounded-xl flex gap-4 items-start <?= !$c['is_read'] ? 'border-l-4 border-pink-500' : '' ?>">
            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-pink-300 to-pink-600 flex items-center justify-center font-bold text-white text-lg flex-shrink-0">
                <?= strtoupper(substr($c['name'], 0, 1)) ?>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex flex-wrap items-start justify-between gap-2 mb-2">
                    <div>
                        <span class="font-semibold text-pink-900"><?= htmlspecialchars($c['name']) ?></span>
                        <?php if (!$c['is_read']): ?><span class="badge badge-pending ms-2">New</span><?php endif; ?>
                        <?php if ($c['subject']): ?><span class="badge ms-2" style="background:#EDE9FE;color:#6D28D9"><?= htmlspecialchars($c['subject']) ?></span><?php endif; ?>
                    </div>
                    <span class="text-pink-300 text-xs"><?= date('d M Y, h:i A', strtotime($c['created_at'])) ?></span>
                </div>
                <?php if ($c['email'] || $c['phone']): ?>
                <div class="flex flex-wrap gap-4 mb-3 text-sm text-pink-500">
                    <?php if ($c['email']): ?><a href="mailto:<?= htmlspecialchars($c['email']) ?>" class="flex items-center gap-1 hover:text-pink-700"><i class="fa-solid fa-envelope text-xs"></i> <?= htmlspecialchars($c['email']) ?></a><?php endif; ?>
                    <?php if ($c['phone']): ?><a href="tel:<?= htmlspecialchars($c['phone']) ?>" class="flex items-center gap-1 hover:text-pink-700"><i class="fa-solid fa-phone text-xs"></i> <?= htmlspecialchars($c['phone']) ?></a><?php endif; ?>
                </div>
                <?php endif; ?>
                <p class="text-gray-600 text-sm leading-relaxed"><?= nl2br(htmlspecialchars($c['message'])) ?></p>
            </div>
            <div class="flex flex-col gap-2 flex-shrink-0">
                <?php if (!$c['is_read']): ?>
                <form method="POST">
                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                    <input type="hidden" name="mark_read" value="1">
                    <button type="submit" class="w-8 h-8 bg-green-100 hover:bg-green-500 text-green-600 hover:text-white rounded-lg flex items-center justify-center" title="Mark as read">
                        <i class="fa-solid fa-check text-xs"></i>
                    </button>
                </form>
                <?php endif; ?>
                <form method="POST" onsubmit="return confirm('Delete?')">
                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                    <input type="hidden" name="delete" value="1">
                    <button type="submit" class="w-8 h-8 bg-red-100 hover:bg-red-500 text-red-600 hover:text-white rounded-lg flex items-center justify-center" title="Delete">
                        <i class="fa-solid fa-trash text-xs"></i>
                    </button>
                </form>
                <?php if ($c['email']): ?>
                <a href="mailto:<?= htmlspecialchars($c['email']) ?>" class="w-8 h-8 bg-purple-100 hover:bg-purple-500 text-purple-600 hover:text-white rounded-lg flex items-center justify-center" title="Reply">
                    <i class="fa-solid fa-reply text-xs"></i>
                </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
</body></html>
