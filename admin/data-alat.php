<?php
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../config/database.php';
checkAdmin();
$title = 'Data Alat';
ob_start();
?>

<div class="page-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
    <div>
        <h1>Data Alat</h1>
        <p>Kelola semua alat camping</p>
    </div>
    <a href="tambah-alat.php" class="btn btn-success"><i class="fas fa-plus"></i> Tambah Alat</a>
</div>

<?php
$stmt = $pdo->query("SELECT i.*, c.nama_kategori FROM items i LEFT JOIN categories c ON i.category_id = c.id ORDER BY i.created_at DESC");
$items = $stmt->fetchAll();
?>

<?php if (empty($items)): ?>
    <div class="alert alert-info">Belum ada data alat.</div>
<?php else: ?>
<div class="table-container">
    <table>
        <thead><tr><th>#</th><th>Gambar</th><th>Nama Alat</th><th>Kategori</th><th>Harga/Hari</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
            <?php foreach ($items as $i => $item): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><img src="../image/<?= htmlspecialchars($item['gambar']) ?>" style="width:60px;height:45px;object-fit:cover;border-radius:8px;" alt="" onerror="this.src='https://via.placeholder.com/60x45?text=N/A'"></td>
                <td><strong><?= htmlspecialchars($item['nama_alat']) ?></strong></td>
                <td><?= htmlspecialchars($item['nama_kategori'] ?? '-') ?></td>
                <td><?= formatRupiah($item['harga_sewa']) ?></td>
                <td><?= $item['stok'] ?></td>
                <td><span class="badge badge-<?= $item['status'] ?>"><?= ucfirst($item['status']) ?></span></td>
                <td>
                    <a href="edit-alat.php?id=<?= $item['id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                    <a href="?hapus=<?= $item['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus alat ini?')"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    try { $pdo->prepare("DELETE FROM items WHERE id = :id")->execute([':id' => $id]); $_SESSION['success'] = 'Alat berhasil dihapus.'; }
    catch (PDOException $e) { $_SESSION['error'] = 'Tidak dapat menghapus alat ini.'; }
    redirect('data-alat.php');
}
?>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout/admin.php'; ?>
