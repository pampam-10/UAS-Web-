<?php
include '../cek_login.php';
$id_request = (int)$_POST['id_request'];
$saya = (int)$_SESSION['id_user'];

$r = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id_peminta, status FROM request WHERE id_request = $id_request"));
if (!$r || $r['id_peminta'] == $saya || !in_array($r['status'], ['open', 'ada_tawaran'])) {
    die("Tawaran tidak bisa diajukan");
}

$sudah = mysqli_query($koneksi, "SELECT id_tawaran FROM tawaran WHERE id_request = $id_request AND id_penawar = $saya");
if (mysqli_num_rows($sudah) > 0) {
    die("Kamu sudah mengajukan tawaran untuk request ini");
}

if ($_POST['tenggat_usulan'] < date('Y-m-d')) {
    die("Tenggat tidak boleh sebelum hari ini");
}

$foto = simpan_foto($_FILES['foto']);

$stmt = mysqli_prepare($koneksi, "INSERT INTO tawaran (id_request, id_penawar, foto_barang, catatan, tenggat_usulan) VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "iisss", $id_request, $saya, $foto, $_POST['catatan'], $_POST['tenggat_usulan']);
mysqli_stmt_execute($stmt);

mysqli_query($koneksi, "UPDATE request SET status='ada_tawaran' WHERE id_request = $id_request AND status = 'open'");
pindah("pages/barang/detail-request-pengguna-lain.php?id=$id_request");
?>