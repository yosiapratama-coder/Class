<?php
require_once __DIR__ . '/../config.php';
wajib('hrd');
require __DIR__ . '/../head.php';
require __DIR__ . '/../header.php';
require __DIR__ . '/../sidebar.php';
?>
<h4>Tambah Akun Karyawan</h4>
<form method="post" action="proses.php" class="card card-body mb-3">
    <?= token() ?>
    <div class="row g-2">
        <div class="col-md-4"><select class="form-select" name="id_karyawan" required>
            <option value="">--Pilih Karyawan--</option>
            <?php foreach (q("SELECT * FROM tbl_karyawan WHERE id_karyawan NOT IN (SELECT id_karyawan FROM tbl_user WHERE id_karyawan IS NOT NULL)") as $k) { ?>
                <option value="<?= $k['id_karyawan'] ?>"><?= e($k['nama']) ?></option>
            <?php } ?>
        </select></div>
        <div class="col-md-3"><input class="form-control" name="username" placeholder="Username" required></div>
        <div class="col-md-3"><input type="password" class="form-control" name="password" placeholder="Password (min 6)" required></div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Simpan</button></div>
    </div>
</form>
<a href="index.php" class="btn btn-secondary">Kembali</a>
<?php require __DIR__ . '/../footer.php'; ?>
