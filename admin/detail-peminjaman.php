<?php
// ngambil id peminjaman dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$kembali_ke = './?page=detail-peminjaman&id=' . $id;

if ($id <= 0) {
    alert_redirect('ID peminjaman tidak valid.', './?page=peminjaman');
}

// proses disetujui, ditolak, atau barang diambil
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    $peminjaman = $db->get("peminjaman", ["id" => $id]);

    if (!$peminjaman) {
        alert_redirect('Data peminjaman tidak ditemukan.', './?page=peminjaman');
    }

    if ($aksi == 'setujui' && $peminjaman['status'] == 'menunggu_persetujuan') {
        $db->simpan("peminjaman", ["status" => "siap_diambil"], ["id" => $id]);
        alert_redirect('Peminjaman berhasil disetujui!', $kembali_ke);

    } elseif ($aksi == 'tolak' && $peminjaman['status'] == 'menunggu_persetujuan') {
        $alasan = trim($_POST['alasan_penolakan'] ?? '');
        if ($alasan == '') {
            alert_back('Alasan wajib diisi.');
        }
        $db->simpan("peminjaman", ["status" => "ditolak", "alasan_penolakan" => $alasan], ["id" => $id]);
        alert_redirect('Pengajuan berhasil ditolak!', $kembali_ke);

    } elseif ($aksi == 'ambil' && $peminjaman['status'] == 'siap_diambil') {
        $db->simpan("peminjaman", ["status" => "sedang_dipinjam"], ["id" => $id]);
        alert_redirect('Pengambilan barang sudah berhasil ditinjau oleh Admin!', $kembali_ke);

    } else {
        alert_redirect('Aksi tidak bisa diproses!', $kembali_ke);
    }
}

// ngambil data peminjaman dan mahasiswa
$query = $db->sql("
    SELECT p.*, u.nama, u.nim
    FROM peminjaman p
    JOIN users u ON p.user_id = u.id
    WHERE p.id = ?
", [$id]);

$peminjaman = $query->fetch(PDO::FETCH_ASSOC);

if (!$peminjaman) {
    alert_redirect('Data peminjaman tidak ditemukan.', './?page=peminjaman');
}

// ngambil daftar barang yang dipinjam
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
                <h3>Detail Peminjaman</h3>
                <p>Informasi lengkap pengajuan peminjaman mahasiswa.</p>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <!-- INFORMASI MAHASISWA -->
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

                                <div class="detail-label">Keperluan</div>
                                <div class="detail-value">
                                    <?= nl2br(e($peminjaman['keperluan'])); ?>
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

                                <!--untuk konfirmasi pengambilan barang-->                                
                                <?php if ($peminjaman['status'] == 'menunggu_persetujuan') : ?>

                                <div class="mt-3 mb-4">
                                    <form method="POST" class="mb-3">
                                        <input type="hidden" name="aksi" value="setujui">

                                        <button type="submit" class="btn btn-success">
                                            <i class="bi bi-check-circle"></i>
                                            Setujui Peminjaman
                                        </button>
                                    </form>

                                    <form method="POST">
                                        <input type="hidden" name="aksi" value="tolak">

                                        <div class="mb-2">
                                            <label class="form-label">Alasan Penolakan</label>
                                            <textarea name="alasan_penolakan"
                                                class="form-control"
                                                rows="3"
                                                required></textarea>
                                        </div>

                                        <button type="submit" class="btn btn-danger">
                                            <i class="bi bi-x-circle"></i>
                                            Tolak Peminjaman
                                        </button>
                                    </form>
                                </div>

                            <?php elseif ($peminjaman['status'] == 'siap_diambil') : ?>

                                <form method="POST" class="mt-3 mb-4">
                                    <input type="hidden" name="aksi" value="ambil">

                                    <button type="submit" class="btn btn-primary"
                                        onclick="return confirm('Konfirmasi bahwa mahasiswa sudah mengambil barang?')">
                                        <i class="bi bi-box-arrow-up"></i>
                                        Konfirmasi Pengambilan
                                    </button>
                                </form>

                            <?php endif; ?>
                            </div>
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

                <a href="./?page=peminjaman" class="btn btn-kembali mb-4">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>

            </div>
        </div>
    </main>

