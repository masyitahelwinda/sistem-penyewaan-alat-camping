<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../register.php');
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';
$nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
$email = trim($_POST['email'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');

$errors = [];

if (empty($username)) $errors[] = 'Username wajib diisi.';
if (strlen($username) < 3) $errors[] = 'Username minimal 3 karakter.';
if (empty($password)) $errors[] = 'Password wajib diisi.';
if (strlen($password) < 6) $errors[] = 'Password minimal 6 karakter.';
if ($password !== $confirm_password) $errors[] = 'Konfirmasi password tidak cocok.';
if (empty($nama_lengkap)) $errors[] = 'Nama lengkap wajib diisi.';
if (empty($email)) $errors[] = 'Email wajib diisi.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';

if (!empty($errors)) {
    $_SESSION['error'] = implode('<br>', $errors);
    $_SESSION['old_input'] = $_POST;
    redirect('../register.php');
}

try {
    $check = $pdo->prepare("SELECT id FROM users WHERE username = :username OR email = :email LIMIT 1");
    $check->execute([':username' => $username, ':email' => $email]);
    if ($check->fetch()) {
        $_SESSION['error'] = 'Username atau email sudah terdaftar.';
        $_SESSION['old_input'] = $_POST;
        redirect('../register.php');
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare(
        "INSERT INTO users (username, password, nama_lengkap, email, no_hp, alamat, role)
         VALUES (:username, :password, :nama_lengkap, :email, :no_hp, :alamat, 'penyewa')"
    );
    $stmt->execute([
        ':username' => $username,
        ':password' => $hashed,
        ':nama_lengkap' => $nama_lengkap,
        ':email' => $email,
        ':no_hp' => $no_hp,
        ':alamat' => $alamat,
    ]);

    $_SESSION['user_id'] = $pdo->lastInsertId();
    $_SESSION['username'] = $username;
    $_SESSION['nama_lengkap'] = $nama_lengkap;
    $_SESSION['role'] = 'penyewa';
    $_SESSION['foto_profil'] = null;
    redirect('../index.php');
} catch (PDOException $e) {
    $_SESSION['error'] = 'Terjadi kesalahan sistem: ' . $e->getMessage();
    $_SESSION['old_input'] = $_POST;
    redirect('../register.php');
}
