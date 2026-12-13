<?php
$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
    header("Location: ./?page=rules");
    exit;
}

try {
    $hapus = $db->hapus("rules", ["id" => $id]);

    if ($hapus > 0) {
        alert_redirect('Aturan berhasil dihapus!', './?page=rules');
    }
    alert_redirect('Aturan tidak ditemukan!', './?page=rules');
} catch (PDOException $e) {
    alert_redirect('Aturan gagal dihapus!', './?page=rules');
}