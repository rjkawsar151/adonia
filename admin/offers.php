<?php
require_once '../config/db.php';
require_once '../config/auth.php';
requirePermission('offers');
$adminPageTitle = 'Offers Management';

$message = '';
// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add' || $action === 'edit') {
        $id          = (int)($_POST['id'] ?? 0);
        $title       = trim($_POST['title']);
        $description = trim($_POST['description']);
        $is_active   = isset($_POST['is_active']) ? 1 : 0;
        
        $imagePath = $_POST['existing_image'] ?? '';
        
        // Handle image upload
        if (!empty($_FILES['image']['name'])) {
            $uploadDir = '../uploads/offers/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $fileName = 'offer_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $fileName)) {
                $imagePath = 'uploads/offers/' . $fileName;
            }
        }

        if ($action === 'add') {
            $pdo->prepare("INSERT INTO offers (title, description, image, is_active) VALUES (?,?,?,?)")
                ->execute([$title, $description, $imagePath, $is_active]);
            $message = "Offer added successfully!";
        } else {
            $pdo->prepare("UPDATE offers SET title=?, description=?, image=?, is_active=? WHERE id=?")
                ->execute([$title, $description, $imagePath, $is_active, $id]);
            $message = "Offer updated successfully!";
        }
    }

    if ($action === 'delete') {
        $id = (int)$_POST['id'];
        $pdo->prepare("DELETE FROM offers WHERE id=?")->execute([$id]);
        $message = "Offer deleted successfully!";
    }

    if (empty($message)) {
        header('Location: offers.php');
        exit;
    }
}

$offers = $pdo->query("SELECT * FROM offers ORDER BY created_at DESC")->fetchAll();

require_once 'includes/admin_header.php';
require_once 'includes/sidebar.php';
?>
<div class="admin-content p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="font-playfair text-2xl font-bold text-pink-900">Offers Management</h1>
            <p class="text-pink-400 text-sm"><?= count($offers) ?> offers found</p>
        </div>
        <button onclick="openOfferModal()" class="btn-pink">
            <i class="fa-solid fa-plus"></i> Add Offer
        </button>
    </div>

    <?php if ($message): ?>
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-2">
        <i class="fa-solid fa-check-circle"></i> <?= htmlspecialchars($message) ?>
    </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($offers as $o): ?>
        <div class="glass-admin p-4 flex flex-col h-full">
            <div class="relative h-40 bg-pink-50 rounded-xl overflow-hidden mb-4">
                <?php if ($o['image']): ?>
                <img src="../<?= htmlspecialchars($o['image']) ?>" class="w-full h-full object-cover">
                <?php else: ?>
                <div class="w-full h-full flex items-center justify-center text-pink-200">
                    <i class="fa-solid fa-image text-4xl"></i>
                </div>
                <?php endif; ?>
                <div class="absolute top-2 right-2">
                    <span class="badge <?= $o['is_active'] ? 'badge-confirmed' : 'bg-gray-200 text-gray-500' ?>">
                        <?= $o['is_active'] ? 'Active' : 'Inactive' ?>
                    </span>
                </div>
            </div>
            <h3 class="font-bold text-pink-900 mb-2"><?= htmlspecialchars($o['title']) ?></h3>
            <p class="text-xs text-gray-500 mb-4 flex-1 line-clamp-3"><?= htmlspecialchars($o['description']) ?></p>
            
            <div class="flex gap-2 pt-4 border-t border-pink-50 mt-auto">
                <button onclick="openEditOffer(<?= htmlspecialchars(json_encode($o), ENT_QUOTES, 'UTF-8') ?>)" class="flex-1 py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-500 hover:text-white transition-all text-xs font-semibold">
                    <i class="fa-solid fa-pen me-1"></i> Edit
                </button>
                <form method="POST" class="flex-1" onsubmit="return confirm('Delete this offer?')">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $o['id'] ?>">
                    <button type="submit" class="w-full py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-500 hover:text-white transition-all text-xs font-semibold">
                        <i class="fa-solid fa-trash me-1"></i> Delete
                    </button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Offer Modal -->
<div id="offerModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl p-6 w-full max-w-lg shadow-2xl">
        <h3 id="modalTitle" class="font-playfair text-xl font-bold text-pink-900 mb-5">Add New Offer</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" id="offerAction" value="add">
            <input type="hidden" name="id" id="offerId">
            <input type="hidden" name="existing_image" id="existingImage">
            
            <div class="space-y-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-pink-700 mb-1">Offer Title *</label>
                    <input type="text" name="title" id="offerTitle" required class="form-admin">
                </div>
                <div>
                    <label class="block text-sm font-medium text-pink-700 mb-1">Image *</label>
                    <input type="file" name="image" id="offerImage" class="form-admin">
                    <p class="text-pink-400 text-[10px] mt-1">Leave empty to keep current image if editing.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-pink-700 mb-1">Description *</label>
                    <textarea name="description" id="offerDesc" rows="4" required class="form-admin resize-none"></textarea>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="offerActive" checked class="w-4 h-4 accent-pink-600">
                    <label for="offerActive" class="text-sm text-pink-700 font-medium">Active (Visible on website)</label>
                </div>
            </div>
            
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="closeOfferModal()" class="btn-outline-pink">Cancel</button>
                <button type="submit" class="btn-pink"><i class="fa-solid fa-save me-2"></i> Save Offer</button>
            </div>
        </form>
    </div>
</div>

<script>
function openOfferModal() {
    document.getElementById('offerModal').classList.remove('hidden');
}
function closeOfferModal() {
    document.getElementById('offerModal').classList.add('hidden');
    document.getElementById('offerAction').value = 'add';
    document.getElementById('offerId').value = '';
    document.getElementById('offerTitle').value = '';
    document.getElementById('offerDesc').value = '';
    document.getElementById('existingImage').value = '';
    document.getElementById('offerActive').checked = true;
    document.getElementById('modalTitle').textContent = 'Add New Offer';
}
function openEditOffer(o) {
    document.getElementById('offerAction').value = 'edit';
    document.getElementById('offerId').value = o.id;
    document.getElementById('offerTitle').value = o.title;
    document.getElementById('offerDesc').value = o.description;
    document.getElementById('existingImage').value = o.image || '';
    document.getElementById('offerActive').checked = o.is_active == 1;
    document.getElementById('modalTitle').textContent = 'Edit Offer';
    openOfferModal();
}
</script>
</body></html>
