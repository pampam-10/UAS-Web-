<?php
include '../koneksi.php';
if (!isset($_SESSION['id_daftar'])) {
    pindah("pages/akun/daftar-otp.php");
}

$stmt = mysqli_prepare($koneksi, "SELECT id_user FROM users WHERE id_user = ? AND kode_otp = ?");
mysqli_stmt_bind_param($stmt, "is", $_SESSION['id_daftar'], $_POST['otp']);
mysqli_stmt_execute($stmt);

if (mysqli_num_rows(mysqli_stmt_get_result($stmt)) == 1) {
    $_SESSION['otp_lolos'] = true;
    pindah("pages/akun/verifikasi-identitas.php");
}

die("Kode OTP salah. <a href='../pages/akun/daftar-otp.php'>Kembali</a>");
?>