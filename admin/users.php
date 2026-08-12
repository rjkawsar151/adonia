<?php
require_once '../config/db.php';
require_once '../config/auth.php';
requirePermission('users');
$adminPageTitle = 'Users Management';

$message = '';
$error = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $full_name = trim($_POST['full_name']);
        $username  = trim($_POST['username']);
        $password  = $_POST['password'];
        $role      = $_POST['role'] ?? 'admin';

        // Check if email exists
        $check = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
        $check->execute([$username]);
        if ($check->fetchColumn() > 0) {
            $error = 'User with this email already exists.';
        } else {
            $hashedPass = password_hash($password, PASSWORD_DEFAULT);
            $pdo->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?,?,?,?)")
                ->execute([$full_name, $username, $hashedPass, $role]);
            $message = 'User added successfully.';
        }
    }

    if ($action === 'update_role') {
        $id = (int)$_POST['id'];
        $role = $_POST['role'];
        
        if ($id === $_SESSION['user_id']) {
            $error = 'You cannot change your own role.';
        } else {
            $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
            $stmt->execute([$role, $id]);
            $message = 'User role updated successfully.';
        }
    }

    if ($action === 'delete') {
        $id = (int)$_POST['id'];
        // Prevent deleting yourself
        if ($id === $_SESSION['user_id']) {
            $error = 'You cannot delete your own account.';
        } else {
            $pdo->prepare("DELETE FROM users WHERE id = ? AND role != 'customer'")->execute([$id]);
            $message = 'User deleted successfully.';
        }
    }
}

