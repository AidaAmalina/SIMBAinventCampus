
<?php
session_start();

require_once 'config/database_pdo.php';

$db = new Database();

$pesan = "";
$berhasil = false;

// Proses pendaftaran akun
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama = trim($_POST['nama'] ?? '');
    $nim = trim($_POST['nim'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    if ($nama == '' || $nim == '' || $username == '' || $password == '' || $konfirmasi == '') {
        $pesan = "Semua kolom wajib diisi.";
    } elseif ($password != $konfirmasi) {
        $pesan = "Konfirmasi password tidak sesuai.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } else {

        // Mengecek NIM atau username yang sudah digunakan
        $cek = $db->sql(
            "SELECT id FROM users
            WHERE nim = ? OR username = ? OR nim = ? OR username = ?",
            [$nim, $username, $username, $nim]
        )->fetch(PDO::FETCH_ASSOC);
        
        if ($cek) {
            $pesan = "NIM atau username sudah digunakan.";
        } else {

            // Menyimpan akun mahasiswa baru
            $sql = "INSERT INTO users
                    (nama, nim, username, password, role, status_akun)
                    VALUES (?, ?, ?, ?, 'mahasiswa', 'menunggu')";

            $db->sql($sql, [
                $nama,
                $nim,
                $username,
                password_hash($password, PASSWORD_DEFAULT)
            ]);

            $berhasil = true;
            $pesan = "Pendaftaran berhasil! Silakan tunggu persetujuan admin.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Akun | SIMBA InventCampus</title>

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="assets/adminlte/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    <!-- Google Font: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="auth-page">

    <div class="register-card">

        <div class="register-icon">
            <i class="bi bi-person-plus"></i>
        </div>

        <div class="register-heading">
            <h2>Buat Akun</h2>
            <p>SIMBA InventCampus</p>
            <p>Sistem Informasi Peminjaman Barang Kampus</p>
        </div>

        <?php if ($pesan != ''): ?>
            <div class="alert <?= $berhasil ? 'alert-success' : 'alert-danger' ?>">
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php endif; ?>

        <?php if (!$berhasil): ?>

            
        <form method="POST" novalidate>

            <div class="form-group">
                <label class="form-label" for="nama">Nama Lengkap</label>
                <input
                    type="text"
                    name="nama"
                    id="nama"
                    class="form-control"
                    placeholder="Masukkan nama lengkap"
                    value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>">
                <small class="pesan-validasi" id="error-nama"></small>
            </div>

            <div class="form-group">
                <label class="form-label" for="nim">NIM</label>
                <input
                    type="text"
                    name="nim"
                    id="nim"
                    class="form-control"
                    placeholder="Masukkan NIM"
                    value="<?= htmlspecialchars($_POST['nim'] ?? '') ?>">
                <small class="pesan-validasi" id="error-nim"></small>
            </div>

            <div class="form-group">
                <label class="form-label" for="username">Username</label>
                <input
                    type="text"
                    name="username"
                    id="username"
                    class="form-control"
                    placeholder="Buat username"
                    value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                <small class="pesan-validasi" id="error-username"></small>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <div class="password-group">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Minimal 8 karakter"
                    >
                    <button type="button" class="password-toggle">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <small class="pesan-validasi" id="error-password"></small>
            </div>

            <div class="form-group">
                <label class="form-label" for="konfirmasi">Konfirmasi Password</label>
                <div class="password-group">
                    <input
                        type="password"
                        name="konfirmasi"
                        id="konfirmasi"
                        class="form-control"
                        placeholder="Ulangi password"
                    >
                    <button type="button" class="password-toggle">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <small class="pesan-validasi" id="error-konfirmasi"></small>
            </div>

            <button type="submit" class="register-button">
                <i class="bi bi-person-plus me-2"></i>
                Daftar
            </button>

        </form>


        <?php endif; ?>

        <div class="register-info">
            Sudah punya akun?
            <a href="login.php">Login di sini</a>
        </div>

    </div>

    <!-- AdminLTE JS -->
<script src="assets/adminlte/dist/js/adminlte.min.js"></script>
<script src="assets/js/script.js"></script>

</body>
</html>
