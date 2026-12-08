<?php
include '../cek_login.php';
$id = (int)$_POST['id_peminjaman'];
$aksi = $_POST['aksi'];
$saya = (int)$_SESSION['id_user'];

$p = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman = $id"));
if (!$p || ($p['id_pemilik'] != $saya && $p['id_peminjam'] != $saya)) {
    die("Tidak diizinkan");
}

$tab = ($p['id_pemilik'] == $saya) ? 'pinjamkan' : 'pinjam';
$id_peminjam = (int)$p['id_peminjam'];
$foto = isset($_FILES['foto']) ? simpan_foto($_FILES['foto']) : "";

if ($aksi == 'serahkan' && $p['id_pemilik'] == $saya && $p['status'] == 'disepakati') {
    if ($foto == "") {
        die("Foto serah terima wajib diunggah");
    }
    mysqli_query($koneksi, "UPDATE peminjaman SET status='diserahkan', tgl_diserahkan=NOW() WHERE id_peminjaman = $id");
    $jenis = 'serah_terima';
} elseif ($aksi == 'terima' && $p['id_peminjam'] == $saya && $p['status'] == 'diserahkan') {
    mysqli_query($koneksi, "UPDATE peminjaman SET status='dipinjam' WHERE id_peminjaman = $id");
    $jenis = 'lainnya';
} elseif ($aksi == 'kembalikan' && $p['id_peminjam'] == $saya && $p['status'] == 'dipinjam') {
    if ($foto == "") {
        die("Foto pengembalian wajib diunggah");
    }
    mysqli_query($koneksi, "UPDATE peminjaman SET status='dikembalikan', tgl_dikembalikan=NOW() WHERE id_peminjaman = $id");
    if (date('Y-m-d') > $p['tenggat']) {
        mysqli_query($koneksi, "UPDATE users SET jumlah_terlambat = jumlah_terlambat + 1, skor_kepercayaan = skor_kepercayaan - 10 WHERE id_user = $id_peminjam");
    }
    $jenis = 'pengembalian';
} elseif ($aksi == 'selesai' && $p['id_pemilik'] == $saya && $p['status'] == 'dikembalikan') {
    mysqli_query($koneksi, "UPDATE peminjaman SET status='selesai' WHERE id_peminjaman = $id");
    mysqli_query($koneksi, "UPDATE users SET skor_kepercayaan = skor_kepercayaan + 5 WHERE id_user = $id_peminjam");
    $jenis = 'lainnya';
} elseif ($aksi == 'bukti' && in_array($p['status'], ['disepakati', 'diserahkan', 'dipinjam', 'dikembalikan'])) {
    if ($foto == "") {
        die("Foto bukti wajib dipilih");
    }
    $jenis = 'lainnya';
} else {
    die("Aksi tidak valid");
}

if ($foto != "") {
    mysqli_query($koneksi, "INSERT INTO bukti_foto (id_peminjaman, id_pengunggah, jenis, file_foto) VALUES ($id, $saya, '$jenis', '$foto')");
}

pindah("pages/transaksi-admin/transaksi-saya.php?tab=$tab");
?>