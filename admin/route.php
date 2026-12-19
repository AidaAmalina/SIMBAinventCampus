<?php

$p = $_GET['page'] ?? ''; // ambil dari URL, contoh: ./?page=barang

switch ($p) {
    // ---------- data barang ----------
    case 'barang':
        require_once 'barang.php';
        break;
    case 'tambah-barang':
        require_once 'tambah-barang.php';
        break;
    case 'edit-barang':
        require_once 'edit-barang.php';
        break;
    case 'hapus-barang':
        require_once 'hapus-barang.php';
        break;

    // ---------- peminjaman ----------
    case 'peminjaman':
        require_once 'peminjaman.php';
        break;
    case 'detail-peminjaman':
        require_once 'detail-peminjaman.php';
        break;

    // ---------- pengembalian ----------
    case 'pengembalian':
        require_once 'pengembalian.php';
        break;
    case 'detail-pengembalian':
        require_once 'detail-pengembalian.php';
        break;

     // ---------- persetujuan akun ----------
    case 'akun':
        require_once 'akun.php';
        break;

    // ---------- rules peminjaman ----------
    case 'rules':
        require_once 'rules.php';
        break;
    case 'tambah-rules':
        require_once 'tambah-rules.php';
        break;
    case 'edit-rules':
        require_once 'edit-rules.php';
        break;
    case 'hapus-rules':
        require_once 'hapus-rules.php';
        break;

    default:
        require_once 'dashboard.php'; // kalau ga ada yang cocok, masuk ke dashboard
        break;
}