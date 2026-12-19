<?php
session_start();

require_once "config/database_pdo.php";
$db = new Database();

// angka asli dari database
$total_barang     = (int) $db->sql("SELECT COUNT(*) FROM barang")->fetchColumn();
$total_peminjaman = (int) $db->sql("SELECT COUNT(*) FROM peminjaman")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SIMBA InventCampus | Fakultas Sains dan Teknologi UIN Saizu Purwokerto</title>
<meta name="description" content="Layanan peminjaman sarana dan prasarana Fakultas Sains dan Teknologi UIN Prof. K.H. Saifuddin Zuhri Purwokerto.">

    <!-- CSS utama SIMBA -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    <!-- Font Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind untuk mengatur tampilan halaman -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Poppins', 'sans-serif'] },
                    colors: {
                        simba: {
                            dark: '#1E1519',
                            mauve: '#55303B',
                            rose: '#C9A08F',
                            cream: '#EFE4D9',
                            soft: '#F8F3EE',
                        }
                    }
                }
            }
        }
    </script>

</head>

<body class="antialiased">


<!-- 1. NAVBAR -->
<nav class="sticky top-0 z-50 glass-nav">
    <div class="max-w-7xl mx-auto px-6 lg:px-10 h-[76px] flex items-center justify-between">

        <a href="index.php" class="simba-brand">
            <span>SIMBA</span>
            <small>InventCampus</small>
        </a>

        <div class="hidden md:flex items-center gap-8 text-[11px] font-semibold uppercase tracking-[1.5px] text-simba-dark/70">
            <a href="#home" class="nav-link-hover">Home</a>
            <a href="#manfaat" class="nav-link-hover">Manfaat</a>
            <a href="#fitur" class="nav-link-hover">Fitur</a>
            <a href="#panduan" class="nav-link-hover">Panduan</a>
            <a href="#kontak" class="nav-link-hover">Kontak</a>
        </div>

        <div class="flex items-center gap-4">
            <a href="login.php" class="nav-link-hover inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-wider text-simba-dark">
                <i class="bi bi-person-circle text-base"></i>
                Login
            </a>

            <a href="daftar.php" class="btn-simba-solid px-5 py-3 text-[11px] font-semibold uppercase tracking-wider rounded-lg">
                Mendaftar
            </a>
        </div>

    </div>
</nav>


<!-- 2. BAGIAN PEMBUKA -->
<header id="home" class="splash-right hero-luxury">
    <div class="max-w-7xl mx-auto px-6 lg:px-10 py-20 lg:py-28">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-14 items-center">

            <!-- Animasi dari kiri -->
            <div class="lg:col-span-5 reveal-left">

               <div class="hero-label">
                    <span></span>
                    FAKULTAS SAINS DAN TEKNOLOGI
                </div>

                <div class="simba-hero-brand">
                    SIMBA
                    <span>InventCampus</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-[46px] font-semibold leading-[1.2] tracking-tight text-simba-dark">
                    Peminjaman Sarana Fakultas Sains dan Teknologi, Kini Serba Online.
                </h1>

                <p class="mt-6 text-sm text-simba-dark/65 leading-[1.9]">
                    Layanan peminjaman sarana dan prasarana Fakultas Sains dan Teknologi UIN Prof. K.H. Saifuddin Zuhri Purwokerto. Cek ketersediaan barang, ajukan peminjaman, dan pantau persetujuannya tanpa antre.
                </p>

                <div class="mt-9 flex flex-wrap items-center gap-5">
                    <a href="daftar.php" class="btn-simba-solid inline-flex items-center gap-3 px-7 py-4 text-[11px] font-semibold uppercase tracking-wider rounded-lg">
                        Gunakan Sekarang
                        <i class="bi bi-arrow-up-right"></i>
                    </a>

                    <a href="#panduan" class="hero-secondary-link">
                        Kenali SIMBA
                        <i class="bi bi-arrow-down-right"></i>
                    </a>
                </div>

                <div class="hero-caption mt-12">
                    <i class="bi bi-geo-alt"></i>
                    UIN Prof. K.H. Saifuddin Zuhri Purwokerto
                </div>

            </div>

            <!-- Animasi dari kanan -->
            <div class="lg:col-span-7 flex justify-center lg:justify-end reveal-right">
                <div class="hero-image-wrap">
                    <div class="hero-image-main">
                        <img
                            src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1200&q=85"
                            alt="Aktivitas mahasiswa di lingkungan kampus"
                            class="w-full h-full object-cover"
                        >
                    </div>

                    <div class="hero-image-decoration"></div>

                    <div class="hero-image-tag">
                        <span class="hero-tag-icon">
                            <i class="bi bi-box-seam"></i>
                        </span>
                        <div>
                            <strong>SIMBA InventCampus</strong>
                            <small>Campus Asset Management</small>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</header>


