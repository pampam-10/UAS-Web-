<?php
include '../koneksi.php';
wajib_post("pages/akun/verifikasi-identitas.php");

if (!isset($_SESSION['id_daftar']) || !isset($_SESSION['otp_lolos'])) {
    pindah("pages/akun/daftar-otp.php");
}
$id = (int)$_SESSION['id_daftar'];
$nik_input = isset($_POST['nik']) ? trim($_POST['nik']) : '';

if (!isset($_POST['setuju'])) {
    die("Kamu wajib menyetujui penggunaan data KTP untuk verifikasi akun. <a href='../pages/akun/verifikasi-identitas.php'>Kembali</a>");
}
if (!preg_match('/^[0-9]{16}$/', $nik_input)) {
    die("NIK harus 16 digit angka. <a href='../pages/akun/verifikasi-identitas.php'>Kembali</a>");
}

$nik = hash('sha256', $nik_input);
$cek = mysqli_prepare($koneksi, "SELECT id_user FROM users WHERE nik = ? AND id_user <> ?");
mysqli_stmt_bind_param($cek, "si", $nik, $id);
mysqli_stmt_execute($cek);
if (mysqli_num_rows(mysqli_stmt_get_result($cek)) > 0) {
    die("NIK sudah terdaftar pada akun lain. <a href='../pages/akun/verifikasi-identitas.php'>Kembali</a>");
}

$ktp = isset($_FILES['ktp']) ? simpan_foto($_FILES['ktp']) : '';
$selfie = isset($_FILES['selfie']) ? simpan_foto($_FILES['selfie']) : '';
$ktm = isset($_FILES['ktm']) ? simpan_foto($_FILES['ktm']) : '';

if ($ktp === '' || $selfie === '') {
    die("Foto KTP dan foto selfie wajib diunggah. <a href='../pages/akun/verifikasi-identitas.php'>Kembali</a>");
}

$jenis = ($ktm !== '') ? 'mahasiswa' : 'umum';

$stmt = mysqli_prepare($koneksi, "UPDATE users SET nik=?, foto_ktp=?, foto_selfie=?, foto_ktm=?, jenis_pengguna=?, status_akun='menunggu' WHERE id_user=?");
mysqli_stmt_bind_param($stmt, "sssssi", $nik, $ktp, $selfie, $ktm, $jenis, $id);
mysqli_stmt_execute($stmt);

unset($_SESSION['id_daftar'], $_SESSION['otp_demo'], $_SESSION['otp_lolos']);
pindah("pages/akun/masuk.php?terkirim=1");
?>