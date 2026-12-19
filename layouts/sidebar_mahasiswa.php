<?php $menu =$menu ?? ''; ?>
<aside class="app-sidebar" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="<?php echo $base; ?>mahasiswa/index.php" class="brand-link">
            <span class="simba-brand-badge"><i class="bi bi-building"></i></span>
            <span class="brand-text">SIMBA</span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <div class="simba-side-cta">
                <a href="<?php echo $base; ?>mahasiswa/index.php?page=ajukan" class="btn-side-cta">
                    <i class="bi bi-calendar-plus"></i> Ajukan Peminjaman
                </a>
            </div>

            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation">

                <li class="nav-item">
                    <a href="<?php echo $base; ?>mahasiswa/index.php" class="nav-link <?php echo $menu === 'dashboard' ? 'active' : ''; ?>">
                        <i class="nav-icon bi bi-grid"></i><p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-header">PEMINJAMAN</li>

                <li class="nav-item">
                    <a href="<?php echo $base; ?>mahasiswa/index.php?page=rules" class="nav-link <?php echo $menu === 'rules' ? 'active' : ''; ?>">
                        <i class="nav-icon bi bi-book"></i><p>Aturan Peminjaman</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo $base; ?>mahasiswa/index.php?page=barang" class="nav-link <?php echo in_array($menu, ['barang', 'detail-barang'], true) ? 'active' : ''; ?>">
                        <i class="nav-icon bi bi-box-seam"></i><p>Daftar Barang</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo $base; ?>mahasiswa/index.php?page=ajukan" class="nav-link <?php echo $menu === 'ajukan' ? 'active' : ''; ?>">
                        <i class="nav-icon bi bi-calendar-plus"></i><p>Ajukan Peminjaman</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo $base; ?>mahasiswa/index.php?page=saya" class="nav-link <?php echo $menu === 'saya' ? 'active' : ''; ?>">
                        <i class="nav-icon bi bi-clipboard-check"></i><p>Peminjaman Saya</p>
                    </a>
                </li>

                <li class="nav-header">AKUN</li>

                <li class="nav-item">
                    <a href="<?php echo $base; ?>logout.php" class="nav-link nav-link-logout">
                        <i class="nav-icon bi bi-box-arrow-right"></i><p>Logout</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>