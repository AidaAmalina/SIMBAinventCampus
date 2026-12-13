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
    if ($user && password_verify($password, $user['password'])) { // password_verify() buat nyocokin password dengan hast di database

    session_regenerate_id(true);

    $_SESSION['id'] = $user['id'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    // $_SESSION buat nyimpen informasi pengguna yang berhasil login

    // Mengarahkan pengguna sesuai role
    if ($user['role'] == "admin") {
        header("Location: admin/index.php"); // header() buat ngarahin pengguna ke halaman sesuai role nya
        exit;
    } else {
        header("Location: mahasiswa/index.php");
        exit;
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

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="assets/adminlte/dist/css/adminlte.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    <!-- Google Font: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        
    <style>
        * {
            box-sizing: border-box;
        }

        body,
        button,
        input,
        select,
        textarea {
            font-family: 'Source Sans 3', sans-serif;
        }
        
        body {
            margin: 0;
            background-color: #f4f7fc;

        }
        .login-container {
            display: flex;
            min-height: 100vh;
        }

        /* BAGIAN KIRI */
        .bagian-kiri {
            width: 55%;
            background: linear-gradient(135deg, #190019, #2b124c, #522b5b);
            color: white;
            padding: 55px 65px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-icon {
            width: 50px;
            height: 50px;
            background: rgba(255,255,255,0.15);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
        }

        .brand-name {
            font-size: 21px;
            font-weight: 700;
            margin: 0;
        }

        .brand-subtitle {
            font-size: 13px;
            color: #dfb6b2;
            margin: 0;
        }

        .left-content {
            position: relative;
            z-index: 2;
            max-width: 550px;
        }

        .left-content h1 {
            font-size: 43px;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .left-content h1 span {
            color: #dfb6b2;
        }

        .left-content p {
            font-size: 17px;
            line-height: 1.7;
            color: #fbe4d8;
        }

        .illustration {
            margin-top: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            position: relative;
            z-index: 2;
        }

        .illustration-card {
            width: 125px;
            height: 130px;
            border-radius: 20px;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.2);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 12px;
            backdrop-filter: blur(5px);
        }

        .illustration-card i {
            font-size: 40px;
            color: #dfb6b2;
        }

        .illustration-card span {
            font-size: 14px;
            color: white;
        }

        .left-footer {
            color: #dfb6b2;
            font-size: 13px;
            position: relative;
            z-index: 2;
        }

        .circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.04);
        }

        .circle-one {
            width: 350px;
            height: 350px;
            top: -120px;
            right: -100px;
        }

        .circle-two {
            width: 300px;
            height: 300px;
            bottom: -120px;
            left: -100px;
        }

        /* BAGIAN KANAN */
        .bagian-kanan {
            width: 45%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: #fbe4d8;
        }

        .login-form {
            width: 100%;
            max-width: 400px;
        }

        .login-heading {
            margin-bottom: 35px;
        }

        .login-heading h2 {
            font-size: 30px;
            font-weight: 700;
            color: #190019;
            margin-bottom: 8px;
        }

        .login-heading p {
            color: #7b8999;
            font-size: 15px;
        }

        .form-label {
            color: #522b5b;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .input-group {
            margin-bottom: 22px;
        }

        .input-group-text {
            background-color: #ffffff !important;
            border: 1px solid #dfb6b2;
            border-right: none;
            color: #854f6c;
            padding: 10px 15px;
        }

        .form-control {
            height: 48px;
            background-color: #ffffff !important;
            color: #190019 !important;
            border: 1px solid #dfb6b2;
            border-left: none;
            font-size: 15px;
            box-shadow: none !important;
        }

        .form-control:focus {
            border-color: #854f6c;
        }

        /*buat katerangan dibawah inpu*/
        .input-help {
            display: block;
            color: #8794a3;
            font-size: 13px;
            margin-top: -14px;
            margin-bottom: 22px;
        }

        /*lupa password*/
        .lupa-password {
            display: flex;
            justify-content: flex-end;
            margin-top: -12px;
            margin-bottom: 20px;
        }

        .lupa-password a {
            color: #854f6c;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }

        .lupa-password a:hover {
            color: #2b124c;
            text-decoration: underline;
        }

        .login-button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #522b5b;
            color: white;
            font-size: 16px;
            font-weight: 600;
            margin-top: 8px;
            transition: 0.3s;
        }

        .login-button:hover {
            background: #2b124c;
            color: white;
        }

        .login-info {
            margin-top: 30px;
            text-align: center;
            color: #8794a3;
            font-size: 13px;
        }

        .alert {
            font-size: 14px;
        }

        /* RESPONSIVE */
        @media (max-width: 850px) {
            .bagian-kiri {
                width: 45%;
                padding: 35px;
            }

            .bagian-kanan {
                width: 55%;
                padding: 25px;
            }

            .left-content h1 {
                font-size: 32px;
            }

            .illustration {
                flex-wrap: wrap;
            }
        }

        @media (max-width: 600px) {
            .login-container {
                flex-direction: column;
            }

            .bagian-kiri {
                width: 100%;
                min-height: 300px;
                padding: 30px;
            }

            .left-content {
                margin-top: 35px;
            }

            .left-content h1 {
                font-size: 30px;
            }

            .left-content p {
                font-size: 14px;
            }

            .illustration {
                display: none;
            }

            .left-footer {
                margin-top: 35px;
            }

            .bagian-kanan {
                width: 100%;
                padding: 40px 25px;
            }
        }
    </style>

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
            &copy; <?php echo date("Y"); ?> SIMBA InventCampus by AA <3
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

            <!-- FORM LOGIN -->
            <form action="" method="POST">

                <!-- Username -->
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

                <small class = "input-help">
                    Gunakan username atau NIM yang telah Anda daftarkan.
                </small>

                <!-- Password -->
                <label class="form-label" for="password">
                    Password
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </span>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required
                    >
                    

                </div>

                <div class = "lupa-password">
                    <a href = '#' onclick = "alert('Untuk reset password, silahkan hubungi Admin/Kasubag kampus.'); return false;">
                        Lupa Password?
                    </a>
                </div>

                <!-- Tombol Login -->
                <button type="submit" class="login-button">

                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Login

                </button>

            </form>

            <script>
                document.querySelector('form').addEventListener('invalid',function(event){
                    const input = event.target;

                    if(input.name === 'password'){
                        input.setCustomValidity('Silakan isi password akun anda.');
                    }
                },true);

                document.querySelector('form').addEventListener('input', function(event) {
                    event.target.setCustomValidity('');
                });
            </script>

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

</body>
</html>
