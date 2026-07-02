<?php require_once 'config/functions.php'; ?>
<?php if (isLoggedIn()): redirect(isAdmin() ? 'admin/index.php' : 'penyewa/index.php'); endif; ?>
<?php $title = 'Login'; ob_start(); ?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-logo">
            <h2>Camp<span>Gear</span></h2>
            <p>Masuk ke akun Anda</p>
        </div>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <form action="auth/login-proses.php" method="POST">
            <div class="form-group">
                <label>Username / Email</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username atau email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-sewa" style="width:100%;font-size:15px;padding:14px;">Login</button>
            <div style="text-align:center;margin-top:15px;font-size:13px;color:var(--text-light);">
                Belum punya akun? <a href="register.php" style="color:var(--accent);font-weight:600;">Daftar disini</a>
            </div>
            <div style="text-align:center;margin-top:8px;font-size:12px;color:var(--text-light);">
                <a href="index.php" style="color:var(--primary);"><i class="fas fa-arrow-left"></i> Kembali ke Home</a>
            </div>
        </form>
    </div>
</div>

<?php $content = ob_get_clean(); include 'layout/user.php'; ?>