<!-- 3. TENTANG SIMBA DAN CARA PAKAI -->
<section id="panduan" class="py-24 bg-transparent">
    <div class="max-w-7xl mx-auto px-6 lg:px-10">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-14 items-center">

            <!-- Gambar muncul dari kiri -->
            <div class="lg:col-span-6 flex justify-center reveal-left">
                <div class="w-full max-w-md aspect-square rounded-full overflow-hidden border-8 border-simba-soft shadow-xl transition-all duration-300 hover:scale-105 hover:shadow-2xl hover:border-simba-rose/40">
                    <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1000&q=80" alt="Menggunakan SIMBA InventCampus" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                </div>
            </div>

            <!-- Teks muncul dari kanan -->
            <div class="lg:col-span-6 reveal-right">
                <h2 class="text-xl font-bold text-simba-dark">
                    Apakah SIMBA itu?
                </h2>

                <p class="mt-3 text-[14px] text-simba-dark/70 leading-relaxed">
                    <strong>SIMBA InventCampus</strong> adalah sistem informasi peminjaman barang di lingkungan Fakultas Sains dan Teknologi UIN Prof. K.H. Saifuddin Zuhri Purwokerto. Mahasiswa dapat melihat ketersediaan barang, membaca aturan peminjaman (<em>rules</em>), dan mengajukan peminjaman secara online, mulai dari perangkat laboratorium hingga perlengkapan kegiatan.
                </p>

                <p class="mt-3 text-[14px] text-simba-dark/70 leading-relaxed">
                    Admin sarana dan prasarana fakultas dapat memverifikasi pengajuan, mencatat riwayat peminjaman, dan memeriksa kondisi barang saat dikembalikan, sehingga aset fakultas lebih terkendali.
                </p>

                <h2 class="mt-9 text-xl font-bold text-simba-dark">
                    Bagaimana Menggunakannya?
                </h2>

                <p class="mt-3 text-[14px] text-simba-dark/70 leading-relaxed">
                    Prinsip kerja aplikasi ini berbasis web: cukup akses lewat browser di laptop atau smartphone kamu, lalu lakukan pendaftaran akun mahasiswa atau login untuk mulai mengelola dan meminjam barang.
                </p>

                <div class="mt-7">
                    <a href="daftar.php" class="btn-simba-solid inline-flex items-center gap-2 px-6 py-3 text-[12px] font-semibold uppercase tracking-wider rounded">
                        Daftar Sekarang <i class="bi bi-chevron-double-right"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- 4. FITUR SIMBA -->
