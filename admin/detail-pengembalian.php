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

// pilihan kondisi untuk barang yang dikembalikan (yang hilang dicatat lewat Jumlah Hilang)
$pilihan_kondisi = ['Baik', 'Rusak Ringan', 'Rusak Berat'];

// ngambil daftar barang yang lagi dipinjam
$query_barang = $db->sql("
    SELECT
        d.id AS detail_peminjaman_id,
        d.barang_id,
        d.jumlah,
        b.kode_barang,
        b.nama_barang,
        b.kategori
    FROM detail_peminjaman d
    JOIN barang b ON d.barang_id = b.id
    WHERE d.peminjaman_id = ?
", [$id]);

$data_barang = $query_barang->fetchAll(PDO::FETCH_ASSOC);

// proses saat konfirmasi pengembalian
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $kondisi_barang = $_POST['kondisi_barang'] ?? [];
    $jumlah_hilang  = $_POST['jumlah_hilang'] ?? [];
    $keterangan     = $_POST['keterangan'] ?? [];

    if (count($data_barang) == 0) {
        alert_back('Tidak ada barang yang dapat dikembalikan.');
    }

    // cek semua isian dulu sebelum ada yang disimpan
    $baris = [];
    foreach ($data_barang as $barang) {
        $detail_id = $barang['detail_peminjaman_id'];
        $dipinjam  = (int) $barang['jumlah'];
        $hilang    = (int) ($jumlah_hilang[$detail_id] ?? 0);

        if ($hilang < 0 || $hilang > $dipinjam) {
            alert_back('Jumlah hilang untuk ' . $barang['nama_barang'] . ' tidak valid.');
        }

        $kembali = $dipinjam - $hilang;

        if ($kembali > 0) {
            // ada unit yang kembali, kondisinya wajib dipilih
            $kondisi = $kondisi_barang[$detail_id] ?? '';
            if (!in_array($kondisi, $pilihan_kondisi, true)) {
                alert_back('Pilih kondisi untuk ' . $barang['nama_barang'] . '.');
            }
        } else {
            // semua unit hilang
            $kondisi = 'Hilang';
        }

        $catatan_barang = trim($keterangan[$detail_id] ?? '');
        if ($hilang > 0 && $kembali > 0) {
            // sebagian hilang: dicatat di keterangan supaya jelas di riwayat
            $catatan_barang = trim('Hilang: ' . $hilang . ' unit. ' . $catatan_barang);
        }

        $baris[] = [
            'detail_id' => $detail_id,
            'barang_id' => $barang['barang_id'],
            'kembali'   => $kembali,
            'hilang'    => $hilang,
            'kondisi'   => $kondisi,
            'catatan'   => $catatan_barang !== '' ? $catatan_barang : null,
        ];
    }

    // nyatet pengembalian ke tabel pengembalian
    $id_pengembalian = $db->insert("pengembalian", [
        "peminjaman_id"        => $id,
        "tanggal_pengembalian" => date('Y-m-d'),
        "kondisi_barang"       => null,
        "catatan"              => null,
        "admin_id"             => $_SESSION['id'],
    ]);

    // nyimpen kondisi setiap barang ke tabel detail_pengembalian
    foreach ($baris as $r) {
        $db->insert("detail_pengembalian", [
            "pengembalian_id"      => $id_pengembalian,
            "detail_peminjaman_id" => $r['detail_id'],
            "jumlah_dikembalikan"  => $r['kembali'],
            "kondisi_barang"       => $r['kondisi'],
            "keterangan"           => $r['catatan'],
        ]);

        // unit yang hilang mengurangi stok total (tidak pernah di bawah 0)
        if ($r['hilang'] > 0) {
            $db->sql(
                "UPDATE barang SET stok = GREATEST(stok - ?, 0) WHERE id = ?",
                [$r['hilang'], $r['barang_id']]
            );
        }
    }

    // lalu ubah status peminjaman
    $db->simpan("peminjaman", ["status" => "sudah_dikembalikan"], ["id" => $id]);

    alert_redirect('Pengembalian barang berhasil dikonfirmasi!', './?page=pengembalian');
}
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

                <!-- FORM PENGEMBALIAN -->
                <form method="POST"
                    data-konfirmasi="Apakah kamu yakin barang sudah dikembalikan?">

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
                                        <th>Dipinjam</th>
                                        <th style="width:180px">Jumlah Hilang</th>
                                        <th>Kondisi Barang yang Kembali</th>
                                        <th>Keterangan</th>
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
                                                <td>
                                                    <div class="input-group stepper">
                                                        <button type="button" class="btn btn-kembali" data-stepper="kurang" aria-label="Kurangi">
                                                            <i class="bi bi-dash"></i>
                                                        </button>
                                                        <input type="number"
                                                            name="jumlah_hilang[<?= $barang['detail_peminjaman_id']; ?>]"
                                                            class="form-control"
                                                            min="0" max="<?= (int) $barang['jumlah']; ?>"
                                                            value="0" readonly>
                                                        <button type="button" class="btn btn-kembali" data-stepper="tambah" aria-label="Tambah">
                                                            <i class="bi bi-plus"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                                <td>
                                                    <select
                                                        name="kondisi_barang[<?= $barang['detail_peminjaman_id']; ?>]"
                                                        class="form-select"
                                                        required>

                                                        <option value="">-- Pilih kondisi --</option>

                                                        <?php foreach ($pilihan_kondisi as $k): ?>
                                                            <option value="<?= e($k); ?>">
                                                                <?= e($k); ?>
                                                            </option>
                                                        <?php endforeach; ?>

                                                    </select>
                                                </td>

                                                <td>
                                                    <textarea
                                                        name="keterangan[<?= $barang['detail_peminjaman_id']; ?>]"
                                                        class="form-control"
                                                        rows="2"
                                                        placeholder="Opsional"></textarea>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>

                                    <?php else: ?>
                                        <tr>
                                            <td colspan="8" class="text-center">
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

                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle"></i>
                                Konfirmasi Pengembalian
                            </button>

                            <a href="./?page=pengembalian" class="btn btn-kembali">
                                <i class="bi bi-arrow-left"></i>
                                Kembali
                            </a>

                        </div>
                    </div>

                </form>

            </div>
        </div>
    </main>