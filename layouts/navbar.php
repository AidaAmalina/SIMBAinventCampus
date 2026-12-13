<nav class="app-header navbar navbar-expand">
    <div class="container-fluid">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Buka atau tutup menu">
                    <i class="bi bi-list"></i>
                </a>
            </li>
        </ul>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <span class="nav-link">
                    <i class="bi bi-person-circle"></i>
                    <?php echo e($_SESSION['nama'] ?? ''); ?>
                </span>
            </li>
        </ul>
    </div>
</nav>