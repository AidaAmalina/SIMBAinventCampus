<?php
session_start(); // sesi pengguna dimulai

require_once "config/database_pdo.php"; // konekin file database

$db = new Database();



$error = "";

// Proses login dihubungkan ke database 
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']); // Ngambil username dan password dari form, pake trim biar klo ada spasi gapapa
    $password = $_POST['password'];

    // Mencari akun berdasarkan username atau NIM
    $sql = "SELECT * FROM users WHERE username = ? OR nim = ? LIMIT 1";
    // WHERE username = ? OR nim = ? biar bisa login pake username atau NIM. admin jg login pake username

    // Ngejalanin query lalu ngambil data akun
    $user = $db->sql($sql, [$username, $username])->fetch(PDO::FETCH_ASSOC);
    

    // Ngecek akun dan password
    if ($user && password_verify($password, $user['password'])) {

        // Mengecek status akun mahasiswa
        if ($user['role'] == "mahasiswa" && $user['status_akun'] != "disetujui") {

            if ($user['status_akun'] == "menunggu") {
                $error = "Akun Anda masih menunggu persetujuan admin.";
            } else {
                $error = "Pendaftaran akun Anda ditolak. Silakan hubungi admin.";
            }

        } else {

            session_regenerate_id(true);

            $_SESSION['id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // Mengarahkan pengguna sesuai role
            if ($user['role'] == "admin") {
                header("Location: admin/index.php");
                exit;
            } else {
                header("Location: mahasiswa/index.php");
                exit;
            }
        }

    } else {
        $error = "Username/NIM atau password salah.";
    }
}
?>



<!DOCTYPE html>
<html lang="id">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | SIMBA InventCampus</title>

    <link rel="stylesheet" href="assets/adminlte/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= time(); ?>">
</head>


<body>

<div class="login-container">

    <!-- BAGIAN KIRI -->
    <section class="bagian-kiri">

        <div class="circle circle-one"></div>
        <div class="circle circle-two"></div>

        <!-- Logo dan Nama -->
        <div class="brand">

            <div class="brand-icon">
                <i class="bi bi-building"></i>
            </div>

            <div>
                <h3 class="brand-name">SIMBA InventCampus</h3>
                <p class="brand-subtitle">Sistem Informasi Peminjaman Barang</p>
            </div>

        </div>

        <!-- Konten Utama -->
        <div class="left-content">

            <h1>
                Peminjaman Barang Kampus
                <span>Lebih Mudah.</span>
            </h1>

            <p>
                Kelola proses peminjaman barang kampus secara lebih
                praktis, terstruktur, dan efisien melalui satu sistem.
            </p>

            <!-- Ilustrasi -->
            <div class="illustration">

                <div class="illustration-card">
                    <i class="bi bi-laptop"></i>
                    <span>Elektronik</span>
                </div>

                <div class="illustration-card">
                    <i class="bi bi-projector"></i>
                    <span>Proyektor</span>
                </div>

                <div class="illustration-card">
                    <i class="bi bi-box-seam"></i>
                    <span>Inventaris</span>
                </div>

            </div>

        </div>

        <!-- Footer Kiri -->
        <div class="left-footer">
            &copy; <?php echo date("Y"); ?> SIMBA InventCampus by AA &lt;3
        </div>

    </section>


    <!-- BAGIAN KANAN -->
    <section class="bagian-kanan">

        <div class="login-form">

            <div class="login-heading">

                <h2>Selamat Datang!</h2>

                <p>
                    Silakan masuk menggunakan akun Anda
                    untuk melanjutkan.
                </p>

            </div>

            <?php if ($error != "") { ?>

                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($error); ?>
                </div>

            <?php } ?>

             <!-- LOGIN  -->
            <form action="" method="POST">

                <!-- Username -->
                <div class="mb-3">
                    <label class="form-label" for="username">
                        Username / NIM
                    </label>

                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-person"></i>
                        </span>

                        <input
                            type="text"
                            name="username"
                            id="username"
                            class="form-control"
                            placeholder="Masukkan username atau NIM"
                            required
                        >
                    </div>

                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label class="form-label" for="password">
                        Password
                    </label>

                    <div class="input-group password-group">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            required
                        >

                        <button type="button" class="btn password-toggle" id="togglePassword">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>


                </div>

                <div class="lupa-password">
                    <a href="#" onclick="alert('Untuk reset password, silahkan hubungi Admin/Kasubag kampus.'); return false;">
                        Lupa Password?
                    </a>
                </div>

                <button type="submit" name="login" class="login-button">
                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Login
                </button>

            </form>


            <div class="text-center mt-3">
                <p style="font-size: 14px; color: #8794a3;">
                    Belum punya akun?
                    <a href="daftar.php" style="color: #55303B; font-weight: 600; text-decoration: none;">
                        Buat Akun
                    </a>
                </p>
            </div>

            <!-- Informasi -->
            <div class="login-info">

                <p>
                    Sistem Informasi Peminjaman Barang Kampus
                </p>

                <p>
                    SIMBA InventCampus by AA &copy; <?php echo date("Y"); ?>
                </p>

            </div>

        </div>

    </section>

</div>

<!-- AdminLTE JS -->
<script src="assets/adminlte/dist/js/adminlte.min.js"></script>
<script src="assets/js/script.js"></script>



</body>
</html>