// User Search and Fetch
$search = trim($_GET['search'] ?? '');
$params = [];
if ($search) {
    $sql = "SELECT id, full_name, email as username, role, created_at FROM users 
            WHERE full_name LIKE ? OR email LIKE ? 
            ORDER BY id DESC LIMIT 50";
    $params = ["%$search%", "%$search%"];
} else {
    $sql = "SELECT id, full_name, email as username, role, created_at FROM users 
            ORDER BY id DESC LIMIT 200";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll();

require_once 'includes/admin_header.php';
require_once 'includes/sidebar.php';
?>
<div class="admin-content p-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="font-playfair text-2xl font-bold text-pink-900">Users Management</h1>
            <p class="text-pink-400 text-sm">Manage administrative access and user roles</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <form action="" method="GET" class="relative">
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search name or email..." class="form-admin pr-10">
                <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-pink-400 hover:text-pink-600">
                    <i class="fa-solid fa-search"></i>
                </button>
            </form>
            <button onclick="document.getElementById('addUserModal').classList.remove('hidden')" class="btn-pink">
                <i class="fa-solid fa-user-plus"></i> Add New User
            </button>
        </div>
    </div>

    <?php if ($message): ?>
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 flex items-center gap-2">
        <i class="fa-solid fa-check-circle"></i> <?= htmlspecialchars($message) ?>
    </div>
    <?php endif; ?>

    <?php if ($error): ?>
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 flex items-center gap-2">
        <i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <!-- Users Table -->
    <div class="glass-admin overflow-hidden">
        <table class="admin-table w-full">
            <thead>
                <tr>
                    <th class="text-left">Full Name</th>
                    <th class="text-left">Username</th>
                    <th class="text-left">Role</th>
                    <th class="text-left">Created At</th>
                    <th class="text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td class="font-medium text-pink-900"><?= htmlspecialchars($u['full_name']) ?></td>
                    <td class="text-gray-500 font-mono text-sm"><?= htmlspecialchars($u['username']) ?></td>
                    <td><span class="px-2 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider <?= $u['role']==='admin'?'bg-pink-100 text-pink-700':($u['role']==='manager'?'bg-blue-100 text-blue-700':'bg-green-100 text-green-700') ?>"><?= $u['role'] ?></span></td>
                    <td class="text-gray-400 text-xs"><?= date('M d, Y h:i A', strtotime($u['created_at'])) ?></td>
                    <td class="flex gap-2">
                        <button onclick="openEditModal(<?= htmlspecialchars(json_encode($u), ENT_QUOTES, 'UTF-8') ?>)" class="w-8 h-8 bg-blue-100 hover:bg-blue-500 text-blue-600 hover:text-white rounded-lg flex items-center justify-center transition-colors">
                            <i class="fa-solid fa-edit text-xs"></i>
                        </button>

                        <?php if ($u['id'] !== $_SESSION['user_id']): ?>
                        <form method="POST" onsubmit="return confirm('Delete this user?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                            <button type="submit" class="w-8 h-8 bg-red-100 hover:bg-red-500 text-red-600 hover:text-white rounded-lg flex items-center justify-center transition-colors">
                                <i class="fa-solid fa-trash text-xs"></i>
                            </button>
                        </form>
                        <?php else: ?>
                        <span class="text-[10px] text-pink-500/50 uppercase font-bold tracking-widest self-center">You</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add User Modal -->
<div id="addUserModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl p-6 w-full max-w-md shadow-2xl">
        <h3 class="font-playfair text-xl font-bold text-pink-900 mb-5">Create Admin User</h3>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-pink-700 mb-1">Full Name</label>
                    <input type="text" name="full_name" required class="form-admin">
                </div>
                <div>
                    <label class="block text-sm font-medium text-pink-700 mb-1">Username</label>
                    <input type="text" name="username" required class="form-admin">
                </div>
                <div>
                    <label class="block text-sm font-medium text-pink-700 mb-1">Password</label>
                    <input type="password" name="password" required class="form-admin">
                </div>
                <div>
                    <label class="block text-sm font-medium text-pink-700 mb-1">Role</label>
                    <select name="role" class="form-admin">
                        <option value="admin">Admin (Full Access)</option>
                        <option value="manager">Manager (Partial Access)</option>
                        <option value="customer_support">Customer Support (Limited Access)</option>
                    </select>
                </div>
            </div>
            <div class="flex gap-3 justify-end mt-6">
                <button type="button" onclick="document.getElementById('addUserModal').classList.add('hidden')" class="btn-outline-pink">Cancel</button>
                <button type="submit" class="btn-pink">Create User</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit User Modal -->
<div id="editUserModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl p-6 w-full max-w-md shadow-2xl">
        <h3 class="font-playfair text-xl font-bold text-pink-900 mb-5">Change User Role</h3>
        <form method="POST">
            <input type="hidden" name="action" value="update_role">
            <input type="hidden" name="id" id="edit_user_id">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-pink-700 mb-1">Full Name</label>
                    <input type="text" id="edit_full_name" disabled class="form-admin bg-gray-50 opacity-70">
                </div>
                <div>
                    <label class="block text-sm font-medium text-pink-700 mb-1">Username / Email</label>
                    <input type="text" id="edit_username" disabled class="form-admin bg-gray-50 opacity-70">
                </div>
                <div>
                    <label class="block text-sm font-medium text-pink-700 mb-1">Role</label>
                    <select name="role" id="edit_role" class="form-admin">
                        <option value="admin">Admin (Full Access)</option>
                        <option value="manager">Manager (Partial Access)</option>
                        <option value="customer_support">Customer Support (Limited Access)</option>
                        <option value="customer">Customer (Regular User)</option>
                    </select>
                </div>
            </div>
            <div class="flex gap-3 justify-end mt-6">
                <button type="button" onclick="document.getElementById('editUserModal').classList.add('hidden')" class="btn-outline-pink">Cancel</button>
                <button type="submit" class="btn-pink">Update Role</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(user) {
    document.getElementById('edit_user_id').value = user.id;
    document.getElementById('edit_full_name').value = user.full_name;
    document.getElementById('edit_username').value = user.username;
    document.getElementById('edit_role').value = user.role;
    document.getElementById('editUserModal').classList.remove('hidden');
}
</script>
</body></html>
