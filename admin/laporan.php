<?php
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../config/database.php';
checkAdmin();

if (isset($_GET['export']) && $_GET['export'] === 'print') {
    $tgl_awal = $_GET['tgl_awal'] ?? date('Y-m-01');
    $tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-t');
    $query = "SELECT r.*, u.nama_lengkap, u.no_hp FROM rentals r JOIN users u ON r.user_id = u.id WHERE DATE(r.tgl_pesan) BETWEEN :awal AND :akhir ORDER BY r.tgl_pesan DESC";
    $stmt = $pdo->prepare($query); $stmt->execute([':awal' => $tgl_awal, ':akhir' => $tgl_akhir]);
    $rentals = $stmt->fetchAll();
    $total_pendapatan = 0;
    foreach ($rentals as $r) { if ($r['status'] === 'selesai') $total_pendapatan += $r['total_harga']; }
    ?>
    <!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Laporan CampGear</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body{font-family:'Poppins',sans-serif;font-size:12px;padding:20px;color:#374151;}
        .header{text-align:center;margin-bottom:20px;border-bottom:2px solid #3D5653;padding-bottom:10px;}
        .header h1{color:#3D5653;margin:0;font-size:20px;}.header h1 span{color:#D6A218;}
        .header p{color:#7B8794;margin:5px 0 0;font-size:11px;}
        table{width:100%;border-collapse:collapse;margin-top:10px;}
        th{background:#3D5653;color:#fff;padding:10px 12px;text-align:left;font-size:11px;font-weight:600;}
        td{padding:10px 12px;border-bottom:1px solid #E5E7EB;font-size:11px;}
        tr:nth-child(even){background:#f9f9f9;}
        .total-row{font-weight:700;font-size:14px;text-align:right;margin-top:15px;}
        .total-row span{color:#D6A218;}
        .footer{margin-top:30px;text-align:right;font-size:10px;color:#7B8794;border-top:1px solid #E5E7EB;padding-top:10px;}
        .btn-print{text-align:center;margin:15px 0;}
        .btn-print button{padding:10px 30px;background:#3D5653;color:#fff;border:none;border-radius:12px;cursor:pointer;font-size:14px;font-family:'Poppins',sans-serif;}
        @media print{.btn-print{display:none;}}
    </style></head><body>
    <div class="btn-print"><button onclick="window.print()"><i class="fas fa-print"></i> Cetak / Simpan PDF</button></div>
    <div class="header"><h1>Camp<span>Gear</span></h1><p>Laporan Penyewaan Alat Camping</p><p>Periode: <?= date('d/m/Y', strtotime($tgl_awal)) ?> - <?= date('d/m/Y', strtotime($tgl_akhir)) ?></p></div>
    <?php if (empty($rentals)): ?>
        <p style="text-align:center;color:#7B8794;">Tidak ada data pada periode ini.</p>
    <?php else: ?>
    <table><thead><tr><th>ID</th><th>Penyewa</th><th>No. HP</th><th>Tgl Sewa</th><th>Tgl Kembali</th><th>Total</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($rentals as $r): ?>
        <tr><td>#<?= $r['id'] ?></td><td><?= htmlspecialchars($r['nama_lengkap']) ?></td><td><?= htmlspecialchars($r['no_hp'] ?? '-') ?></td>
            <td><?= date('d/m/Y', strtotime($r['tgl_sewa'])) ?></td><td><?= date('d/m/Y', strtotime($r['tgl_kembali'])) ?></td>
            <td>Rp <?= number_format($r['total_harga'], 0, ',', '.') ?></td><td><?= ucfirst($r['status']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <div class="total-row">Total Pendapatan (Selesai): <span>Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></span></div>
    <?php endif; ?>
    <div class="footer"><p>Dicetak: <?= date('d/m/Y H:i:s') ?></p><p>CampGear - Penyewaan Alat Camping</p></div>
    <script>window.onload=function(){setTimeout(function(){window.print()},500)}</script>
    </body></html>
    <?php exit;
}

$title = 'Laporan';
ob_start();

$tgl_awal = $_GET['tgl_awal'] ?? date('Y-m-01');
$tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-t');
$query = "SELECT r.*, u.nama_lengkap, u.no_hp, (SELECT COUNT(*) FROM rental_items WHERE rental_id = r.id) as jml_item FROM rentals r JOIN users u ON r.user_id = u.id WHERE DATE(r.tgl_pesan) BETWEEN :awal AND :akhir ORDER BY r.tgl_pesan DESC";
$stmt = $pdo->prepare($query); $stmt->execute([':awal' => $tgl_awal, ':akhir' => $tgl_akhir]);
$rentals = $stmt->fetchAll();
$total_pendapatan = 0;
$total_transaksi = count($rentals);
foreach ($rentals as $r) { if ($r['status'] === 'selesai') $total_pendapatan += $r['total_harga']; }
?>

<div class="page-header">
    <h1>Laporan Penyewaan</h1>
    <p>Lihat dan cetak laporan penyewaan alat camping</p>
</div>

<div class="card" style="margin-bottom:20px;">
    <form method="GET" style="display:flex;gap:12px;align-items:end;flex-wrap:wrap;">
        <div class="form-group" style="margin:0;">
            <label>Tanggal Awal</label>
            <input type="date" name="tgl_awal" class="form-control" value="<?= $tgl_awal ?>" style="width:auto;">
        </div>
        <div class="form-group" style="margin:0;">
            <label>Tanggal Akhir</label>
            <input type="date" name="tgl_akhir" class="form-control" value="<?= $tgl_akhir ?>" style="width:auto;">
        </div>
        <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
        <a href="laporan.php?export=print&tgl_awal=<?= $tgl_awal ?>&tgl_akhir=<?= $tgl_akhir ?>" target="_blank" class="btn btn-danger"><i class="fas fa-file-pdf"></i> Cetak PDF</a>
        <a href="laporan.php" class="btn btn-outline">Reset</a>
    </form>
</div>

<div class="stats-grid">
    <div class="stat">
        <div class="stat-left"><h2><?= $total_transaksi ?></h2><span>Total Transaksi</span></div>
        <div class="stat-icon teal"><i class="fas fa-shopping-cart"></i></div>
    </div>
    <div class="stat">
        <div class="stat-left"><h2><?= formatRupiah($total_pendapatan) ?></h2><span>Total Pendapatan (Selesai)</span></div>
        <div class="stat-icon green"><i class="fas fa-money-bill-wave"></i></div>
    </div>
</div>

<?php if (empty($rentals)): ?>
    <div class="alert alert-info" style="text-align:center;padding:40px;">
        <i class="fas fa-file-alt" style="font-size:36px;display:block;margin-bottom:10px;"></i>
        Tidak ada data pada periode ini.
    </div>
<?php else: ?>
<div class="table-container">
    <table>
        <thead><tr><th>#</th><th>Penyewa</th><th>No. HP</th><th>Tgl Sewa</th><th>Tgl Kembali</th><th>Item</th><th>Total</th><th>Status</th></tr></thead>
        <tbody>
            <?php foreach ($rentals as $r): ?>
            <tr>
                <td>#<?= $r['id'] ?></td>
                <td><?= htmlspecialchars($r['nama_lengkap']) ?></td>
                <td><?= htmlspecialchars($r['no_hp'] ?? '-') ?></td>
                <td><?= date('d/m/Y', strtotime($r['tgl_sewa'])) ?></td>
                <td><?= date('d/m/Y', strtotime($r['tgl_kembali'])) ?></td>
                <td><?= $r['jml_item'] ?></td>
                <td><?= formatRupiah($r['total_harga']) ?></td>
                <td><span class="badge badge-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout/admin.php'; ?>
