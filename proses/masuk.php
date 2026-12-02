<?php
include '../koneksi.php';

$stmt = mysqli_prepare($koneksi, "SELECT * FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $_POST['email']);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$user || !password_verify($_POST['password'], $user['password'])) {
    die("Email atau password salah. <a href='../pages/akun/masuk.php'>Kembali</a>");
}
if ($user['status_akun'] != 'disetujui') {
    die("Akun belum disetujui admin atau sudah diblokir. <a href='../pages/akun/masuk.php'>Kembali</a>");
}

session_regenerate_id(true);
$_SESSION['id_user'] = $user['id_user'];
$_SESSION['nama'] = $user['nama_lengkap'];
$_SESSION['peran'] = $user['peran'];

if ($user['peran'] == 'admin') {
    pindah("pages/transaksi-admin/admin-verifikasi-akun.php");
}
pindah("index.php");
?>