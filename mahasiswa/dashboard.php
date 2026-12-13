<?php
$id_user = $_SESSION['id'];

// ngitung pengajuan milik mahasiswa
$hitung = $db->sql(
    "SELECT COUNT(*) AS total,
            SUM(status = 'menunggu_persetujuan') AS menunggu,
            SUM(status = 'siap_diambil') AS siap,
            SUM(status = 'sedang_dipinjam') AS dipinjam
     FROM peminjaman WHERE user_id = ?",
    [$id_user]
)->fetch(PDO::FETCH_ASSOC);

// 5 pengajuan terbaru
$terbaru = $db->sql(
    "SELECT p.kode_peminjaman, p.tanggal_pinjam, p.tanggal_kembali, p.status,
            GROUP_CONCAT(CONCAT(b.nama_barang, ' (', d.jumlah, ')') SEPARATOR ', ') AS barang
     FROM peminjaman p
     JOIN detail_peminjaman d ON d.peminjaman_id = p.id
     JOIN barang b ON b.id = d.barang_id
     WHERE p.user_id = ?
     GROUP BY p.id
     ORDER BY p.id DESC
     LIMIT 5",
    [$id_user]
)->fetchAll(PDO::FETCH_ASSOC);

$nama_status = [
    'menunggu_persetujuan' => 'Menunggu Persetujuan',
    'ditolak' => 'Ditolak',
    'siap_diambil' => 'Siap Diambil',
    'sedang_dipinjam' => 'Sedang Dipinjam',
    'sudah_dikembalikan' => 'Sudah Dikembalikan',
];
?>

<div class="welcome-card">
    <h3>Selamat Datang, <?= e($_SESSION['nama']); ?>!</h3>
    <p class="mb-0">Ajukan peminjaman barang kampus dan pantau statusnya di sini.</p>
</div>

<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box stat-purple">
            <div class="inner"><h3><?= (int)$hitung['total']; ?></h3><p>Total Pengajuan</p></div>
            <i class="bi bi-clipboard-data small-box-icon"></i>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box stat-mauve">
            <div class="inner"><h3><?= (int)$hitung['menunggu']; ?></h3><p>Menunggu Persetujuan</p></div>
            <i class="bi bi-clock small-box-icon"></i>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box stat-pink">
            <div class="inner"><h3><?= (int)$hitung['siap']; ?></h3><p>Siap Diambil</p></div>
            <i class="bi bi-bag-check small-box-icon"></i>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box stat-peach">
            <div class="inner"><h3><?= (int)$hitung['dipinjam']; ?></h3><p>Sedang Dipinjam</p></div>
            <i class="bi bi-box-seam small-box-icon"></i>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">Pengajuan Terbaru</h3></div>
    <div class="card-body p-0 table-responsive">
        <table class="table mb-0">
            <thead>
                <tr><th>Kode</th><th>Barang</th><th>Tanggal</th><th>Status</th></tr>
            </thead>
            <tbody>
            <?php foreach ($terbaru as $row) { ?>
                <tr>
                    <td><?= e($row['kode_peminjaman']); ?></td>
                    <td><?= e($row['barang']); ?></td>
                    <td><?= tgl($row['tanggal_pinjam']); ?> - <?= tgl($row['tanggal_kembali']); ?></td>
                    <td><span class="badge text-bg-secondary"><?= e($nama_status[$row['status']] ?? $row['status']); ?></span></td>
                </tr>
            <?php } ?>
            <?php if (!$terbaru) { ?>
                <tr><td colspan="4" class="text-center py-4 teks-ungu">Belum ada pengajuan.</td></tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>