<?php require_once 'config/functions.php'; ?>
<?php if (isLoggedIn()): redirect(isAdmin() ? 'admin/index.php' : 'penyewa/index.php'); endif; ?>
<?php $title = 'Registrasi'; ob_start(); ?>

<div class="auth-wrapper">
    <div class="auth-card" style="max-width:500px;">
        <div class="auth-logo">
            <h2>Camp<span>Gear</span></h2>
            <p>Daftar akun baru</p>
        </div>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        <?php $old = $_SESSION['old_input'] ?? []; unset($_SESSION['old_input']); ?>
        <form action="auth/register-proses.php" method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" placeholder="Buat username" value="<?= htmlspecialchars($old['username'] ?? '') ?>" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama lengkap" value="<?= htmlspecialchars($old['nama_lengkap'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" placeholder="email@example.com" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="confirm_password" class="form-control" placeholder="Ulangi password" required>
                </div>
            </div>
            <div class="form-group">
                <label>No. HP</label>
                <input type="text" name="no_hp" class="form-control" placeholder="081234567890" value="<?= htmlspecialchars($old['no_hp'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" placeholder="Alamat lengkap"><?= htmlspecialchars($old['alamat'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="btn btn-sewa" style="width:100%;font-size:15px;padding:14px;">Daftar</button>
            <div style="text-align:center;margin-top:15px;font-size:13px;color:var(--text-light);">
                Sudah punya akun? <a href="login.php" style="color:var(--accent);font-weight:600;">Login disini</a>
            </div>
            <div style="text-align:center;margin-top:8px;font-size:12px;color:var(--text-light);">
                <a href="index.php" style="color:var(--primary);"><i class="fas fa-arrow-left"></i> Kembali ke Home</a>
            </div>
        </form>
    </div>
</div>

<?php $content = ob_get_clean(); include 'layout/user.php'; ?>
