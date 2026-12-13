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

alert_redirect('Barang berhasil ditambahkan!', 'index.php?page=barang');}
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
                                <label>Kode Barang</label>
                                <input type="text" name="tkode" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Nama Barang</label>
                                <input type="text" name="tnama" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Kategori</label>
                                <input type="text" name="tkategori" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Stok</label>
                                <input type="number" name="tstok" class="form-control" min="0" required>
                            </div>

                            <div class="mb-3">
                                <label>Kondisi</label>
                                <select name="tkondisi" class="form-select" required>
                                    <option value="">-- Pilih Kondisi --</option>
                                    <option value="Baik">Baik</option>
                                    <option value="Rusak Ringan">Rusak Ringan</option>
                                    <option value="Rusak Berat">Rusak Berat</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Deskripsi</label>
                                <textarea name="tdeskripsi" class="form-control" rows="3"></textarea>
                            </div>

                            <div class="mb-3">
                                <label>Foto Barang</label>
                                <input type="file" name="tfile" class="form-control" accept=".jpg,.jpeg,.png">
                                <small class="text-muted">Format JPG/PNG/JPEG, maksimal 2 MB.</small>
                            </div>

                            <button type="submit" name="csimpan" class="btn btn-success">
                                Simpan
                            </button>

                            <a href="./?page=barang"  class="btn btn-kembali">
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


