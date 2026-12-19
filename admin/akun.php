
<?php
// Mengecek hak akses admin
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once '../config/database_pdo.php';

$db = new Database();

$pesan = "";

// Proses persetujuan akun
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id = (int) $_POST['id'];
    $aksi = $_POST['aksi'];

    if ($aksi == 'setujui') {
        $status = 'disetujui';
    } elseif ($aksi == 'tolak') {
        $status = 'ditolak';
    } else {
        $status = '';
    }

    if ($status != '') {
        $db->sql(
            "UPDATE users SET status_akun = ?
             WHERE id = ? AND role = 'mahasiswa'",
            [$status, $id]
        );

        header("Location: index.php?page=akun");
        exit;
    }
}

// Mengambil data akun mahasiswa
$akun = $db->sql(
    "SELECT * FROM users
     WHERE role = 'mahasiswa'
     ORDER BY created_at DESC"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- KONTEN -->
<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <h3 class="mb-0">Persetujuan Akun Mahasiswa</h3>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <p>Kelola pendaftaran akun mahasiswa yang ingin menggunakan SIMBA InventCampus.</p>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Akun Mahasiswa</h3>
                </div>

                <div class="card-body table-responsive">

                    <table class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 60px;">No</th>
                                <th>Nama</th>
                                <th>NIM</th>
                                <th>Username</th>
                                <th class="text-center">Tanggal Daftar</th>
                                <th class="text-center">Status</th>
                                <th class="text-center" style="width: 170px;">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (count($akun) > 0): ?>
                                <?php $no = 1; ?>

                                <?php foreach ($akun as $row): ?>
                                    <tr>
                                        <td class="text-center"><?= $no++ ?></td>
                                        <td><?= htmlspecialchars($row['nama']) ?></td>
                                        <td><?= htmlspecialchars($row['nim']) ?></td>
                                        <td><?= htmlspecialchars($row['username']) ?></td>
                                        <td class="text-center">
                                            <?= date('d-m-Y', strtotime($row['created_at'])) ?>
                                                <br>
                                                <small class="text-muted">
                                                    <?= date('H:i:s', strtotime($row['created_at'])) ?>
                                                </small>
                                        </td>

                                        <td class="text-center">
                                            <?php if ($row['status_akun'] == 'menunggu'): ?>
                                                <span class="badge bg-warning text-dark">Menunggu</span>
                                            <?php elseif ($row['status_akun'] == 'disetujui'): ?>
                                                <span class="badge bg-success">Disetujui</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Ditolak</span>
                                            <?php endif; ?>
                                        </td>

                                            <td class="text-center text-nowrap" style="width: 170px;">

                                            <?php if ($row['status_akun'] == 'menunggu'): ?>

                                                <form method="POST" class="d-inline">
                                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                    <input type="hidden" name="aksi" value="setujui">
                                                    <button type="submit" class="btn btn-success btn-sm">
                                                        Setujui
                                                    </button>
                                                </form>

                                                <form method="POST" class="d-inline">
                                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                    <input type="hidden" name="aksi" value="tolak">
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        Tolak
                                                    </button>
                                                </form>

                                            <?php elseif ($row['status_akun'] == 'disetujui'): ?>

                                                <form method="POST" class="d-inline" onsubmit="return confirm('Tolak akun mahasiswa ini?')">
                                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                    <input type="hidden" name="aksi" value="tolak">
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        Tolak
                                                    </button>
                                                </form>

                                            <?php else: ?>

                                                <form method="POST" class="d-inline">
                                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                    <input type="hidden" name="aksi" value="setujui">
                                                    <button type="submit" class="btn btn-success btn-sm">
                                                        Setujui
                                                    </button>
                                                </form>

                                            <?php endif; ?>

                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center">
                                        Belum ada akun mahasiswa.
                                    </td>
                                </tr>
                            <?php endif; ?>

                        </tbody>
                    </table>

                </div>
            </div>

        </div>
    </div>

</main>
