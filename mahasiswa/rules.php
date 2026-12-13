<?php
$query = $db->sql("SELECT judul, isi FROM rules ORDER BY id");
$data_rules = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    .aturan-item {
    padding: 16px 0;
    border-bottom: 1px solid #EFE4D9;
}

.aturan-item:first-child {
    padding-top: 0;
}

.aturan-item:last-child {
    padding-bottom: 0;
    border-bottom: none;
}

.aturan-judul {
    color: #1E1519;
    font-weight: 600;
    font-size: 1.05rem;
    margin-bottom: 6px;
}

.aturan-isi {
    color: #55303B;
    line-height: 1.6;
    padding-left: 1.4rem;
}
</style>

<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title">Daftar Aturan Peminjaman</h3>
    </div>

    <div class="card-body">
        <?php if (count($data_rules) > 0) : ?>
            <?php $no = 1; ?>
            <?php foreach ($data_rules as $row) : ?>
                <div class="aturan-item">
                    <div class="aturan-judul">
                        <?php echo $no++; ?>. <?php echo e($row['judul']); ?>
                    </div>
                    <div class="aturan-isi">
                        <?php echo nl2br(e($row['isi'])); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <p class="mb-0">Belum ada aturan peminjaman.</p>
        <?php endif; ?>
    </div>
</div>

<a href="./?page=ajukan" class="btn btn-simba">Lanjut Ajukan Peminjaman</a>

