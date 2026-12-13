<?php
$tcari = $_POST['tcari'] ?? '';
?>

<script>
function konfirmasi(id) {
    if (confirm("Apakah data akan dihapus?") == true) {
        window.location.assign('./?page=hapus-barang&id=' + id);
    }
}
</script>


    <!-- bagian kontennya -->
    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <h3 class="mb-0">Data Barang</h3>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <p>Kelola data barang kampus yang tersedia untuk dipinjam.</p>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Daftar Barang Kampus</h3>
                    </div>

                    <div class="card-body table-responsive">
                        <form method="post" action="#" class="bar-cari">
                            <a href="?page=tambah-barang" class="btn btn-tambah">
                                <i class="bi bi-plus-lg"></i> Tambah Barang
                            </a>

                            <input type="text" name="tcari" class="form-control cari"
                                value="<?= htmlspecialchars($tcari); ?>"
                                placeholder="Cari barang...">

                            <button type="submit" name="ccari" class="btn btn-tambah">
                                <i class="bi bi-search"></i> Cari
                            </button>
                        </form>
                        <table class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Kategori</th>
                                    <th>Stok</th>
                                    <th>Kondisi</th>
                                    <th>Foto</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                    <?php 
                                    if (empty($tcari)){
                                        $data =$db->show("barang");
                                    } else{
                                        $data = $db->sql("SELECT * FROM barang WHERE kode_barang LIKE ? OR nama_barang LIKE ? OR kategori LIKE ?", ["%$tcari%", "%$tcari%", "%$tcari%"]) ->fetchAll(PDO::FETCH_ASSOC);
                                    }
                                    $n = 0;
                                    foreach ($data as $d){
                                        $n++;
                                    ?>
                                        <tr>
                                            <td><?= $n; ?></td>
                                            <td><?= htmlspecialchars($d['kode_barang']); ?></td>
                                            <td><?= htmlspecialchars($d['nama_barang']); ?></td>
                                            <td><?= htmlspecialchars($d['kategori']); ?></td>
                                            <td><?= htmlspecialchars($d['stok']); ?></td>
                                            <td><?= htmlspecialchars($d['kondisi']); ?></td>
                                            <td>
                                                <?php if (!empty($d['foto'])) : ?>
                                                    <img src="../assets/img_barang/<?= htmlspecialchars($d['foto']); ?>"
                                                        width="70" height="70"
                                                        style="object-fit: cover; border-radius: 8px;">
                                                <?php else : ?>
                                                    Belum ada foto
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="./?page=edit-barang&id=<?= $d['id']; ?>" class="btn btn-warning btn-sm">Edit</a>

                                                <a href="javascript:konfirmasi(<?= $d['id']; ?>)" class="btn btn-danger btn-sm">
                                                    Hapus
                                                </a>
                                            
                                            </td>
                                        </tr>
                                    <?php } ?>
                                <?php
                                if ($n == 0){
                                    echo "<tr><td colspan='8' align='center'>
                                    Tidak ditemukan barang yang Anda cari<font color='red'>" . htmlspecialchars($tcari) . "</font></td></tr>";
                                }else {
                                    if (!empty($tcari)) {
                                        echo "<tr><td colspan='8' align='center'> Barang yang Anda cari di Temukan! <font color='green'>$n</font> data berdasarkan kata kunci
                                        <font color='green'>" . htmlspecialchars($tcari) . "</font>. </td></tr>";
                                    } else{
                                        echo "<tr><td colspan='8' align='center'> Ditampilkan <font color ='green'>$n</font> data.</td></tr>";
                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </main>