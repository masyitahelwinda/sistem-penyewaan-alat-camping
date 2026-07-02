<?php require_once 'config/functions.php'; ?>
<?php $title = 'Home'; ob_start(); ?>

<section class="hero">
    <div class="hero-content">
        <h1>Selamat Datang di <span>CampGear</span></h1>
        <p>Solusi lengkap untuk perlengkapan camping Anda. Sewa alat camping berkualitas dengan harga terjangkau. Nikmati petualangan tanpa repot membawa perlengkapan!</p>
        <a href="equipment.php" class="btn-hero"><i class="fas fa-search"></i> Lihat Alat Tersedia</a>
    </div>
</section>

<?php
require_once 'config/database.php';
$stmt = $pdo->query("SELECT i.*, c.nama_kategori FROM items i LEFT JOIN categories c ON i.category_id = c.id WHERE i.status = 'tersedia' AND i.nama_alat LIKE '%Paket%' ORDER BY i.created_at DESC LIMIT 4");
$items = $stmt->fetchAll();
?>

<section class="section">
    <div class="section-title">
        <h2>Alat Camping Populer</h2>
        <p>Pilih perlengkapan camping terbaik untuk petualangan Anda</p>
    </div>
    <div class="grid-3">
        <?php foreach ($items as $item): ?>
        <div class="card">
            <img src="image/<?= htmlspecialchars($item['gambar']) ?>" alt="<?= htmlspecialchars($item['nama_alat']) ?>" class="card-img" onerror="this.src='https://via.placeholder.com/300x200?text=CampGear'">
            <div class="card-body">
                <h3><?= htmlspecialchars($item['nama_alat']) ?></h3>
                <div class="price"><?= formatRupiah($item['harga_sewa']) ?> <span>/hari</span></div>
                <div class="stok-info <?= $item['stok'] > 0 ? 'tersedia' : 'habis' ?>">
                    <i class="fas fa-<?= $item['stok'] > 0 ? 'check-circle' : 'times-circle' ?>"></i>
                    Stok: <?= $item['stok'] ?> <?= $item['stok'] > 0 ? 'Tersedia' : 'Kosong' ?>
                </div>
                <a href="detail.php?slug=<?= $item['slug'] ?>" class="btn btn-sewa">Sewa Sekarang</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="section" style="background:var(--card);border-radius:var(--radius);padding:30px;box-shadow:var(--shadow);">
    <div class="section-title">
        <h2>Mengapa Memilih CampGear?</h2>
    </div>
    <div class="features-list">
        <div class="feature-item">
            <i class="fas fa-check-circle"></i>
            <h4>Kualitas Terjamin</h4>
            <p>Alat berkualitas tinggi dan terawat</p>
        </div>
        <div class="feature-item">
            <i class="fas fa-tags"></i>
            <h4>Harga Terjangkau</h4>
            <p>Sewa dengan harga bersahabat</p>
        </div>
        <div class="feature-item">
            <i class="fas fa-truck"></i>
            <h4>Pengiriman Mudah</h4>
            <p>Bisa diambil atau diantar</p>
        </div>
        <div class="feature-item">
            <i class="fas fa-headset"></i>
            <h4>Layanan 24/7</h4>
            <p>Support kapanpun Anda butuh</p>
        </div>
    </div>
</section>

<?php $content = ob_get_clean(); include 'layout/user.php'; ?>
