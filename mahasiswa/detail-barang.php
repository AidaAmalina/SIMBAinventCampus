<?php
$id = (int)($_GET['id'] ?? 0);

$barang = $db->sql(
    "SELECT * FROM barang WHERE id = ? AND kondisi <> 'Rusak Berat'",
    [$id]
)->fetch(PDO::FETCH_ASSOC);

if (!$barang) {
    alert_redirect('Barang tidak ditemukan!', './?page=barang');
}

$pinjam  = $_GET['tanggal_pinjam'] ?? '';
$kembali = $_GET['tanggal_kembali'] ?? '';
$errTanggal = null;
$tersedia   = null;

if ($pinjam !== '' || $kembali !== '') {
    $errTanggal = cek_rentang_tanggal($pinjam, $kembali);
    if (!$errTanggal) {
        $tersedia = stok_tersedia($db, $id, $barang['stok'], $pinjam, $kembali);
    }
}
?>


<div class="row">
    <div class="col-lg-7">
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex gap-3 flex-wrap">
                    <?php if ($barang['foto']) { ?>
                        <img src="<?= $base; ?>assets/img_barang/<?= e($barang['foto']); ?>"
                             style="width: 180px; height: 180px; object-fit: contain; border-radius: 10px; border: 1px solid #FBE4D8;"
                             alt="Foto <?= e($barang['nama_barang']); ?>">
                    <?php } ?>
                    <div>
                        <h4 class="mb-1"><?= e($barang['nama_barang']); ?></h4>
                        <p class="teks-ungu mb-2"><?= e($barang['kode_barang']); ?> &middot; <?= e($barang['kategori'] ?? 'Tanpa kategori'); ?></p>
                        <p class="mb-2">Kondisi: <?= badge_kondisi($barang['kondisi']); ?></p>
                        <p class="mb-0">Stok total: <strong><?= (int)$barang['stok']; ?></strong></p>
                    </div>
                </div>
                <?php if ($barang['deskripsi']) { ?>
                    <hr>
                    <p class="mb-0"><?= nl2br(e($barang['deskripsi'])); ?></p>
                <?php } ?>
            </div>
        </div>

        <a href="./?page=barang" class="btn btn-kembali mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>

    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Cek ketersediaan</h3></div>
            <div class="card-body">
                <form method="get">
                    <input type="hidden" name="page" value="detail-barang">
                    <input type="hidden" name="id" value="<?= $id; ?>">
                    <div class="mb-3">
                        <label class="form-label">Tanggal pinjam</label>
                        <input type="date" name="tanggal_pinjam" class="form-control"
                               min="<?= date('Y-m-d'); ?>" value="<?= e($pinjam ?: date('Y-m-d')); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Tanggal kembali</label>
                        <input type="date" name="tanggal_kembali" class="form-control"
                               min="<?= date('Y-m-d'); ?>" value="<?= e($kembali ?: date('Y-m-d')); ?>" required>
                    </div>
                    <button type="submit" class="btn btn-simba">Cek</button>
                </form>

                <?php if ($errTanggal) { ?>
                    <div class="alert alert-danger mt-3 mb-0"><?= e($errTanggal); ?></div>
                <?php } elseif ($tersedia > 0) { ?>
                    <div class="alert alert-success mt-3 mb-0">
                        Tersedia <strong><?= $tersedia; ?></strong> unit pada <?= tgl($pinjam); ?> - <?= tgl($kembali); ?>.
                        <div class="mt-2">
                            <a class="btn btn-sm btn-simba" href="./?page=ajukan&tanggal_pinjam=<?= e($pinjam); ?>&tanggal_kembali=<?= e($kembali); ?>">Lanjut ajukan</a>
                        </div>
                    </div>
                <?php } elseif ($tersedia !== null) { ?>
                    <div class="alert alert-warning mt-3 mb-0">
                        Barang tidak tersedia pada <?= tgl($pinjam); ?> - <?= tgl($kembali); ?>. Coba tanggal lain.
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>