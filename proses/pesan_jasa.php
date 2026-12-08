<?php
include '../cek_login.php';
wajib_post("pages/jasa-profil/katalog-jasa.php");

$id_jasa = isset($_POST['id_jasa']) ? (int)$_POST['id_jasa'] : 0;
$saya = (int)$_SESSION['id_user'];
$catatan = isset($_POST['catatan']) ? trim($_POST['catatan']) : '';

if ($catatan === '') {
    die("Catatan kebutuhan wajib diisi.");
}

$j = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id_penyedia FROM jasa WHERE id_jasa = $id_jasa AND status = 'aktif'"));
if (!$j || (int)$j['id_penyedia'] === $saya) {
    die("Jasa tidak bisa dipesan.");
}

$stmt = mysqli_prepare($koneksi, "INSERT INTO pesanan_jasa (id_jasa, id_pemesan, catatan) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, "iis", $id_jasa, $saya, $catatan);
mysqli_stmt_execute($stmt);

pindah("pages/transaksi-admin/transaksi-saya.php?tab=jasa");
?>