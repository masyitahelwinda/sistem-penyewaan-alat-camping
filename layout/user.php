<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampGear - <?= htmlspecialchars($title ?? 'Penyewaan Alat Camping') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">Camp<span>Gear</span></a>
            <div class="hamburger"><span></span><span></span><span></span></div>
            <ul class="nav-links">
                <li><a href="index.php" class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">Home</a></li>
                <li><a href="about.php" class="<?= basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : '' ?>">Tentang Kami</a></li>
                <li><a href="equipment.php" class="<?= in_array(basename($_SERVER['PHP_SELF']), ['equipment.php', 'detail.php']) ? 'active' : '' ?>">Daftar Alat</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="<?= $_SESSION['role'] == 'admin' ? 'admin/index.php' : 'penyewa/index.php' ?>" class="btn-login"><i class="fas fa-user-circle"></i> <?= htmlspecialchars($_SESSION['nama_lengkap']) ?></a></li>
                <?php else: ?>
                    <li><a href="login.php" class="btn-login"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    <main>
        <?= $content ?? '' ?>
    </main>
    <footer>
        <p>&copy; <?= date('Y') ?> CampGear - Penyewaan Alat Camping. All rights reserved.</p>
    </footer>
    <script src="assets/js/script.js"></script>
</body>
</html>
