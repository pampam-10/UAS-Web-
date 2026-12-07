<?php
include '../koneksi.php';
if (!isset($_SESSION['id_daftar']) || !isset($_SESSION['otp_lolos'])) {
    pindah("pages/akun/daftar-otp.php");
}
$id = (int)$_SESSION['id_daftar'];

if (!preg_match('/^[0-9]{16}$/', $_POST['nik'])) {
    die("NIK harus 16 digit angka. <a href='../pages/akun/verifikasi-identitas.php'>Kembali</a>");
}

$nik = hash('sha256', $_POST['nik']);
$cek = mysqli_prepare($koneksi, "SELECT id_user FROM users WHERE nik = ? AND id_user <> ?");
mysqli_stmt_bind_param($cek, "si", $nik, $id);
mysqli_stmt_execute($cek);
if (mysqli_num_rows(mysqli_stmt_get_result($cek)) > 0) {
    die("NIK sudah terdaftar pada akun lain");
}

$ktp = simpan_foto($_FILES['ktp']);
$selfie = simpan_foto($_FILES['selfie']);
$ktm = simpan_foto($_FILES['ktm']);
$jenis = ($ktm != "") ? 'mahasiswa' : 'umum';

$stmt = mysqli_prepare($koneksi, "UPDATE users SET nik=?, foto_ktp=?, foto_selfie=?, foto_ktm=?, jenis_pengguna=?, status_akun='menunggu' WHERE id_user=?");
mysqli_stmt_bind_param($stmt, "sssssi", $nik, $ktp, $selfie, $ktm, $jenis, $id);
mysqli_stmt_execute($stmt);

unset($_SESSION['id_daftar']);
unset($_SESSION['otp_demo']);
unset($_SESSION['otp_lolos']);
echo "Data terkirim. Verifikasi diperiksa admin maksimal 1x24 jam. <a href='../pages/akun/masuk.php'>Ke halaman masuk</a>";
?>