<section id="fitur" class="py-20 bg-transparent">
    <div class="max-w-7xl mx-auto px-6 lg:px-10">

        <div class="max-w-2xl reveal">
            <h2 class="text-2xl sm:text-3xl font-bold text-simba-dark">
                Praktis Mengelola Aset!
            </h2>

            <p class="mt-3 text-[14px] text-simba-dark/70 leading-relaxed">
                Aplikasi barang inventaris dan pengelola aset yang mudah digunakan oleh fakultas, laboratorium, UKM, hingga unit logistik kampus. Catat dan pantau penggunaan aset kapan pun dan dari mana pun, online!
            </p>

            <div class="mt-8 space-y-2">

                <div class="feature-item flex items-start gap-4 reveal reveal-delay-1">
                    <i class="bi bi-layers text-2xl text-simba-mauve mt-0.5 w-8 text-center shrink-0"></i>
                    <div>
                        <h3 class="font-bold text-[15px] text-simba-dark">Data Barang Terstruktur</h3>
                        <p class="mt-1 text-[13px] text-simba-dark/65 leading-relaxed">
                            Setiap aset dilengkapi foto, stok, deskripsi, dan kondisi barang untuk memudahkan identifikasi sebelum dipinjam.
                        </p>
                    </div>
                </div>

                <div class="feature-item flex items-start gap-4 reveal reveal-delay-2">
                    <i class="bi bi-clipboard-check text-2xl text-simba-mauve mt-0.5 w-8 text-center shrink-0"></i>
                    <div>
                        <h3 class="font-bold text-[15px] text-simba-dark">Pengajuan &amp; Verifikasi Online</h3>
                        <p class="mt-1 text-[13px] text-simba-dark/65 leading-relaxed">
                            Mahasiswa bisa mengajukan peminjaman langsung dari web, dan admin dapat menyetujui atau menolak dengan jelas.
                        </p>
                    </div>
                </div>

                <div class="feature-item flex items-start gap-4 reveal reveal-delay-3">
                    <i class="bi bi-clock-history text-2xl text-simba-mauve mt-0.5 w-8 text-center shrink-0"></i>
                    <div>
                        <h3 class="font-bold text-[15px] text-simba-dark">Riwayat Aset &amp; Peminjaman</h3>
                        <p class="mt-1 text-[13px] text-simba-dark/65 leading-relaxed">
                            Catat setiap kali ada peminjaman, penanggung jawab, tanggal pinjam, hingga status pengembalian barang.
                        </p>
                    </div>
                </div>

                <div class="feature-item flex items-start gap-4 reveal reveal-delay-4">
                    <i class="bi bi-book text-2xl text-simba-mauve mt-0.5 w-8 text-center shrink-0"></i>
                    <div>
                        <h3 class="font-bold text-[15px] text-simba-dark">Aturan (Rules) Peminjaman</h3>
                        <p class="mt-1 text-[13px] text-simba-dark/65 leading-relaxed">
                            Tampilkan SOP dan ketentuan peminjaman kampus secara transparan agar seluruh pengguna mematuhi aturan.
                        </p>
                    </div>
                </div>

                <div class="feature-item flex items-start gap-4 reveal reveal-delay-5">
                    <i class="bi bi-arrow-counterclockwise text-2xl text-simba-mauve mt-0.5 w-8 text-center shrink-0"></i>
                    <div>
                        <h3 class="font-bold text-[15px] text-simba-dark">Pencatatan Pengembalian</h3>
                        <p class="mt-1 text-[13px] text-simba-dark/65 leading-relaxed">
                            Periksa dan catat detail kondisi barang saat dikembalikan untuk menjaga keutuhan aset kampus.
                        </p>
                    </div>
                </div>

            </div>

            <div class="mt-8">
                <a href="login.php" class="btn-simba-solid inline-flex items-center gap-2 px-6 py-3 text-[12px] font-semibold uppercase tracking-wider rounded">
                    Pelajari <i class="bi bi-chevron-double-right"></i>
                </a>
            </div>

        </div>
    </div>
</section>


<!-- 5. MANFAAT SIMBA -->
<section id="manfaat" class="py-20 bg-transparent">
    <div class="max-w-7xl mx-auto px-6 lg:px-10">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

            <!-- Gambar muncul dari kiri -->
            <div class="lg:col-span-6 reveal-left">
                <div class="w-full aspect-[16/10] rounded-2xl overflow-hidden glass-frame">
                    <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1000&q=80" alt="Diskusi SIMBA" class="w-full h-full object-cover">
                </div>
            </div>

            <!-- Teks muncul dari kanan -->
            <div class="lg:col-span-6 reveal-right">
                <h2 class="text-2xl font-bold text-simba-dark">
                    Melayani Kebutuhan Civitas FST
                </h2>

                <p class="mt-3 text-[14px] text-simba-dark/70 leading-relaxed">
                    Kegiatan praktikum, seminar, hingga acara organisasi mahasiswa membutuhkan perlengkapan yang tepat waktu. SIMBA membantu:
                </p>

                <ul class="mt-4 space-y-2 text-[14px] text-simba-dark/75 list-disc list-inside">
                    <li>Peminjaman <strong>perangkat dan perlengkapan laboratorium</strong></li>
                    <li>Persiapan <strong>seminar, workshop, dan kegiatan organisasi mahasiswa</strong></li>
                    <li>Bantuan <strong>aktivasi akun mahasiswa &amp; reset password</strong> lewat admin</li>
                </ul>

                <div class="mt-7">
                    <a href="#kontak" class="btn-simba-solid inline-flex items-center gap-2 px-6 py-3 text-[12px] font-semibold uppercase tracking-wider rounded">
                        Hubungi Kami <i class="bi bi-chevron-double-right"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- 6. LAYANAN DAN STATISTIK -->
