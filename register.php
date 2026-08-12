<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: user_dashboard.php');
    exit;
}
$pageTitle = 'Join Adonia – Registration';
require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>

<section class="min-h-[80vh] flex items-center justify-center py-12 px-4">
    <div class="glass-card max-w-md w-full p-8 md:p-10 fade-in">
        <div class="text-center mb-8">
            <h1 class="font-playfair text-3xl font-bold text-pink-900 mb-2">Create Account</h1>
            <p class="text-pink-500 text-sm">Join our beauty community today</p>
        </div>

        <form id="registerForm" class="space-y-5">
            <div id="step1" class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-pink-700 mb-1">Full Name</label>
                    <div class="relative">
                        <input type="text" name="full_name" required placeholder="Jane Doe" class="form-input pl-10">
                        <i class="fa-solid fa-user absolute left-4 top-1/2 -translate-y-1/2 text-pink-300"></i>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-pink-700 mb-1">Email Address</label>
                    <div class="relative">
                        <input type="email" name="email" required placeholder="jane@example.com" class="form-input pl-10">
                        <i class="fa-solid fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-pink-300"></i>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-pink-700 mb-1">Phone Number</label>
                    <div class="relative">
                        <input type="text" name="phone" placeholder="+880..." class="form-input pl-10">
                        <i class="fa-solid fa-phone absolute left-4 top-1/2 -translate-y-1/2 text-pink-300"></i>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-pink-700 mb-1">Password</label>
                    <div class="relative">
                        <input type="password" name="password" required placeholder="••••••••" class="form-input pl-10">
                        <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-pink-300"></i>
                    </div>
                </div>
                <button type="submit" class="btn-primary w-full justify-center py-3.5 text-base shadow-pink-200">
                    <i class="fa-solid fa-paper-plane me-2"></i> Send OTP
                </button>
            </div>

            <div id="step2" class="hidden space-y-5">
                <div class="bg-pink-50 p-4 rounded-xl border border-pink-100 text-center mb-4">
                    <p class="text-xs text-pink-600">We've sent a 6-digit code to your email. Please enter it below to verify.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-pink-700 mb-1">OTP Code</label>
                    <div class="relative">
                        <input type="text" name="otp" placeholder="000000" class="form-input pl-10 tracking-[10px] text-center font-bold">
                        <i class="fa-solid fa-key absolute left-4 top-1/2 -translate-y-1/2 text-pink-300"></i>
                    </div>
                </div>
                <button type="button" id="verifyBtn" class="btn-primary w-full justify-center py-3.5 text-base shadow-pink-200">
                    <i class="fa-solid fa-user-check me-2"></i> Verify & Register
                </button>
                <div class="text-center">
                    <button type="submit" class="text-xs text-pink-500 hover:text-pink-700 font-bold uppercase tracking-widest">Resend Code</button>
                </div>
            </div>
        </form>

        <div class="mt-8 pt-6 border-t border-pink-100 text-center">
            <p class="text-pink-700/60 text-sm">
                Already have an account? 
                <a href="login" class="font-bold text-pink-600 hover:text-pink-800 transition-colors">Sign In Here</a>
            </p>
        </div>
    </div>
</section>

<script>
const registerForm = document.getElementById('registerForm');
const verifyBtn = document.getElementById('verifyBtn');
const step1 = document.getElementById('step1');
const step2 = document.getElementById('step2');

registerForm.addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = this.querySelector('button[type="submit"]');
    const oldText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Sending...';
    
    fetch('ajax/user_auth.php?action=send_otp', {
        method: 'POST',
        body: new FormData(this)
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showToast('OTP sent to your email!', 'success');
            step1.classList.add('hidden');
            step2.classList.remove('hidden');
        } else {
            showToast(data.message, 'error');
        }
        btn.disabled = false;
        btn.innerHTML = oldText;
    })
    .catch(() => {
        showToast('Network error', 'error');
        btn.disabled = false;
        btn.innerHTML = oldText;
    });
});

verifyBtn.addEventListener('click', function() {
    this.disabled = true;
    this.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Verifying...';
    
    fetch('ajax/user_auth.php?action=verify_register', {
        method: 'POST',
        body: new FormData(registerForm)
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showToast('Account verified! Redirecting...', 'success');
            setTimeout(() => window.location.href = 'user_dashboard.php', 1500);
        } else {
            showToast(data.message, 'error');
            this.disabled = false;
            this.innerHTML = '<i class="fa-solid fa-user-check me-2"></i> Verify & Register';
        }
    })
    .catch(() => {
        showToast('Network error', 'error');
        this.disabled = false;
        this.innerHTML = '<i class="fa-solid fa-user-check me-2"></i> Verify & Register';
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
