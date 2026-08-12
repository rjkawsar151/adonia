<?php
require_once '../config/db.php';
require_once '../config/auth.php';
requirePermission('bookings');
$adminPageTitle = 'Appointments';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_status'])) {
        $id     = (int)$_POST['id'];
        $status = $_POST['status'];
        if (in_array($status, ['pending','confirmed','completed','cancelled'])) {
            $pdo->prepare("UPDATE appointments SET status=? WHERE id=?")->execute([$status, $id]);
            require_once '../includes/mail_helper.php';
            notifyClientOfStatusChange($id, $pdo);
        }
    }
    
    // Bulk Action
    if (isset($_POST['bulk_action']) && !empty($_POST['selected_ids'])) {
        $ids = $_POST['selected_ids']; // Array of IDs
        $action = $_POST['bulk_action'];
        
        if (in_array($action, ['pending','confirmed','completed','cancelled'])) {
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $stmt = $pdo->prepare("UPDATE appointments SET status = ? WHERE id IN ($placeholders)");
            $stmt->execute(array_merge([$action], $ids));
            
            require_once '../includes/mail_helper.php';
            foreach($ids as $id) {
                notifyClientOfStatusChange($id, $pdo);
            }
            $message = "Bulk action '$action' applied successfully.";
        } elseif ($action === 'delete') {
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $stmt = $pdo->prepare("DELETE FROM appointments WHERE id IN ($placeholders)");
            $stmt->execute($ids);
            $message = "Selected appointments deleted successfully.";
        }
    }
    
    if (!isset($message)) {
        header('Location: appointments.php?updated=1');
        exit;
    }
}

// Filter
$statusFilter = $_GET['status'] ?? '';
$search       = trim($_GET['search'] ?? '');
$where = [];
$params = [];
if ($statusFilter) { $where[] = 'a.status = ?'; $params[] = $statusFilter; }
if ($search) { $where[] = '(a.client_name LIKE ? OR a.client_phone LIKE ? OR a.service_name LIKE ?)'; $params = array_merge($params, ["%$search%","%$search%","%$search%"]); }
$whereStr = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$stmt = $pdo->prepare("SELECT a.* FROM appointments a $whereStr ORDER BY a.appointment_date DESC, a.appointment_time DESC");
$stmt->execute($params);
$appointments = $stmt->fetchAll();

