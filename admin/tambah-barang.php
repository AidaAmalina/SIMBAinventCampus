<?php
if (isset($_POST['csimpan'])) {
    $tkode      = $_POST['tkode'];
    $tnama      = $_POST['tnama'];
    $tkategori  = $_POST['tkategori'];
    $tstok      = $_POST['tstok'];
    $tkondisi   = $_POST['tkondisi'];
    $tdeskripsi = $_POST['tdeskripsi'];

    $tfile    = $_FILES['tfile'];
    $namafile = "";

    // upload foto barang (kalau dipilih)
    if ($tfile['name'] != "") {
        $folder = __DIR__ . '/../assets/img_barang/';

        // buat mastiin kalau foldernya ada
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        if ($tfile['error'] != 0) {
            alert_back('Kode error upload: ' . $tfile['error']);
        }

        // tipe file dicek dari isi filenya, bukan dari kiriman browser
        $tipefile = mime_content_type($tfile['tmp_name']);
        if (!in_array($tipefile, ['image/jpg', 'image/jpeg', 'image/png'])) {
            alert_back('Format gambar harus JPG/PNG/JPEG!');
        }

        if ($tfile['size'] / 1024 > 2048) {
            alert_back('Ukuran foto maksimal 2 MB!');
        }

        $namafile = time() . "-" . preg_replace('/[^A-Za-z0-9._-]/', '_', basename($tfile['name']));

        if (!move_uploaded_file($tfile['tmp_name'], $folder . $namafile)) {
            alert_back('Gagal menyimpan foto ke folder img_barang.');
        }
    }

    $db->insert("barang", [
        'kode_barang' => $tkode,
        'nama_barang' => $tnama,
        'kategori'    => $tkategori,
        'stok'        => $tstok,
        'kondisi'     => $tkondisi,
        'deskripsi'   => $tdeskripsi,
        'foto'        => $namafile
    ]);

    alert_redirect('Barang berhasil ditambahkan!', 'index.php?page=barang');
}
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>Tambah Barang</h3>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Form Tambah Barang</h3>
                </div>

                <div class="card-body">
                    <form method="post" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label class="form-label">Kode Barang</label>
                            <input type="text"
                                   name="tkode"
                                   class="form-control"
                                   placeholder="Masukkan kode barang (contoh: BRG-001)"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Barang</label>
                            <input type="text"
                                   name="tnama"
                                   class="form-control"
                                   placeholder="Masukkan nama barang (contoh: Proyektor Epson)"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <input type="text"
                                   name="tkategori"
                                   class="form-control"
                                   placeholder="Masukkan kategori barang (contoh: Elektronik)"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number"
                                   name="tstok"
                                   class="form-control"
                                   placeholder="Masukkan jumlah stok barang"
                                   min="0"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kondisi</label>
                            <select name="tkondisi" class="form-select" required>
                                <option value="" selected disabled>-- Pilih Kondisi --</option>
                                <option value="Baik">Baik</option>
                                <option value="Rusak Ringan">Rusak Ringan</option>
                                <option value="Rusak Berat">Rusak Berat</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="tdeskripsi"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Masukkan deskripsi atau spesifikasi barang"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Foto Barang</label>
                            <input type="file" name="tfile" class="form-control" accept=".jpg,.jpeg,.png">
                            <small class="text-muted">Format JPG/PNG/JPEG, maksimal 2 MB.</small>
                        </div>

                        <button type="submit" name="csimpan" class="btn btn-simpan">
                            <i class="bi bi-save"></i> Simpan
                        </button>

                        <a href="./?page=barang" class="btn btn-kembali">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>

                    </form>
                </div>
            </div>
        </div>
    </div>
</main>