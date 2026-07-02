<?php
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../config/database.php';
checkPenyewa();
$title = 'Detail Alat';
ob_start();

$slug = $_GET['slug'] ?? '';
if (empty($slug)) redirect('../index.php');
$stmt = $pdo->prepare("SELECT i.*, c.nama_kategori FROM items i LEFT JOIN categories c ON i.category_id = c.id WHERE i.slug = :slug LIMIT 1");
$stmt->execute([':slug' => $slug]);
$item = $stmt->fetch();
if (!$item) { $_SESSION['error'] = 'Alat tidak ditemukan.'; redirect('../index.php'); }
?>

<div class="page-header">
    <a href="../index.php" style="color:var(--primary);font-weight:500;"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
</div>

<div class="detail-wrapper">
    <div class="detail-image">
        <img src="../image/<?= htmlspecialchars($item['gambar']) ?>" alt="<?= htmlspecialchars($item['nama_alat']) ?>" onerror="this.src='https://via.placeholder.com/500x400?text=CampGear'">
    </div>
    <div class="detail-info">
        <div style="font-size:13px;color:var(--text-light);margin-bottom:5px;"><?= htmlspecialchars($item['nama_kategori']) ?></div>
        <h1><?= htmlspecialchars($item['nama_alat']) ?></h1>
        <div class="detail-price"><?= formatRupiah($item['harga_sewa']) ?> <span style="font-size:14px;color:var(--text-light);font-weight:normal;">/ hari</span></div>
        <div class="detail-meta">
            <span><i class="fas fa-box"></i> Stok: <?= $item['stok'] ?></span>
            <span><i class="fas fa-<?= $item['status'] == 'tersedia' ? 'check-circle' : 'times-circle' ?>" style="color:<?= $item['status'] == 'tersedia' ? 'var(--success)' : 'var(--danger)' ?>;"></i> <?= ucfirst($item['status']) ?></span>
        </div>
        <div class="detail-desc">
            <h4 style="color:var(--primary);margin-bottom:8px;">Deskripsi</h4>
            <p><?= nl2br(htmlspecialchars($item['deskripsi'])) ?></p>
        </div>
        <?php if ($item['stok'] > 0 && $item['status'] == 'tersedia'): ?>
            <a href="sewa.php?item_id=<?= $item['id'] ?>" class="btn btn-sewa" style="width:auto;padding:14px 40px;font-size:15px;">
                <i class="fas fa-shopping-cart"></i> Sewa Alat Ini
            </a>
        <?php else: ?>
            <div class="alert alert-danger">Maaf, alat ini tidak tersedia.</div>
        <?php endif; ?>
    </div>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout/penyewa.php'; ?>
