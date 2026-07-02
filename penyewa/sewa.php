<?php
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../config/database.php';
checkPenyewa();
$title = 'Form Penyewaan';
ob_start();

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT foto_ktp FROM users WHERE id = :id");
$stmt->execute([':id' => $user_id]);
$user = $stmt->fetch();
$has_ktp = !empty($user['foto_ktp']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_ktp'])) {
    if (isset($_FILES['foto_ktp']) && $_FILES['foto_ktp']['error'] === UPLOAD_ERR_OK) {
        $upload = uploadKTP($_FILES['foto_ktp']);
        if ($upload['success']) {
            $stmt = $pdo->prepare("UPDATE users SET foto_ktp = :foto WHERE id = :id");
            $stmt->execute([':foto' => $upload['file'], ':id' => $user_id]);
            $_SESSION['success'] = 'KTP berhasil diupload. Silakan lanjutkan penyewaan.';
            redirect('sewa.php' . (isset($_GET['item_id']) ? '?item_id=' . $_GET['item_id'] : ''));
        } else { $_SESSION['error'] = $upload['message']; }
    } else { $_SESSION['error'] = 'Pilih file KTP terlebih dahulu.'; }
}

$item_id = $_GET['item_id'] ?? $_POST['item_id'] ?? '';
if (empty($item_id)) { $_SESSION['error'] = 'Pilih alat yang ingin disewa.'; redirect('../index.php'); }

$stmt = $pdo->prepare("SELECT i.*, c.nama_kategori FROM items i LEFT JOIN categories c ON i.category_id = c.id WHERE i.id = :id AND i.status = 'tersedia' AND i.stok > 0 LIMIT 1");
$stmt->execute([':id' => $item_id]);
$item = $stmt->fetch();
if (!$item) { $_SESSION['error'] = 'Alat tidak tersedia.'; redirect('../index.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sewa'])) {
    if (!$has_ktp) { $_SESSION['error'] = 'Anda harus upload KTP terlebih dahulu.'; }
    else {
        $tgl_sewa = $_POST['tgl_sewa'] ?? '';
        $tgl_kembali = $_POST['tgl_kembali'] ?? '';
        $qty = (int)($_POST['qty'] ?? 1);
        $catatan = trim($_POST['catatan'] ?? '');
        $errors = [];
        if (empty($tgl_sewa)) $errors[] = 'Tanggal sewa wajib diisi.';
        if (empty($tgl_kembali)) $errors[] = 'Tanggal kembali wajib diisi.';
        if ($tgl_sewa && $tgl_kembali && strtotime($tgl_kembali) <= strtotime($tgl_sewa)) $errors[] = 'Tanggal kembali harus setelah tanggal sewa.';
        if ($qty < 1) $errors[] = 'Jumlah minimal 1.';
        if ($qty > $item['stok']) $errors[] = 'Jumlah melebihi stok (' . $item['stok'] . ').';

        if (empty($errors)) {
            $hari = hitungHari($tgl_sewa, $tgl_kembali);
            $subtotal = $item['harga_sewa'] * $qty * $hari;
            try {
                $pdo->beginTransaction();
                $stmt = $pdo->prepare("INSERT INTO rentals (user_id, tgl_sewa, tgl_kembali, status, total_harga, catatan) VALUES (:uid, :tgl_sewa, :tgl_kembali, 'pending', :total, :catatan)");
                $stmt->execute([':uid' => $user_id, ':tgl_sewa' => $tgl_sewa, ':tgl_kembali' => $tgl_kembali, ':total' => $subtotal, ':catatan' => $catatan]);
                $rental_id = $pdo->lastInsertId();
                $stmt = $pdo->prepare("INSERT INTO rental_items (rental_id, item_id, qty, harga_subtotal) VALUES (:rid, :iid, :qty, :subtotal)");
                $stmt->execute([':rid' => $rental_id, ':iid' => $item['id'], ':qty' => $qty, ':subtotal' => $subtotal]);
                $pdo->prepare("UPDATE items SET stok = stok - :qty WHERE id = :id")->execute([':qty' => $qty, ':id' => $item['id']]);
                $pdo->commit();
                $_SESSION['success'] = 'Penyewaan berhasil diajukan!';
                redirect('detail-riwayat.php?id=' . $rental_id);
            } catch (Exception $e) { $pdo->rollBack(); $_SESSION['error'] = 'Terjadi kesalahan: ' . $e->getMessage(); }
        } else { $_SESSION['error'] = implode('<br>', $errors); }
    }
}
?>

