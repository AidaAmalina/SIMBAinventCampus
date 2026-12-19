<?php
$hasil = $db->sql(
    "SELECT p.*,
            GROUP_CONCAT(CONCAT(b.nama_barang, ' (', d.jumlah, ')') SEPARATOR ', ') AS barang
     FROM peminjaman p
     JOIN detail_peminjaman d ON d.peminjaman_id = p.id
     JOIN barang b ON b.id = d.barang_id
     WHERE p.user_id = ?
     GROUP BY p.id
     ORDER BY p.id DESC",
    [$_SESSION['id']]
)->fetchAll(PDO::FETCH_ASSOC);

// nama dan warna status
$status = [
    'menunggu_persetujuan' => ['Menunggu Persetujuan', 'warning'],
    'ditolak'              => ['Ditolak', 'danger'],
    'siap_diambil'         => ['Siap Diambil', 'success'],
    'sedang_dipinjam'      => ['Sedang Dipinjam', 'info'],
    'sudah_dikembalikan'   => ['Sudah Dikembalikan', 'primary'],
];
?>

<?php if (isset($_SESSION['pesan_sukses'])) { ?>
    <div class="alert alert-success">
        <?= e($_SESSION['pesan_sukses']); ?>
    </div>
    <?php unset($_SESSION['pesan_sukses']); ?>
<?php } ?>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle">
            <thead>
                <tr><th>Kode</th><th>Barang</th><th>Tanggal</th><th>Keperluan</th><th>Status</th></tr>
            </thead>
            <tbody>
            <?php foreach ($hasil as $row) { ?>
                <?php [$nama, $warna] = $status[$row['status']] ?? [$row['status'], 'secondary']; ?>
                <tr>
                    <td><?= e($row['kode_peminjaman']); ?></td>
                    <td><?= e($row['barang']); ?></td>
                    <td><?= tgl($row['tanggal_pinjam']); ?> - <?= tgl($row['tanggal_kembali']); ?></td>
                    <td><?= e($row['keperluan']); ?></td>
                    <td>
                        <span class="badge text-bg-<?= $warna; ?>"><?= e($nama); ?></span>
                        <?php if ($row['status'] == 'ditolak' && $row['alasan_penolakan']) { ?>
                            <div class="small mt-1">Alasan: <?= e($row['alasan_penolakan']); ?></div>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
            <?php if (!$hasil) { ?>
                <tr><td colspan="5" class="text-center py-4 teks-ungu">Belum ada pengajuan.</td></tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>