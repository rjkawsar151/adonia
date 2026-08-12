<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: user_dashboard.php');
    exit;
}
$pageTitle = 'Sign In – Adonia Beauty Salon';
require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>
<script src="https://accounts.google.com/gsi/client" async defer></script>

<section class="min-h-[80vh] flex items-center justify-center py-12 px-4">
    <div class="glass-card max-w-md w-full p-8 md:p-10 fade-in">
        <div class="text-center mb-8">
            <h1 class="font-playfair text-3xl font-bold text-pink-900 mb-2">Welcome Back</h1>
            <p class="text-pink-500 text-sm">Sign in to manage your bookings</p>
        </div>

        <form id="loginForm" class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-pink-700 mb-1">Email Address</label>
                <div class="relative">
                    <input type="email" name="email" required placeholder="jane@example.com" class="form-input pl-10">
                    <i class="fa-solid fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-pink-300"></i>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-pink-700 mb-1">Password</label>
                <div class="relative">
                    <input type="password" name="password" required placeholder="••••••••" class="form-input pl-10">
                    <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-pink-300"></i>
                </div>
            </div>
            
            <div class="text-right">
                <a href="#" class="text-xs text-pink-500 hover:text-pink-700">Forgot Password?</a>
            </div>

            <button type="submit" class="btn-primary w-full justify-center py-3.5 text-base shadow-pink-200">
                <i class="fa-solid fa-right-to-bracket me-2"></i> Sign In
            </button>
        </form>

        <div class="relative my-8">
            <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-pink-100"></div></div>
            <div class="relative flex justify-center text-xs uppercase"><span class="bg-white px-4 text-pink-400 font-bold tracking-widest">Or Continue With</span></div>
        </div>

        <div class="flex justify-center">
            <div id="g_id_onload"
                data-client_id="<?= htmlspecialchars(getenv('GOOGLE_CLIENT_ID') ?: '') ?>"
                data-context="signin"
                data-ux_mode="popup"
                data-callback="handleGoogleLogin"
                data-auto_prompt="false">
            </div>
            <div class="g_id_signin"
                data-type="standard"
                data-shape="pill"
                data-theme="outline"
                data-text="signin_with"
                data-size="large"
                data-logo_alignment="left">
            </div>
        </div>

        <div class="mt-8 pt-6 border-t border-pink-100 text-center">
            <p class="text-pink-700/60 text-sm">
                New to Adonia? 
                <a href="register" class="font-bold text-pink-600 hover:text-pink-800 transition-colors">Create Account</a>
            </p>
        </div>
    </div>
</section>

<script>
function handleGoogleLogin(response) {
    const token = response.credential;
    if (!token) return;

    const params = new URLSearchParams();
    params.append('token', token);

    fetch('ajax/user_auth.php?action=google_login', {
        method: 'POST',
        body: params
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showToast('Successfully signed in!', 'success');
            setTimeout(() => window.location.href = data.redirect || 'user_dashboard.php', 1000);
        } else {
            showToast(data.message || 'Google Sign-In failed', 'error');
        }
    })
    .catch(err => {
        console.error("Google Auth Error:", err);
        showToast('Network error during Google Sign-In', 'error');
    });
}

document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = this.querySelector('button');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Signing In...';
    
    fetch('ajax/user_auth.php?action=login', {
        method: 'POST',
        body: new FormData(this)
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showToast('Success! Redirecting...', 'success');
            setTimeout(() => window.location.href = data.redirect || 'user_dashboard.php', 1000);
        } else {
            showToast(data.message, 'error');
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-right-to-bracket me-2"></i> Sign In';
        }
    })
    .catch(() => {
        showToast('Network error', 'error');
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-right-to-bracket me-2"></i> Sign In';
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
