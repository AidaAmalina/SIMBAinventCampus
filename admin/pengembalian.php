<?php
$tcari = trim($_POST['tcari'] ?? '');
$cari  = "%$tcari%";

// ngambil data peminjaman yang sedang berlangsung (kalau kolom cari kosong, semua data tampil)
$query = $db->sql("
    SELECT p.*, u.nama, u.nim
    FROM peminjaman p
    JOIN users u ON p.user_id = u.id
    WHERE p.status = 'sedang_dipinjam'
      AND (p.kode_peminjaman LIKE ? 
      OR u.nama LIKE ? 
      OR u.nim LIKE ?
      OR DATE_FORMAT(p.tanggal_pinjam, '%d-%m-%Y') LIKE ?
      OR DATE_FORMAT(p.tanggal_kembali, '%d-%m-%Y') LIKE ?)
    ORDER BY p.tanggal_kembali ASC
", [$cari, $cari, $cari, $cari, $cari]);

$data_pengembalian = $query->fetchAll(PDO::FETCH_ASSOC);
?>

    <!-- KONTEN -->
    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <h3>Data Pengembalian</h3>
                <p>Daftar peminjaman yang barangnya masih digunakan mahasiswa.</p>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Daftar Barang Dipinjam</h3>
                    </div>

                    <div class="card-body table-responsive">

                        <form method="post" action="#" class="bar-cari">
                            <input type="text" name="tcari" class="form-control cari"
                                value="<?= htmlspecialchars($tcari); ?>"
                                placeholder="Cari pengembalian...">

                            <button type="submit" name="ccari" class="btn btn-tambah">
                                <i class="bi bi-search"></i> Cari
                            </button>

                            <?php if ($tcari !== ''): ?>
                                <a href="./?page=pengembalian" class="btn btn-kembali">Reset</a>
                            <?php endif; ?>
                        </form>

                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Peminjaman</th>
                                    <th>Nama Mahasiswa</th>
                                    <th>NIM</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Tanggal Kembali</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (count($data_pengembalian) > 0): ?>

                                    <?php $no = 1; ?>

                                    <?php foreach ($data_pengembalian as $data): ?>

                                        <tr>
                                            <td><?= $no++; ?></td>

                                            <td><?= e($data['kode_peminjaman']); ?></td>

                                            <td><?= e($data['nama']); ?></td>

                                            <td><?= e($data['nim']); ?></td>

                                            <td><?= date('d-m-Y', strtotime($data['tanggal_pinjam'])); ?></td>

                                            <td><?= date('d-m-Y', strtotime($data['tanggal_kembali'])); ?></td>

                                            <td>
                                                <a href="./?page=detail-pengembalian&id=<?= $data['id']; ?>"
                                                    class="btn btn-primary btn-sm">
                                                    <i class="bi bi-eye"></i>
                                                    Detail
                                                </a>
                                            </td>
                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                        <td colspan="7" class="text-center">
                                            <?= $tcari === '' ? 'Belum ada barang yang sedang dipinjam.' : 'Data tidak ditemukan.'; ?>
                                        </td>

                                <?php endif; ?>

                            </tbody>
                        </table>

                    </div>
                </div>

            </div>
        </div>

    </main>

