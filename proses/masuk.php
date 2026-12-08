<?php
include '../koneksi.php';
wajib_post("pages/akun/masuk.php");

$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if ($email === '' || $password === '') {
    die("Email dan password wajib diisi. <a href='../pages/akun/masuk.php'>Kembali</a>");
}

$stmt = mysqli_prepare($koneksi, "SELECT * FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$user || !password_verify($password, $user['password'])) {
    die("Email atau password salah. <a href='../pages/akun/masuk.php'>Kembali</a>");
}

if ($user['status_akun'] === 'menunggu') {
    die("Akun masih menunggu verifikasi admin (maksimal 1x24 jam). <a href='../pages/akun/masuk.php'>Kembali</a>");
}
if ($user['status_akun'] === 'ditolak') {
    $alasan = $user['alasan_tolak'] ? " Alasan: " . h($user['alasan_tolak']) : "";
    die("Verifikasi akun ditolak admin." . $alasan . " <a href='../pages/akun/masuk.php'>Kembali</a>");
}
if ($user['status_akun'] !== 'disetujui') {
    die("Akun ini telah diblokir oleh admin. <a href='../pages/akun/masuk.php'>Kembali</a>");
}

session_regenerate_id(true);
$_SESSION['id_user'] = (int)$user['id_user'];
$_SESSION['nama'] = $user['nama_lengkap'];
$_SESSION['peran'] = $user['peran'];

if ($user['peran'] === 'admin') {
    pindah("pages/transaksi-admin/admin-verifikasi-akun.php");
}
pindah("index.php");
?>