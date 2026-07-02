<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampGear - <?= htmlspecialchars($title ?? 'Dashboard') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="wrapper">
    <div class="sidebar">
        <div class="profile">
            <?php $avatar = $_SESSION['foto_profil'] ?? ''; $avatarSrc = $avatar ? '../lihat-profil.php?file=' . urlencode(basename($avatar)) : '../assets/img/default-avatar.svg'; ?>
            <img src="<?= $avatarSrc ?>" alt="Avatar">
            <h3><?= htmlspecialchars($_SESSION['nama_lengkap'] ?? 'Penyewa') ?></h3>
            <p>Penyewa</p>
        </div>
        <div class="menu">
            <a href="index.php" class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="../index.php">
                <i class="fas fa-home"></i> Beranda
            </a>
            <a href="riwayat.php" class="<?= in_array(basename($_SERVER['PHP_SELF']), ['riwayat.php', 'detail-riwayat.php']) ? 'active' : '' ?>">
                <i class="fas fa-history"></i> Riwayat
            </a>
            <a href="profil.php" class="<?= basename($_SERVER['PHP_SELF']) == 'profil.php' ? 'active' : '' ?>">
                <i class="fas fa-user"></i> Profil
            </a>
            <a href="ubah-password.php" class="<?= basename($_SERVER['PHP_SELF']) == 'ubah-password.php' ? 'active' : '' ?>">
                <i class="fas fa-key"></i> Ubah Password
            </a>
            <div style="border-top:1px solid rgba(255,255,255,.1);margin:8px 0;"></div>
            <a href="../auth/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
    <div class="main">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <?= $content ?? '' ?>
    </div>
</div>
<script src="../assets/js/script.js"></script>
</body>
</html>
