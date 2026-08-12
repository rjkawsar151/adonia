<?php
require_once '../config/db.php';
require_once '../config/auth.php';
requirePermission('testimonials');
$adminPageTitle = 'Testimonials';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add' || $action === 'edit') {
        $id       = (int)($_POST['id'] ?? 0);
        $name     = trim($_POST['client_name']);
        $review   = trim($_POST['review']);
        $rating   = (int)$_POST['rating'];
        $service  = trim($_POST['service'] ?? '');
        $active   = isset($_POST['is_active']) ? 1 : 0;
        if ($action === 'add') {
            $pdo->prepare("INSERT INTO testimonials (client_name, review, rating, service, is_active) VALUES (?,?,?,?,?)")
                ->execute([$name, $review, $rating, $service, $active]);
        } else {
            $pdo->prepare("UPDATE testimonials SET client_name=?, review=?, rating=?, service=?, is_active=? WHERE id=?")
                ->execute([$name, $review, $rating, $service, $active, $id]);
        }
    }
    if ($action === 'delete') {
        $pdo->prepare("DELETE FROM testimonials WHERE id=?")->execute([(int)$_POST['id']]);
    }
    header('Location: testimonials.php');
    exit;
}

$testimonials = $pdo->query("SELECT * FROM testimonials ORDER BY created_at DESC")->fetchAll();
require_once 'includes/admin_header.php';
require_once 'includes/sidebar.php';
?>
<div class="admin-content p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="font-playfair text-2xl font-bold text-pink-900">Testimonials</h1>
            <p class="text-pink-400 text-sm"><?= count($testimonials) ?> reviews</p>
        </div>
        <button onclick="document.getElementById('addTestiModal').classList.remove('hidden')" class="btn-pink">
            <i class="fa-solid fa-plus"></i> Add Review
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        <?php foreach ($testimonials as $t): ?>
        <div class="glass-admin p-5 rounded-xl <?= !$t['is_active'] ? 'opacity-50' : '' ?>">
            <div class="flex items-center justify-between mb-3">
                <div class="flex text-amber-400"><?= str_repeat('★', (int)$t['rating']) . str_repeat('☆', 5 - (int)$t['rating']) ?></div>
                <span class="<?= $t['is_active'] ? 'badge-confirmed' : 'badge-cancelled' ?> badge text-xs">
                    <?= $t['is_active'] ? 'Visible' : 'Hidden' ?>
                </span>
            </div>
            <p class="text-gray-600 text-sm italic mb-4 line-clamp-3">"<?= htmlspecialchars($t['review']) ?>"</p>
            <div class="flex items-center justify-between pt-3 border-t border-pink-100">
                <div>
                    <p class="font-semibold text-pink-900 text-sm"><?= htmlspecialchars($t['client_name']) ?></p>
                    <p class="text-pink-400 text-xs"><?= htmlspecialchars($t['service'] ?? '') ?></p>
                </div>
                <div class="flex gap-2">
                    <button onclick="openEditTesti(<?= htmlspecialchars(json_encode($t), ENT_QUOTES, 'UTF-8') ?>)" class="w-8 h-8 bg-blue-100 hover:bg-blue-500 text-blue-600 hover:text-white rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-pen text-xs"></i>
                    </button>
                    <form method="POST" onsubmit="return confirm('Delete?')" class="inline">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $t['id'] ?>">
                        <button class="w-8 h-8 bg-red-100 hover:bg-red-500 text-red-600 hover:text-white rounded-lg flex items-center justify-center">
                            <i class="fa-solid fa-trash text-xs"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <?php if (empty($testimonials)): ?>
        <div class="lg:col-span-3 text-center py-16 text-pink-400">No testimonials yet.</div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal -->
<div id="addTestiModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl p-6 w-full max-w-md shadow-2xl">
        <h3 class="font-playfair text-xl font-bold text-pink-900 mb-5" id="testiModalTitle">Add Review</h3>
        <form method="POST" id="testiForm">
            <input type="hidden" name="action" id="testiAction" value="add">
            <input type="hidden" name="id" id="testiId">
            <div class="space-y-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-pink-700 mb-1">Client Name *</label>
                    <input type="text" name="client_name" id="testiName" required class="form-admin">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-pink-700 mb-1">Rating</label>
                        <select name="rating" id="testiRating" class="form-admin">
                            <?php for($i=5;$i>=1;$i--): ?><option value="<?= $i ?>"><?= $i ?> Stars</option><?php endfor; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-pink-700 mb-1">Service</label>
                        <input type="text" name="service" id="testiService" placeholder="e.g. Hair Spa" class="form-admin">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-pink-700 mb-1">Review *</label>
                    <textarea name="review" id="testiReview" required rows="4" class="form-admin resize-none"></textarea>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="testiActive" checked class="w-4 h-4 accent-pink-600">
                    <label for="testiActive" class="text-sm text-pink-700">Show on website</label>
                </div>
            </div>
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="closeTestiModal()" class="btn-outline-pink">Cancel</button>
                <button type="submit" class="btn-pink"><i class="fa-solid fa-save"></i> Save</button>
            </div>
        </form>
    </div>
</div>
<script>
function openEditTesti(t) {
    document.getElementById('testiAction').value = 'edit';
    document.getElementById('testiId').value = t.id;
    document.getElementById('testiName').value = t.client_name;
    document.getElementById('testiReview').value = t.review;
    document.getElementById('testiService').value = t.service || '';
    document.getElementById('testiActive').checked = t.is_active == 1;
    document.querySelectorAll('#testiRating option').forEach(o => o.selected = (o.value == t.rating));
    document.getElementById('testiModalTitle').textContent = 'Edit Review';
    document.getElementById('addTestiModal').classList.remove('hidden');
}
function closeTestiModal() {
    document.getElementById('addTestiModal').classList.add('hidden');
    document.getElementById('testiForm').reset();
    document.getElementById('testiAction').value = 'add';
    document.getElementById('testiModalTitle').textContent = 'Add Review';
}
</script>
</body></html>
