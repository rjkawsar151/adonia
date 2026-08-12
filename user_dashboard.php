<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once 'config/db.php';
$userId = $_SESSION['user_id'];

// Get user bookings
$stmt = $pdo->prepare("SELECT * FROM appointments WHERE client_email = ? ORDER BY appointment_date DESC");
$stmt->execute([$_SESSION['user_email']]);
$bookings = $stmt->fetchAll();

// Get user suggestions
$stmt = $pdo->prepare("SELECT * FROM suggestions WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$userId]);
$suggestions = $stmt->fetchAll();

// Get user images
$stmt = $pdo->prepare("SELECT * FROM user_images WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$userId]);
$userImages = $stmt->fetchAll();

// Get full user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$userData = $stmt->fetch();

$pageTitle = 'Dashboard – ' . $_SESSION['user_name'];
require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col lg:flex-row gap-8">
        
        <!-- Sidebar -->
        <div class="lg:w-1/4">
            <div class="glass-card p-6 sticky top-24">
                <div class="flex flex-col items-center text-center mb-8">
                    <div class="w-20 h-20 bg-pink-100 rounded-full flex items-center justify-center text-pink-600 text-3xl mb-4 border-2 border-pink-200 overflow-hidden">
                        <?php if (!empty($userData['profile_image'])): ?>
                            <img src="<?= htmlspecialchars($userData['profile_image']) ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <i class="fa-solid fa-user"></i>
                        <?php endif; ?>
                    </div>
                    <h2 class="font-playfair text-xl font-bold text-pink-900"><?= htmlspecialchars($userData['full_name']) ?></h2>
                    <p class="text-xs text-pink-400"><?= htmlspecialchars($userData['email']) ?></p>
                </div>

                <nav class="space-y-2">
                    <button onclick="switchTab('bookings')" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all hover:bg-pink-50 text-pink-700 active-tab" id="tabBtn_bookings">
                        <i class="fa-solid fa-calendar-check w-5 text-center"></i> My Bookings
                    </button>
                    <button onclick="switchTab('profile')" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all hover:bg-pink-50 text-pink-700" id="tabBtn_profile">
                        <i class="fa-solid fa-user-gear w-5 text-center"></i> Edit Profile
                    </button>
                    <button onclick="switchTab('suggestions')" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all hover:bg-pink-50 text-pink-700" id="tabBtn_suggestions">
                        <i class="fa-solid fa-lightbulb w-5 text-center"></i> Suggestions
                    </button>
                    <button onclick="switchTab('gallery')" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all hover:bg-pink-50 text-pink-700" id="tabBtn_gallery">
                        <i class="fa-solid fa-images w-5 text-center"></i> Submit Images
                    </button>
                    <div class="pt-4 border-t border-pink-100 mt-4">
                        <a href="ajax/logout_user.php" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all hover:bg-red-50 text-red-500">
                            <i class="fa-solid fa-right-from-bracket w-5 text-center"></i> Sign Out
                        </a>
                    </div>
                </nav>
            </div>
        </div>

        <!-- Content Area -->
        <div class="lg:w-3/4">
            
            <!-- Bookings Tab -->
            <div id="tab_bookings" class="tab-content">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-playfair text-2xl font-bold text-pink-900">My Appointment History</h2>
                    <a href="book" class="btn-primary py-2 px-6 text-sm">Book New</a>
                </div>
                
                <?php if (empty($bookings)): ?>
                    <div class="glass-card p-12 text-center">
                        <i class="fa-regular fa-calendar-xmark text-5xl text-pink-200 mb-4 block"></i>
                        <p class="text-pink-600">You haven't made any bookings yet.</p>
                    </div>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach ($bookings as $b): ?>
                            <div class="glass-card p-5 flex flex-col md:flex-row items-center justify-between gap-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-pink-50 rounded-xl flex items-center justify-center text-pink-500 text-xl">
                                        <i class="fa-solid fa-scissors"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-pink-900"><?= htmlspecialchars($b['service_name']) ?></h4>
                                        <p class="text-xs text-gray-500"><?= date('d M Y', strtotime($b['appointment_date'])) ?> at <?= date('h:i A', strtotime($b['appointment_time'])) ?></p>
                                    </div>
                                    </div>
                                <div class="flex items-center gap-6">
                                    <span class="badge-status-<?= $b['status'] ?> px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">
                                        <?= $b['status'] ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Profile Tab -->
            <div id="tab_profile" class="tab-content hidden">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-playfair text-2xl font-bold text-pink-900">Edit Profile</h2>
                </div>
                <div class="glass-card p-5">
                    <form id="profileForm" enctype="multipart/form-data">
                        <div class="grid md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-bold text-pink-800 mb-2">Full Name</label>
                                <input type="text" name="full_name" value="<?= htmlspecialchars($userData['full_name']) ?>" required class="form-input">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-pink-800 mb-2">Email (Not Changable)</label>
                                <input type="email" value="<?= htmlspecialchars($userData['email']) ?>" disabled class="form-input bg-pink-50/50">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-pink-800 mb-2">Birth Date</label>
                                <input type="date" name="birth_date" value="<?= $userData['birth_date'] ?>" class="form-input">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-pink-800 mb-2">Profile Image</label>
                                <input type="file" name="profile_image" accept="image/*" class="form-input text-xs">
                            </div>
                        </div>
                        <div class="mb-6">
                            <label class="block text-sm font-bold text-pink-800 mb-2">Address</label>
                            <textarea name="address" rows="3" class="form-input"><?= htmlspecialchars($userData['address'] ?? '') ?></textarea>
                        </div>
                        <button type="submit" class="btn-primary px-10 py-3">Update Profile</button>
                    </form>
                </div>
            </div>

            <!-- Suggestions Tab -->
            <div id="tab_suggestions" class="tab-content hidden">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-playfair text-2xl font-bold text-pink-900">Your Suggestions</h2>
                </div>
                
                <div class="glass-card p-5 mb-8">
                    <h3 class="text-sm font-bold text-pink-800 mb-4 uppercase tracking-widest">Submit Feedback</h3>
                    <form id="suggestionForm">
                        <textarea name="message" required rows="4" placeholder="How can we improve our services? We'd love to hear from you..." class="form-input mb-4"></textarea>
                        <button type="submit" class="btn-primary px-8 py-3">Submit Suggestion</button>
                    </form>
                </div>

                <div class="space-y-4">
                    <h3 class="text-sm font-bold text-pink-800 mb-4 uppercase tracking-widest">Past Feedback</h3>
                    <?php foreach ($suggestions as $s): ?>
                        <div class="glass-card p-4 bg-pink-50/30">
                            <p class="text-sm text-pink-900 italic mb-2">"<?= htmlspecialchars($s['message']) ?>"</p>
                            <p class="text-[10px] text-pink-400 font-bold"><?= date('d M Y, h:i A', strtotime($s['created_at'])) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Gallery Tab -->
            <div id="tab_gallery" class="tab-content hidden">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-playfair text-2xl font-bold text-pink-900">Gallery Submissions</h2>

                </div>

                <div class="glass-card p-5 mb-8">
                    <h3 class="text-sm font-bold text-pink-800 mb-4 uppercase tracking-widest">Upload Image</h3>
                    <form id="uploadForm" enctype="multipart/form-data">
                        <div class="grid md:grid-cols-3 gap-4 mb-4">
                            <div>
                                <label class="block text-xs font-bold text-pink-700 mb-1">Select Photo</label>
                                <input type="file" name="image" required accept="image/*" class="form-input text-xs">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-pink-700 mb-1">Title</label>
                                <input type="text" name="title" placeholder="Stunning Look" required class="form-input">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-pink-700 mb-1">Short Caption</label>
                                <input type="text" name="caption" placeholder="Hair makeover by Adonia" class="form-input">
                            </div>
                        </div>
                        <button type="submit" class="btn-primary px-8 py-3">Upload to Gallery</button>
                    </form>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <?php foreach ($userImages as $img): ?>
                        <div class="relative aspect-square rounded-2xl overflow-hidden shadow-lg group">
                            <img src="<?= htmlspecialchars($img['image_path']) ?>" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center p-2 text-center">
                                <span class="text-[10px] font-bold px-2 py-1 rounded bg-white/20 text-white backdrop-blur-sm mb-2">
                                    <?= $img['is_approved'] ? '✅ Approved' : '⏳ Pending' ?>
                                </span>
                                <p class="text-white text-[10px]"><?= htmlspecialchars($img['caption']) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
.active-tab {
    background-color: #fce7f3; /* pink-100 */
    box-shadow: 0 4px 12px rgba(233, 30, 140, 0.1);
}
.badge-status-pending { background: #fef3c7; color: #92400e; }
.badge-status-confirmed { background: #d1fae5; color: #065f46; }
.badge-status-completed { background: #dbeafe; color: #1e40af; }
.badge-status-cancelled { background: #fee2e2; color: #991b1b; }
</style>

<script>
function switchTab(tabId) {
    document.querySelectorAll('.tab-content').forEach(t => t.classList.add('hidden'));
    document.getElementById('tab_' + tabId).classList.remove('hidden');
    
    document.querySelectorAll('[id^="tabBtn_"]').forEach(b => b.classList.remove('active-tab'));
    document.getElementById('tabBtn_' + tabId).classList.add('active-tab');
}

// Form Handlers
document.getElementById('suggestionForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = this.querySelector('button');
    btn.disabled = true;
    fetch('ajax/user_actions.php?action=suggestion', {
        method: 'POST',
        body: new FormData(this)
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showToast('Thank you for your suggestion!', 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast(data.message, 'error');
            btn.disabled = false;
        }
    });
});

document.getElementById('uploadForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = this.querySelector('button');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Uploading...';
    fetch('ajax/user_actions.php?action=upload', {
        method: 'POST',
        body: new FormData(this)
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showToast('Image uploaded! Pending approval.', 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast(data.message, 'error');
            btn.disabled = false;
            btn.innerHTML = 'Upload to Gallery';
        }
    });
});
document.getElementById('profileForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = this.querySelector('button');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Saving...';
    fetch('ajax/user_actions.php?action=update_profile', {
        method: 'POST',
        body: new FormData(this)
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showToast('Profile updated successfully!', 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast(data.message, 'error');
            btn.disabled = false;
            btn.innerHTML = 'Update Profile';
        }
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
