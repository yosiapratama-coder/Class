<?php
require_once __DIR__ . '/../config.php';
wajib('karyawan');
$id = $_SESSION['id_karyawan'];
$hari = date('Y-m-d');
$jam = date('H:i:s');
$a = q("SELECT * FROM tbl_absen WHERE id_karyawan=? AND tanggal=?", [$id, $hari])[0] ?? null;
$izin = izin_disetujui($id, $hari);
$bisaMasuk = !$a && !$izin && date('N') <= 5 && $jam <= batas_absen();
$bisaKeluar = $a && !$a['jam_keluar'] && $jam >= JAM_PULANG;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') go('index.php');

if ($_POST['aksi'] === 'masuk' && $bisaMasuk) {
    $status = $jam > JAM_MASUK ? 'Terlambat' : 'Hadir';
    q("INSERT INTO tbl_absen (id_karyawan,tanggal,jam_masuk,status) VALUES (?,?,?,?)", [$id, $hari, $jam, $status]);
    pesan("Absen masuk berhasil ($status)", 'absensi/index.php');
}
if ($_POST['aksi'] === 'keluar' && $bisaKeluar) {
    q("UPDATE tbl_absen SET jam_keluar=? WHERE id_absen=?", [$jam, $a['id_absen']]);
    pesan('Absen keluar berhasil', 'absensi/index.php');
}
pesan('Absen tidak dapat dilakukan saat ini', 'absensi/index.php', 'danger');
