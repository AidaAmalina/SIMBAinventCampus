<?php
if (isset($_POST['csimpan'])) {
    $simpan = $db->insert("rules", [
        "judul" => $_POST['judul'],
        "isi"   => $_POST['isi']
    ]);

    if ($simpan) {
        alert_redirect('Aturan berhasil ditambahkan!', './?page=rules');
    }
    alert_back('Aturan gagal disimpan. Coba lagi!');
}
?>

    <!-- KONTEN -->
    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <h3 class="mb-0">Tambah Aturan Peminjaman</h3>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <p>Tambahkan aturan peminjaman barang kampus.</p>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Form Tambah Aturan</h3>
                    </div>

                    <div class="card-body">

                        <form method="POST">

                            <div class="mb-3">
                                <label class="form-label">Judul Aturan</label>
                                <input type="text"
                                       name="judul"
                                       class="form-control"
                                       placeholder="Masukkan judul aturan"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Isi Aturan</label>
                                <textarea name="isi"
                                          class="form-control"
                                          rows="5"
                                          placeholder="Masukkan isi aturan"
                                          required></textarea>
                            </div>

                            <button type="submit" name="csimpan"
                                    class="btn btn-simpan">
                                <i class="bi bi-save"></i> Simpan
                            </button>

                            <a href="./?page=rules" class="btn btn-kembali">
                                <i class="bi bi-arrow-left"></i> Kembali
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
                judul: 'Judul aturan belum diisi',
                isi: 'Isi aturan belum diisi'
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