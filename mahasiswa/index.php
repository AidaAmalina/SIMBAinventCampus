<?php
ob_start(); // nahan output, supaya header() / redirect dari halaman di route.php tetap bisa jalan

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$base = "../";
require_once $base . "auth/cek_mahasiswa.php";
require_once $base . "config/database_pdo.php";

$db = new Database();

$halaman = [
    'dashboard' => 'Dashboard',
    'rules'     => 'Aturan Peminjaman',
    'barang'    => 'Daftar Barang',
    'detail-barang' => 'Detail Barang',
    'ajukan'    => 'Ajukan Peminjaman',
    'saya'      => 'Peminjaman Saya',
];

$menu  = $_GET['page'] ?? 'dashboard';
$menu  = isset($halaman[$menu]) ? $menu : 'dashboard';
$judul = $halaman[$menu];

require_once $base . "layouts/header.php";
require_once "route.php";
require_once $base . "layouts/footer.php";