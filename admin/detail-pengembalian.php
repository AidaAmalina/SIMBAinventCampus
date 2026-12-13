<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    alert_redirect('ID peminjaman tidak valid.', './?page=pengembalian');
}

$query = $db->sql("
    SELECT p.*, u.nama, u.nim
    FROM peminjaman p
    JOIN users u ON p.user_id = u.id
    WHERE p.id = ?
", [$id]);

$peminjaman = $query->fetch(PDO::FETCH_ASSOC);

if (!$peminjaman) {
    alert_redirect('Data peminjaman tidak ditemukan.', './?page=pengembalian');
}

// memastikan peminjaman memang lagi berjalan
if ($peminjaman['status'] != 'sedang_dipinjam') {
    alert_redirect('Peminjaman ini tidak sedang dalam proses pengembalian.', './?page=pengembalian');
}

// proses saat konfirmasi pengembalian
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $db->simpan("peminjaman", ["status" => "sudah_dikembalikan"], ["id" => $id]);
    alert_redirect('Pengembalian barang berhasil dikonfirmasi!', './?page=pengembalian');
}

// ngambil daftar barang yang lagi dipinjam
$query_barang = $db->sql("
    SELECT d.jumlah, b.kode_barang, b.nama_barang, b.kategori
    FROM detail_peminjaman d
    JOIN barang b ON d.barang_id = b.id
    WHERE d.peminjaman_id = ?
", [$id]);

$data_barang = $query_barang->fetchAll(PDO::FETCH_ASSOC);
?>

    <!-- KONTEN -->
    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <h3>Detail Pengembalian</h3>
                <p>Informasi peminjaman dan barang yang akan dikembalikan.</p>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <!-- INFORMASI PEMINJAMAN -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Informasi Peminjaman</h3>
                    </div>

                    <div class="card-body">
                        <div class="row">

                            <div class="col-md-6">
                                <div class="detail-label">Kode Peminjaman</div>
                                <div class="detail-value">
                                    <?= e($peminjaman['kode_peminjaman']); ?>
                                </div>

                                <div class="detail-label">Nama Mahasiswa</div>
                                <div class="detail-value">
                                    <?= e($peminjaman['nama']); ?>
                                </div>

                                <div class="detail-label">NIM</div>
                                <div class="detail-value">
                                    <?= e($peminjaman['nim']); ?>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="detail-label">Tanggal Pinjam</div>
                                <div class="detail-value">
                                    <?= date('d-m-Y', strtotime($peminjaman['tanggal_pinjam'])); ?>
                                </div>

                                <div class="detail-label">Tanggal Kembali</div>
                                <div class="detail-value">
                                    <?= date('d-m-Y', strtotime($peminjaman['tanggal_kembali'])); ?>
                                </div>

                                <div class="detail-label">Status Peminjaman</div>
                                <div class="detail-value">
                                    <?= e($peminjaman['status']); ?>
                                </div>
                            </div>

                        </div>

                        <div class="detail-label">Keperluan</div>
                        <div class="detail-value">
                            <?= nl2br(e($peminjaman['keperluan'])); ?>
                        </div>
                    </div>
                </div>

                <!-- DAFTAR BARANG -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Barang yang Dipinjam</h3>
                    </div>

                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Kategori</th>
                                    <th>Jumlah</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if (count($data_barang) > 0): ?>
                                    <?php $no = 1; ?>

                                    <?php foreach ($data_barang as $barang): ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= e($barang['kode_barang']); ?></td>
                                            <td><?= e($barang['nama_barang']); ?></td>
                                            <td><?= e($barang['kategori']); ?></td>
                                            <td><?= e($barang['jumlah']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>

                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center">
                                            Tidak ada barang.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- KONFIRMASI PENGEMBALIAN -->
                <div class="card">
                    <div class="card-body">

                        <h5 class="mb-3">Konfirmasi Pengembalian</h5>

                        <p>
                            Pastikan barang sudah diterima kembali oleh admin
                            sebelum melakukan konfirmasi.
                        </p>

                        <form method="POST"
                            onsubmit="return confirm('Apakah kamu yakin barang sudah dikembalikan?')">

                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle"></i>
                                Konfirmasi Pengembalian
                            </button>

                            <a href="./?page=pengembalian" class="btn btn-kembali">
                                <i class="bi bi-arrow-left"></i>
                                Kembali
                            </a>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </main>
