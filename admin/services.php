<?php
require_once '../config/db.php';
require_once '../config/auth.php';
requirePermission('services');
$adminPageTitle = 'Services Management';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add' || $action === 'edit') {
        $id          = (int)($_POST['id'] ?? 0);
        $cat_id      = (int)$_POST['category_id'];
        $name        = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price       = (float)$_POST['price'];
        $duration    = trim($_POST['duration']);
        $featured    = isset($_POST['is_featured']) ? 1 : 0;

        if ($action === 'add') {
            $pdo->prepare("INSERT INTO services (category_id, name, description, price, duration, is_featured) VALUES (?,?,?,?,?,?)")
                ->execute([$cat_id, $name, $description, $price, $duration, $featured]);
        } else {
            $pdo->prepare("UPDATE services SET category_id=?, name=?, description=?, price=?, duration=?, is_featured=? WHERE id=?")
                ->execute([$cat_id, $name, $description, $price, $duration, $featured, $id]);
        }
    }

    if ($action === 'delete') {
        $id = (int)$_POST['id'];
        $pdo->prepare("DELETE FROM services WHERE id=?")->execute([$id]);
    }

    if ($action === 'add_cat' || $action === 'edit_cat') {
        $catName = trim($_POST['cat_name']);
        $catIcon = trim($_POST['cat_icon']);
        $catId   = (int)($_POST['cat_id'] ?? 0);
        if ($action === 'add_cat') {
            $pdo->prepare("INSERT INTO service_categories (name, icon) VALUES (?,?)")->execute([$catName, $catIcon]);
        } else {
            $pdo->prepare("UPDATE service_categories SET name=?, icon=? WHERE id=?")->execute([$catName, $catIcon, $catId]);
        }
    }

    header('Location: services.php');
    exit;
}

$categories = $pdo->query("SELECT * FROM service_categories WHERE is_active=1 ORDER BY sort_order")->fetchAll();
$services   = $pdo->query("SELECT s.*, sc.name AS cat_name FROM services s JOIN service_categories sc ON s.category_id = sc.id ORDER BY sc.sort_order, s.name")->fetchAll();

require_once 'includes/admin_header.php';
require_once 'includes/sidebar.php';
?>
<div class="admin-content p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="font-playfair text-2xl font-bold text-pink-900">Services Management</h1>
            <p class="text-pink-400 text-sm"><?= count($services) ?> active services</p>
        </div>
        <button onclick="document.getElementById('addServiceModal').classList.remove('hidden')" class="btn-pink">
            <i class="fa-solid fa-plus"></i> Add Service
        </button>
    </div>

    <!-- Services Table -->
    <div class="glass-admin overflow-hidden mb-8">
        <div class="px-5 py-4 border-b border-pink-100">
            <h2 class="font-playfair text-lg font-bold text-pink-900">All Services</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table w-full">
                <thead><tr>
                    <th class="text-left">Service Name</th>
                    <th class="text-left">Category</th>
                    <th class="text-left">Price</th>
                    <th class="text-left">Duration</th>
                    <th class="text-left">Featured</th>
                    <th class="text-left">Actions</th>
                </tr></thead>
                <tbody>
                <?php foreach ($services as $s): ?>
                <tr>
                    <td>
                        <p class="font-semibold text-pink-900"><?= htmlspecialchars($s['name']) ?></p>
                        <p class="text-xs text-gray-400 max-w-48 truncate"><?= htmlspecialchars($s['description'] ?? '') ?></p>
                    </td>
                    <td><span class="badge" style="background:#FCE4EC;color:#880E4F"><?= htmlspecialchars($s['cat_name']) ?></span></td>
                    <td class="font-bold text-pink-600">৳<?= number_format($s['price'], 0) ?></td>
                    <td class="text-gray-500 text-sm"><?= htmlspecialchars($s['duration']) ?></td>
                    <td><?= $s['is_featured'] ? '<span class="badge badge-confirmed">⭐ Yes</span>' : '<span class="text-gray-400 text-sm">No</span>' ?></td>
                    <td>
                        <div class="flex gap-2">
                            <button onclick="openEditSvc(<?= htmlspecialchars(json_encode($s), ENT_QUOTES, 'UTF-8') ?>)" class="w-8 h-8 bg-blue-100 hover:bg-blue-500 text-blue-600 hover:text-white rounded-lg flex items-center justify-center">
                                <i class="fa-solid fa-pen text-xs"></i>
                            </button>
                            <form method="POST" onsubmit="return confirm('Delete this service?')">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $s['id'] ?>">
                                <button type="submit" class="w-8 h-8 bg-red-100 hover:bg-red-500 text-red-600 hover:text-white rounded-lg flex items-center justify-center">
                                    <i class="fa-solid fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Categories Table -->
    <div class="glass-admin overflow-hidden">
        <div class="px-5 py-4 border-b border-pink-100 flex items-center justify-between">
            <h2 class="font-playfair text-lg font-bold text-pink-900">Service Categories</h2>
            <button onclick="document.getElementById('addCatModal').classList.remove('hidden')" class="btn-outline-pink text-xs py-1.5 px-3">
                <i class="fa-solid fa-plus"></i> Add Category
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table w-full">
                <thead><tr><th class="text-left">Name</th><th class="text-left">Icon</th><th class="text-left">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($categories as $c): ?>
                <tr>
                    <td class="font-medium text-pink-800"><?= htmlspecialchars($c['name']) ?></td>
                    <td><i class="fa-solid <?= htmlspecialchars($c['icon']) ?> text-pink-500"></i> <span class="text-xs text-gray-400"><?= htmlspecialchars($c['icon']) ?></span></td>
                    <td>
                        <form method="POST" class="inline" onsubmit="return handleCatEdit(this, <?= $c['id'] ?>, '<?= addslashes($c['name']) ?>', '<?= addslashes($c['icon']) ?>')">
                            <input type="hidden" name="action" value="edit_cat">
                            <input type="hidden" name="cat_id" value="<?= $c['id'] ?>">
                            <input type="hidden" name="cat_name" id="editCatName_<?= $c['id'] ?>">
                            <input type="hidden" name="cat_icon" id="editCatIcon_<?= $c['id'] ?>">
                            <button type="submit" class="text-blue-500 hover:text-blue-700 text-sm">Edit</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Service Modal -->