<section class="py-24 bg-transparent overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 lg:px-10">

        <div class="max-w-xl mb-12 reveal">
            <h2 class="text-2xl sm:text-3xl font-bold text-simba-dark">
                Satu Sistem untuk Seluruh Civitas FST
            </h2>

            <p class="mt-3 text-[14px] text-simba-dark/65 leading-relaxed">
                Setiap peminjaman tercatat, setiap barang termonitor, dan setiap pengajuan punya status yang jelas.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

            <div class="lg:col-span-7 space-y-3">

                <div class="testimonial-item flex items-start gap-4 reveal reveal-delay-1">
                    <div class="icon-circle w-10 h-10 rounded-full bg-simba-soft text-simba-mauve flex items-center justify-center shrink-0">
                        <i class="bi bi-mortarboard"></i>
                    </div>
                    <div>
                        <p class="font-bold text-[14px] text-simba-dark">Mahasiswa FST</p>
                        <p class="text-[11px] text-simba-mauve mb-1.5">Peminjam</p>
                        <p class="text-[13px] text-simba-dark/70 leading-relaxed">
                            Cek stok barang, ajukan peminjaman langsung dari ponsel, dan pantau status persetujuannya kapan saja.
                        </p>
                    </div>
                </div>

                <div class="testimonial-item flex items-start gap-4 reveal reveal-delay-2">
                    <div class="icon-circle w-10 h-10 rounded-full bg-simba-soft text-simba-mauve flex items-center justify-center shrink-0">
                        <i class="bi bi-people"></i>
                    </div>
                    <div>
                        <p class="font-bold text-[14px] text-simba-dark">Organisasi dan Kepanitiaan</p>
                        <p class="text-[11px] text-simba-mauve mb-1.5">Kegiatan Kemahasiswaan</p>
                        <p class="text-[13px] text-simba-dark/70 leading-relaxed">
                            Siapkan perlengkapan seminar atau workshop lebih awal dengan jadwal pinjam dan kembali yang jelas.
                        </p>
                    </div>
                </div>

                <div class="testimonial-item flex items-start gap-4 reveal reveal-delay-3">
                    <div class="icon-circle w-10 h-10 rounded-full bg-simba-soft text-simba-mauve flex items-center justify-center shrink-0">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div>
                        <p class="font-bold text-[14px] text-simba-dark">Admin Sarana dan Prasarana</p>
                        <p class="text-[11px] text-simba-mauve mb-1.5">Pengelola Inventaris</p>
                        <p class="text-[13px] text-simba-dark/70 leading-relaxed">
                            Verifikasi akun dan pengajuan, catat pengembalian beserta kondisi barang, dan pantau stok dalam satu dashboard.
                        </p>
                    </div>
                </div>

            </div>

            <div class="lg:col-span-5 flex justify-center lg:justify-end reveal-zoom">
                <div class="stat-circle-hover w-80 h-80 sm:w-[400px] sm:h-[400px] rounded-full bg-simba-dark text-white flex flex-col items-center justify-center text-center p-8 lg:-mr-20 shadow-2xl">

                    <p class="text-5xl font-bold tracking-tight"><?= $total_barang; ?></p>
                    <p class="text-xs text-simba-rose mt-1 mb-6">Barang Terdata</p>

                    <p class="text-5xl font-bold tracking-tight"><?= $total_peminjaman; ?></p>
                    <p class="text-xs text-simba-rose mt-1 mb-6">Peminjaman Tercatat</p>

                    <p class="text-4xl font-bold text-simba-cream">+++</p>
                    <p class="text-xs text-simba-cream/80 mt-1">dan terus bertambah...</p>

                </div>
            </div>

        </div>
    </div>
