<?php
$p = $_GET['page'] ?? 'dashboard';


switch ($p) {
    case 'dashboard':
        require_once 'dashboard.php';
        break;

    case 'rules':
        require_once 'rules.php';
        break;

    case 'barang':
        require_once 'barang.php';
        break;

    case 'detail-barang':
        require_once 'detail-barang.php';
        break;

    case 'ajukan':
        require_once 'ajukan.php';
        break;
        
    case 'saya':
        require_once 'peminjaman.php';
        break;

    default:
        require_once 'dashboard.php';
        break;
}