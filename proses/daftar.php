<?php
include '../koneksi.php';

if ($_POST['password'] != $_POST['konfirmasi'] || strlen($_POST['password']) < 8) {
    die("Password minimal 8 karakter dan harus sama dengan konfirmasi. <a href='../pages/akun/daftar-otp.php'>Kembali</a>");
}

$hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
$otp = rand(100000, 999999);

$stmt = mysqli_prepare($koneksi, "INSERT INTO users (nama_lengkap, email, no_wa, password, jenis_pengguna, kode_otp) VALUES (?, ?, ?, ?, 'umum', ?)");
mysqli_stmt_bind_param($stmt, "sssss", $_POST['nama'], $_POST['email'], $_POST['no_wa'], $hash, $otp);

if (!mysqli_stmt_execute($stmt)) {
    die("Email sudah terdaftar. <a href='../pages/akun/daftar-otp.php'>Kembali</a>");
}

unset($_SESSION['otp_lolos']);
$_SESSION['id_daftar'] = mysqli_insert_id($koneksi);
$_SESSION['otp_demo'] = $otp;
pindah("pages/akun/daftar-otp.php");
?>