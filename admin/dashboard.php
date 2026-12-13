<?php
// ngitung total barang
$total_barang = $db->sql("SELECT COUNT(*) FROM barang")->fetchColumn();

// ngitung total mahasiswa (dulu salah ngitung tabel peminjaman)
$total_mahasiswa = $db->countWhere("users", ["role" => "mahasiswa"]);

// ngitung total peminjaman
$total_peminjaman = $db->sql("SELECT COUNT(*) FROM peminjaman")->fetchColumn();

// ngitung pengajuan yang lagi nunggu persetujuan
$menunggu = $db->countWhere("peminjaman", ["status" => "menunggu_persetujuan"]);

// ngambil 5 aktivitas peminjaman terbaru
$query_aktivitas = $db->sql("SELECT p.kode_peminjaman, u.nama, p.tanggal_pinjam, p.tanggal_kembali, p.status
    FROM peminjaman p
    JOIN users u ON p.user_id = u.id
    ORDER BY p.created_at DESC LIMIT 5");
?>


    <!-- KONTEN UTAMA -->
    <main class="app-main">

        <div class="app-content-header">

            <div class="container-fluid">

                <h3 class="mb-0">Dashboard</h3>

            </div>

        </div>


        <div class="app-content">

            <div class="container-fluid">

                <!-- SAPAAN -->
                <div class="welcome-card">

                        <h3>Selamat Datang, <?= e($_SESSION['nama'] ?? 'Admin'); ?>!</h3>
                    <p class="mb-0">
                        Kelola peminjaman barang kampus melalui SIMBA InventCampus.
                    </p>

                </div>


                <!-- STATISTIK -->
                <div class="row">

                    <div class="col-lg-3 col-6">

                        <div class="small-box stat-purple">

                            <div class="inner">
                                <h3><?php echo $total_barang; ?></h3>
                                <p>Total Barang</p>
                            </div>

                            <i class="bi bi-box-seam small-box-icon"></i>

                        </div>

                    </div>


                    <div class="col-lg-3 col-6">

                        <div class="small-box stat-mauve">

                            <div class="inner">
                                <h3><?php echo $total_mahasiswa; ?></h3>
                                <p>Mahasiswa</p>
                            </div>

                            <i class="bi bi-people small-box-icon"></i>

                        </div>

                    </div>


                    <div class="col-lg-3 col-6">

                        <div class="small-box stat-pink">

                            <div class="inner">
                                <h3><?php echo $total_peminjaman; ?></h3>
                                <p>Total Peminjaman</p>
                            </div>

                            <i class="bi bi-clipboard-check small-box-icon"></i>

                        </div>

                    </div>


                    <div class="col-lg-3 col-6">

                        <div class="small-box stat-peach">

                            <div class="inner">
                                <h3><?php echo $menunggu; ?></h3>
                                <p>Menunggu Persetujuan</p>
                            </div>

                            <i class="bi bi-clock small-box-icon"></i>

                        </div>

                    </div>

                </div>


                <!-- AKTIVITAS TERBARU -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            Aktivitas Peminjaman Terbaru
                        </h3>
                    </div>

                    <div class="card-body activity-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Kode Peminjaman</th>
                                        <th>Nama Mahasiswa</th>
                                        <th>Tanggal Pinjam</th>
                                        <th>Tanggal Kembali</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php $data_aktivitas = $query_aktivitas->fetchAll(PDO::FETCH_ASSOC); ?>
                                        <?php if (count($data_aktivitas) > 0) : ?>
                                            <?php foreach($data_aktivitas as $data) : ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($data['kode_peminjaman']); ?></td>
                                                <td><?php echo htmlspecialchars($data['nama']); ?></td>
                                                <td><?php echo date('d-m-Y', strtotime($data['tanggal_pinjam'])); ?></td>
                                                <td><?php echo date('d-m-Y', strtotime($data['tanggal_kembali'])); ?></td>
                                                <td><?php echo htmlspecialchars($data['status']); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center">
                                                Belum ada aktivitas peminjaman.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

    </main>


