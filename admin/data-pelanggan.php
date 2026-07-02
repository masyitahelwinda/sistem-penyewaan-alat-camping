<?php
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../config/database.php';
checkAdmin();
$title = 'Data Pelanggan';
ob_start();

$editUser = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])) {
    $id = (int)$_POST['id'];
    $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    if (!empty($nama_lengkap) && !empty($email)) {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = :email AND id != :id AND role = 'penyewa'");
        $check->execute([':email' => $email, ':id' => $id]);
        if (!$check->fetch()) {
            $pdo->prepare("UPDATE users SET nama_lengkap = :nama, email = :email, no_hp = :no_hp, alamat = :alamat WHERE id = :id")->execute([':nama' => $nama_lengkap, ':email' => $email, ':no_hp' => $no_hp, ':alamat' => $alamat, ':id' => $id]);
            $_SESSION['success'] = 'Data pelanggan berhasil diubah.';
        } else { $_SESSION['error'] = 'Email sudah digunakan pelanggan lain.'; }
    } else { $_SESSION['error'] = 'Nama dan email wajib diisi.'; }
    redirect('data-pelanggan.php');
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    try {
        $pdo->prepare("DELETE FROM rental_items WHERE rental_id IN (SELECT id FROM rentals WHERE user_id = :id)")->execute([':id' => $id]);
        $pdo->prepare("DELETE FROM rentals WHERE user_id = :id")->execute([':id' => $id]);
        $pdo->prepare("DELETE FROM users WHERE id = :id AND role = 'penyewa'")->execute([':id' => $id]);
        $_SESSION['success'] = 'Pelanggan berhasil dihapus.';
    } catch (PDOException $e) { $_SESSION['error'] = 'Tidak dapat menghapus pelanggan ini.'; }
    redirect('data-pelanggan.php');
}

if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id AND role = 'penyewa'");
    $stmt->execute([':id' => $id]);
    $editUser = $stmt->fetch();
    if (!$editUser) redirect('data-pelanggan.php');
}

$stmt = $pdo->query("SELECT u.*, (SELECT COUNT(*) FROM rentals WHERE user_id = u.id) as total_sewa, (SELECT IFNULL(SUM(total_harga), 0) FROM rentals WHERE user_id = u.id AND status = 'selesai') as total_bayar FROM users u WHERE u.role = 'penyewa' ORDER BY u.created_at DESC");
$users = $stmt->fetchAll();
?>

<div class="page-header">
    <h1>Data Pelanggan</h1>
    <p>Kelola data penyewa alat camping</p>
</div>

<?php if ($editUser): ?>
<div class="card" style="max-width:600px;margin-bottom:24px;">
    <h3 style="color:var(--primary);margin-bottom:15px;">Edit Pelanggan: <?= htmlspecialchars($editUser['nama_lengkap']) ?></h3>
    <form method="POST">
        <input type="hidden" name="id" value="<?= $editUser['id'] ?>">
        <div class="form-row">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($editUser['nama_lengkap']) ?>" required>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($editUser['username']) ?>" disabled style="opacity:.7;">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($editUser['email']) ?>" required>
            </div>
            <div class="form-group">
                <label>No. HP</label>
                <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($editUser['no_hp'] ?? '') ?>">
            </div>
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control"><?= htmlspecialchars($editUser['alamat'] ?? '') ?></textarea>
        </div>
        <button type="submit" name="edit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
        <a href="data-pelanggan.php" class="btn" style="background:var(--text-light);color:#fff;padding:12px 24px;border:none;border-radius:var(--radius-sm);cursor:pointer;font-size:14px;font-weight:600;transition:var(--transition);font-family:'Poppins',sans-serif;display:inline-block;text-align:center;text-decoration:none;"><i class="fas fa-times"></i> Batal</a>
    </form>
</div>
<?php endif; ?>

<?php if (empty($users)): ?>
    <div class="alert alert-info">Belum ada pelanggan terdaftar.</div>
<?php else: ?>
<div class="table-container">
    <table>
        <thead><tr><th>#</th><th>Nama</th><th>Username</th><th>Email</th><th>No. HP</th><th>KTP</th><th>Sewa</th><th>Total Bayar</th><th>Tgl Daftar</th><th>Aksi</th></tr></thead>
        <tbody>
            <?php foreach ($users as $i => $u): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><strong><?= htmlspecialchars($u['nama_lengkap']) ?></strong></td>
                <td><?= htmlspecialchars($u['username']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= htmlspecialchars($u['no_hp'] ?? '-') ?></td>
                <td>
                    <?php if (!empty($u['foto_ktp'])): ?>
                        <span style="color:var(--success);"><i class="fas fa-check-circle"></i> Ada</span>
                        <a href="../<?= $u['foto_ktp'] ?>" target="_blank" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
                    <?php else: ?>
                        <span style="color:var(--danger);"><i class="fas fa-times-circle"></i> Belum</span>
                    <?php endif; ?>
                </td>
                <td><?= $u['total_sewa'] ?></td>
                <td><?= formatRupiah($u['total_bayar']) ?></td>
                <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                <td style="white-space:nowrap;">
                    <a href="?edit=<?= $u['id'] ?>" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></a>
                    <a href="?hapus=<?= $u['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus pelanggan ini? Semua data penyewaan akan ikut terhapus.')"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout/admin.php'; ?>
