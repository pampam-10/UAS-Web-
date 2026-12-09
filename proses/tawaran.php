<?php
include '../cek_login.php';
wajib_post("pages/barang/papan-request.php");

$id_request = isset($_POST['id_request']) ? (int)$_POST['id_request'] : 0;
$saya = (int)$_SESSION['id_user'];
$catatan = isset($_POST['catatan']) ? trim($_POST['catatan']) : '';
$tenggat_usulan = isset($_POST['tenggat_usulan']) ? $_POST['tenggat_usulan'] : '';

$r = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id_peminta, status FROM request WHERE id_request = $id_request"));
if (!$r || (int)$r['id_peminta'] === $saya || !in_array($r['status'], ['open', 'ada_tawaran'], true)) {
    die("Tawaran tidak bisa diajukan.");
}

$sudah = mysqli_query($koneksi, "SELECT id_tawaran FROM tawaran WHERE id_request = $id_request AND id_penawar = $saya");
if (mysqli_num_rows($sudah) > 0) {
    die("Kamu sudah mengajukan tawaran untuk request ini.");
}

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tenggat_usulan) || $tenggat_usulan < date('Y-m-d')) {
    die("Tenggat tidak boleh sebelum hari ini.");
}

$foto = isset($_FILES['foto']) ? simpan_foto($_FILES['foto']) : '';
if ($foto === '') {
    die("Foto barang wajib diunggah.");
}

mysqli_begin_transaction($koneksi);
$stmt = mysqli_prepare($koneksi, "INSERT INTO tawaran (id_request, id_penawar, foto_barang, catatan, tenggat_usulan) VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "iisss", $id_request, $saya, $foto, $catatan, $tenggat_usulan);
mysqli_stmt_execute($stmt);

mysqli_query($koneksi, "UPDATE request SET status='ada_tawaran' WHERE id_request = $id_request AND status = 'open'");
mysqli_commit($koneksi);

pindah("pages/barang/detail-request-pengguna-lain.php?id=$id_request");
?>