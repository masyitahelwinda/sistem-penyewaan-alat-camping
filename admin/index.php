<?php
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../config/database.php';
checkAdmin();
$title = 'Dashboard';
ob_start();

$total_alat = $pdo->query("SELECT COUNT(*) FROM items")->fetchColumn();
$total_kategori = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$total_penyewa = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'penyewa'")->fetchColumn();
$total_sewa = $pdo->query("SELECT COUNT(*) FROM rentals")->fetchColumn();
$pending = $pdo->query("SELECT COUNT(*) FROM rentals WHERE status = 'pending'")->fetchColumn();
$pendapatan = $pdo->query("SELECT IFNULL(SUM(total_harga), 0) FROM rentals WHERE status = 'selesai'")->fetchColumn();
?>

<div class="page-header">
    <h1>Dashboard Admin</h1>
    <p>Selamat datang di panel admin CampGear</p>
</div>

<div class="stats-grid">
    <div class="stat">
        <div class="stat-left"><h2><?= $total_alat ?></h2><span>Total Alat</span></div>
        <div class="stat-icon teal"><i class="fas fa-tent"></i></div>
    </div>
    <div class="stat">
        <div class="stat-left"><h2><?= $total_kategori ?></h2><span>Kategori</span></div>
        <div class="stat-icon green"><i class="fas fa-tags"></i></div>
    </div>
    <div class="stat">
        <div class="stat-left"><h2><?= $total_penyewa ?></h2><span>Penyewa Terdaftar</span></div>
        <div class="stat-icon blue"><i class="fas fa-users"></i></div>
    </div>
    <div class="stat">
        <div class="stat-left"><h2><?= $total_sewa ?></h2><span>Total Transaksi</span></div>
        <div class="stat-icon yellow"><i class="fas fa-shopping-cart"></i></div>
    </div>
    <div class="stat">
        <div class="stat-left"><h2><?= $pending ?></h2><span>Menunggu Konfirmasi</span></div>
        <div class="stat-icon red"><i class="fas fa-clock"></i></div>
    </div>
    <div class="stat">
        <div class="stat-left"><h2><?= formatRupiah($pendapatan) ?></h2><span>Total Pendapatan</span></div>
        <div class="stat-icon green"><i class="fas fa-money-bill-wave"></i></div>
    </div>
</div>

<div class="card">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:15px;">
        <h3 style="color:var(--primary);font-size:16px;">Penyewaan Terbaru</h3>
        <a href="data-penyewaan.php" class="btn btn-sm btn-primary">Lihat Semua</a>
    </div>
    <?php
    $stmt = $pdo->query("SELECT r.*, u.nama_lengkap FROM rentals r JOIN users u ON r.user_id = u.id ORDER BY r.tgl_pesan DESC LIMIT 5");
    $recent = $stmt->fetchAll();
    if (empty($recent)): ?>
        <div class="alert alert-info">Belum ada transaksi penyewaan.</div>
    <?php else: ?>
    <div class="table-container" style="box-shadow:none;padding:0;">
        <table>
            <thead><tr><th>#</th><th>Penyewa</th><th>Tgl Sewa</th><th>Tgl Kembali</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($recent as $r): ?>
                <tr>
                    <td>#<?= $r['id'] ?></td>
                    <td><?= htmlspecialchars($r['nama_lengkap']) ?></td>
                    <td><?= date('d/m/Y', strtotime($r['tgl_sewa'])) ?></td>
                    <td><?= date('d/m/Y', strtotime($r['tgl_kembali'])) ?></td>
                    <td><?= formatRupiah($r['total_harga']) ?></td>
                    <td><span class="badge badge-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
                    <td><a href="detail-penyewaan.php?id=<?= $r['id'] ?>" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout/admin.php'; ?>
