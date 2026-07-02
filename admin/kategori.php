<?php
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../config/database.php';
checkAdmin();
$title = 'Kategori';
ob_start();

$editData = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
    $nama = trim($_POST['nama_kategori'] ?? '');
    if (!empty($nama)) {
        $slug = generateSlug($nama);
        $check = $pdo->prepare("SELECT id FROM categories WHERE slug = :slug");
        $check->execute([':slug' => $slug]);
        if (!$check->fetch()) {
            $pdo->prepare("INSERT INTO categories (nama_kategori, slug) VALUES (:nama, :slug)")->execute([':nama' => $nama, ':slug' => $slug]);
            $_SESSION['success'] = 'Kategori berhasil ditambahkan.';
        } else { $_SESSION['error'] = 'Kategori sudah ada.'; }
    } else { $_SESSION['error'] = 'Nama kategori wajib diisi.'; }
    redirect('kategori.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])) {
    $id = (int)$_POST['id'];
    $nama = trim($_POST['nama_kategori'] ?? '');
    if (!empty($nama)) {
        $slug = generateSlug($nama);
        $check = $pdo->prepare("SELECT id FROM categories WHERE slug = :slug AND id != :id");
        $check->execute([':slug' => $slug, ':id' => $id]);
        if (!$check->fetch()) {
            $pdo->prepare("UPDATE categories SET nama_kategori = :nama, slug = :slug WHERE id = :id")->execute([':nama' => $nama, ':slug' => $slug, ':id' => $id]);
            $_SESSION['success'] = 'Kategori berhasil diubah.';
        } else { $_SESSION['error'] = 'Nama kategori sudah ada.'; }
    } else { $_SESSION['error'] = 'Nama kategori wajib diisi.'; }
    redirect('kategori.php');
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    try { $pdo->prepare("DELETE FROM categories WHERE id = :id")->execute([':id' => $id]); $_SESSION['success'] = 'Kategori berhasil dihapus.'; }
    catch (PDOException $e) { $_SESSION['error'] = 'Tidak dapat menghapus kategori ini, masih digunakan oleh alat.'; }
    redirect('kategori.php');
}

if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $editData = $stmt->fetch();
    if (!$editData) redirect('kategori.php');
}

$categories = $pdo->query("SELECT c.*, (SELECT COUNT(*) FROM items WHERE category_id = c.id) as jml_alat FROM categories c ORDER BY c.nama_kategori")->fetchAll();
?>

<div class="page-header">
    <h1>Kategori</h1>
    <p>Kelola kategori alat camping</p>
</div>

<div class="grid-2" style="max-width:800px;">
    <div class="card">
        <h3 style="color:var(--primary);margin-bottom:15px;"><?= $editData ? 'Edit Kategori' : 'Tambah Kategori Baru' ?></h3>
        <form method="POST">
            <?php if ($editData): ?>
                <input type="hidden" name="id" value="<?= $editData['id'] ?>">
            <?php endif; ?>
            <div class="form-group">
                <input type="text" name="nama_kategori" class="form-control" placeholder="Nama kategori" value="<?= htmlspecialchars($editData['nama_kategori'] ?? '') ?>" required>
            </div>
            <?php if ($editData): ?>
                <button type="submit" name="edit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                <a href="kategori.php" class="btn" style="background:var(--text-light);color:#fff;padding:12px 24px;border:none;border-radius:var(--radius-sm);cursor:pointer;font-size:14px;font-weight:600;transition:var(--transition);font-family:'Poppins',sans-serif;display:inline-block;text-align:center;text-decoration:none;"><i class="fas fa-times"></i> Batal</a>
            <?php else: ?>
                <button type="submit" name="tambah" class="btn btn-success"><i class="fas fa-plus"></i> Tambah</button>
            <?php endif; ?>
        </form>
    </div>

    <div class="card">
        <h3 style="color:var(--primary);margin-bottom:15px;">Daftar Kategori</h3>
        <?php if (empty($categories)): ?>
            <p style="color:var(--text-light);">Belum ada kategori.</p>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead><tr><th>Kategori</th><th>Jumlah Alat</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?>
                        <tr>
                            <td><?= htmlspecialchars($cat['nama_kategori']) ?></td>
                            <td><?= $cat['jml_alat'] ?></td>
                            <td style="white-space:nowrap;">
                                <a href="?edit=<?= $cat['id'] ?>" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></a>
                                <a href="?hapus=<?= $cat['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus kategori ini?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout/admin.php'; ?>
