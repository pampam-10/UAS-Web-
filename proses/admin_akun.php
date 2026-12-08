<?php
include '../cek_admin.php';
wajib_post("pages/transaksi-admin/admin-verifikasi-akun.php");

$id = isset($_POST['id_user']) ? (int)$_POST['id_user'] : 0;
$aksi = isset($_POST['aksi']) ? $_POST['aksi'] : '';
$alasan = isset($_POST['alasan']) ? trim($_POST['alasan']) : '';

$u = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM users WHERE id_user = $id"));
if (!$u || $u['peran'] !== 'pengguna' || $u['status_akun'] !== 'menunggu') {
    die("Akun tidak ditemukan atau sudah diproses. <a href='../pages/transaksi-admin/admin-verifikasi-akun.php'>Kembali</a>");
}

$ada_kolom = mysqli_num_rows(mysqli_query($koneksi, "SHOW COLUMNS FROM users LIKE 'tgl_keputusan'")) > 0;
$tambahan = $ada_kolom ? ", tgl_keputusan = NOW()" : "";

if ($aksi === 'setuju') {
    mysqli_query($koneksi, "UPDATE users SET status_akun='disetujui', alasan_tolak=NULL, foto_ktp='', foto_selfie='', foto_ktm=''$tambahan WHERE id_user = $id");

    // Hapus file KTP & selfie setelah disetujui (kecuali file demo_*)
    foreach (['foto_ktp', 'foto_selfie', 'foto_ktm'] as $kolom) {
        if (!empty($u[$kolom])) {
            $nama_file = basename($u[$kolom]);
            if (strpos($nama_file, 'demo_') !== 0) {
                $path = __DIR__ . '/../uploads/' . $nama_file;
                if (is_file($path)) {
                    @unlink($path);
                }
            }
        }
    }
    pindah("pages/transaksi-admin/admin-verifikasi-akun.php?ok=setuju");
}

if ($aksi === 'tolak') {
    if ($alasan === '') {
        die("Alasan wajib diisi jika menolak akun. <a href='../pages/transaksi-admin/admin-verifikasi-akun.php?id=$id'>Kembali</a>");
    }
    $stmt = mysqli_prepare($koneksi, "UPDATE users SET status_akun='ditolak', alasan_tolak=?$tambahan WHERE id_user=?");
    mysqli_stmt_bind_param($stmt, "si", $alasan, $id);
    mysqli_stmt_execute($stmt);
    pindah("pages/transaksi-admin/admin-verifikasi-akun.php?ok=tolak");
}

die("Aksi tidak valid.");
?>