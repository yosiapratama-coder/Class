<?php
require_once '../config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = q("SELECT * FROM tbl_user WHERE username=?", [$_POST['username']])[0] ?? null;
    if ($u && password_verify($_POST['password'], $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['role'] = $u['role'];
        $_SESSION['username'] = $u['username'];
        $_SESSION['id_karyawan'] = $u['id_karyawan'];
        $_SESSION['token'] = bin2hex(random_bytes(16));
        go('');
    }
}
go('auth/?gagal=1');
