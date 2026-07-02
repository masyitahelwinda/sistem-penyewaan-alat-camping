<?php require_once 'config/functions.php'; ?>
<?php require_once 'config/database.php'; ?>
<?php $title = 'Daftar Alat'; ob_start(); ?>

<section class="section">
    <div class="section-title">
        <h2>Daftar Alat Camping</h2>
        <p>Temukan perlengkapan camping yang Anda butuhkan</p>
    </div>

    <?php
    $search = trim($_GET['search'] ?? '');
    $kategori = trim($_GET['kategori'] ?? '');
    $query = "SELECT i.*, c.nama_kategori FROM items i LEFT JOIN categories c ON i.category_id = c.id WHERE 1=1";
    $params = [];
    if (!empty($search)) { $query .= " AND (i.nama_alat LIKE :search OR i.deskripsi LIKE :search2)"; $params[':search'] = "%$search%"; $params[':search2'] = "%$search%"; }
    if (!empty($kategori)) { $query .= " AND c.slug = :kategori"; $params[':kategori'] = $kategori; }
    $query .= " ORDER BY i.created_at DESC";
    $stmt = $pdo->prepare($query); $stmt->execute($params);
    $items = $stmt->fetchAll();
    $catStmt = $pdo->query("SELECT * FROM categories ORDER BY nama_kategori");
    $categories = $catStmt->fetchAll();
    ?>

    <div class="search-bar">
        <form method="GET" style="display:flex;gap:12px;width:100%;flex-wrap:wrap;">
            <input type="text" name="search" class="form-control" placeholder="Cari alat camping..." value="<?= htmlspecialchars($search) ?>" style="flex:2;min-width:200px;">
            <select name="kategori" class="form-control" style="flex:1;min-width:150px;">
                <option value="">Semua Kategori</option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['slug'] ?>" <?= $kategori == $cat['slug'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['nama_kategori']) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Cari</button>
            <?php if (!empty($search) || !empty($kategori)): ?>
                <a href="equipment.php" class="btn btn-danger"><i class="fas fa-times"></i> Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <?php if (empty($items)): ?>
        <div class="alert alert-info" style="text-align:center;padding:40px;font-size:15px;">
            <i class="fas fa-info-circle" style="font-size:36px;display:block;margin-bottom:10px;"></i>
            Tidak ada alat yang ditemukan.
        </div>
    <?php else: ?>
        <p style="margin-bottom:15px;color:var(--text-light);font-size:14px;">Menampilkan <?= count($items) ?> alat</p>
        <div class="grid-3">
            <?php foreach ($items as $item): ?>
            <div class="card">
                <img src="image/<?= htmlspecialchars($item['gambar']) ?>" alt="<?= htmlspecialchars($item['nama_alat']) ?>" class="card-img" onerror="this.src='https://via.placeholder.com/300x200?text=CampGear'">
                <div class="card-body">
                    <div style="font-size:12px;color:var(--text-light);margin-bottom:5px;"><?= htmlspecialchars($item['nama_kategori']) ?></div>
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
    <?php endif; ?>
</section>

<?php $content = ob_get_clean(); include 'layout/user.php'; ?>
