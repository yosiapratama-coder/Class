<?php
require_once __DIR__ . '/../config.php';
wajib('karyawan');
require __DIR__ . '/../head.php';
require __DIR__ . '/../header.php';
require __DIR__ . '/../sidebar.php';
?>
<h4>Ajukan Izin</h4>
<form method="post" action="proses.php" class="card card-body mb-3">
    <?= token() ?>
    <div class="row g-2">
        <div class="col-md-3"><label>Jenis</label><select class="form-select" name="jenis"><option>Izin</option><option>Sakit</option><option>Cuti</option></select></div>
        <div class="col-md-3"><label>Mulai</label><input type="date" class="form-control" name="mulai" required></div>
        <div class="col-md-3"><label>Selesai</label><input type="date" class="form-control" name="selesai" required></div>
        <div class="col-12"><label>Alasan</label><input class="form-control" name="alasan" maxlength="255" required></div>
    </div>
    <div class="mt-3"><button class="btn btn-primary">Kirim</button></div>
</form>
<a href="index.php" class="btn btn-secondary">Kembali</a>
<?php require __DIR__ . '/../footer.php'; ?>
