<?php
date_default_timezone_set('Asia/Jakarta');

$pesan_error     = "";
$tanggal_pinjam  = $_GET['tanggal_pinjam'] ?? "";
$tanggal_kembali = $_GET['tanggal_kembali'] ?? "";
$keperluan       = "";
$jumlah          = [];

$daftar_barang = $db->sql("SELECT * FROM barang WHERE kondisi <> 'Rusak Berat' ORDER BY nama_barang")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal_pinjam  = $_POST['tanggal_pinjam'];
    $tanggal_kembali = $_POST['tanggal_kembali'];
    $keperluan       = trim($_POST['keperluan']);
    $jumlah          = $_POST['jumlah'] ?? [];

    // 1. cek isian
    if ($tanggal_pinjam == "" || $tanggal_kembali == "") {
        $pesan_error = "Tanggal pinjam dan tanggal kembali wajib diisi.";
    } elseif ($tanggal_pinjam < date('Y-m-d')) {
        $pesan_error = "Tanggal pinjam tidak boleh sebelum hari ini.";
    } elseif ($tanggal_kembali < $tanggal_pinjam) {
        $pesan_error = "Tanggal kembali tidak boleh sebelum tanggal pinjam.";
    } elseif ($keperluan == "") {
        $pesan_error = "Keperluan wajib diisi.";
    }

    // 2. cek stok
    $dipilih = [];
    if ($pesan_error == "") {
        foreach ($daftar_barang as $b) {
            $id  = $b['id'];
            $jml = (int)($jumlah[$id] ?? 0);

            if ($jml > 0) {
                $tersedia = stok_tersedia($db, $id, $b['stok'], $tanggal_pinjam, $tanggal_kembali);

                if ($jml > $tersedia) {
                    $pesan_error = "Stok " . $b['nama_barang'] . " tidak cukup pada tanggal itu. Tersedia: " . $tersedia . ".";
                    break;
                }
                $dipilih[$id] = $jml;
            }
        }
        if ($pesan_error == "" && count($dipilih) == 0) {
            $pesan_error = "Pilih minimal satu barang (isi jumlahnya).";
        }
    }

    // 3. simpan
    if ($pesan_error == "") {

        try {
            $id_peminjaman = $db->insert("peminjaman", [
                "kode_peminjaman" => "PJM-" . date('ymdHis') . rand(100, 999),
                "user_id"         => $_SESSION['id'],
                "tanggal_pinjam"  => $tanggal_pinjam,
                "tanggal_kembali" => $tanggal_kembali,
                "keperluan"       => $keperluan,
            ]);

            foreach ($dipilih as $id_barang => $jml) {
                $db->insert("detail_peminjaman", [
                    "peminjaman_id" => $id_peminjaman,
                    "barang_id"     => $id_barang,
                    "jumlah"        => $jml,
                ]);
            }

            $_SESSION['pesan_sukses'] = "Berhasil mengajukan peminjaman!";

            while (ob_get_level() > 0) {
                ob_end_clean();
            }
            header('Location: index.php?page=saya');
            exit;

            } catch (Throwable $e) {
                error_log('Ajukan peminjaman gagal: ' . $e->getMessage()); // detail error disimpan di log server, bukan ditampilkan
                alert_back('Terjadi kesalahan saat menyimpan pengajuan. Silakan coba lagi.');
            }
    }
}
?>

<?php if ($pesan_error != "") { ?>
    <div class="alert alert-danger"><?= e($pesan_error); ?></div>
<?php } ?>

<form method="post">
    <div class="card mb-3">
        <div class="card-header"><h3 class="card-title">Data Peminjaman</h3></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" class="form-control"
                           min="<?= date('Y-m-d'); ?>" value="<?= e($tanggal_pinjam); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Kembali</label>
                    <input type="date" name="tanggal_kembali" class="form-control"
                           min="<?= date('Y-m-d'); ?>" value="<?= e($tanggal_kembali); ?>" required>
                </div>
            </div>
            <label class="form-label">Keperluan</label>
            <textarea name="keperluan" rows="3" class="form-control"
                      placeholder="Contoh: Seminar himpunan mahasiswa" required><?= e($keperluan); ?></textarea>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header"><h3 class="card-title">Pilih Barang (sertakan jumlah barang yang akan dipinjam)</h3></div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle mb-0">
                <thead>
                    <tr><th>Barang</th><th>Kondisi</th><th>Stok</th><th style="width:180px">Jumlah</th></tr>
                </thead>
                <tbody>
                <?php foreach ($daftar_barang as $b) { ?>
                    <tr>
                        <td><?= e($b['nama_barang']); ?></td>
                        <td><?= e($b['kondisi']); ?></td>
                        <td><?= (int)$b['stok']; ?></td>
                        <td>
                            <div class="input-group stepper">
                                <button type="button" class="btn btn-kembali" data-stepper="kurang" aria-label="Kurangi">
                                    <i class="bi bi-dash"></i>
                                </button>
                                <input type="number" name="jumlah[<?= $b['id']; ?>]" class="form-control"
                                       min="0" max="<?= (int)$b['stok']; ?>"
                                       value="<?= (int)($jumlah[$b['id']] ?? 0); ?>" readonly>
                                <button type="button" class="btn btn-kembali" data-stepper="tambah" aria-label="Tambah">
                                    <i class="bi bi-plus"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
                <?php if (!$daftar_barang) { ?>
                    <tr><td colspan="4" class="text-center py-4 teks-ungu">Belum ada barang.</td></tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <button type="submit" class="btn btn-simba">Kirim Pengajuan</button>
</form>
