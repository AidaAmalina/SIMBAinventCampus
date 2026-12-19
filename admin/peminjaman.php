<?php
$tcari = trim($_POST['tcari'] ?? '');
$cari  = "%$tcari%";

// ngambil data peminjaman beserta nama mahasiswa (kalau kolom cari kosong, semua data tampil)
$query = $db->sql("
    SELECT p.*, u.nama
    FROM peminjaman p
    JOIN users u ON p.user_id = u.id
    WHERE p.kode_peminjaman LIKE ?
        OR u.nama LIKE ?
        OR p.keperluan LIKE ?
        OR p.status LIKE ?
        OR DATE_FORMAT(p.tanggal_pinjam, '%d-%m-%Y') LIKE ?
        OR DATE_FORMAT(p.tanggal_kembali, '%d-%m-%Y') LIKE ?
    ORDER BY p.created_at DESC
", [$cari, $cari, $cari, $cari, $cari, $cari]);

$data_peminjaman = $query->fetchAll(PDO::FETCH_ASSOC);

// nama dan warna status
$status = [
    'menunggu_persetujuan' => ['Menunggu Persetujuan', 'warning'],
    'ditolak'              => ['Ditolak', 'danger'],
    'siap_diambil'         => ['Siap Diambil', 'success'],
    'sedang_dipinjam'      => ['Sedang Dipinjam', 'info'],
    'sudah_dikembalikan'   => ['Sudah Dikembalikan', 'primary'],
];
?>

    <!-- KONTEN -->
    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <h3 class="mb-0">Data Peminjaman</h3>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <p>Kelola pengajuan peminjaman barang dari mahasiswa.</p>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Daftar Pengajuan Peminjaman</h3>
                    </div>

                    <div class="card-body table-responsive">
                        
                        <form method="post" action="#" class="bar-cari">
                            <input type="text" name="tcari" class="form-control cari"
                                value="<?= htmlspecialchars($tcari); ?>"
                                placeholder="Cari peminjaman...">

                            <button type="submit" name="ccari" class="btn btn-tambah">
                                <i class="bi bi-search"></i> Cari
                            </button>

                            <a href="export-peminjaman.php?tcari=<?= urlencode($tcari); ?>"
                            class="btn btn-success">
                                <i class="bi bi-file-earmark-excel"></i> Export Excel
                            </a>

                            <?php if ($tcari !== ''): ?>
                                <a href="./?page=peminjaman" class="btn btn-kembali">Reset</a>
                            <?php endif; ?>
                        </form>

                        <table class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th class="col-fit">Kode Peminjaman</th>
                                    <th class="col-fit">Nama Mahasiswa</th>
                                    <th class="col-fit">Tanggal Pinjam</th>
                                    <th class="col-fit">Tanggal Kembali</th>
                                    <th class="col-keperluan">Keperluan</th>
                                    <th class="col-fit">Status</th>
                                    <th class="text-center" style="width: 150px;">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if (count($data_peminjaman) > 0) : ?>
                                    <?php $no = 1; ?>
                                    <?php foreach ($data_peminjaman as $peminjaman) : ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td class="col-kode"><?= htmlspecialchars($peminjaman['kode_peminjaman']); ?></td>
                                            <td class="col-nama"><?= htmlspecialchars($peminjaman['nama']); ?></td>
                                            <td class="col-fit"><?= date('d-m-Y', strtotime($peminjaman['tanggal_pinjam'])); ?></td>
                                            <td class="col-fit"><?= date('d-m-Y', strtotime($peminjaman['tanggal_kembali'])); ?></td>
                                            <td class="col-keperluan"><?= htmlspecialchars($peminjaman['keperluan']); ?></td>
                                            
                                            <?php [$nama, $warna] = $status[$peminjaman['status']] ?? [$peminjaman['status'], 'secondary']; ?>
                                            <td class="col-fit">
                                                <span class="badge text-bg-<?= $warna; ?>"><?= htmlspecialchars($nama); ?></span>
                                            </td>

                                            <td class="col-tengah">
                                                <a href="./?page=detail-peminjaman&id=<?= $peminjaman['id']; ?>"
                                                   class="btn btn-primary btn-sm">
                                                    Detail
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="8" class="text-center">
                                            <?= $tcari === '' ? 'Belum ada pengajuan peminjaman.' : 'Data tidak ditemukan.'; ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </main>