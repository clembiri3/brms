<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Home';
include __DIR__ . '/includes/header.php';
?>

<div style="background:linear-gradient(135deg, #F0F4F8, #FFFFFF); border-radius:var(--radius); padding:60px 40px; text-align:center; margin-bottom:40px; border:1px solid var(--border);">
    <div style="max-width:720px; margin:0 auto;">
        <div style="display:flex; justify-content:center; gap:6px; margin-bottom:16px;">
            <span style="display:inline-block; width:40px; height:6px; border-radius:4px; background:var(--red);"></span>
            <span style="display:inline-block; width:40px; height:6px; border-radius:4px; background:var(--gold);"></span>
            <span style="display:inline-block; width:40px; height:6px; border-radius:4px; background:var(--green);"></span>
        </div>
        <h1 style="font-size:2.6rem; font-weight:800; color:var(--primary); margin-bottom:12px;">Business Registration &amp; Management</h1>
        <p style="font-size:1.2rem; color:var(--muted); max-width:560px; margin:0 auto 28px;">
            The official digital platform for registering and managing SME permits in Ghana.
            No paperwork, no queues – secure, reliable, and efficient.
        </p>
        <?php if (!is_logged_in()): ?>
            <div style="display:flex; gap:16px; justify-content:center; flex-wrap:wrap;">
                <a href="<?= BASE_URL ?>owner/register.php" class="btn"><i class="fas fa-user-plus"></i> Register Your Business</a>
                <a href="<?= BASE_URL ?>owner/login.php" class="btn btn-outline"><i class="fas fa-sign-in-alt"></i> Owner Login</a>
                <a href="<?= BASE_URL ?>admin/login.php" class="btn" style="background:var(--primary-dark);"><i class="fas fa-user-shield"></i> Admin Login</a>
            </div>
        <?php elseif (is_owner()): ?>
            <a href="<?= BASE_URL ?>owner/dashboard.php" class="btn" style="margin-top:12px;"><i class="fas fa-arrow-right"></i> Go to My Dashboard</a>
        <?php elseif (is_admin()): ?>
            <a href="<?= BASE_URL ?>admin/dashboard.php" class="btn" style="margin-top:12px;"><i class="fas fa-arrow-right"></i> Go to Admin Dashboard</a>
        <?php endif; ?>
    </div>
</div>

<div class="stat-grid" style="margin-top:20px;">
    <div class="card" style="text-align:center; padding:32px 20px;">
        <div style="font-size:2.8rem; margin-bottom:12px;">📱</div>
        <h3>Register Online</h3>
        <p class="text-muted">Submit your business details from anywhere and receive a unique reference number instantly.</p>
    </div>
    <div class="card" style="text-align:center; padding:32px 20px;">
        <div style="font-size:2.8rem; margin-bottom:12px;">📊</div>
        <h3>Track Status</h3>
        <p class="text-muted">Check whether your application is pending, approved, or due for renewal at any time.</p>
    </div>
    <div class="card" style="text-align:center; padding:32px 20px;">
        <div style="font-size:2.8rem; margin-bottom:12px;">🔄</div>
        <h3>Renew Easily</h3>
        <p class="text-muted">Get notified when your registration is approaching expiry and renew with a few clicks.</p>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>