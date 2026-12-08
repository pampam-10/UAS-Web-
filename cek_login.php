<?php
include_once __DIR__ . '/koneksi.php';
if (!isset($_SESSION['id_user'])) {
    pindah("pages/akun/masuk.php");
}

$id_cek = (int)$_SESSION['id_user'];
$akun_aktif = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT nama_lengkap, peran, status_akun FROM users WHERE id_user = $id_cek"));
if (!$akun_aktif || $akun_aktif['status_akun'] !== 'disetujui') {
    $_SESSION = [];
    session_destroy();
    pindah("pages/akun/masuk.php");
}
$_SESSION['nama'] = $akun_aktif['nama_lengkap'];
$_SESSION['peran'] = $akun_aktif['peran'];
?>