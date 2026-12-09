<?php
$tgl = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['tgl'] ?? '') ? $_GET['tgl'] : date('Y-m-d');
$data = q("SELECT k.*, a.jam_masuk, a.jam_keluar, a.status FROM tbl_karyawan k LEFT JOIN tbl_absen a ON a.id_karyawan=k.id_karyawan AND a.tanggal=? WHERE k.tgl_masuk<=? ORDER BY k.nama", [$tgl, $tgl]);
$jml = ['Hadir' => 0, 'Terlambat' => 0, 'Izin' => 0, 'Alpha' => 0];
foreach ($data as &$d) {
    if ($d['status']) $s = $d['status'];
    elseif (izin_disetujui($d['id_karyawan'], $tgl)) $s = 'Izin';
    elseif (date('N', strtotime($tgl)) > 5) $s = 'Libur';
    elseif ($tgl < date('Y-m-d') || ($tgl == date('Y-m-d') && date('H:i:s') > batas_absen())) $s = 'Alpha';
    else $s = 'Belum Absen';
    $d['ket'] = $s;
    if (isset($jml[$s])) $jml[$s]++;
}
unset($d);
?>
<h4>Absensi Harian</h4>
<form class="d-flex gap-2 mb-3">
    <input type="date" name="tgl" value="<?= $tgl ?>" class="form-control w-auto">
    <button class="btn btn-primary">Tampilkan</button>
</form>
<div class="row g-3 mb-3">
    <?php foreach (['Hadir' => 'success', 'Terlambat' => 'warning', 'Izin' => 'info', 'Alpha' => 'danger'] as $n => $w) { ?>
        <div class="col-6 col-md-3"><div class="card text-bg-<?= $w ?>"><div class="card-body"><?= $n ?><h3><?= $jml[$n] ?></h3></div></div></div>
    <?php } ?>
</div>
<div class="table-responsive">
<table class="table table-bordered bg-white">
    <tr><th>Nama</th><th>No_telp</th><th>Jam Masuk</th><th>Jam Keluar</th><th>Status</th></tr>
    <?php foreach ($data as $d) { ?>
        <tr><td><?= e($d['nama']) ?></td><td><?= e($d['no_telp']) ?></td><td><?= $d['jam_masuk'] ?? '-' ?></td><td><?= $d['jam_keluar'] ?? '-' ?></td><td><?= $d['ket'] ?></td></tr>
    <?php } ?>
</table>
</div>
