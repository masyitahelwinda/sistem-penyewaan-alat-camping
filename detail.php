<?php require_once 'config/functions.php'; ?>
<?php require_once 'config/database.php'; ?>
<?php $title = 'Detail Alat'; ob_start(); ?>

<?php
$slug = $_GET['slug'] ?? '';
if (empty($slug)) redirect('equipment.php');
$stmt = $pdo->prepare("SELECT i.*, c.nama_kategori FROM items i LEFT JOIN categories c ON i.category_id = c.id WHERE i.slug = :slug LIMIT 1");
$stmt->execute([':slug' => $slug]);
$item = $stmt->fetch();
if (!$item) { $_SESSION['error'] = 'Alat tidak ditemukan.'; redirect('equipment.php'); }
?>

<section class="section">
    <div style="margin-bottom:20px;">
        <a href="equipment.php" style="color:var(--primary);font-size:14px;font-weight:500;"><i class="fas fa-arrow-left"></i> Kembali ke Daftar Alat</a>
    </div>
    <div class="detail-wrapper">
        <div class="detail-image">
            <img src="image/<?= htmlspecialchars($item['gambar']) ?>" alt="<?= htmlspecialchars($item['nama_alat']) ?>" onerror="this.src='https://via.placeholder.com/500x400?text=CampGear'">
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
                <?php if (isLoggedIn() && isPenyewa()): ?>
                    <a href="penyewa/sewa.php?item_id=<?= $item['id'] ?>" class="btn btn-sewa" style="width:auto;padding:14px 40px;font-size:15px;">
                        <i class="fas fa-shopping-cart"></i> Sewa Sekarang
                    </a>
                <?php elseif (isLoggedIn() && isAdmin()): ?>
                    <a href="admin/data-alat.php" class="btn btn-primary" style="padding:14px 40px;font-size:15px;">
                        <i class="fas fa-cog"></i> Kelola di Admin
                    </a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-sewa" style="width:auto;padding:14px 40px;font-size:15px;">
                        <i class="fas fa-sign-in-alt"></i> Login untuk Sewa
                    </a>
                <?php endif; ?>
            <?php else: ?>
                <div class="alert alert-danger">Maaf, alat ini sedang tidak tersedia untuk disewa.</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php $content = ob_get_clean(); include 'layout/user.php'; ?>
