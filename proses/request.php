<?php
include '../cek_login.php';

if ($_POST['tgl_sampai'] < $_POST['tgl_mulai']) {
    die("Tanggal sampai tidak boleh lebih awal dari tanggal mulai. <a href='../pages/barang/buat-request.php'>Kembali</a>");
}

$id_kategori = (int)$_POST['id_kategori'];
$cek = mysqli_query($koneksi, "SELECT id_kategori FROM kategori WHERE id_kategori = $id_kategori AND jenis = 'barang'");
if (mysqli_num_rows($cek) == 0) {
    die("Kategori tidak valid");
}

$stmt = mysqli_prepare($koneksi, "INSERT INTO request (id_peminta, id_kategori, nama_barang, deskripsi, tgl_mulai, tgl_sampai, catatan) VALUES (?, ?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "iisssss", $_SESSION['id_user'], $id_kategori, $_POST['nama_barang'], $_POST['deskripsi'], $_POST['tgl_mulai'], $_POST['tgl_sampai'], $_POST['catatan']);
mysqli_stmt_execute($stmt);

pindah("pages/barang/papan-request.php");
?>