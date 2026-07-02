<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function isPenyewa() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'penyewa';
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function checkLogin() {
    if (!isLoggedIn()) {
        $_SESSION['error'] = 'Silakan login terlebih dahulu.';
        redirect('../login.php');
    }
}

function checkAdmin() {
    checkLogin();
    if (!isAdmin()) {
        $_SESSION['error'] = 'Akses ditolak. Halaman ini hanya untuk admin.';
        redirect('../index.php');
    }
}

function checkPenyewa() {
    checkLogin();
    if (!isPenyewa()) {
        $_SESSION['error'] = 'Akses ditolak. Halaman ini hanya untuk penyewa.';
        redirect('../index.php');
    }
}

function uploadGambar($file, $targetDir = '../uploads/') {
    $targetDir = __DIR__ . '/../uploads/';
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = time() . '_' . basename($file['name']);
    $targetFile = $targetDir . $fileName;
    $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($fileType, $allowedTypes)) {
        return ['success' => false, 'message' => 'Tipe file tidak diizinkan.'];
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        return ['success' => false, 'message' => 'Ukuran file maksimal 5MB.'];
    }

    if (move_uploaded_file($file['tmp_name'], $targetFile)) {
        return ['success' => true, 'file' => $fileName];
    }
    return ['success' => false, 'message' => 'Gagal mengupload file.'];
}

function uploadKTP($file) {
    $targetDir = __DIR__ . '/../uploads/ktp/';
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = 'ktp_' . time() . '_' . basename($file['name']);
    $targetFile = $targetDir . $fileName;
    $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf'];

    if (!in_array($fileType, $allowedTypes)) {
        return ['success' => false, 'message' => 'Tipe file tidak diizinkan. Gunakan JPG, PNG, atau PDF.'];
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        return ['success' => false, 'message' => 'Ukuran file maksimal 5MB.'];
    }

    if (move_uploaded_file($file['tmp_name'], $targetFile)) {
        return ['success' => true, 'file' => 'uploads/ktp/' . $fileName];
    }
    return ['success' => false, 'message' => 'Gagal mengupload KTP.'];
}

function uploadProfil($file) {
    $targetDir = __DIR__ . '/../uploads/profil/';
    if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

    $fileName = 'profil_' . time() . '_' . basename($file['name']);
    $targetFile = $targetDir . $fileName;
    $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($fileType, $allowedTypes))
        return ['success' => false, 'message' => 'Tipe file tidak diizinkan. Gunakan JPG, PNG, atau GIF.'];
    if ($file['size'] > 2 * 1024 * 1024)
        return ['success' => false, 'message' => 'Ukuran file maksimal 2MB.'];

    if (move_uploaded_file($file['tmp_name'], $targetFile))
        return ['success' => true, 'file' => 'uploads/profil/' . $fileName];
    return ['success' => false, 'message' => 'Gagal mengupload foto profil.'];
}

function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function hitungHari($tgl_mulai, $tgl_selesai) {
    $start = new DateTime($tgl_mulai);
    $end = new DateTime($tgl_selesai);
    $diff = $start->diff($end);
    return max(1, $diff->days);
}

function generateSlug($string) {
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}
?>