require_once 'includes/admin_header.php';
require_once 'includes/sidebar.php';
?>
<div class="admin-content p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="font-playfair text-2xl font-bold text-pink-900">Appointments</h1>
            <p class="text-pink-400 text-sm"><?= count($appointments) ?> record(s) found</p>
        </div>
    </div>

    <?php if (isset($_GET['updated'])): ?>
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-2">
        <i class="fa-solid fa-check-circle"></i> Status updated successfully!
    </div>
    <?php endif; ?>

    <!-- Filters & Bulk Actions -->
    <div class="glass-admin p-4 mb-6">
        <div class="flex flex-col lg:flex-row gap-4 items-center justify-between">
            <form method="GET" class="flex flex-wrap gap-3 flex-1">
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search by name, phone, service..."
                       class="form-admin flex-1 min-w-48">
                <select name="status" class="form-admin w-40">
                    <option value="">All Status</option>
                    <option value="pending"   <?= $statusFilter==='pending'   ? 'selected' : '' ?>>Pending</option>
                    <option value="confirmed" <?= $statusFilter==='confirmed' ? 'selected' : '' ?>>Confirmed</option>
                    <option value="completed" <?= $statusFilter==='completed' ? 'selected' : '' ?>>Completed</option>
                    <option value="cancelled" <?= $statusFilter==='cancelled' ? 'selected' : '' ?>>Cancelled</option>
                </select>
                <button type="submit" class="btn-pink">
                    <i class="fa-solid fa-search"></i> Filter
                </button>
                <a href="appointments" class="btn-outline-pink">Reset</a>
            </form>

            <div id="bulkActionContainer" class="hidden flex items-center gap-3 bg-pink-50 p-2 rounded-xl border border-pink-100">
                <span class="text-xs font-bold text-pink-700 px-2"><span id="selectedCount">0</span> selected</span>
                <select id="bulkActionSelect" class="form-admin w-40 text-xs py-1.5">
                    <option value="">Bulk Action</option>
                    <option value="pending">Mark as Pending</option>
                    <option value="confirmed">Mark as Confirmed</option>
                    <option value="completed">Mark as Completed</option>
                    <option value="cancelled">Mark as Cancelled</option>
                    <option value="delete">Delete Selected</option>
                </select>
                <button onclick="applyBulkAction()" class="btn-pink py-1.5 text-xs">Apply</button>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="glass-admin overflow-hidden">
        <div class="overflow-x-auto">
            <table class="admin-table w-full">
                <thead><tr>
                    <th class="text-left"><input type="checkbox" id="selectAll" class="rounded border-pink-300 text-pink-600 focus:ring-pink-500"></th>
                    <th class="text-left">#</th>
                    <th class="text-left">Client</th>
                    <th class="text-left">Service</th>
                    <th class="text-left">Date & Time</th>
                    <th class="text-left">Status</th>
                    <th class="text-left">Notes</th>
                    <th class="text-left">Action</th>
                </tr></thead>
                <tbody>
                <?php foreach ($appointments as $a): ?>
                <tr>
                    <td><input type="checkbox" name="selected_ids[]" value="<?= $a['id'] ?>" class="appt-checkbox rounded border-pink-300 text-pink-600 focus:ring-pink-500"></td>
                    <td class="text-gray-400 text-xs">#<?= $a['id'] ?></td>
                    <td>
                        <p class="font-semibold text-pink-900"><?= htmlspecialchars($a['client_name']) ?></p>
                        <p class="text-xs text-gray-400"><?= htmlspecialchars($a['client_phone']) ?></p>
                        <?php if ($a['client_email']): ?><p class="text-xs text-gray-400"><?= htmlspecialchars($a['client_email']) ?></p><?php endif; ?>
                    </td>
                    <td class="text-gray-600 text-sm"><?= htmlspecialchars($a['service_name'] ?: 'N/A') ?></td>
                    <td>
                        <p class="font-medium text-pink-700"><?= date('d M Y', strtotime($a['appointment_date'])) ?></p>
                        <p class="text-xs text-gray-400"><?= date('h:i A', strtotime($a['appointment_time'])) ?></p>
                    </td>
                    <td>
                        <form method="POST" class="inline">
                            <input type="hidden" name="id" value="<?= $a['id'] ?>">
                            <input type="hidden" name="update_status" value="1">
                            <select name="status" onchange="this.form.submit()" class="form-admin w-36 text-xs py-1.5">
                                <?php foreach(['pending','confirmed','completed','cancelled'] as $s): ?>
                                <option value="<?= $s ?>" <?= $a['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </td>
                    <td class="text-gray-500 text-xs max-w-36"><?= htmlspecialchars(substr($a['notes'] ?? '', 0, 60)) ?><?= strlen($a['notes'] ?? '') > 60 ? '...' : '' ?></td>
                    <td>
                        <div class="flex gap-1">
                            <a href="tel:<?= htmlspecialchars($a['client_phone']) ?>" class="w-8 h-8 bg-green-100 hover:bg-green-500 text-green-600 hover:text-white rounded-lg flex items-center justify-center transition-colors" title="Call">
                                <i class="fa-solid fa-phone text-xs"></i>
                            </a>
                            <button onclick="deleteAppt(<?= $a['id'] ?>)" class="w-8 h-8 bg-red-100 hover:bg-red-500 text-red-600 hover:text-white rounded-lg flex items-center justify-center transition-colors" title="Delete">
                                <i class="fa-solid fa-trash text-xs"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($appointments)): ?>
                <tr><td colspan="7" class="text-center text-gray-400 py-12">No appointments found</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<form id="deleteApptForm" method="POST" action="ajax/delete_appointment.php" class="hidden">
    <input type="hidden" name="id" id="deleteApptId">
</form>
<form id="bulkActionForm" method="POST" class="hidden">
    <input type="hidden" name="bulk_action" id="bulkActionInput">
</form>

<script>
function deleteAppt(id) {
    if (!confirm('Delete this appointment?')) return;
    fetch('ajax/delete_appointment.php', {method:'POST', body: new URLSearchParams({id})})
    .then(() => location.reload());
}

// Bulk Action Logic
const selectAll = document.getElementById('selectAll');
const checkboxes = document.querySelectorAll('.appt-checkbox');
const bulkActionContainer = document.getElementById('bulkActionContainer');
const selectedCount = document.getElementById('selectedCount');
const bulkActionForm = document.getElementById('bulkActionForm');

function updateBulkUI() {
    const checked = document.querySelectorAll('.appt-checkbox:checked');
    selectedCount.textContent = checked.length;
    if (checked.length > 0) {
        bulkActionContainer.classList.remove('hidden');
    } else {
        bulkActionContainer.classList.add('hidden');
    }
}

selectAll.addEventListener('change', function() {
    checkboxes.forEach(cb => cb.checked = this.checked);
    updateBulkUI();
});

checkboxes.forEach(cb => {
    cb.addEventListener('change', updateBulkUI);
});

function applyBulkAction() {
    const action = document.getElementById('bulkActionSelect').value;
    if (!action) return;
    
    if (action === 'delete' && !confirm('Delete selected appointments?')) return;
    
    document.getElementById('bulkActionInput').value = action;
    
    // Add selected IDs to form
    const checked = document.querySelectorAll('.appt-checkbox:checked');
    checked.forEach(cb => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'selected_ids[]';
        input.value = cb.value;
        bulkActionForm.appendChild(input);
    });
    
    bulkActionForm.submit();
}
</script>
</body></html>