<div id="addServiceModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl p-6 w-full max-w-lg shadow-2xl">
        <h3 class="font-playfair text-xl font-bold text-pink-900 mb-5">Add New Service</h3>
        <form method="POST" id="svcForm">
            <input type="hidden" name="action" id="svcAction" value="add">
            <input type="hidden" name="id" id="svcId">
            <div class="grid sm:grid-cols-2 gap-4 mb-4">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-pink-700 mb-1">Service Name *</label>
                    <input type="text" name="name" id="svcName" required class="form-admin">
                </div>
                <div>
                    <label class="block text-sm font-medium text-pink-700 mb-1">Category *</label>
                    <select name="category_id" id="svcCat" required class="form-admin">
                        <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-pink-700 mb-1">Price (৳) *</label>
                    <input type="number" name="price" id="svcPrice" required min="0" step="0.01" class="form-admin">
                </div>
                <div>
                    <label class="block text-sm font-medium text-pink-700 mb-1">Duration</label>
                    <input type="text" name="duration" id="svcDuration" placeholder="e.g. 45 min" class="form-admin">
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_featured" id="svcFeatured" class="w-4 h-4 accent-pink-600">
                    <label for="svcFeatured" class="text-sm text-pink-700 font-medium">Featured on Homepage</label>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-pink-700 mb-1">Description</label>
                    <textarea name="description" id="svcDesc" rows="3" class="form-admin resize-none"></textarea>
                </div>
            </div>
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="closeServiceModal()" class="btn-outline-pink">Cancel</button>
                <button type="submit" class="btn-pink"><i class="fa-solid fa-save"></i> Save Service</button>
            </div>
        </form>
    </div>
</div>

<!-- Add Category Modal -->
<div id="addCatModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl p-6 w-full max-w-md shadow-2xl">
        <h3 class="font-playfair text-xl font-bold text-pink-900 mb-5">Add Category</h3>
        <form method="POST">
            <input type="hidden" name="action" value="add_cat">
            <div class="mb-4">
                <label class="block text-sm font-medium text-pink-700 mb-1">Category Name *</label>
                <input type="text" name="cat_name" required class="form-admin">
            </div>
            <div class="mb-6">
                <label class="block text-sm font-medium text-pink-700 mb-1">Font Awesome Icon (e.g. fa-scissors)</label>
                <input type="text" name="cat_icon" placeholder="fa-scissors" class="form-admin">
            </div>
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="document.getElementById('addCatModal').classList.add('hidden')" class="btn-outline-pink">Cancel</button>
                <button type="submit" class="btn-pink">Add Category</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditSvc(s) {
    document.getElementById('svcAction').value = 'edit';
    document.getElementById('svcId').value = s.id;
    document.getElementById('svcName').value = s.name;
    document.getElementById('svcPrice').value = s.price;
    document.getElementById('svcDuration').value = s.duration || '';
    document.getElementById('svcDesc').value = s.description || '';
    document.getElementById('svcFeatured').checked = s.is_featured == 1;
    document.querySelectorAll('#svcCat option').forEach(o => o.selected = (o.value == s.category_id));
    document.getElementById('addServiceModal').classList.remove('hidden');
    document.querySelector('#addServiceModal h3').textContent = 'Edit Service';
}
function closeServiceModal() {
    document.getElementById('addServiceModal').classList.add('hidden');
    document.getElementById('svcForm').reset();
    document.getElementById('svcAction').value = 'add';
    document.getElementById('svcId').value = '';
    document.querySelector('#addServiceModal h3').textContent = 'Add New Service';
}
function handleCatEdit(form, id, name, icon) {
    const newName = prompt('Category Name:', name);
    if (!newName) return false;
    const newIcon = prompt('Icon (e.g. fa-scissors):', icon);
    document.getElementById('editCatName_' + id).value = newName;
    document.getElementById('editCatIcon_' + id).value = newIcon || icon;
    return true;
}
</script>
</body></html>
