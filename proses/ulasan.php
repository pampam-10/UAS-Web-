<?php
include '../cek_login.php';
$saya = (int)$_SESSION['id_user'];
$rating = max(1, min(5, (int)$_POST['rating']));
$id_peminjaman = isset($_POST['id_peminjaman']) ? (int)$_POST['id_peminjaman'] : 0;
$id_pesanan = isset($_POST['id_pesanan']) ? (int)$_POST['id_pesanan'] : 0;

if ($id_peminjaman > 0) {
    $p = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman = $id_peminjaman AND status = 'selesai'"));
    if (!$p || $p['id_peminjam'] != $saya) {
        die("Tidak diizinkan");
    }
    $cek = mysqli_query($koneksi, "SELECT id_ulasan FROM ulasan WHERE id_peminjaman = $id_peminjaman AND id_pemberi = $saya");
    if (mysqli_num_rows($cek) > 0) {
        die("Ulasan sudah pernah dikirim");
    }
    $stmt = mysqli_prepare($koneksi, "INSERT INTO ulasan (id_peminjaman, id_pemberi, id_penerima, rating, komentar) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iiiis", $id_peminjaman, $saya, $p['id_pemilik'], $rating, $_POST['komentar']);
    mysqli_stmt_execute($stmt);
    pindah("pages/transaksi-admin/transaksi-saya.php?tab=pinjam");
}

if ($id_pesanan > 0) {
    $ps = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT ps.*, j.id_penyedia FROM pesanan_jasa ps JOIN jasa j ON ps.id_jasa = j.id_jasa WHERE ps.id_pesanan = $id_pesanan AND ps.status = 'selesai'"));
    if (!$ps || $ps['id_pemesan'] != $saya) {
        die("Tidak diizinkan");
    }
    $cek = mysqli_query($koneksi, "SELECT id_ulasan FROM ulasan WHERE id_pesanan = $id_pesanan AND id_pemberi = $saya");
    if (mysqli_num_rows($cek) > 0) {
        die("Ulasan sudah pernah dikirim");
    }
    $stmt = mysqli_prepare($koneksi, "INSERT INTO ulasan (id_pesanan, id_pemberi, id_penerima, rating, komentar) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iiiis", $id_pesanan, $saya, $ps['id_penyedia'], $rating, $_POST['komentar']);
    mysqli_stmt_execute($stmt);
    pindah("pages/transaksi-admin/transaksi-saya.php?tab=jasa");
}

die("Data ulasan tidak lengkap");
?>