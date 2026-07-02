<?php
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../config/database.php';
checkPenyewa();
$title = 'Detail Riwayat';
ob_start();

$user_id = $_SESSION['user_id'];
$rental_id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM rentals WHERE id = :id AND user_id = :uid LIMIT 1");
$stmt->execute([':id' => $rental_id, ':uid' => $user_id]);
$rental = $stmt->fetch();
if (!$rental) { $_SESSION['error'] = 'Data tidak ditemukan.'; redirect('riwayat.php'); }

$stmt = $pdo->prepare("SELECT ri.*, i.nama_alat, i.gambar FROM rental_items ri JOIN items i ON ri.item_id = i.id WHERE ri.rental_id = :rid");
$stmt->execute([':rid' => $rental_id]);
$items = $stmt->fetchAll();
$hari = hitungHari($rental['tgl_sewa'], $rental['tgl_kembali']);
?>

<div class="page-header">
    <a href="riwayat.php" style="color:var(--primary);font-weight:500;"><i class="fas fa-arrow-left"></i> Kembali ke Riwayat</a>
    <h1 style="margin-top:10px;">Detail Penyewaan #<?= $rental['id'] ?></h1>
</div>

<div class="grid-2" style="margin-bottom:24px;">
    <div class="card">
        <h3 style="color:var(--primary);margin-bottom:15px;font-size:16px;"><i class="fas fa-info-circle"></i> Informasi Penyewaan</h3>
        <table style="border:none;">
            <tr><td style="padding:6px 8px;border:none;color:var(--text-light);">Status</td><td style="padding:6px 8px;border:none;"><span class="badge badge-<?= $rental['status'] ?>"><?= ucfirst($rental['status']) ?></span></td></tr>
            <tr><td style="padding:6px 8px;border:none;color:var(--text-light);">Tgl Pesan</td><td style="padding:6px 8px;border:none;"><?= date('d/m/Y H:i', strtotime($rental['tgl_pesan'])) ?></td></tr>
            <tr><td style="padding:6px 8px;border:none;color:var(--text-light);">Tgl Sewa</td><td style="padding:6px 8px;border:none;"><?= date('d/m/Y', strtotime($rental['tgl_sewa'])) ?></td></tr>
            <tr><td style="padding:6px 8px;border:none;color:var(--text-light);">Tgl Kembali</td><td style="padding:6px 8px;border:none;"><?= date('d/m/Y', strtotime($rental['tgl_kembali'])) ?></td></tr>
            <tr><td style="padding:6px 8px;border:none;color:var(--text-light);">Lama Sewa</td><td style="padding:6px 8px;border:none;"><?= $hari ?> hari</td></tr>
        </table>
    </div>

<?php if ($rental['status'] === 'diproses'): ?>
<div class="alert alert-info" style="margin-bottom:24px;">
    <i class="fas fa-info-circle"></i> <strong>Barang siap dijemput!</strong> Silakan datang ke toko dengan membawa KTP asli sebagai jaminan untuk mengambil barang yang disewa.
</div>
<?php endif; ?>

    <div class="card">
        <h3 style="color:var(--primary);margin-bottom:15px;font-size:16px;"><i class="fas fa-receipt"></i> Rincian Biaya</h3>
        <?php foreach ($items as $ri): ?>
        <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);">
            <div>
                <strong><?= htmlspecialchars($ri['nama_alat']) ?></strong>
                <div style="font-size:12px;color:var(--text-light);"><?= $ri['qty'] ?> x <?= formatRupiah($ri['harga_subtotal'] / ($ri['qty'] * $hari)) ?> x <?= $hari ?> hari</div>
            </div>
            <div style="font-weight:700;"><?= formatRupiah($ri['harga_subtotal']) ?></div>
        </div>
        <?php endforeach; ?>
        <div style="display:flex;justify-content:space-between;padding:12px 0;font-size:18px;font-weight:700;">
            <span>Total</span>
            <span style="color:var(--accent);"><?= formatRupiah($rental['total_harga']) ?></span>
        </div>
    </div>
</div>

<?php if (!empty($rental['catatan'])): ?>
<div class="card" style="margin-bottom:24px;">
    <h4 style="color:var(--primary);margin-bottom:8px;">Catatan</h4>
    <p style="color:#555;"><?= nl2br(htmlspecialchars($rental['catatan'])) ?></p>
</div>
<?php endif; ?>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout/penyewa.php'; ?>
