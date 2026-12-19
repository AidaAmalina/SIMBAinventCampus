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

// nama dan warna status (sama seperti halaman lain)
$status = [
    'menunggu_persetujuan' => ['Menunggu Persetujuan', 'warning'],
    'ditolak'              => ['Ditolak', 'danger'],
    'siap_diambil'         => ['Siap Diambil', 'success'],
    'sedang_dipinjam'      => ['Sedang Dipinjam', 'info'],
    'sudah_dikembalikan'   => ['Sudah Dikembalikan', 'primary'],
];
?>

<!-- BANNER PORTAL MAHASISWA -->
<div class="mhs-banner mb-4">
    <div class="mhs-banner-text">
        <span class="mhs-banner-badge">PORTAL MAHASISWA</span>
        <h3>Halo, <?= e($_SESSION['nama']); ?>!</h3>
        <p>Ajukan peminjaman barang kampus dengan cepat dan pantau progres persetujuannya secara langsung.</p>
    </div>
    <div class="mhs-banner-actions">
        <a href="index.php?page=barang" class="btn btn-mhs-ghost">
            <i class="bi bi-box-seam me-1"></i> Cek Barang
        </a>
        <a href="index.php?page=ajukan" class="btn btn-mhs-light">
            <i class="bi bi-plus-circle me-1"></i> Ajukan Peminjaman
        </a>
    </div>
</div>

<!-- 4 STAT HORIZONTAL (BEDA DARI KPI ADMIN) -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="mhs-stat-tile tile-dark">
            <div class="mhs-stat-icon"><i class="bi bi-clipboard-data"></i></div>
            <div class="mhs-stat-meta">
                <h4><?= (int)$hitung['total']; ?></h4>
                <span>Total Pengajuan</span>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="mhs-stat-tile tile-rose">
            <div class="mhs-stat-icon"><i class="bi bi-clock"></i></div>
            <div class="mhs-stat-meta">
                <h4><?= (int)$hitung['menunggu']; ?></h4>
                <span>Menunggu Persetujuan</span>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="mhs-stat-tile tile-berry">
            <div class="mhs-stat-icon"><i class="bi bi-bag-check"></i></div>
            <div class="mhs-stat-meta">
                <h4><?= (int)$hitung['siap']; ?></h4>
                <span>Siap Diambil</span>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="mhs-stat-tile tile-mauve">
            <div class="mhs-stat-icon"><i class="bi bi-box-seam"></i></div>
            <div class="mhs-stat-meta">
                <h4><?= (int)$hitung['dipinjam']; ?></h4>
                <span>Sedang Dipinjam</span>
            </div>
        </div>
    </div>
</div>

<!-- TABEL FULL-WIDTH PENGAJUAN TERBARU -->
<div class="card mb-4">
    <div class="card-header">
        <div>
            <h3 class="card-title">Pengajuan Terbaru Saya</h3>
            <small class="text-muted">Menampilkan 5 riwayat pengajuan terakhir</small>
        </div>
        <a href="index.php?page=saya" class="simba-link-more">
            Semua riwayat <i class="bi bi-arrow-right-short"></i>
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table simba-table-flush mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Barang Dipinjam</th>
                        <th>Tanggal Pinjam - Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($terbaru as $row) { ?>
                    <?php [$label, $warna] = $status[$row['status']] ?? [$row['status'], 'secondary']; ?>
                    <tr>
                        <td class="fw-semibold teks-ungu"><?= e($row['kode_peminjaman']); ?></td>
                        <td><?= e($row['barang']); ?></td>
                        <td class="col-tanggal"><?= tgl($row['tanggal_pinjam']); ?> - <?= tgl($row['tanggal_kembali']); ?></td>
                        <td><span class="badge text-bg-<?= $warna; ?>"><?= e($label); ?></span></td>
                    </tr>
                <?php } ?>
                <?php if (!$terbaru) { ?>
                    <tr>
                        <td colspan="4" class="text-center empty-activity">
                            <i class="bi bi-inbox"></i>
                            <p>Belum ada pengajuan peminjaman.</p>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- 3 KARTU LAYANAN CEPAT DI BAWAH -->
<div class="row g-3">
    <div class="col-md-4">
        <a href="index.php?page=barang" class="mhs-service-card">
            <div class="mhs-service-icon kpi-dark"><i class="bi bi-box-seam"></i></div>
            <div>
                <strong>Jelajahi Daftar Barang</strong>
                <p>Lihat katalog dan sisa stok inventaris kampus.</p>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="index.php?page=rules" class="mhs-service-card">
            <div class="mhs-service-icon kpi-rose"><i class="bi bi-book"></i></div>
            <div>
                <strong>Aturan Peminjaman</strong>
                <p>Pahami ketentuan durasi dan tanggung jawab barang.</p>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="index.php?page=saya" class="mhs-service-card">
            <div class="mhs-service-icon kpi-mauve"><i class="bi bi-clipboard-check"></i></div>
            <div>
                <strong>Riwayat Peminjaman</strong>
                <p>Pantau seluruh status pengajuan dan jadwal kembali.</p>
            </div>
        </a>
    </div>
</div>