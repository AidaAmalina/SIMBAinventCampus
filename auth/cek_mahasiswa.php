
<?php
// Memulai session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Memuat helper
require_once __DIR__ . '/../config/helpers.php';

// Memeriksa apakah pengguna sudah login dan memiliki role mahasiswa
if (!isset($_SESSION['id']) || ($_SESSION['role'] ?? '') !== 'mahasiswa') {
    header("Location: " . ($base ?? "../") . "login.php");
    exit;
}