</section>


<!-- 7. AJAKAN MENDAFTAR -->
<section class="splash-left py-24">
    <div class="max-w-7xl mx-auto px-6 lg:px-10">

        <div class="grid grid-cols-1 md:grid-cols-12 gap-10 items-center">

            <!-- Gambar muncul dari kiri -->
            <div class="md:col-span-7 flex justify-center md:justify-start reveal-left">
                <div class="w-full max-w-md aspect-[4/3] rounded-2xl overflow-hidden glass-frame">
                    <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1000&q=80" alt="Daftar SIMBA InventCampus" class="w-full h-full object-cover">
                </div>
            </div>

            <!-- Teks muncul dari kanan -->
            <div class="md:col-span-5 text-center md:text-left reveal-right">
                <h2 class="text-2xl font-bold text-simba-dark">
                    Mendaftar dan Langsung Pakai!
                </h2>

                <div class="mt-6">
                    <a href="daftar.php" class="btn-simba-solid inline-flex items-center gap-2 px-7 py-3 text-[12px] font-semibold uppercase tracking-wider rounded">
                        Gunakan Sekarang <i class="bi bi-chevron-double-right"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- 8. FOOTER -->
<footer id="kontak" class="bg-white border-t border-simba-cream/70">
    <div class="max-w-7xl mx-auto px-6 lg:px-10 py-12 grid grid-cols-1 md:grid-cols-12 gap-10 text-[12px] text-simba-dark/70">

        <div class="md:col-span-5">
            <p class="text-lg font-extrabold tracking-[2px] text-simba-mauve">SIMBA</p>
            <p class="text-[10px] font-bold uppercase tracking-[2.5px] text-simba-rose mb-3">InventCampus</p>
            <p class="leading-relaxed">
                Sistem Informasi Layanan Peminjaman Barang Kampus,
                Fakultas Sains dan Teknologi,
                UIN Prof. K.H. Saifuddin Zuhri Purwokerto.
            </p>
        </div>

        <div class="md:col-span-3">
            <p class="font-bold text-simba-dark mb-3">Menu</p>
            <div class="flex flex-col gap-2">
                <a href="#home" class="hover:text-simba-mauve transition">Home</a>
                <a href="#manfaat" class="hover:text-simba-mauve transition">Manfaat</a>
                <a href="#fitur" class="hover:text-simba-mauve transition">Fitur</a>
                <a href="#panduan" class="hover:text-simba-mauve transition">Panduan</a>
                <a href="login.php" class="hover:text-simba-mauve transition">Login</a>
            </div>
        </div>

        <div class="md:col-span-4">
            <p class="font-bold text-simba-dark mb-3">Kontak</p>
            <div class="flex flex-col gap-3 leading-relaxed">
                <p class="flex gap-3"><i class="bi bi-geo-alt text-simba-mauve"></i>
                    <span>Jl. Jend. A. Yani No. 40A, Purwokerto 53126, Jawa Tengah</span></p>
                <p class="flex gap-3"><i class="bi bi-telephone text-simba-mauve"></i>
                    <span>0281-635624</span></p>
                <p class="flex gap-3"><i class="bi bi-envelope text-simba-mauve"></i>
                    <span>kontak@uinsaizu.ac.id</span></p>
                <p class="flex gap-3"><i class="bi bi-globe text-simba-mauve"></i>
                    <a href="https://uinsaizu.ac.id" target="_blank" rel="noopener" class="hover:text-simba-mauve transition">uinsaizu.ac.id</a></p>
            </div>
        </div>

    </div>

    <div class="border-t border-simba-cream/70 py-4 text-center text-[11px] text-simba-dark/55">
        &copy; <?= date('Y'); ?> SIMBA InventCampus. Dikembangkan oleh AA.
    </div>
</footer>

<script src="assets/js/script.js"></script>
</body>
</html>
