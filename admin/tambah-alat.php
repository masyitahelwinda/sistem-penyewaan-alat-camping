<?php
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../config/database.php';
checkAdmin();
$title = 'Tambah Alat';
ob_start();

$categories = $pdo->query("SELECT * FROM categories ORDER BY nama_kategori")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_alat = trim($_POST['nama_alat'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $harga_sewa = str_replace('.', '', $_POST['harga_sewa'] ?? '0');
    $stok = (int)($_POST['stok'] ?? 1);
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $status = $_POST['status'] ?? 'tersedia';
    $errors = [];
    if (empty($nama_alat)) $errors[] = 'Nama alat wajib diisi.';
    if ($harga_sewa <= 0) $errors[] = 'Harga sewa harus lebih dari 0.';
    $gambar = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $upload = uploadGambar($_FILES['gambar']);
        if ($upload['success']) $gambar = $upload['file'];
        else $errors[] = $upload['message'];
    } else { $errors[] = 'Gambar wajib diupload.'; }
    if (empty($errors)) {
        $slug = generateSlug($nama_alat);
        $stmt = $pdo->prepare("INSERT INTO items (category_id, nama_alat, slug, deskripsi, harga_sewa, stok, gambar, status) VALUES (:cat, :nama, :slug, :desc, :harga, :stok, :gambar, :status)");
        $stmt->execute([':cat' => $category_id ?: null, ':nama' => $nama_alat, ':slug' => $slug, ':desc' => $deskripsi, ':harga' => $harga_sewa, ':stok' => $stok, ':gambar' => $gambar, ':status' => $status]);
        $_SESSION['success'] = 'Alat berhasil ditambahkan.';
        redirect('data-alat.php');
    } else { $_SESSION['error'] = implode('<br>', $errors); }
}
?>

<div class="page-header">
    <h1>Tambah Alat</h1>
    <p>Tambahkan alat camping baru</p>
</div>

<div class="form-card wide">
    <form method="POST" enctype="multipart/form-data">
        <div class="form-row">
            <div class="form-group">
                <label>Nama Alat</label>
                <input type="text" name="nama_alat" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <select name="category_id" class="form-control">
                    <option value="">-- Pilih Kategori --</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nama_kategori']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Harga Sewa per Hari (Rp)</label>
                <input type="text" name="harga_sewa" id="harga_sewa" class="form-control" placeholder="50000" required>
            </div>
            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stok" class="form-control" value="1" min="1" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Gambar</label>
                <input type="file" name="gambar" class="form-control" accept="image/*" required>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="tersedia">Tersedia</option>
                    <option value="disewakan">Disewakan</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" placeholder="Deskripsi alat camping..."></textarea>
        </div>
        <div style="display:flex;gap:10px;">
            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan</button>
            <a href="data-alat.php" class="btn btn-danger">Batal</a>
        </div>
    </form>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout/admin.php'; ?>
