<?php
$menu = $_SESSION['role'] === 'hrd'
    ? [['Karyawan', 'fa-users', ['karyawan' => 'Data Karyawan', 'karyawan/tambahkaryawan.php' => 'Tambah Karyawan']],
       ['Akun', 'fa-user-lock', ['user' => 'Data Akun', 'user/tambahuser.php' => 'Tambah Akun']],
       ['Izin', 'fa-envelope', ['izin' => 'Pengajuan Izin']],
       ['Rekap', 'fa-columns', ['rekap' => 'Rekap Gaji']]]
    : [['Absensi', 'fa-clock', ['absensi' => 'Absen Hari Ini', 'absensi/rekap.php' => 'Rekapan']],
       ['Izin', 'fa-envelope', ['pengajuan' => 'Status Izin', 'pengajuan/tambahizin.php' => 'Ajukan Izin']]];
?>
<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
            <div class="sb-sidenav-menu">
                <div class="nav">
                    <div class="sb-sidenav-menu-heading">Core</div>
                    <a class="nav-link" href="<?= base_url() ?>">
                        <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                        Dashboard
                    </a>
                    <div class="sb-sidenav-menu-heading">Interface</div>
                    <?php foreach ($menu as $i => [$judul, $ikon, $sub]) { ?>
                        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#menu<?= $i ?>">
                            <div class="sb-nav-link-icon"><i class="fas <?= $ikon ?>"></i></div>
                            <?= $judul ?>
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse" id="menu<?= $i ?>" data-bs-parent="#sidenavAccordion">
                            <nav class="sb-sidenav-menu-nested nav">
                                <?php foreach ($sub as $link => $nama) { ?>
                                    <a class="nav-link" href="<?= base_url($link) ?>"><?= $nama ?></a>
                                <?php } ?>
                            </nav>
                        </div>
                    <?php } ?>
                    <div class="sb-sidenav-menu-heading">Addons</div>
                    <a class="nav-link" href="<?= base_url('auth/logout.php') ?>">
                        <div class="sb-nav-link-icon"><i class="fas fa-sign-out-alt"></i></div>
                        Logout
                    </a>
                </div>
            </div>
        </nav>
    </div>
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4 pt-4">
<?php if (isset($_SESSION['pesan'])) { [$tipe, $teks] = $_SESSION['pesan']; unset($_SESSION['pesan']); ?>
                <div class="alert alert-<?= $tipe ?>"><?= e($teks) ?></div>
<?php } ?>
