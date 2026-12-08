<?php
include '../cek_login.php';
wajib_post("pages/barang/papan-request.php");

$id_tawaran = isset($_POST['id_tawaran']) ? (int)$_POST['id_tawaran'] : 0;
$saya = (int)$_SESSION['id_user'];

$t = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT t.*, r.id_peminta, r.status AS status_request FROM tawaran t JOIN request r ON t.id_request = r.id_request WHERE t.id_tawaran = $id_tawaran"));
if (!$t || (int)$t['id_peminta'] !== $saya || !in_array($t['status_request'], ['open', 'ada_tawaran'], true) || $t['status'] !== 'diajukan') {
    die("Tidak diizinkan.");
}

$id_request = (int)$t['id_request'];
$id_pemilik = (int)$t['id_penawar'];
$id_peminjam = (int)$t['id_peminta'];
$tenggat = $t['tenggat_usulan'];

mysqli_begin_transaction($koneksi);
mysqli_query($koneksi, "UPDATE tawaran SET status='ditolak' WHERE id_request = $id_request");
mysqli_query($koneksi, "UPDATE tawaran SET status='dipilih' WHERE id_tawaran = $id_tawaran");
mysqli_query($koneksi, "UPDATE request SET status='disepakati' WHERE id_request = $id_request");

$stmt = mysqli_prepare($koneksi, "INSERT INTO peminjaman (id_tawaran, id_pemilik, id_peminjam, tenggat) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "iiis", $id_tawaran, $id_pemilik, $id_peminjam, $tenggat);
mysqli_stmt_execute($stmt);
mysqli_commit($koneksi);

pindah("pages/transaksi-admin/transaksi-saya.php");
?>