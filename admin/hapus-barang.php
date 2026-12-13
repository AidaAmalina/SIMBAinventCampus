
<?php

$id = $_GET['id'] ?? null;

// Cek ID barang
if (!$id || !is_numeric($id)) {
    alert_redirect('ID barang tidak valid!', './?page=barang');
}

// Ambil data barang
$barang = $db->get("barang", ["id" => $id]);

if (!$barang) {
    alert_redirect('Data barang tidak ditemukan!', './?page=barang');
}

// Hapus data barang
try {
    $db->hapus("barang", ["id" => $id]);

    alert_redirect('Barang berhasil dihapus!', './?page=barang');

} catch (PDOException $e) {
    alert_back('Gagal menghapus barang!');
}
