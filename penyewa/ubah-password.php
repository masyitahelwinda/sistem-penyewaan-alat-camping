<?php
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../config/database.php';
checkPenyewa();
$title = 'Ubah Password';
ob_start();

$user_id = $_SESSION['user_id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password_lama = $_POST['password_lama'] ?? '';
    $password_baru = $_POST['password_baru'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';
    $errors = [];
    if (empty($password_lama)) $errors[] = 'Password lama wajib diisi.';
    if (empty($password_baru)) $errors[] = 'Password baru wajib diisi.';
    if (strlen($password_baru) < 6) $errors[] = 'Password baru minimal 6 karakter.';
    if ($password_baru !== $konfirmasi) $errors[] = 'Konfirmasi password tidak cocok.';
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = :id");
        $stmt->execute([':id' => $user_id]);
        $user = $stmt->fetch();
        if (!password_verify($password_lama, $user['password'])) $errors[] = 'Password lama salah.';
    }
    if (empty($errors)) {
        $hashed = password_hash($password_baru, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = :pass WHERE id = :id");
        $stmt->execute([':pass' => $hashed, ':id' => $user_id]);
        $_SESSION['success'] = 'Password berhasil diubah.';
        redirect('ubah-password.php');
    } else { $_SESSION['error'] = implode('<br>', $errors); }
}
?>

<div class="page-header">
    <h1>Ubah Password</h1>
    <p>Ganti password akun Anda</p>
</div>

<div class="form-card">
    <form method="POST">
        <div class="form-group">
            <label>Password Lama</label>
            <input type="password" name="password_lama" class="form-control" placeholder="Masukkan password lama" required>
        </div>
        <div class="form-group">
            <label>Password Baru</label>
            <input type="password" name="password_baru" class="form-control" placeholder="Minimal 6 karakter" required>
        </div>
        <div class="form-group">
            <label>Konfirmasi Password Baru</label>
            <input type="password" name="konfirmasi_password" class="form-control" placeholder="Ulangi password baru" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;"><i class="fas fa-key"></i> Ubah Password</button>
    </form>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout/penyewa.php'; ?>
