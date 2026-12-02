<?php
include '../cek_login.php';
$id_tawaran = (int)$_POST['id_tawaran'];

$t = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT t.*, r.id_peminta, r.status AS status_request FROM tawaran t JOIN request r ON t.id_request = r.id_request WHERE t.id_tawaran = $id_tawaran"));
if (!$t || $t['id_peminta'] != $_SESSION['id_user'] || !in_array($t['status_request'], ['open', 'ada_tawaran']) || $t['status'] != 'diajukan') {
    die("Tidak diizinkan");
}

$id_request = (int)$t['id_request'];
$id_pemilik = (int)$t['id_penawar'];
$id_peminjam = (int)$t['id_peminta'];
$tenggat = $t['tenggat_usulan'];

mysqli_query($koneksi, "UPDATE tawaran SET status='ditolak' WHERE id_request = $id_request");
mysqli_query($koneksi, "UPDATE tawaran SET status='dipilih' WHERE id_tawaran = $id_tawaran");
mysqli_query($koneksi, "UPDATE request SET status='disepakati' WHERE id_request = $id_request");
mysqli_query($koneksi, "INSERT INTO peminjaman (id_tawaran, id_pemilik, id_peminjam, tenggat) VALUES ($id_tawaran, $id_pemilik, $id_peminjam, '$tenggat')");

pindah("pages/transaksi-admin/transaksi-saya.php");
?>