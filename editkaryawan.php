<?php
require_once __DIR__ . '/../config.php';
wajib('hrd');
$edit = q("SELECT * FROM tbl_karyawan WHERE id_karyawan=?", [$_GET['id'] ?? 0])[0] ?? null;
if (!$edit) go('karyawan/index.php');
require __DIR__ . '/../head.php';
require __DIR__ . '/../header.php';
require __DIR__ . '/../sidebar.php';
?>
<h4>Edit Karyawan</h4>
<form method="post" action="proses.php" class="card card-body mb-3">
    <?= token() ?>
    <input type="hidden" name="id" value="<?= $edit['id_karyawan'] ?? 0 ?>">
    <div class="row g-2">
        <div class="col-md-2"><label>Nama</label><input class="form-control" name="nama" value="<?= e($edit['nama'] ?? '') ?>" required></div>
        <div class="col-md-3"><label>No_telp</label><input class="form-control" name="no_telp" value="<?= e($edit['no_telp'] ?? '') ?>" required></div>
        <div class="col-md-3"><label>Jabatan</label><input class="form-control" name="jabatan" value="<?= e($edit['jabatan'] ?? '') ?>" required></div>
        <div class="col-md-2"><label>Gaji Pokok</label><input type="number" min="0" class="form-control" name="gaji" value="<?= e($edit['gaji'] ?? '') ?>" required></div>
        <div class="col-md-2"><label>Tgl Masuk</label><input type="date" class="form-control" name="tgl_masuk" value="<?= $edit['tgl_masuk'] ?? date('Y-m-d') ?>" required></div>
    </div>
    <div class="mt-3"><button class="btn btn-primary">Simpan</button> <a href="index.php" class="btn btn-secondary">Batal</a></div>
</form>
<?php require __DIR__ . '/../footer.php'; ?>
