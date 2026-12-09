<?php
include '../koneksi.php';
wajib_post("pages/akun/daftar-otp.php");

$nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$no_wa = isset($_POST['no_wa']) ? preg_replace('/[^0-9]/', '', $_POST['no_wa']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$konfirmasi = isset($_POST['konfirmasi']) ? $_POST['konfirmasi'] : '';

if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Nama lengkap dan format email harus valid. <a href='../pages/akun/daftar-otp.php'>Kembali</a>");
}
if (strlen($no_wa) < 10 || strlen($no_wa) > 15) {
    die("Nomor WhatsApp harus berisi 10 sampai 15 digit angka. <a href='../pages/akun/daftar-otp.php'>Kembali</a>");
}
if ($password !== $konfirmasi || strlen($password) < 8) {
    die("Password minimal 8 karakter dan harus sama dengan konfirmasi. <a href='../pages/akun/daftar-otp.php'>Kembali</a>");
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$otp = (string)random_int(100000, 999999);

// Cek apakah email sudah pernah dipakai tapi pendaftarannya belum selesai upload KTP
$cek = mysqli_prepare($koneksi, "SELECT id_user, status_akun, foto_ktp FROM users WHERE email = ?");
mysqli_stmt_bind_param($cek, "s", $email);
mysqli_stmt_execute($cek);
$lama = mysqli_fetch_assoc(mysqli_stmt_get_result($cek));

if ($lama) {
    if ($lama['status_akun'] === 'menunggu' && empty($lama['foto_ktp'])) {
        $id_daftar = (int)$lama['id_user'];
        $upd = mysqli_prepare($koneksi, "UPDATE users SET nama_lengkap=?, no_wa=?, password=?, kode_otp=?, otp_kadaluarsa=DATE_ADD(NOW(), INTERVAL 10 MINUTE) WHERE id_user=?");
        mysqli_stmt_bind_param($upd, "ssssi", $nama, $no_wa, $hash, $otp, $id_daftar);
        mysqli_stmt_execute($upd);
    } else {
        die("Email sudah terdaftar. <a href='../pages/akun/daftar-otp.php'>Kembali</a>");
    }
} else {
    $stmt = mysqli_prepare($koneksi, "INSERT INTO users (nama_lengkap, email, no_wa, password, jenis_pengguna, kode_otp, otp_kadaluarsa) VALUES (?, ?, ?, ?, 'umum', ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE))");
    mysqli_stmt_bind_param($stmt, "sssss", $nama, $email, $no_wa, $hash, $otp);
    if (!mysqli_stmt_execute($stmt)) {
        die("Gagal mendaftarkan akun. <a href='../pages/akun/daftar-otp.php'>Kembali</a>");
    }
    $id_daftar = (int)mysqli_insert_id($koneksi);
}

unset($_SESSION['otp_lolos']);
$_SESSION['id_daftar'] = $id_daftar;
$_SESSION['otp_demo'] = $otp;
pindah("pages/akun/daftar-otp.php");
?>