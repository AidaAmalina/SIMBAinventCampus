<?php
$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
    header("Location: ./?page=rules");
    exit;
}

$rule = $db->get("rules", ["id" => $id]);

if (!$rule) {
    alert_redirect('Data aturan tidak ditemukan!', './?page=rules');
}

if (isset($_POST['csimpan'])) {
    try {
        $db->simpan("rules", [
            "judul" => trim($_POST['judul']),
            "isi"   => trim($_POST['isi'])
        ], ["id" => $id]);

        alert_redirect('Aturan berhasil diperbarui!', './?page=rules');
    } catch (PDOException $e) {
        alert_back('Aturan gagal diperbarui!');
    }
}
?>

    <!-- KONTEN -->
    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <h3>Edit Aturan Peminjaman</h3>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <p>Ubah informasi aturan peminjaman barang kampus.</p>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Form Edit Aturan</h3>
                    </div>

                    <div class="card-body">

                        <form method="POST">

                            <div class="mb-3">
                                <label class="form-label">Judul Aturan</label>
                                <input type="text"
                                       name="judul"
                                       class="form-control"
                                       value="<?= htmlspecialchars($rule['judul']); ?>" 
                                       required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Isi Aturan</label>
                                <textarea name="isi"
                                          class="form-control"
                                          rows="5"
                                          required><?= htmlspecialchars($rule['isi']); ?></textarea>
                            </div>

                            <button type="submit" name="csimpan"
                                    class="btn btn-simpan">
                                <i class="bi bi-save"></i> Simpan Perubahan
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

