<?php
include '../cek_login.php';
wajib_post("pages/transaksi-admin/transaksi-saya.php?tab=jasa");

$id = isset($_POST['id_pesanan']) ? (int)$_POST['id_pesanan'] : 0;
$aksi = isset($_POST['aksi']) ? $_POST['aksi'] : '';
$saya = (int)$_SESSION['id_user'];

$p = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT ps.*, j.id_penyedia FROM pesanan_jasa ps JOIN jasa j ON ps.id_jasa = j.id_jasa WHERE ps.id_pesanan = $id"));
if (!$p) {
    die("Pesanan tidak ditemukan.");
}

$id_penyedia = (int)$p['id_penyedia'];
if ($id_penyedia === $saya) {
    if ($aksi === 'terima' && $p['status'] === 'diajukan') {
        $status = 'diterima';
    } elseif ($aksi === 'tolak' && $p['status'] === 'diajukan') {
        $status = 'ditolak';
    } elseif ($aksi === 'kerjakan' && $p['status'] === 'diterima') {
        $status = 'dikerjakan';
    } elseif ($aksi === 'selesai' && $p['status'] === 'dikerjakan') {
        $status = 'selesai';
    } else {
        die("Aksi tidak valid.");
    }
} elseif ((int)$p['id_pemesan'] === $saya && $aksi === 'batal' && $p['status'] === 'diajukan') {
    $status = 'dibatalkan';
} else {
    die("Tidak diizinkan.");
}

$stmt = mysqli_prepare($koneksi, "UPDATE pesanan_jasa SET status=? WHERE id_pesanan=?");
mysqli_stmt_bind_param($stmt, "si", $status, $id);
mysqli_stmt_execute($stmt);

if ($status === 'selesai') {
    mysqli_query($koneksi, "UPDATE users SET skor_kepercayaan = skor_kepercayaan + 5 WHERE id_user = $id_penyedia");
}

pindah("pages/transaksi-admin/transaksi-saya.php?tab=jasa");
?>