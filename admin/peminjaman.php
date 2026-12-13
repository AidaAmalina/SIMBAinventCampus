<?php
// ngambil data peminjaman beserta nama mahasiswa
$query = $db->sql("
    SELECT p.*, u.nama
    FROM peminjaman p
    JOIN users u ON p.user_id = u.id
    ORDER BY p.created_at DESC
");

$data_peminjaman = $query->fetchAll(PDO::FETCH_ASSOC);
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
                                            <td><?= htmlspecialchars($peminjaman['status']); ?></td>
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
                                            Belum ada pengajuan peminjaman.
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