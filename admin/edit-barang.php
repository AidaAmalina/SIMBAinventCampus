
<?php
$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
    header("Location: ./?page=barang");
    exit;
}

// Mengambil data barang berdasarkan ID
$barang = $db->get("barang", ["id" => $id]);

if (!$barang) {
    alert_redirect('Data barang tidak ditemukan!', './?page=barang');
}

// Proses menyimpan perubahan
if (isset($_POST['csimpan'])) {
    $tkode      = $_POST['tkode'];
    $tnama      = $_POST['tnama'];
    $tkategori  = $_POST['tkategori'];
    $tstok      = $_POST['tstok'];
    $tkondisi   = $_POST['tkondisi'];
    $tdeskripsi = $_POST['tdeskripsi'];

    // Foto lama tetap digunakan
    $namafile = $barang['foto'];

    $tfile = $_FILES['tfile'];

    // Jika memilih foto baru
    if ($tfile['name'] != "") {
        $folder = __DIR__ . '/../assets/img_barang/';

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        if ($tfile['error'] != 0) {
            alert_back('Upload foto gagal!');
        }

        $tipefile = mime_content_type($tfile['tmp_name']);

        if (!in_array($tipefile, ['image/jpg', 'image/jpeg', 'image/png'])) {
            alert_back('Format gambar harus JPG/PNG/JPEG!');
        }

        if ($tfile['size'] / 1024 > 2048) {
            alert_back('Ukuran foto maksimal 2 MB!');
        }

        $namafile = time() . "-" . preg_replace(
            '/[^A-Za-z0-9._-]/',
            '_',
            basename($tfile['name'])
        );

        if (!move_uploaded_file($tfile['tmp_name'], $folder . $namafile)) {
            alert_back('Gagal menyimpan foto!');
        }
    }

    try {
        $db->simpan("barang", [
            'kode_barang' => $tkode,
            'nama_barang' => $tnama,
            'kategori'    => $tkategori,
            'stok'        => $tstok,
            'kondisi'     => $tkondisi,
            'deskripsi'   => $tdeskripsi,
            'foto'        => $namafile
        ], ["id" => $id]);


        // hapus foto lama kalau sudah diganti foto baru
        if ($namafile != $barang['foto'] && !empty($barang['foto'])) {
            $foto_lama = __DIR__ . '/../assets/img_barang/' . basename($barang['foto']);

            if (is_file($foto_lama)) {
                unlink($foto_lama);
            }
        }

        alert_redirect('Barang berhasil diperbarui!', './?page=barang');

    } catch (PDOException $e) {
        alert_back('Barang gagal diperbarui!');
    }
}
?>

<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Edit Barang</h3>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Form Edit Barang</h3>
                </div>

                <div class="card-body">

                    <form method="post" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label>Kode Barang</label>
                            <input type="text" name="tkode"
                                class="form-control"
                                value="<?= htmlspecialchars($barang['kode_barang']); ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label>Nama Barang</label>
                            <input type="text" name="tnama"
                                class="form-control"
                                value="<?= htmlspecialchars($barang['nama_barang']); ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label>Kategori</label>
                            <input type="text" name="tkategori"
                                class="form-control"
                                value="<?= htmlspecialchars($barang['kategori']); ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label>Stok</label>
                            <input type="number" name="tstok"
                                class="form-control" min="0"
                                value="<?= htmlspecialchars($barang['stok']); ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label>Kondisi</label>
                            <select name="tkondisi" class="form-select" required>
                                <option value="Baik" <?= $barang['kondisi'] == 'Baik' ? 'selected' : ''; ?>>Baik</option>
                                <option value="Rusak Ringan" <?= $barang['kondisi'] == 'Rusak Ringan' ? 'selected' : ''; ?>>Rusak Ringan</option>
                                <option value="Rusak Berat" <?= $barang['kondisi'] == 'Rusak Berat' ? 'selected' : ''; ?>>Rusak Berat</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Deskripsi</label>
                            <textarea name="tdeskripsi"
                                class="form-control"
                                rows="3"><?= htmlspecialchars($barang['deskripsi']); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label>Foto Barang</label><br>

                            <?php if (!empty($barang['foto'])) : ?>
                                <img src="../assets/img_barang/<?= htmlspecialchars($barang['foto']); ?>"
                                    width="100" height="100"
                                    style="object-fit: cover; border-radius: 8px;">
                                <br><br>
                            <?php else : ?>
                                Belum ada foto
                            <?php endif; ?>

                            <input type="file" name="tfile"
                                class="form-control"
                                accept=".jpg,.jpeg,.png">

                            <small class="text-muted">
                                Kosongkan jika tidak ingin mengganti foto.
                                Format JPG/JPEG/PNG, maksimal 2 MB.
                            </small>
                        </div>

                        <button type="submit" name="csimpan"
                            class="btn btn-success">
                            <i class="bi bi-save"></i> Simpan Perubahan
                        </button>

                        <a href="./?page=barang" class="btn btn-kembali">
                            Kembali
                        </a>

                    </form>

                </div>
            </div>

        </div>
    </div>
</main>


    <script>
    // ngeganti text kalau kolomnya blm diisi
    document.addEventListener('invalid', function (e) {
        const input = e.target;
        input.setCustomValidity('');

        if (input.validity.valueMissing) {
            const pesan = {
                tkode: 'Kode barang belum diisi',
                tnama: 'Nama barang belum diisi',
                tkategori: 'Kategori belum diisi',
                tstok: 'Jumlah stok belum diisi',
                tkondisi: 'Silakan pilih kondisi barang'
            };
            input.setCustomValidity(pesan[input.name] || 'Kolom ini wajib diisi');
        }
    }, true);

    // hapus pesan pas kolom mulai diisi
    ['input', 'change'].forEach(function (jenis) {
        document.addEventListener(jenis, function (e) {
            e.target.setCustomValidity('');
        });
    });
    </script>