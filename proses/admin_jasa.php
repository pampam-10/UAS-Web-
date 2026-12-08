<?php
include '../cek_admin.php';
wajib_post("pages/transaksi-admin/admin-verifikasi-jasa.php");

$id = isset($_POST['id_jasa']) ? (int)$_POST['id_jasa'] : 0;
$aksi = isset($_POST['aksi']) ? $_POST['aksi'] : '';
$alasan = isset($_POST['alasan']) ? trim($_POST['alasan']) : '';

$j = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id_jasa, status FROM jasa WHERE id_jasa = $id"));
if (!$j || $j['status'] !== 'menunggu') {
    die("Jasa tidak ditemukan atau sudah diproses. <a href='../pages/transaksi-admin/admin-verifikasi-jasa.php'>Kembali</a>");
}

if ($aksi === 'setuju') {
    mysqli_query($koneksi, "UPDATE jasa SET status='aktif', alasan_tolak=NULL WHERE id_jasa = $id");
    pindah("pages/transaksi-admin/admin-verifikasi-jasa.php?ok=setuju");
}

if ($aksi === 'tolak') {
    if ($alasan === '') {
        die("Alasan wajib diisi jika menolak jasa. <a href='../pages/transaksi-admin/admin-verifikasi-jasa.php?id=$id'>Kembali</a>");
    }
    $stmt = mysqli_prepare($koneksi, "UPDATE jasa SET status='ditolak', alasan_tolak=? WHERE id_jasa=?");
    mysqli_stmt_bind_param($stmt, "si", $alasan, $id);
    mysqli_stmt_execute($stmt);
    pindah("pages/transaksi-admin/admin-verifikasi-jasa.php?ok=tolak");
}

die("Aksi tidak valid.");
?>