<?php
session_start();
date_default_timezone_set('Asia/Jakarta');

require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/base_url.php';

// ===== PENGATURAN (silakan ubah) =====
define('JAM_MASUK', '08:00:00');
define('BATAS_MENIT', 30);              // lewat dari ini tidak bisa absen masuk
define('JAM_PULANG', '17:00:00');       // absen keluar dibuka mulai jam ini
define('POTONG_TERLAMBAT', 25000);      // per kejadian
define('POTONG_ALPHA', 100000);         // per hari

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES); }
function rp($n) { return 'Rp ' . number_format($n, 0, ',', '.'); }
function go($url) { header('Location: ' . base_url($url)); exit; }
function pesan($teks, $url, $tipe = 'success') { $_SESSION['pesan'] = [$tipe, $teks]; go($url); }

function q($sql, $p = []) {
    global $con;
    $st = mysqli_prepare($con, $sql);
    if ($p) mysqli_stmt_bind_param($st, str_repeat('s', count($p)), ...$p);
    mysqli_stmt_execute($st);
    $r = mysqli_stmt_get_result($st);
    return $r ? mysqli_fetch_all($r, MYSQLI_ASSOC) : [];
}

function wajib($role) {
    if (($_SESSION['role'] ?? '') !== $role) go('auth/');
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['token'], $_POST['token'] ?? '')) die('Permintaan tidak valid');
}
function token() { return '<input type="hidden" name="token" value="' . $_SESSION['token'] . '">'; }

function batas_absen() { return date('H:i:s', strtotime(JAM_MASUK) + BATAS_MENIT * 60); }

function izin_disetujui($id, $tgl) {
    return (bool) q("SELECT 1 FROM tbl_izin WHERE id_karyawan=? AND status='Disetujui' AND ? BETWEEN tgl_mulai AND tgl_selesai", [$id, $tgl]);
}

// Rekap satu karyawan untuk bulan 'YYYY-MM'. Hari kerja: Senin-Jumat.
function rekap($k, $bulan) {
    $id = $k['id_karyawan'];
    $absen = [];
    foreach (q("SELECT * FROM tbl_absen WHERE id_karyawan=? AND DATE_FORMAT(tanggal,'%Y-%m')=?", [$id, $bulan]) as $a) {
        $absen[$a['tanggal']] = $a;
    }

    $h = ['hadir' => 0, 'terlambat' => 0, 'izin' => 0, 'alpha' => 0];
    $akhir = date('Y-m-t', strtotime("$bulan-01"));

    for ($t = "$bulan-01"; $t <= $akhir; $t = date('Y-m-d', strtotime("$t +1 day"))) {
        // Lewati tanggal sebelum masuk kerja, tanggal di masa depan, atau hari Sabtu/Minggu
        if ($t < $k['tgl_masuk'] || $t > date('Y-m-d') || date('N', strtotime($t)) > 5) {
            continue;
        }

        if (isset($absen[$t])) {
            $status = $absen[$t]['status'];
            if ($status === 'Izin') {
                $h['izin']++;
            } else {
                $h['hadir']++;
                if ($status === 'Terlambat') {
                    $h['terlambat']++;
                }
            }
        } elseif (izin_disetujui($id, $t)) {
            $h['izin']++;
        } elseif ($t < date('Y-m-d') || date('H:i:s') > batas_absen()) {
            $h['alpha']++;
        }
    }

    $h['potongan'] = min($k['gaji'], $h['terlambat'] * POTONG_TERLAMBAT + $h['alpha'] * POTONG_ALPHA);
    $h['bersih'] = $k['gaji'] - $h['potongan'];
    return $h;
}

function bulan_dipilih() {
    $b = $_GET['bulan'] ?? '';
    return preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $b) ? $b : date('Y-m');
}