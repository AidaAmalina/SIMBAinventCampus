<?php
$page = $page ?? 'dashboard';

// menu dianggap aktif kalau halaman yang dibuka termasuk grupnya
$aktif = function (array $grup) use ($page) {
    return in_array($page, $grup, true) ? 'active' : '';
};
?>
<aside class="app-sidebar shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="./" class="brand-link">
            <i class="bi bi-building me-2"></i>
            <span class="brand-text fw-bold">SIMBA InventCampus</span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation">

                <li class="nav-item">
                    <a href="./" class="nav-link <?php echo $aktif(['dashboard']); ?>">
                        <i class="nav-icon bi bi-speedometer2"></i><p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-header">MANAJEMEN DATA</li>

                <li class="nav-item">
                    <a href="./?page=barang" class="nav-link <?php echo $aktif(['barang', 'tambah-barang', 'edit-barang']); ?>">
                        <i class="nav-icon bi bi-box-seam"></i><p>Data Barang</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="./?page=peminjaman" class="nav-link <?php echo $aktif(['peminjaman', 'detail-peminjaman']); ?>">
                        <i class="nav-icon bi bi-clipboard-check"></i><p>Peminjaman</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="./?page=pengembalian" class="nav-link <?php echo $aktif(['pengembalian', 'detail-pengembalian']); ?>">
                        <i class="nav-icon bi bi-arrow-repeat"></i><p>Pengembalian</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="./?page=rules" class="nav-link <?php echo $aktif(['rules', 'tambah-rules', 'edit-rules']); ?>">
                        <i class="nav-icon bi bi-book"></i><p>Rules Peminjaman</p>
                    </a>
                </li>

                <li class="nav-header">AKUN</li>

                <li class="nav-item">
                    <a href="../logout.php" class="nav-link">
                        <i class="nav-icon bi bi-box-arrow-right"></i><p>Logout</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>