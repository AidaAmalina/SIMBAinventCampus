<?php
// ngambil data peminjaman yang sedang berlangsung
$query = $db->sql("
    SELECT p.*, u.nama, u.nim
    FROM peminjaman p
    JOIN users u ON p.user_id = u.id
    WHERE p.status = 'sedang_dipinjam'
    ORDER BY p.tanggal_kembali ASC
");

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

                                    <tr>
                                        <td colspan="7" class="text-center">
                                            Belum ada barang yang sedang dipinjam.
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

