<?php
include '../cek_login.php';
$id = (int)$_POST['id_pesanan'];
$aksi = $_POST['aksi'];
$saya = (int)$_SESSION['id_user'];

$p = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT ps.*, j.id_penyedia FROM pesanan_jasa ps JOIN jasa j ON ps.id_jasa = j.id_jasa WHERE ps.id_pesanan = $id"));
if (!$p) {
    die("Pesanan tidak ditemukan");
}

if ($p['id_penyedia'] == $saya) {
    if ($aksi == 'terima' && $p['status'] == 'diajukan') {
        $status = 'diterima';
    } elseif ($aksi == 'tolak' && $p['status'] == 'diajukan') {
        $status = 'ditolak';
    } elseif ($aksi == 'kerjakan' && $p['status'] == 'diterima') {
        $status = 'dikerjakan';
    } elseif ($aksi == 'selesai' && $p['status'] == 'dikerjakan') {
        $status = 'selesai';
    } else {
        die("Aksi tidak valid");
    }
} elseif ($p['id_pemesan'] == $saya && $aksi == 'batal' && $p['status'] == 'diajukan') {
    $status = 'dibatalkan';
} else {
    die("Tidak diizinkan");
}

mysqli_query($koneksi, "UPDATE pesanan_jasa SET status='$status' WHERE id_pesanan = $id");
pindah("pages/transaksi-admin/transaksi-saya.php?tab=jasa");
?>