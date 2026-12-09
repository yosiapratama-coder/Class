<?php
require_once __DIR__ . '/../config.php';
wajib('karyawan');
$id = $_SESSION['id_karyawan'];
$bulan = bulan_dipilih();
$k = q("SELECT * FROM tbl_karyawan WHERE id_karyawan=?", [$id])[0];
$r = rekap($k, $bulan);
require __DIR__ . '/../head.php';
require __DIR__ . '/../header.php';
require __DIR__ . '/../sidebar.php';
?>
<h4>Rekapan <?= e($k['nama']) ?></h4>
<form class="d-flex gap-2 mb-3">
    <input type="month" name="bulan" value="<?= $bulan ?>" class="form-control w-auto">
    <button class="btn btn-primary">Tampilkan</button>
</form>
<table class="table table-bordered bg-white">
    <tr><th>Hadir</th><th>Terlambat</th><th>Izin</th><th>Alpha</th><th>Potongan</th><th>Gaji Bersih</th></tr>
    <tr><td><?= $r['hadir'] ?></td><td><?= $r['terlambat'] ?></td><td><?= $r['izin'] ?></td><td><?= $r['alpha'] ?></td><td><?= rp($r['potongan']) ?></td><td><?= rp($r['bersih']) ?></td></tr>
</table>
<h5>Detail Absen</h5>
<table class="table table-bordered bg-white" id="datatablesSimple">
    <thead><tr><th>Tanggal</th><th>Masuk</th><th>Keluar</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach (q("SELECT * FROM tbl_absen WHERE id_karyawan=? AND DATE_FORMAT(tanggal,'%Y-%m')=? ORDER BY tanggal", [$id, $bulan]) as $a) { ?>
    <tr><td><?= $a['tanggal'] ?></td><td><?= $a['jam_masuk'] ?></td><td><?= $a['jam_keluar'] ?? '-' ?></td><td><?= $a['status'] ?></td></tr>
    <?php } ?>
</tbody>
</table>
<?php require __DIR__ . '/../footer.php'; ?>
