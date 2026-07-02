<?php
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../config/database.php';
checkAdmin();
$title = 'Detail Penyewaan';
ob_start();

$rental_id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT r.*, u.nama_lengkap, u.email, u.no_hp, u.alamat, u.foto_ktp FROM rentals r JOIN users u ON r.user_id = u.id WHERE r.id = :id LIMIT 1");
$stmt->execute([':id' => $rental_id]);
$rental = $stmt->fetch();
if (!$rental) { $_SESSION['error'] = 'Data tidak ditemukan.'; redirect('data-penyewaan.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $new_status = $_POST['status'] ?? '';
    $allowed = ['pending', 'diproses', 'disewa', 'selesai', 'dibatalkan'];
    if (in_array($new_status, $allowed)) {
        $pdo->prepare("UPDATE rentals SET status = :status WHERE id = :id")->execute([':status' => $new_status, ':id' => $rental_id]);
        if ($new_status === 'dibatalkan') {
            $stmt = $pdo->prepare("SELECT item_id, qty FROM rental_items WHERE rental_id = :rid");
            $stmt->execute([':rid' => $rental_id]);
            foreach ($stmt->fetchAll() as $ri) {
                $pdo->prepare("UPDATE items SET stok = stok + :qty WHERE id = :iid")->execute([':qty' => $ri['qty'], ':iid' => $ri['item_id']]);
            }
        }
        $_SESSION['success'] = 'Status berhasil diperbarui.';
        redirect('detail-penyewaan.php?id=' . $rental_id);
    }
}

$stmt = $pdo->prepare("SELECT ri.*, i.nama_alat, i.gambar FROM rental_items ri JOIN items i ON ri.item_id = i.id WHERE ri.rental_id = :rid");
$stmt->execute([':rid' => $rental_id]);
$items = $stmt->fetchAll();
$hari = hitungHari($rental['tgl_sewa'], $rental['tgl_kembali']);
?>

<div class="page-header">
    <a href="data-penyewaan.php" style="color:var(--primary);font-weight:500;"><i class="fas fa-arrow-left"></i> Kembali</a>
    <h1 style="margin-top:10px;">Detail Penyewaan #<?= $rental['id'] ?></h1>
</div>

<div class="grid-2">
    <div class="card">
        <h3 style="color:var(--primary);margin-bottom:15px;font-size:16px;"><i class="fas fa-info-circle"></i> Informasi Penyewaan</h3>
        <table style="border:none;">
            <tr><td style="padding:6px 8px;border:none;color:var(--text-light);">Status</td><td style="padding:6px 8px;border:none;"><span class="badge badge-<?= $rental['status'] ?>"><?= ucfirst($rental['status']) ?></span></td></tr>
            <tr><td style="padding:6px 8px;border:none;color:var(--text-light);">Tgl Pesan</td><td style="padding:6px 8px;border:none;"><?= date('d/m/Y H:i', strtotime($rental['tgl_pesan'])) ?></td></tr>
            <tr><td style="padding:6px 8px;border:none;color:var(--text-light);">Tgl Sewa</td><td style="padding:6px 8px;border:none;"><?= date('d/m/Y', strtotime($rental['tgl_sewa'])) ?></td></tr>
            <tr><td style="padding:6px 8px;border:none;color:var(--text-light);">Tgl Kembali</td><td style="padding:6px 8px;border:none;"><?= date('d/m/Y', strtotime($rental['tgl_kembali'])) ?></td></tr>
            <tr><td style="padding:6px 8px;border:none;color:var(--text-light);">Lama Sewa</td><td style="padding:6px 8px;border:none;"><?= $hari ?> hari</td></tr>
            <tr><td style="padding:6px 8px;border:none;color:var(--text-light);">Total</td><td style="padding:6px 8px;border:none;font-weight:700;color:var(--accent);font-size:18px;"><?= formatRupiah($rental['total_harga']) ?></td></tr>
        </table>
        <?php if (!empty($rental['catatan'])): ?>
        <div style="margin-top:15px;padding-top:15px;border-top:1px solid var(--border);">
            <strong style="font-size:14px;color:var(--primary);">Catatan:</strong>
            <p style="font-size:13px;color:#555;margin-top:5px;"><?= nl2br(htmlspecialchars($rental['catatan'])) ?></p>
        </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <h3 style="color:var(--primary);margin-bottom:15px;font-size:16px;"><i class="fas fa-user"></i> Data Penyewa</h3>
        <table style="border:none;">
            <tr><td style="padding:6px 8px;border:none;color:var(--text-light);">Nama</td><td style="padding:6px 8px;border:none;"><strong><?= htmlspecialchars($rental['nama_lengkap']) ?></strong></td></tr>
            <tr><td style="padding:6px 8px;border:none;color:var(--text-light);">Email</td><td style="padding:6px 8px;border:none;"><?= htmlspecialchars($rental['email']) ?></td></tr>
            <tr><td style="padding:6px 8px;border:none;color:var(--text-light);">No. HP</td><td style="padding:6px 8px;border:none;"><?= htmlspecialchars($rental['no_hp'] ?? '-') ?></td></tr>
            <tr><td style="padding:6px 8px;border:none;color:var(--text-light);">Alamat</td><td style="padding:6px 8px;border:none;"><?= nl2br(htmlspecialchars($rental['alamat'] ?? '-')) ?></td></tr>
            <tr><td style="padding:6px 8px;border:none;color:var(--text-light);">KTP</td><td style="padding:6px 8px;border:none;">
                <?php if (!empty($rental['foto_ktp'])): ?>
                    <a href="../lihat-ktp.php?file=<?= urlencode(basename($rental['foto_ktp'])) ?>" target="_blank" class="btn btn-info btn-sm"><i class="fas fa-id-card"></i> Lihat KTP</a>
                <?php else: ?>
                    <span style="color:var(--danger);">Belum upload</span>
                <?php endif; ?>
            </td></tr>
        </table>
    </div>
</div>

<div class="card" style="margin-top:20px;">
    <h3 style="color:var(--primary);margin-bottom:15px;font-size:16px;"><i class="fas fa-box"></i> Barang yang Disewa</h3>
    <div class="table-container" style="box-shadow:none;padding:0;">
        <table>
            <thead><tr><th>Barang</th><th>Qty</th><th>Harga/Hari</th><th>Subtotal</th></tr></thead>
            <tbody>
                <?php foreach ($items as $ri): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($ri['nama_alat']) ?></strong></td>
                    <td><?= $ri['qty'] ?></td>
                    <td><?= formatRupiah($ri['harga_subtotal'] / ($ri['qty'] * $hari)) ?></td>
                    <td><?= formatRupiah($ri['harga_subtotal']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card" style="margin-top:20px;">
    <h3 style="color:var(--primary);margin-bottom:15px;font-size:16px;"><i class="fas fa-cog"></i> Ubah Status</h3>
    <form method="POST" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
        <select name="status" class="form-control" style="width:auto;min-width:160px;">
            <option value="pending" <?= $rental['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
            <option value="diproses" <?= $rental['status'] == 'diproses' ? 'selected' : '' ?>>Diproses</option>
            <option value="disewa" <?= $rental['status'] == 'disewa' ? 'selected' : '' ?>>Disewa</option>
            <option value="selesai" <?= $rental['status'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
            <option value="dibatalkan" <?= $rental['status'] == 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
        </select>
        <button type="submit" name="update_status" class="btn btn-primary">Update Status</button>
    </form>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout/admin.php'; ?>
