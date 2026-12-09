<?php
include '../cek_login.php';
wajib_post("pages/barang/buat-request.php");

$saya = (int)$_SESSION['id_user'];
$id_kategori = isset($_POST['id_kategori']) ? (int)$_POST['id_kategori'] : 0;
$nama_barang = isset($_POST['nama_barang']) ? trim($_POST['nama_barang']) : '';
$deskripsi = isset($_POST['deskripsi']) ? trim($_POST['deskripsi']) : '';
$tgl_mulai = isset($_POST['tgl_mulai']) ? $_POST['tgl_mulai'] : '';
$tgl_sampai = isset($_POST['tgl_sampai']) ? $_POST['tgl_sampai'] : '';
$catatan = isset($_POST['catatan']) ? trim($_POST['catatan']) : '';

if ($nama_barang === '' || $deskripsi === '') {
    die("Nama barang dan deskripsi wajib diisi. <a href='../pages/barang/buat-request.php'>Kembali</a>");
}
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl_mulai) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl_sampai) || $tgl_sampai < $tgl_mulai) {
    die("Tanggal peminjaman tidak valid atau tanggal sampai lebih awal dari tanggal mulai. <a href='../pages/barang/buat-request.php'>Kembali</a>");
}

$cek = mysqli_query($koneksi, "SELECT id_kategori FROM kategori WHERE id_kategori = $id_kategori AND jenis = 'barang'");
if (mysqli_num_rows($cek) === 0) {
    die("Kategori tidak valid.");
}

if (isset($_POST['id_request']) && $_POST['id_request'] !== '') {
    $id = (int)$_POST['id_request'];
    $r = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id_peminta, status FROM request WHERE id_request = $id"));
    if (!$r || (int)$r['id_peminta'] !== $saya || !in_array($r['status'], ['open', 'ada_tawaran'], true)) {
        die("Request tidak bisa diubah.");
    }
    $stmt = mysqli_prepare($koneksi, "UPDATE request SET id_kategori=?, nama_barang=?, deskripsi=?, tgl_mulai=?, tgl_sampai=?, catatan=? WHERE id_request=?");
    mysqli_stmt_bind_param($stmt, "isssssi", $id_kategori, $nama_barang, $deskripsi, $tgl_mulai, $tgl_sampai, $catatan, $id);
    mysqli_stmt_execute($stmt);
    pindah("pages/barang/detail-request-pemilik.php?id=$id");
}

if ($tgl_mulai < date('Y-m-d')) {
    die("Tanggal mulai tidak boleh sebelum hari ini. <a href='../pages/barang/buat-request.php'>Kembali</a>");
}

$stmt = mysqli_prepare($koneksi, "INSERT INTO request (id_peminta, id_kategori, nama_barang, deskripsi, tgl_mulai, tgl_sampai, catatan) VALUES (?, ?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "iisssss", $saya, $id_kategori, $nama_barang, $deskripsi, $tgl_mulai, $tgl_sampai, $catatan);
mysqli_stmt_execute($stmt);

pindah("pages/barang/papan-request.php");
?>