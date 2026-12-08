<?php
include '../cek_login.php';
wajib_post("pages/barang/papan-request.php");

$id = isset($_POST['id_request']) ? (int)$_POST['id_request'] : 0;
$saya = (int)$_SESSION['id_user'];

$r = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id_peminta, status FROM request WHERE id_request = $id"));
if (!$r || (int)$r['id_peminta'] !== $saya || !in_array($r['status'], ['open', 'ada_tawaran'], true)) {
    die("Request tidak bisa dibatalkan.");
}

mysqli_begin_transaction($koneksi);
mysqli_query($koneksi, "UPDATE request SET status='dibatalkan' WHERE id_request = $id");
mysqli_query($koneksi, "UPDATE tawaran SET status='ditolak' WHERE id_request = $id AND status = 'diajukan'");
mysqli_commit($koneksi);

pindah("pages/barang/papan-request.php");
?>