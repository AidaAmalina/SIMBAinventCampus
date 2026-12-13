<?php
// Mengamankan output agar karakter HTML tidak dieksekusi
if (!function_exists('e')) {
    function e($teks) {
        return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
    }
}

// Munculin alert lalu pindah halaman (dipakai setelah simpan/hapus data)
function alert_redirect($pesan, $url) {
    $_SESSION['flash'] = [
        'pesan' => $pesan,
        'tipe'  => preg_match('/tidak|gagal|salah|wajib/i', $pesan) ? 'danger' : 'success'
    ];
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    header('Location: ' . $url);
    exit;
}

// Munculin alert lalu balik ke halaman sebelumnya (dipakai saat input salah)
if (!function_exists('alert_back')) {
    function alert_back($pesan) {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        $flag = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP;
        echo "<script>alert(" . json_encode($pesan, $flag) . "); history.back();</script>";
        exit;
    }
}

// Peminjaman
date_default_timezone_set('Asia/Jakarta');

// Status yang masih "memakai" stok barang
const STATUS_PINJAM_AKTIF = [
    'menunggu_persetujuan',
    'siap_diambil',
    'sedang_dipinjam',
];

const STATUS_PEMINJAMAN = [
    'menunggu_persetujuan' => ['Menunggu Persetujuan', 'text-bg-warning'],
    'ditolak' => ['Ditolak', 'text-bg-danger'],
    'siap_diambil' => ['Siap Diambil', 'text-bg-success'],
    'sedang_dipinjam' => ['Sedang Dipinjam', 'text-bg-primary'],
    'sudah_dikembalikan' => ['Sudah Dikembalikan', 'text-bg-dark'],
];

function badge_status($status) {
    [$label, $kelas] = STATUS_PEMINJAMAN[$status] ?? [$status, 'text-bg-warning'];
    return '<span class="badge ' . $kelas . '">' . e($label) . '</span>';
}

function tgl($tanggal) {
    return $tanggal ? date('d/m/Y', strtotime($tanggal)) : '-';
}

// Tanggal harus berformat YYYY-MM-DD dan benar-benar ada di kalender
function valid_tanggal($s) {
    $d = DateTime::createFromFormat('Y-m-d', (string)$s);
    return $d && $d->format('Y-m-d') === $s;
}

// Memeriksa dua tanggal pinjam. Hasil: pesan error, atau null jika benar.
function cek_rentang_tanggal($pinjam, $kembali) {
    if (!valid_tanggal($pinjam) || !valid_tanggal($kembali)) {
        return 'Isi tanggal pinjam dan tanggal kembali dengan benar.';
    }
    if ($pinjam < date('Y-m-d')) {
        return 'Tanggal pinjam tidak boleh sebelum hari ini.';
    }
    if ($kembali < $pinjam) {
        return 'Tanggal kembali tidak boleh sebelum tanggal pinjam.';
    }
    return null;
}

// Jumlah barang yang sudah dipakai pengajuan lain pada rentang tanggal tersebut
function stok_terpakai($db, $barang_id, $pinjam, $kembali) {
    $in = "'" . implode("','", STATUS_PINJAM_AKTIF) . "'";
    return (int)$db->sql(
        "SELECT COALESCE(SUM(d.jumlah), 0)
         FROM detail_peminjaman d
         JOIN peminjaman p ON p.id = d.peminjaman_id
         WHERE d.barang_id = ?
           AND p.status IN ($in)
           AND p.tanggal_pinjam <= ?
           AND p.tanggal_kembali >= ?",
        [$barang_id, $kembali, $pinjam]
    )->fetchColumn();
}

// Sisa stok yang bisa dipinjam pada rentang tanggal tersebut
function stok_tersedia($db, $barang_id, $stok_total, $pinjam, $kembali) {
    return max(0, (int)$stok_total - stok_terpakai($db, $barang_id, $pinjam, $kembali));
}


function badge_kondisi($kondisi) {
    $warna = [
        'Baik'         => 'text-bg-success',
        'Rusak Ringan' => 'text-bg-warning',
        'Rusak Berat'  => 'text-bg-danger',
    ];
    $kelas = $warna[$kondisi] ?? 'text-bg-secondary';
    return '<span class="badge ' . $kelas . '">' . e($kondisi) . '</span>';
}