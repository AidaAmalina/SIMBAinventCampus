
<?php
$tcari = $_POST['tcari'] ?? '';

if ($tcari === '') {
    $data = $db->show("rules");
} else {
    $data = $db->sql(
        "SELECT * FROM rules WHERE judul LIKE ? OR isi LIKE ?",
        ["%$tcari%", "%$tcari%"]
    )->fetchAll(PDO::FETCH_ASSOC);
}

$jumlah = count($data);
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0">Aturan Peminjaman</h3>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <p>Kelola aturan yang berlaku untuk peminjaman barang kampus.</p>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Aturan Peminjaman</h3>
                </div>

                <div class="card-body table-responsive">
                    <form method="post" action="" class="bar-cari">
                        <a href="?page=tambah-rules" class="btn btn-tambah">
                            <i class="bi bi-plus-lg"></i> Tambah Aturan
                        </a>

                        <input type="text" name="tcari" class="form-control cari"
                               value="<?= htmlspecialchars($tcari); ?>"
                               placeholder="Cari aturan...">

                        <button type="submit" class="btn btn-tambah">
                            <i class="bi bi-search"></i> Cari
                        </button>
                    </form>

                    <table class="table table-bordered table-striped table-hover align-middle">
                        <thead>
                            <tr>
                                <th style="width: 60px;">No</th>
                                <th style="width: 22%;">Judul Aturan</th>
                                <th>Isi Aturan</th>
                                <th style="width: 160px;">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($data as $d) : ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($d['judul']); ?></td>
                                    <td><?= htmlspecialchars($d['isi']); ?></td>
                                    <td class="text-nowrap">
                                        <a href="?page=edit-rules&id=<?= (int) $d['id']; ?>"
                                           class="btn btn-warning btn-sm">Edit</a>

                                       <a href="?page=hapus-rules&id=<?= (int) $d['id']; ?>"
                                            class="btn btn-danger btn-sm"
                                            data-konfirmasi="Yakin ingin menghapus aturan ini?">
                                            Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                            <tr>
                                <td colspan="4" class="text-center">
                                    <?php if ($jumlah === 0 && $tcari === '') : ?>
                                        Belum ada aturan peminjaman.
                                    <?php elseif ($jumlah === 0) : ?>
                                        Tidak ditemukan aturan dengan kata kunci
                                        <span class="text-danger"><?= htmlspecialchars($tcari); ?></span>.
                                    <?php elseif ($tcari !== '') : ?>
                                        Ditemukan <span class="text-success"><?= $jumlah; ?></span> data dengan kata kunci
                                        <span class="text-success"><?= htmlspecialchars($tcari); ?></span>.
                                    <?php else : ?>
                                        Ditampilkan <span class="text-success"><?= $jumlah; ?></span> data.
                                    <?php endif; ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</main>
