<?php
include '../cek_login.php';
wajib_post("pages/transaksi-admin/transaksi-saya.php");

$id = isset($_POST['id_peminjaman']) ? (int)$_POST['id_peminjaman'] : 0;
$aksi = isset($_POST['aksi']) ? $_POST['aksi'] : '';
$saya = (int)$_SESSION['id_user'];

$p = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman = $id"));
if (!$p || ((int)$p['id_pemilik'] !== $saya && (int)$p['id_peminjam'] !== $saya)) {
    die("Tidak diizinkan.");
}

$id_pemilik = (int)$p['id_pemilik'];
$id_peminjam = (int)$p['id_peminjam'];
$tab = ($id_pemilik === $saya) ? 'pinjamkan' : 'pinjam';
$foto = isset($_FILES['foto']) ? simpan_foto($_FILES['foto']) : '';

mysqli_begin_transaction($koneksi);
if ($aksi === 'serahkan' && $id_pemilik === $saya && $p['status'] === 'disepakati') {
    if ($foto === '') {
        die("Foto serah terima wajib diunggah.");
    }
    mysqli_query($koneksi, "UPDATE peminjaman SET status='diserahkan', tgl_diserahkan=NOW() WHERE id_peminjaman = $id");
    $jenis = 'serah_terima';
} elseif ($aksi === 'terima' && $id_peminjam === $saya && $p['status'] === 'diserahkan') {
    mysqli_query($koneksi, "UPDATE peminjaman SET status='dipinjam' WHERE id_peminjaman = $id");
    $jenis = 'lainnya';
} elseif ($aksi === 'kembalikan' && $id_peminjam === $saya && $p['status'] === 'dipinjam') {
    if ($foto === '') {
        die("Foto pengembalian wajib diunggah.");
    }
    mysqli_query($koneksi, "UPDATE peminjaman SET status='dikembalikan', tgl_dikembalikan=NOW() WHERE id_peminjaman = $id");
    if (date('Y-m-d') > $p['tenggat']) {
        mysqli_query($koneksi, "UPDATE users SET jumlah_terlambat = jumlah_terlambat + 1, skor_kepercayaan = GREATEST(0, skor_kepercayaan - 10) WHERE id_user = $id_peminjam");
    }
    $jenis = 'pengembalian';
} elseif ($aksi === 'selesai' && $id_pemilik === $saya && $p['status'] === 'dikembalikan') {
    mysqli_query($koneksi, "UPDATE peminjaman SET status='selesai' WHERE id_peminjaman = $id");
    mysqli_query($koneksi, "UPDATE users SET skor_kepercayaan = skor_kepercayaan + 5 WHERE id_user = $id_peminjam");
    // Tandai juga request terkait menjadi selesai
    $id_tawaran = (int)$p['id_tawaran'];
    mysqli_query($koneksi, "UPDATE request SET status='selesai' WHERE id_request = (SELECT id_request FROM tawaran WHERE id_tawaran = $id_tawaran)");
    $jenis = 'lainnya';
} elseif ($aksi === 'bukti' && in_array($p['status'], ['disepakati', 'diserahkan', 'dipinjam', 'dikembalikan'], true)) {
    if ($foto === '') {
        die("Foto bukti wajib dipilih.");
    }
    $jenis = 'lainnya';
} else {
    mysqli_rollback($koneksi);
    die("Aksi tidak valid.");
}

if ($foto !== '') {
    $stmt = mysqli_prepare($koneksi, "INSERT INTO bukti_foto (id_peminjaman, id_pengunggah, jenis, file_foto) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iiss", $id, $saya, $jenis, $foto);
    mysqli_stmt_execute($stmt);
}
mysqli_commit($koneksi);

pindah("pages/transaksi-admin/transaksi-saya.php?tab=$tab");
?>