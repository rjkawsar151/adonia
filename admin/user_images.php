<?php
require_once '../config/db.php';
require_once '../config/auth.php';
requirePermission('user_images');
$adminPageTitle = 'User Submissions';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int)$_POST['id'];

    if ($action === 'approve') {
        $pdo->prepare("UPDATE user_images SET is_approved = 1 WHERE id = ?")->execute([$id]);
        $message = "Image approved and added to gallery!";
    } elseif ($action === 'reject') {
        // We delete it if rejected, or just keep it unapproved
        $pdo->prepare("DELETE FROM user_images WHERE id = ?")->execute([$id]);
        $message = "Submission rejected and deleted.";
    }
}

$pending = $pdo->query("SELECT ui.*, u.full_name as user_name, u.email as user_email FROM user_images ui JOIN users u ON ui.user_id = u.id WHERE ui.is_approved = 0 ORDER BY ui.created_at DESC")->fetchAll();
$approved = $pdo->query("SELECT ui.*, u.full_name as user_name FROM user_images ui JOIN users u ON ui.user_id = u.id WHERE ui.is_approved = 1 ORDER BY ui.created_at DESC LIMIT 20")->fetchAll();

require_once 'includes/admin_header.php';
require_once 'includes/sidebar.php';
?>
<div class="admin-content p-6">
    <div class="mb-6">
        <h1 class="font-playfair text-2xl font-bold text-pink-900">User Gallery Submissions</h1>
        <p class="text-pink-400 text-sm">Review and approve images shared by registered users</p>
    </div>

    <?php if ($message): ?>
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 text-sm">
        <?= htmlspecialchars($message) ?>
    </div>
    <?php endif; ?>

    <!-- Pending Submissions -->
    <div class="glass-admin p-6 mb-8">
        <h2 class="font-playfair text-lg font-bold text-pink-900 mb-5">Pending Approval (<?= count($pending) ?>)</h2>
        <?php if (empty($pending)): ?>
            <p class="text-gray-400 text-sm py-4 italic text-center">No pending submissions</p>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($pending as $p): ?>
                <div class="border border-pink-100 rounded-2xl overflow-hidden bg-white shadow-sm flex flex-col">
                    <div class="h-48 overflow-hidden">
                        <img src="../<?= htmlspecialchars($p['image_path']) ?>" class="w-full h-full object-cover">
                    </div>
                    <div class="p-4 flex-1">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-6 h-6 bg-pink-100 rounded-full flex items-center justify-center text-[10px] text-pink-600">
                                <i class="fa-solid fa-user"></i>
                            </div>
                            <span class="text-xs font-bold text-pink-900"><?= htmlspecialchars($p['user_name']) ?></span>
                        </div>
                        <p class="text-xs text-gray-500 italic mb-4">"<?= htmlspecialchars($p['caption'] ?: 'No caption') ?>"</p>
                        
                        <div class="flex gap-2">
                            <form method="POST" class="flex-1">
                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                <input type="hidden" name="action" value="approve">
                                <button type="submit" class="w-full py-2 bg-green-500 text-white rounded-lg text-xs font-bold hover:bg-green-600 transition-colors">
                                    Approve
                                </button>
                            </form>
                            <form method="POST" class="flex-1">
                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                <input type="hidden" name="action" value="reject">
                                <button type="submit" class="w-full py-2 bg-red-100 text-red-600 rounded-lg text-xs font-bold hover:bg-red-200 transition-colors">
                                    Reject
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Recently Approved -->
    <div class="glass-admin p-6">
        <h2 class="font-playfair text-lg font-bold text-pink-900 mb-5">Recently Approved</h2>
        <div class="flex flex-wrap gap-4">
            <?php foreach ($approved as $a): ?>
            <div class="w-24 h-24 rounded-xl overflow-hidden relative group">
                <img src="../<?= htmlspecialchars($a['image_path']) ?>" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                    <form method="POST">
                        <input type="hidden" name="id" value="<?= $a['id'] ?>">
                        <input type="hidden" name="action" value="reject">
                        <button type="submit" class="text-white hover:text-red-400" title="Remove">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
</body></html>
