<?php
require_once __DIR__ . '/config/functions.php';
require_once __DIR__ . '/config/database.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    die('Akses ditolak. Silakan login terlebih dahulu.');
}

$file = $_GET['file'] ?? '';
if (empty($file)) {
    http_response_code(400);
    die('File tidak ditemukan.');
}

$file = basename($file);
$filePath = __DIR__ . '/uploads/ktp/' . $file;

if (!file_exists($filePath)) {
    http_response_code(404);
    die('File tidak ditemukan.');
}

$ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
$mimeTypes = [
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png' => 'image/png',
    'gif' => 'image/gif',
    'webp' => 'image/webp',
    'pdf' => 'application/pdf',
];

$mime = $mimeTypes[$ext] ?? 'application/octet-stream';

header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($filePath));
header('Content-Disposition: inline; filename="' . $file . '"');
header('Cache-Control: private, max-age=3600');
readfile($filePath);
exit;
