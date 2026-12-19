<?php
// ngitung total barang
$total_barang =$db->sql("SELECT COUNT(*) FROM barang")->fetchColumn();

// ngitung total mahasiswa
$total_mahasiswa =$db->countWhere("users", ["role" => "mahasiswa"]);

// ngitung total peminjaman
$total_peminjaman =$db->sql("SELECT COUNT(*) FROM peminjaman")->fetchColumn();

// ngitung pengajuan yang menunggu persetujuan
$menunggu =$db->countWhere("peminjaman", ["status" => "menunggu_persetujuan"]);

// ngambil 5 aktivitas peminjaman terbaru
$query_aktivitas =$db->sql("SELECT p.kode_peminjaman, u.nama, p.tanggal_pinjam, p.tanggal_kembali, p.status
    FROM peminjaman p
    JOIN users u ON p.user_id = u.id
    ORDER BY p.created_at DESC LIMIT 5");

// nama dan warna status
$status = [
    'menunggu_persetujuan' => ['Menunggu Persetujuan', 'warning'],
    'ditolak'              => ['Ditolak', 'danger'],
    'siap_diambil'         => ['Siap Diambil', 'success'],
    'sedang_dipinjam'      => ['Sedang Dipinjam', 'info'],
    'sudah_dikembalikan'   => ['Sudah Dikembalikan', 'primary'],
];

$data_aktivitas =$query_aktivitas->fetchAll(PDO::FETCH_ASSOC);

// jumlah barang sedang dipinjam
$sedang_dipinjam = $db->countWhere("peminjaman", ["status" => "sedang_dipinjam"]);

// jumlah peminjaman yang lewat tanggal kembali
$terlambat = $db->sql("SELECT COUNT(*) FROM peminjaman
    WHERE status = 'sedang_dipinjam' AND tanggal_kembali < CURDATE()")->fetchColumn();

// pengajuan yang menunggu keputusan admin
$data_menunggu = $db->sql("SELECT p.kode_peminjaman, u.nama, p.tanggal_pinjam
    FROM peminjaman p
    JOIN users u ON p.user_id = u.id
    WHERE p.status = 'menunggu_persetujuan'
    ORDER BY p.created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="app-main dashboard-page">
        <div class="app-content pt-4">
            <div class="container-fluid">

            <!-- HEADER SAPAAN + TOMBOL AKSI -->
            <div class="simba-page-hero">
                <div>
                    <h2 class="simba-page-title">Selamat datang kembali, <?= e($_SESSION['nama'] ?? 'Admin'); ?></h2>
                    <p class="simba-page-subtitle">Ringkasan inventaris dan aktivitas peminjaman barang kampus hari ini.</p>
                </div>
                <div class="simba-page-actions">
                    <a href="./?page=peminjaman" class="btn btn-kembali">
                        <i class="bi bi-clipboard-check me-1"></i> Cek Peminjaman
                    </a>
                    <a href="./?page=tambah-barang" class="btn btn-simba">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Barang
                    </a>
                </div>
            </div>

            <!-- BANNER RINGKASAN -->
            <div class="simba-hero">
                <div class="simba-hero-eyebrow">Ringkasan hari ini</div>
                <?php if ($menunggu > 0) : ?>
                    <h2><b><?= $menunggu; ?> pengajuan</b> menunggu persetujuanmu.</h2>
                <?php else : ?>
                    <h2>Semua pengajuan sudah <b>diproses</b>.</h2>
                <?php endif; ?>

                <div class="simba-hero-grid">
                    <div class="simba-hero-item">
                        <?= $sedang_dipinjam; ?> peminjaman sedang berjalan
                        <small>Barang belum dikembalikan</small>
                    </div>
                    <div class="simba-hero-item">
                        <?= $terlambat; ?> peminjaman terlambat
                        <small>Lewat tanggal kembali</small>
                    </div>
                    <div class="simba-hero-item">
                        <?= $total_barang; ?> jenis barang terdaftar
                        <small>Tercatat di inventaris</small>
                    </div>
                </div>
            </div>

            <!-- 4 KARTU STATISTIK MODERN -->
            <div class="row g-3 mb-4">
                <div class="col-xl-3 col-sm-6">
                    <div class="simba-kpi-card">
                        <div class="simba-kpi-head">
                            <div class="simba-kpi-icon kpi-dark">
                                <i class="bi bi-box-seam"></i>
                            </div>
                            <span class="simba-kpi-pill">Inventaris</span>
                        </div>
                        <h3 class="simba-kpi-value"><?= $total_barang; ?></h3>
                        <p class="simba-kpi-label">Total Barang Kampus</p>
                    </div>
                </div>

                <div class="col-xl-3 col-sm-6">
                    <div class="simba-kpi-card">
                        <div class="simba-kpi-head">
                            <div class="simba-kpi-icon kpi-mauve">
                                <i class="bi bi-people"></i>
                            </div>
                            <span class="simba-kpi-pill">Pengguna</span>
                        </div>
                        <h3 class="simba-kpi-value"><?= $total_mahasiswa; ?></h3>
                        <p class="simba-kpi-label">Akun Mahasiswa</p>
                    </div>
                </div>

                <div class="col-xl-3 col-sm-6">
                    <div class="simba-kpi-card">
                        <div class="simba-kpi-head">
                            <div class="simba-kpi-icon kpi-berry">
                                <i class="bi bi-clipboard-check"></i>
                            </div>
                            <span class="simba-kpi-pill">Transaksi</span>
                        </div>
                        <h3 class="simba-kpi-value"><?= $total_peminjaman; ?></h3>
                        <p class="simba-kpi-label">Total Peminjaman</p>
                    </div>
                </div>

                <div class="col-xl-3 col-sm-6">
                    <div class="simba-kpi-card">
                        <div class="simba-kpi-head">
                            <div class="simba-kpi-icon kpi-rose">
                                <i class="bi bi-clock-history"></i>
                            </div>
                            <span class="simba-kpi-pill <?= $menunggu > 0 ? 'pill-alert' : ''; ?>">Perlu Cek</span>
                        </div>
                        <h3 class="simba-kpi-value"><?= $menunggu; ?></h3>
                        <p class="simba-kpi-label">Menunggu Persetujuan</p>
                    </div>
                </div>
            </div>

            <!-- PERLU KEPUTUSAN -->
            <?php if (count($data_menunggu) > 0) : ?>
            <div class="card mb-4">
                <div class="card-header">
                    <div>
                        <h3 class="card-title">
                            Perlu keputusanmu
                            <span class="badge text-bg-primary ms-1"><?= $menunggu; ?></span>
                        </h3>
                        <small class="text-muted">Pengajuan yang menunggu diperiksa</small>
                    </div>
                    <a href="./?page=peminjaman" class="simba-link-more">
                        Lihat semua <i class="bi bi-arrow-right-short"></i>
                    </a>
                </div>
                <div class="card-body">
                    <?php foreach ($data_menunggu as $m) : ?>
                        <div class="simba-decision">
                            <div class="simba-decision-avatar">
                                <?= strtoupper(mb_substr($m['nama'], 0, 1)); ?>
                            </div>
                            <div class="simba-decision-body">
                                <strong><?= htmlspecialchars($m['kode_peminjaman']); ?></strong>
                                <small>
                                    <?= htmlspecialchars($m['nama']); ?> ·
                                    pinjam <?= date('d-m-Y', strtotime($m['tanggal_pinjam'])); ?>
                                </small>
                            </div>
                            <span class="badge text-bg-warning">Menunggu</span>
                            <a href="./?page=peminjaman" class="btn btn-sm btn-primary">Tinjau</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- GRID 2 KOLOM: TABEL AKTIVITAS + PANEL PINTASAN -->
            <div class="row g-3">
                <div class="col-lg-8">
                    <div class="card mb-0 h-100">
                        <div class="card-header">
                            <div>
                                <h3 class="card-title">Aktivitas Peminjaman Terbaru</h3>
                                <small class="text-muted">Lima transaksi peminjaman terakhir di sistem</small>
                            </div>
                            <a href="./?page=peminjaman" class="simba-link-more">
                                Lihat semua <i class="bi bi-arrow-right-short"></i>
                            </a>
                        </div>

                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table simba-table-flush mb-0">
                                    <thead>
                                        <tr>
                                            <th>Kode</th>
                                            <th>Mahasiswa</th>
                                            <th>Tgl Pinjam</th>
                                            <th>Tgl Kembali</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (count($data_aktivitas) > 0) : ?>
                                            <?php foreach ($data_aktivitas as$data) : ?>
                                                <?php
                                                [$nama_status,$warna] = $status[$data['status']]
                                                    ?? [$data['status'], 'secondary'];
                                                ?>
                                                <tr>
                                                    <td class="fw-semibold teks-ungu">
                                                        <?= htmlspecialchars($data['kode_peminjaman']); ?>
                                                    </td>
                                                    <td><?= htmlspecialchars($data['nama']); ?></td>
                                                    <td><?= $data['tanggal_pinjam'] ? date('d-m-Y', strtotime($data['tanggal_pinjam'])) : '-'; ?></td>
                                                    <td><?= $data['tanggal_kembali'] ? date('d-m-Y', strtotime($data['tanggal_kembali'])) : '-'; ?></td>
                                                    <td>
                                                        <span class="badge text-bg-<?= $warna; ?>">
                                                            <?= htmlspecialchars($nama_status); ?>
                                                        </span>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else : ?>
                                            <tr>
                                                <td colspan="5" class="text-center empty-activity">
                                                    <i class="bi bi-inbox"></i>
                                                    <p>Belum ada aktivitas peminjaman.</p>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card mb-0 h-100">
                        <div class="card-header">
                            <div>
                                <h3 class="card-title">Pintasan Cepat</h3>
                                <small class="text-muted">Akses cepat menu manajemen</small>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="simba-quick-list">
                                <a href="./?page=peminjaman" class="simba-quick-item">
                                    <div class="simba-quick-icon kpi-rose"><i class="bi bi-clock-history"></i></div>
                                    <div class="simba-quick-info">
                                        <strong>Persetujuan Peminjaman</strong>
                                        <small><?= $menunggu; ?> pengajuan menunggu diperiksa</small>
                                    </div>
                                    <i class="bi bi-chevron-right simba-quick-arrow"></i>
                                </a>

                                <a href="./?page=pengembalian" class="simba-quick-item">
                                    <div class="simba-quick-icon kpi-mauve"><i class="bi bi-arrow-repeat"></i></div>
                                    <div class="simba-quick-info">
                                        <strong>Verifikasi Pengembalian</strong>
                                        <small>Cek barang yang dikembalikan</small>
                                    </div>
                                    <i class="bi bi-chevron-right simba-quick-arrow"></i>
                                </a>

                                <a href="./?page=barang" class="simba-quick-item">
                                    <div class="simba-quick-icon kpi-dark"><i class="bi bi-box-seam"></i></div>
                                    <div class="simba-quick-info">
                                        <strong>Kelola Inventaris</strong>
                                        <small><?= $total_barang; ?> barang tercatat di sistem</small>
                                    </div>
                                    <i class="bi bi-chevron-right simba-quick-arrow"></i>
                                </a>

                                <a href="./?page=akun" class="simba-quick-item">
                                    <div class="simba-quick-icon kpi-berry"><i class="bi bi-person-check"></i></div>
                                    <div class="simba-quick-info">
                                        <strong>Persetujuan Akun</strong>
                                        <small>Kelola verifikasi akun mahasiswa</small>
                                    </div>
                                    <i class="bi bi-chevron-right simba-quick-arrow"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>