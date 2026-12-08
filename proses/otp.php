<?php
include '../koneksi.php';
wajib_post("pages/akun/daftar-otp.php");

if (!isset($_SESSION['id_daftar']) || !isset($_POST['otp']) || !is_array($_POST['otp'])) {
    pindah("pages/akun/daftar-otp.php");
}

$id_daftar = (int)$_SESSION['id_daftar'];
$kode = preg_replace('/[^0-9]/', '', implode('', $_POST['otp']));

$stmt = mysqli_prepare($koneksi, "SELECT id_user, otp_kadaluarsa FROM users WHERE id_user = ? AND kode_otp = ?");
mysqli_stmt_bind_param($stmt, "is", $id_daftar, $kode);
mysqli_stmt_execute($stmt);
$u = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if ($u) {
    if (!empty($u['otp_kadaluarsa']) && strtotime($u['otp_kadaluarsa']) < time()) {
        unset($_SESSION['id_daftar'], $_SESSION['otp_demo']);
        die("Kode OTP sudah kedaluwarsa, silakan daftar ulang. <a href='../pages/akun/daftar-otp.php'>Kembali</a>");
    }
    mysqli_query($koneksi, "UPDATE users SET kode_otp = NULL, otp_kadaluarsa = NULL WHERE id_user = $id_daftar");
    $_SESSION['otp_lolos'] = true;
    pindah("pages/akun/verifikasi-identitas.php");
}

die("Kode OTP salah. <a href='../pages/akun/daftar-otp.php'>Kembali</a>");
?>