<div class="page-header">
    <h1>Form Penyewaan</h1>
    <p>Lengkapi data penyewaan alat camping</p>
</div>

<?php if (!$has_ktp): ?>
<div class="card" style="margin-bottom:24px;">
    <h3 style="color:var(--primary);margin-bottom:10px;"><i class="fas fa-id-card" style="color:var(--accent);"></i> Upload KTP</h3>
    <p style="color:var(--text-light);font-size:14px;margin-bottom:15px;">Anda harus upload KTP terlebih dahulu sebelum melakukan penyewaan.</p>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="item_id" value="<?= $item_id ?>">
        <div class="form-group">
            <label>Foto KTP (JPG/PNG/PDF, maks 5MB)</label>
            <input type="file" name="foto_ktp" class="form-control" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf" required>
        </div>
        <button type="submit" name="upload_ktp" class="btn btn-primary"><i class="fas fa-upload"></i> Upload KTP</button>
    </form>
</div>
<?php endif; ?>

<div class="form-card wide">
    <form method="POST">
        <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
        <input type="hidden" name="harga_per_hari" value="<?= $item['harga_sewa'] ?>">

        <div class="card sewa-item-preview">
            <img src="../image/<?= htmlspecialchars($item['gambar']) ?>" alt="<?= htmlspecialchars($item['nama_alat']) ?>">
            <div>
                <h3 style="color:var(--primary);"><?= htmlspecialchars($item['nama_alat']) ?></h3>
                <div class="sewa-item-price"><?= formatRupiah($item['harga_sewa']) ?> <span>/hari</span></div>
                <div class="sewa-item-stock">Stok tersedia: <?= $item['stok'] ?></div>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Tanggal Sewa</label>
                <input type="date" name="tgl_sewa" id="tgl_sewa" class="form-control" value="<?= date('Y-m-d') ?>" min="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="form-group">
                <label>Tanggal Kembali</label>
                <input type="date" name="tgl_kembali" id="tgl_kembali" class="form-control" value="<?= date('Y-m-d', strtotime('+1 day')) ?>" min="<?= date('Y-m-d') ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label>Jumlah</label>
            <input type="number" name="qty" class="form-control" value="1" min="1" max="<?= $item['stok'] ?>" required>
        </div>

        <div class="form-group">
            <label>Catatan (opsional)</label>
            <textarea name="catatan" class="form-control" placeholder="Mis: ingin request tambahan, jam pengambilan, dll."></textarea>
        </div>

        <div style="background:var(--background);padding:18px;border-radius:var(--radius-sm);margin-bottom:18px;">
            <div style="display:flex;justify-content:space-between;font-size:14px;margin-bottom:5px;">
                <span>Total Harga:</span>
                <span id="total_harga" style="font-size:22px;font-weight:700;color:var(--accent);"><?= formatRupiah($item['harga_sewa']) ?></span>
            </div>
            <div style="font-size:12px;color:var(--text-light);">* Harga dihitung otomatis berdasarkan jumlah hari dan qty</div>
        </div>

        <?php if ($has_ktp): ?>
            <button type="submit" name="sewa" class="btn btn-sewa" style="width:100%;padding:14px;font-size:15px;"><i class="fas fa-check-circle"></i> Ajukan Penyewaan</button>
        <?php else: ?>
            <button type="button" class="btn btn-sewa" style="width:100%;padding:14px;font-size:15px;opacity:.6;" disabled><i class="fas fa-check-circle"></i> Upload KTP Terlebih Dahulu</button>
        <?php endif; ?>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tglSewa = document.getElementById('tgl_sewa');
    const tglKembali = document.getElementById('tgl_kembali');
    const totalHargaEl = document.getElementById('total_harga');
    const qtyInput = document.querySelector('input[name="qty"]');
    const hargaPerHari = <?= $item['harga_sewa'] ?>;
    function hitungTotal() {
        if (tglSewa.value && tglKembali.value) {
            const start = new Date(tglSewa.value);
            const end = new Date(tglKembali.value);
            if (end > start) {
                const diffTime = Math.abs(end - start);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                const qty = parseInt(qtyInput.value) || 1;
                totalHargaEl.textContent = 'Rp ' + (diffDays * hargaPerHari * qty).toLocaleString('id-ID');
            } else { totalHargaEl.textContent = 'Rp 0'; }
        }
    }
    tglSewa.addEventListener('change', function() { tglKembali.min = this.value; hitungTotal(); });
    tglKembali.addEventListener('change', hitungTotal);
    qtyInput.addEventListener('input', hitungTotal);
    hitungTotal();
});
</script>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout/penyewa.php'; ?>
