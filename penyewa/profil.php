<?php
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../config/database.php';
checkPenyewa();
$title = 'Profil';
ob_start();

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute([':id' => $user_id]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $errors = [];
    if (empty($nama_lengkap)) $errors[] = 'Nama lengkap wajib diisi.';
    if (empty($email)) $errors[] = 'Email wajib diisi.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
    if (empty($errors)) {
        $cek = $pdo->prepare("SELECT id FROM users WHERE email = :email AND id != :id");
        $cek->execute([':email' => $email, ':id' => $user_id]);
        if ($cek->fetch()) $errors[] = 'Email sudah digunakan.';
    }
    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE users SET nama_lengkap = :nama, email = :email, no_hp = :hp, alamat = :alamat WHERE id = :id");
        $stmt->execute([':nama' => $nama_lengkap, ':email' => $email, ':hp' => $no_hp, ':alamat' => $alamat, ':id' => $user_id]);
        $_SESSION['nama_lengkap'] = $nama_lengkap;

        if (isset($_FILES['foto_ktp']) && $_FILES['foto_ktp']['error'] === UPLOAD_ERR_OK) {
            $upload = uploadKTP($_FILES['foto_ktp']);
            if ($upload['success']) {
                $stmt = $pdo->prepare("UPDATE users SET foto_ktp = :foto WHERE id = :id");
                $stmt->execute([':foto' => $upload['file'], ':id' => $user_id]);
            } else {
                $errors[] = $upload['message'];
            }
        }

        if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] === UPLOAD_ERR_OK) {
            $upload = uploadProfil($_FILES['foto_profil']);
            if ($upload['success']) {
                $stmt = $pdo->prepare("UPDATE users SET foto_profil = :foto WHERE id = :id");
                $stmt->execute([':foto' => $upload['file'], ':id' => $user_id]);
                $_SESSION['foto_profil'] = $upload['file'];
            } else {
                $errors[] = $upload['message'];
            }
        }

        if (empty($errors)) {
            $_SESSION['success'] = 'Profil berhasil diperbarui.';
            redirect('profil.php');
        }
    }
    if (!empty($errors)) { $_SESSION['error'] = implode('<br>', $errors); }
}
?>

<div class="page-header">
    <h1>Profil Saya</h1>
    <p>Kelola informasi akun Anda</p>
</div>

<div class="form-card wide">
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group" style="text-align:center;margin-bottom:24px;">
            <label>Foto Profil</label>
            <div style="margin:10px 0;">
                <img src="<?= !empty($user['foto_profil']) ? '../lihat-profil.php?file=' . urlencode(basename($user['foto_profil'])) : '../assets/img/default-avatar.svg' ?>" alt="Avatar" style="width:100px;height:100px;border-radius:50%;object-fit:cover;border:4px solid var(--accent);">
            </div>
            <input type="file" name="foto_profil" class="form-control" accept=".jpg,.jpeg,.png,.gif,.webp" style="max-width:300px;margin:0 auto;">
            <div style="font-size:12px;color:var(--text-light);margin-top:4px;">Format: JPG/PNG/GIF, maks 2MB</div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Username</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" disabled style="background:#f0f0f0;">
            </div>
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>
            <div class="form-group">
                <label>No. HP</label>
                <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($user['no_hp']) ?>">
            </div>
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control"><?= htmlspecialchars($user['alamat']) ?></textarea>
        </div>
        <div class="form-group">
            <label>KTP</label>
            <?php if (!empty($user['foto_ktp'])): ?>
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
                    <span style="color:var(--success);"><i class="fas fa-check-circle"></i> Sudah upload KTP</span>
                    <a href="../lihat-ktp.php?file=<?= urlencode(basename($user['foto_ktp'])) ?>" target="_blank" class="btn btn-info btn-sm"><i class="fas fa-eye"></i> Lihat</a>
                </div>
            <?php else: ?>
                <div style="margin-bottom:8px;">
                    <span style="color:var(--danger);"><i class="fas fa-times-circle"></i> Belum upload KTP</span>
                </div>
            <?php endif; ?>
            <input type="file" name="foto_ktp" class="form-control" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf">
            <div style="font-size:12px;color:var(--text-light);margin-top:4px;">Format: JPG/PNG/PDF, maks 5MB. Upload ulang untuk mengganti KTP.</div>
        </div>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
    </form>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout/penyewa.php'; ?>
