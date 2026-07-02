<?php
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../config/database.php';
checkAdmin();
$title = 'Edit Alat';
ob_start();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM items WHERE id = :id");
$stmt->execute([':id' => $id]);
$item = $stmt->fetch();
if (!$item) { $_SESSION['error'] = 'Alat tidak ditemukan.'; redirect('data-alat.php'); }

$categories = $pdo->query("SELECT * FROM categories ORDER BY nama_kategori")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_alat = trim($_POST['nama_alat'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $harga_sewa = str_replace('.', '', $_POST['harga_sewa'] ?? '0');
    $stok = (int)($_POST['stok'] ?? 1);
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $status = $_POST['status'] ?? 'tersedia';
    $gambar = $item['gambar'];
    $errors = [];
    if (empty($nama_alat)) $errors[] = 'Nama alat wajib diisi.';
    if ($harga_sewa <= 0) $errors[] = 'Harga sewa harus lebih dari 0.';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $upload = uploadGambar($_FILES['gambar']);
        if ($upload['success']) $gambar = $upload['file'];
        else $errors[] = $upload['message'];
    }
    if (empty($errors)) {
        $slug = generateSlug($nama_alat);
        $stmt = $pdo->prepare("UPDATE items SET category_id=:cat, nama_alat=:nama, slug=:slug, deskripsi=:desc, harga_sewa=:harga, stok=:stok, gambar=:gambar, status=:status WHERE id=:id");
        $stmt->execute([':cat' => $category_id ?: null, ':nama' => $nama_alat, ':slug' => $slug, ':desc' => $deskripsi, ':harga' => $harga_sewa, ':stok' => $stok, ':gambar' => $gambar, ':status' => $status, ':id' => $id]);
        $_SESSION['success'] = 'Alat berhasil diperbarui.';
        redirect('data-alat.php');
    } else { $_SESSION['error'] = implode('<br>', $errors); }
}
?>

<div class="page-header">
    <h1>Edit Alat</h1>
    <p>Perbarui data alat camping</p>
</div>

<div class="form-card wide">
    <form method="POST" enctype="multipart/form-data">
        <div class="form-row">
            <div class="form-group">
                <label>Nama Alat</label>
                <input type="text" name="nama_alat" class="form-control" value="<?= htmlspecialchars($item['nama_alat']) ?>" required>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <select name="category_id" class="form-control">
                    <option value="">-- Pilih Kategori --</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $item['category_id'] == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['nama_kategori']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Harga Sewa per Hari (Rp)</label>
                <input type="text" name="harga_sewa" id="harga_sewa" class="form-control" value="<?= number_format($item['harga_sewa'], 0, ',', '.') ?>" required>
            </div>
            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stok" class="form-control" value="<?= $item['stok'] ?>" min="1" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Gambar</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
                <div style="font-size:12px;color:var(--text-light);margin-top:5px;">Kosongkan jika tidak ingin mengubah gambar</div>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="tersedia" <?= $item['status'] == 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
                    <option value="disewakan" <?= $item['status'] == 'disewakan' ? 'selected' : '' ?>>Disewakan</option>
                </select>
            </div>
        </div>
        <?php if ($item['gambar']): ?>
        <div style="margin-bottom:15px;">
            <img src="../image/<?= $item['gambar'] ?>" style="width:120px;height:90px;object-fit:cover;border-radius:12px;" alt="">
        </div>
        <?php endif; ?>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control"><?= htmlspecialchars($item['deskripsi']) ?></textarea>
        </div>
        <div style="display:flex;gap:10px;">
            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan Perubahan</button>
            <a href="data-alat.php" class="btn btn-danger">Batal</a>
        </div>
    </form>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout/admin.php'; ?>
