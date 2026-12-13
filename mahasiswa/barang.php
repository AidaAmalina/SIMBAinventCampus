<?php
$tcari = trim($_GET['tcari'] ?? '');
$kata  = "%$tcari%";

$hasil = $db->sql(
    "SELECT * FROM barang
     WHERE kondisi <> 'Rusak Berat'
       AND (kode_barang LIKE ? OR nama_barang LIKE ? OR kategori LIKE ?)
     ORDER BY nama_barang",
    [$kata, $kata, $kata]
)->fetchAll(PDO::FETCH_ASSOC);
?>

<p>Lihat daftar barang kampus yang tersedia untuk dipinjam.</p>

<div class="card">
    <div class="card-header"><h3 class="card-title">Daftar Barang Kampus</h3></div>

    <div class="card-body table-responsive">
        <form method="get" class="bar-cari">
            <input type="hidden" name="page" value="barang">
            <input type="text" name="tcari" class="form-control cari"
                   value="<?= e($tcari); ?>" placeholder="Cari barang...">
            <button type="submit" class="btn btn-tambah"><i class="bi bi-search"></i> Cari</button>
        </form>

        <table class="table table-bordered table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>No</th><th>Kode Barang</th><th>Nama Barang</th><th>Kategori</th>
                    <th>Stok</th><th>Kondisi</th><th>Foto</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php $no = 1; foreach ($hasil as $row) { ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= e($row['kode_barang']); ?></td>
                    <td><?= e($row['nama_barang']); ?></td>
                    <td><?= e($row['kategori']); ?></td>
                    <td><?= (int)$row['stok']; ?></td>
                    <td><?= e($row['kondisi']); ?></td>
                    <td>
                        <?php if (!empty($row['foto'])) { ?>
                            <img src="<?= $base; ?>assets/img_barang/<?= e($row['foto']); ?>"
                                 width="70" height="70" style="object-fit: cover; border-radius: 8px;"
                                 alt="Foto <?= e($row['nama_barang']); ?>">
                        <?php } else { ?>
                            Belum ada foto
                        <?php } ?>
                    </td>
                    <td>
                        <a href="./?page=detail-barang&id=<?= (int)$row['id']; ?>" class="btn btn-primary btn-sm">
                            <i class="bi bi-eye"></i> Detail
                        </a>
                    </td>
                </tr>
            <?php } ?>
                <tr>
                    <td colspan="8" class="text-center">
                        <?= $hasil ? 'Ditampilkan ' . count($hasil) . ' data.' : 'Barang tidak ditemukan.'; ?>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>