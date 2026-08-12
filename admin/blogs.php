<?php
require_once '../config/db.php';
require_once '../config/auth.php';
requirePermission('blogs');
$adminPageTitle = 'Blog Management';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add' || $action === 'edit') {
        $id               = (int)($_POST['id'] ?? 0);
        $title            = trim($_POST['title']);
        $slug             = trim($_POST['slug']);
        $content          = $_POST['content'];
        $meta_title       = trim($_POST['meta_title']);
        $meta_description = trim($_POST['meta_description']);
        $is_active        = isset($_POST['is_active']) ? 1 : 0;

        // Simple slug generation if empty
        if (empty($slug)) {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
        }

        // Handle Image Upload
        $imagePath = $_POST['existing_image'] ?? '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/blog/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            
            $fileExtension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $fileName = uniqid('blog_') . '.' . $fileExtension;
            $targetPath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                $imagePath = 'uploads/blog/' . $fileName;
            }
        }

        if ($action === 'add') {
            $pdo->prepare("INSERT INTO blogs (title, slug, content, image, meta_title, meta_description, is_active) VALUES (?,?,?,?,?,?,?)")
                ->execute([$title, $slug, $content, $imagePath, $meta_title, $meta_description, $is_active]);
        } else {
            $pdo->prepare("UPDATE blogs SET title=?, slug=?, content=?, image=?, meta_title=?, meta_description=?, is_active=? WHERE id=?")
                ->execute([$title, $slug, $content, $imagePath, $meta_title, $meta_description, $is_active, $id]);
        }
    }

    if ($action === 'delete') {
        $id = (int)$_POST['id'];
        $pdo->prepare("DELETE FROM blogs WHERE id=?")->execute([$id]);
    }

    header('Location: blogs.php');
    exit;
}

$blogs = $pdo->query("SELECT * FROM blogs ORDER BY created_at DESC")->fetchAll();

require_once 'includes/admin_header.php';
require_once 'includes/sidebar.php';
?>
<!-- CKEditor 5 Classic CDN -->
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<style>
    .ck-editor__editable_inline {
        min-height: 400px;
        font-family: 'Poppins', sans-serif;
        padding: 20px !important;
        border: 1.5px solid #F8BBD0 !important;
        border-radius: 0 0 8px 8px !important;
    }
    .ck-toolbar {
        background: #fdf2f8 !important;
        border: 1.5px solid #F8BBD0 !important;
        border-bottom: none !important;
        border-radius: 8px 8px 0 0 !important;
    }
    .ck.ck-editor__editable_inline:focus {
        border-color: #F8BBD0 !important;
        box-shadow: 0 0 0 3px rgba(248, 187, 208, 0.25) !important;
    }
</style>
<script>
let editorInstance;
document.addEventListener('DOMContentLoaded', function() {
    ClassicEditor
        .create(document.querySelector('#blogContent'), {
            placeholder: 'Write your blog content here...',
            toolbar: [
                'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'insertTable', 'undo', 'redo'
            ]
        })
        .then(editor => {
            editorInstance = editor;
        })
        .catch(error => {
            console.error(error);
        });

    document.getElementById('blogForm').addEventListener('submit', function() {
        if (editorInstance) {
            document.getElementById('blogContent').value = editorInstance.getData();
        }
    });
});
</script>
<div class="admin-content p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="font-playfair text-2xl font-bold text-pink-900">Blog Management</h1>
            <p class="text-pink-400 text-sm"><?= count($blogs) ?> articles published</p>
        </div>
        <button onclick="openBlogModal()" class="btn-pink">
            <i class="fa-solid fa-plus"></i> Add New Post
        </button>
    </div>

    <!-- Blogs Table -->
    <div class="glass-admin overflow-hidden">
        <table class="admin-table w-full">
            <thead>
                <tr>
                    <th class="text-left">Image</th>
                    <th class="text-left">Title & Slug</th>
                    <th class="text-left">Status</th>
                    <th class="text-left">Date</th>
                    <th class="text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($blogs as $b): ?>
                <tr>
                    <td>
                        <div class="w-16 h-10 rounded overflow-hidden bg-gray-100">
                            <?php if ($b['image']): ?>
                                <img src="../<?= htmlspecialchars($b['image']) ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-gray-300 text-xs text-center p-1">No Image</div>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td>
                        <p class="font-semibold text-pink-900"><?= htmlspecialchars($b['title']) ?></p>
                        <p class="text-xs text-gray-400"><?= htmlspecialchars($b['slug']) ?></p>
                    </td>
                    <td>
                        <?= $b['is_active'] ? '<span class="badge badge-confirmed">Active</span>' : '<span class="badge badge-cancelled">Draft</span>' ?>
                    </td>
                    <td class="text-xs text-gray-500">
                        <?= date('M d, Y', strtotime($b['created_at'])) ?>
                    </td>
                    <td>
                        <div class="flex gap-2">
                            <button onclick="openBlogModal(<?= htmlspecialchars(json_encode($b), ENT_QUOTES, 'UTF-8') ?>)" class="w-8 h-8 bg-blue-100 hover:bg-blue-500 text-blue-600 hover:text-white rounded-lg flex items-center justify-center">
                                <i class="fa-solid fa-pen text-xs"></i>
                            </button>
                            <form method="POST" onsubmit="return confirm('Delete this blog post?')">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $b['id'] ?>">
                                <button type="submit" class="w-8 h-8 bg-red-100 hover:bg-red-500 text-red-600 hover:text-white rounded-lg flex items-center justify-center">
                                    <i class="fa-solid fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($blogs)): ?>
                <tr>
                    <td colspan="5" class="text-center py-10 text-gray-400 italic">No blog posts found. Click "Add New Post" to start.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Blog Modal -->
