<?php
include '../cek_login.php';
$id_jasa = (int)$_POST['id_jasa'];
$saya = (int)$_SESSION['id_user'];

$j = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id_penyedia FROM jasa WHERE id_jasa = $id_jasa AND status = 'aktif'"));
if (!$j || $j['id_penyedia'] == $saya) {
    die("Jasa tidak bisa dipesan");
}

$stmt = mysqli_prepare($koneksi, "INSERT INTO pesanan_jasa (id_jasa, id_pemesan, catatan) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, "iis", $id_jasa, $saya, $_POST['catatan']);
mysqli_stmt_execute($stmt);

pindah("pages/transaksi-admin/transaksi-saya.php?tab=jasa");
?>