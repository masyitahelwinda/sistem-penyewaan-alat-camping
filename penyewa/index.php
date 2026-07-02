<?php
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../config/database.php';
checkPenyewa();
$title = 'Dashboard';
ob_start();

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM rentals WHERE user_id = :uid");
$stmt->execute([':uid' => $user_id]);
$total_sewa = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM rentals WHERE user_id = :uid AND status = 'pending'");
$stmt->execute([':uid' => $user_id]);
$pending = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM rentals WHERE user_id = :uid AND status = 'disewa'");
$stmt->execute([':uid' => $user_id]);
$sedang_disewa = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT IFNULL(SUM(total_harga), 0) as total FROM rentals WHERE user_id = :uid AND status = 'selesai'");
$stmt->execute([':uid' => $user_id]);
$total_biaya = $stmt->fetch()['total'];
?>

<div class="page-header">
    <h1>Dashboard</h1>
    <p>Selamat datang di dashboard penyewa CampGear</p>
</div>

<div class="stats-grid">
    <div class="stat">
        <div class="stat-left">
            <h2><?= $total_sewa ?></h2>
            <span>Total Penyewaan</span>
        </div>
        <div class="stat-icon teal"><i class="fas fa-shopping-cart"></i></div>
    </div>
    <div class="stat">
        <div class="stat-left">
            <h2><?= $pending ?></h2>
            <span>Menunggu Konfirmasi</span>
        </div>
        <div class="stat-icon yellow"><i class="fas fa-clock"></i></div>
    </div>
    <div class="stat">
        <div class="stat-left">
            <h2><?= $sedang_disewa ?></h2>
            <span>Sedang Disewa</span>
        </div>
        <div class="stat-icon blue"><i class="fas fa-tent"></i></div>
    </div>
    <div class="stat">
        <div class="stat-left">
            <h2><?= formatRupiah($total_biaya) ?></h2>
            <span>Total Biaya</span>
        </div>
        <div class="stat-icon green"><i class="fas fa-money-bill-wave"></i></div>
    </div>
</div>

<div class="card">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:15px;">
        <h3 style="color:var(--primary);font-size:16px;">Penyewaan Terbaru</h3>
        <a href="riwayat.php" class="btn btn-sm btn-primary">Lihat Semua</a>
    </div>
    <?php
    $stmt = $pdo->prepare("SELECT r.*, (SELECT COUNT(*) FROM rental_items WHERE rental_id = r.id) as jml_item FROM rentals r WHERE r.user_id = :uid ORDER BY r.tgl_pesan DESC LIMIT 5");
    $stmt->execute([':uid' => $user_id]);
    $recent = $stmt->fetchAll();
    if (empty($recent)): ?>
        <div class="alert alert-info">Belum ada penyewaan. <a href="../index.php" style="color:var(--accent);font-weight:600;">Sewa alat sekarang!</a></div>
    <?php else: ?>
    <div class="table-container" style="box-shadow:none;padding:0;">
        <table>
            <thead>
                <tr><th>#</th><th>Tgl Sewa</th><th>Tgl Kembali</th><th>Item</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php foreach ($recent as $r): ?>
                <tr>
                    <td>#<?= $r['id'] ?></td>
                    <td><?= date('d/m/Y', strtotime($r['tgl_sewa'])) ?></td>
                    <td><?= date('d/m/Y', strtotime($r['tgl_kembali'])) ?></td>
                    <td><?= $r['jml_item'] ?> item</td>
                    <td><?= formatRupiah($r['total_harga']) ?></td>
                    <td><span class="badge badge-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
                    <td><a href="detail-riwayat.php?id=<?= $r['id'] ?>" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout/penyewa.php'; ?>
