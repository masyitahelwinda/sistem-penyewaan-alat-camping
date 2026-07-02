<?php
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../config/database.php';
checkAdmin();
$title = 'Data Penyewaan';
ob_start();
?>

<div class="page-header">
    <h1>Data Penyewaan</h1>
    <p>Kelola semua transaksi penyewaan</p>
</div>

<?php
$status_filter = $_GET['status'] ?? '';
$query = "SELECT r.*, u.nama_lengkap, u.no_hp, (SELECT COUNT(*) FROM rental_items WHERE rental_id = r.id) as jml_item FROM rentals r JOIN users u ON r.user_id = u.id";
$params = [];
if (!empty($status_filter)) { $query .= " WHERE r.status = :status"; $params[':status'] = $status_filter; }
$query .= " ORDER BY r.tgl_pesan DESC";
$stmt = $pdo->prepare($query); $stmt->execute($params);
$rentals = $stmt->fetchAll();
?>

<div style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap;">
    <a href="data-penyewaan.php" class="btn btn-sm <?= empty($status_filter) ? 'btn-primary' : 'btn-outline' ?>">Semua</a>
    <a href="data-penyewaan.php?status=pending" class="btn btn-sm <?= $status_filter == 'pending' ? 'btn-primary' : 'btn-outline' ?>">Pending</a>
    <a href="data-penyewaan.php?status=diproses" class="btn btn-sm <?= $status_filter == 'diproses' ? 'btn-primary' : 'btn-outline' ?>">Diproses</a>
    <a href="data-penyewaan.php?status=disewa" class="btn btn-sm <?= $status_filter == 'disewa' ? 'btn-primary' : 'btn-outline' ?>">Disewa</a>
    <a href="data-penyewaan.php?status=selesai" class="btn btn-sm <?= $status_filter == 'selesai' ? 'btn-primary' : 'btn-outline' ?>">Selesai</a>
    <a href="data-penyewaan.php?status=dibatalkan" class="btn btn-sm <?= $status_filter == 'dibatalkan' ? 'btn-primary' : 'btn-outline' ?>">Dibatalkan</a>
</div>

<?php if (empty($rentals)): ?>
    <div class="alert alert-info" style="text-align:center;padding:40px;">
        <i class="fas fa-inbox" style="font-size:36px;display:block;margin-bottom:10px;"></i>
        Tidak ada data penyewaan.
    </div>
<?php else: ?>
<div class="table-container">
    <table>
        <thead><tr><th>#</th><th>Penyewa</th><th>No. HP</th><th>Tgl Sewa</th><th>Tgl Kembali</th><th>Item</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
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
                <td><a href="detail-penyewaan.php?id=<?= $r['id'] ?>" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout/admin.php'; ?>
