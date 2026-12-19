<?php
$nama_user = trim($_SESSION['nama'] ?? 'Pengguna');
$inisial   = strtoupper(substr($nama_user, 0, 1));
$role_user = ucfirst($_SESSION['role'] ?? 'SIMBA User');
?>
<nav class="app-header navbar navbar-expand">
    <div class="container-fluid">
        <ul class="navbar-nav align-items-center gap-2">
            <li class="nav-item">
                <a class="nav-link simba-toggle-btn" data-lte-toggle="sidebar" href="#" role="button" aria-label="Buka atau tutup menu">
                    <i class="bi bi-list"></i>
                </a>
            </li>
            <li class="nav-item d-none d-md-block">
                <span class="simba-topbar-tag">
                    <i class="bi bi-stars"></i> SIMBA InventCampus
                </span>
            </li>
        </ul>

        <ul class="navbar-nav ms-auto align-items-center">
            <li class="nav-item">
                <div class="simba-profile-chip">
                    <div class="simba-profile-avatar"><?= e($inisial); ?></div>
                    <div class="simba-profile-meta">
                        <strong><?= e($nama_user); ?></strong>
                        <small><?= e($role_user); ?></small>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</nav>