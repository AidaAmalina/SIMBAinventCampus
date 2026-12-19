<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

session_start();
ob_start(); // nahan output, supaya header() / redirect dari halaman di route.php tetap bisa jalan

// cuma admin yang boleh masuk
if (!isset($_SESSION['id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$base = "../";
require_once $base . 'config/helpers.php';
require_once $base . 'config/database_pdo.php';

$db = new Database(); // koneksi ke MySQL, objek $db dipakai di semua halaman

// halaman yang lagi dibuka (diatur di route.php), contoh: ./?page=barang
$page = $_GET['page'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="light" data-lte-color-mode="off">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | SIMBA InventCampus</title>

    <link rel="stylesheet" href="../assets/adminlte/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css'); ?>">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">

    <?php include $base . 'layouts/navbar.php'; ?>
    <?php include $base . 'layouts/sidebar_admin.php'; ?>

    <?php require_once 'route.php'; // isi halaman, tergantung ?page= di URL 
    ?>

    
<?php if (!empty($_SESSION['flash'])) { 
    $f = $_SESSION['flash']; 
    unset($_SESSION['flash']); 
?>
    <div class="alert alert-<?= e($f['tipe']); ?> alert-dismissible position-fixed top-0 end-0 m-3 shadow" style="z-index:2000">
        <?= e($f['pesan']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php } ?>

<footer class="app-footer simba-footer">
    <div class="simba-footer-brand">
        <span class="simba-footer-badge"><i class="bi bi-building"></i></span>
        <div>
            <strong>SIMBA InventCampus</strong>
            <small>Sistem Informasi Layanan Peminjaman Barang Kampus</small>
        </div>
    </div>

    <div class="simba-footer-meta">
        <span>&copy; <?= date('Y'); ?> SIMBA InventCampus. Dikembangkan oleh AA.</span>
        <small>UIN Prof. K.H. Saifuddin Zuhri Purwokerto</small>
    </div>
</footer>
</div>

<?php include $base . 'layouts/scripts.php'; ?>
</body>
</html>