<div id="blogModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl p-6 w-full max-w-4xl shadow-2xl max-h-[90vh] overflow-y-auto">
        <h3 class="font-playfair text-xl font-bold text-pink-900 mb-5" id="modalTitle">Add New Post</h3>
        <form method="POST" enctype="multipart/form-data" id="blogForm">
            <input type="hidden" name="action" id="blogAction" value="add">
            <input type="hidden" name="id" id="blogId">
            <input type="hidden" name="existing_image" id="existingImage">

            <div class="grid md:grid-cols-2 gap-6">
                <!-- Left Column -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-pink-700 mb-1">Title *</label>
                        <input type="text" name="title" id="blogTitle" required class="form-admin" onkeyup="generateSlug(this.value)">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-pink-700 mb-1">Slug (URL friendly) *</label>
                        <input type="text" name="slug" id="blogSlug" required class="form-admin">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-pink-700 mb-1">Featured Image</label>
                        <input type="file" name="image" accept="image/*" class="form-admin">
                        <p class="text-[10px] text-gray-400 mt-1">Recommended size: 1200x800px</p>
                    </div>
                    <div class="flex items-center gap-2 pt-2">
                        <input type="checkbox" name="is_active" id="blogActive" checked class="w-4 h-4 accent-pink-600">
                        <label for="blogActive" class="text-sm text-pink-700 font-medium">Published</label>
                    </div>
                </div>

                <!-- Right Column (SEO) -->
                <div class="space-y-4 bg-pink-50/50 p-4 rounded-xl border border-pink-100">
                    <p class="font-bold text-pink-900 text-sm italic">SEO Settings</p>
                    <div>
                        <label class="block text-sm font-medium text-pink-700 mb-1">Meta Title</label>
                        <input type="text" name="meta_title" id="blogMetaTitle" class="form-admin bg-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-pink-700 mb-1">Meta Description</label>
                        <textarea name="meta_description" id="blogMetaDesc" rows="3" class="form-admin bg-white resize-none"></textarea>
                    </div>
                </div>

                <!-- Full Width Bottom -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-pink-700 mb-1">Content *</label>
                    <textarea name="content" id="blogContent" rows="12" class="form-admin min-h-[400px]" placeholder="Write your blog content here..."></textarea>
                </div>
            </div>

            <div class="flex gap-3 justify-end mt-8 border-t border-pink-100 pt-5">
                <button type="button" onclick="closeBlogModal()" class="btn-outline-pink">Cancel</button>
                <button type="submit" class="btn-pink"><i class="fa-solid fa-save"></i> Save Post</button>
            </div>
        </form>
    </div>
</div>

<script>
function generateSlug(title) {
    if (document.getElementById('blogAction').value === 'add') {
        const slug = title.toLowerCase()
            .trim()
            .replace(/[^\w\s-]/g, '')
            .replace(/[\s_-]+/g, '-')
            .replace(/^-+|-+$/g, '');
        document.getElementById('blogSlug').value = slug;
        document.getElementById('blogMetaTitle').value = title;
    }
}

function openBlogModal(b = null) {
    const modal = document.getElementById('blogModal');
    const form = document.getElementById('blogForm');
    
    if (b) {
        document.getElementById('modalTitle').textContent = 'Edit Post';
        document.getElementById('blogAction').value = 'edit';
        document.getElementById('blogId').value = b.id;
        document.getElementById('blogTitle').value = b.title;
        document.getElementById('blogSlug').value = b.slug;
        if (editorInstance) {
            editorInstance.setData(b.content || '');
        } else {
            document.getElementById('blogContent').value = b.content || '';
        }
        document.getElementById('blogMetaTitle').value = b.meta_title || '';
        document.getElementById('blogMetaDesc').value = b.meta_description || '';
        document.getElementById('blogActive').checked = b.is_active == 1;
        document.getElementById('existingImage').value = b.image || '';
    } else {
        document.getElementById('modalTitle').textContent = 'Add New Post';
        document.getElementById('blogAction').value = 'add';
        form.reset();
        document.getElementById('blogId').value = '';
        document.getElementById('existingImage').value = '';
        document.getElementById('blogActive').checked = true;
        if (editorInstance) {
            editorInstance.setData('');
        } else {
            document.getElementById('blogContent').value = '';
        }
    }
    
    modal.classList.remove('hidden');
}

function closeBlogModal() {
    document.getElementById('blogModal').classList.add('hidden');
    document.getElementById('blogForm').reset();
    if (editorInstance) {
        editorInstance.setData('');
    } else {
        document.getElementById('blogContent').value = '';
    }
}
</script>
</body></html>
