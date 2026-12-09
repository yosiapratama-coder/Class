<?php
require_once __DIR__ . '/../config.php';
wajib('hrd');
$u = q("SELECT * FROM tbl_user WHERE id_user=? AND role='karyawan'", [$_GET['id'] ?? 0])[0] ?? null;
if (!$u) go('user/index.php');
require __DIR__ . '/../head.php';
require __DIR__ . '/../header.php';
require __DIR__ . '/../sidebar.php';
?>
<h4>Edit Akun</h4>
<form method="post" action="proses.php" class="card card-body">
    <?= token() ?>
    <input type="hidden" name="id" value="<?= $u['id_user'] ?>">
    <label>Username</label><input class="form-control mb-2" name="username" value="<?= e($u['username']) ?>" required>
    <label>Password Baru</label><input type="password" class="form-control mb-3" name="password" minlength="6" required>
    <div><button class="btn btn-primary" name="edit" value="1">Simpan</button> <a href="index.php" class="btn btn-secondary">Kembali</a></div>
</form>
<?php require __DIR__ . '/../footer.php'; ?>
