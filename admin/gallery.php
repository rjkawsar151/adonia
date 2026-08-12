<?php
require_once '../config/db.php';
require_once '../config/auth.php';
requirePermission('gallery');
$adminPageTitle = 'Gallery Management';

// Handle upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'upload' && !empty($_FILES['images']['name'][0])) {
        $uploadDir = '../uploads/gallery/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $allowed = ['image/jpeg','image/png','image/webp','image/gif'];
        $caption = trim($_POST['caption'] ?? '');

        foreach ($_FILES['images']['tmp_name'] as $i => $tmpName) {
            if ($_FILES['images']['error'][$i] !== 0) continue;
            $mime = mime_content_type($tmpName);
            if (!in_array($mime, $allowed)) continue;
            $ext  = pathinfo($_FILES['images']['name'][$i], PATHINFO_EXTENSION);
            $filename = 'gallery_' . time() . '_' . $i . '.' . strtolower($ext);
            move_uploaded_file($tmpName, $uploadDir . $filename);
            $title = trim($_POST['title'] ?? '');
            $pdo->prepare("INSERT INTO gallery (image_path, title, caption) VALUES (?,?,?)")
                ->execute(['uploads/gallery/' . $filename, $title, $caption]);
        }
    }

    if ($action === 'delete') {
        $id = (int)$_POST['id'];
        $row = $pdo->prepare("SELECT image_path FROM gallery WHERE id=?");
        $row->execute([$id]);
        $item = $row->fetch();
        if ($item && file_exists('../' . $item['image_path'])) {
            @unlink('../' . $item['image_path']);
        }
        $pdo->prepare("DELETE FROM gallery WHERE id=?")->execute([$id]);
    }

    header('Location: gallery.php');
    exit;
}

$gallery = $pdo->query("SELECT * FROM gallery ORDER BY created_at DESC")->fetchAll();

require_once 'includes/admin_header.php';
require_once 'includes/sidebar.php';
?>
<div class="admin-content p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="font-playfair text-2xl font-bold text-pink-900">Gallery Management</h1>
            <p class="text-pink-400 text-sm"><?= count($gallery) ?> images</p>
        </div>
    </div>

    <!-- Upload Area -->
    <div class="glass-admin p-6 mb-8">
        <h2 class="font-playfair text-lg font-bold text-pink-900 mb-4">Upload New Images</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="upload">
            <div class="border-2 border-dashed border-pink-300 rounded-2xl p-10 text-center mb-4 hover:border-pink-500 transition-colors cursor-pointer"
                 onclick="document.getElementById('imgUpload').click()">
                <i class="fa-solid fa-cloud-arrow-up text-pink-400 text-4xl mb-3"></i>
                <p class="text-pink-700 font-medium">Click to select images or drag & drop</p>
                <p class="text-pink-400 text-sm mt-1">JPG, PNG, WEBP up to 5MB each. Multiple files allowed.</p>
                <input type="file" name="images[]" id="imgUpload" multiple accept="image/*" class="hidden" onchange="showFileNames(this)">
                <p id="fileNames" class="text-pink-600 text-sm mt-3 font-medium"></p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <input type="text" name="title" placeholder="Image Title (required for display)" required class="form-admin">
                <input type="text" name="caption" placeholder="Short Caption (optional)" class="form-admin">
            </div>
            <div class="text-right">
                <button type="submit" class="btn-pink px-10">
                    <i class="fa-solid fa-upload"></i> Upload to Gallery
                </button>
            </div>
        </form>
    </div>

    <!-- Gallery Grid -->
    <?php if (empty($gallery)): ?>
    <div class="text-center py-20 glass-admin rounded-2xl">
        <i class="fa-solid fa-images text-pink-300 text-5xl mb-4"></i>
        <p class="text-pink-500">No images uploaded yet.</p>
    </div>
    <?php else: ?>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
        <?php foreach ($gallery as $item): ?>
        <div class="relative group rounded-2xl overflow-hidden bg-white shadow-md hover:shadow-xl transition-shadow" style="aspect-ratio:1">
            <img src="../<?= htmlspecialchars($item['image_path']) ?>"
                 alt="<?= htmlspecialchars($item['caption'] ?? '') ?>"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-all duration-300 flex items-center justify-center">
                <form method="POST" class="opacity-0 group-hover:opacity-100 transition-opacity"
                      onsubmit="return confirm('Delete this image?')">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                    <button type="submit" class="w-10 h-10 bg-red-500 text-white rounded-full flex items-center justify-center hover:bg-red-600 shadow-lg">
                        <i class="fa-solid fa-trash text-sm"></i>
                    </button>
                </form>
            </div>
            <?php if (!empty($item['caption'])): ?>
            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-2">
                <p class="text-white text-xs truncate"><?= htmlspecialchars($item['caption']) ?></p>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
<script>
function showFileNames(input) {
    const names = Array.from(input.files).map(f => f.name).join(', ');
    document.getElementById('fileNames').textContent = names ? `Selected: ${names}` : '';
}
</script>
</body></html>
