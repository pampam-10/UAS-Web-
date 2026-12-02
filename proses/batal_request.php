<?php
include '../cek_login.php';
$id = (int)$_POST['id_request'];

$r = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id_peminta, status FROM request WHERE id_request = $id"));
if (!$r || $r['id_peminta'] != $_SESSION['id_user'] || !in_array($r['status'], ['open', 'ada_tawaran'])) {
    die("Request tidak bisa dibatalkan");
}

mysqli_query($koneksi, "UPDATE request SET status='dibatalkan' WHERE id_request = $id");
mysqli_query($koneksi, "UPDATE tawaran SET status='ditolak' WHERE id_request = $id AND status = 'diajukan'");

pindah("pages/barang/papan-request.php");
?>