<?php
include '../cek_admin.php';
wajib_post("pages/transaksi-admin/admin-laporan-sengketa.php");

$id = isset($_POST['id_laporan']) ? (int)$_POST['id_laporan'] : 0;
$keputusan = isset($_POST['keputusan']) ? $_POST['keputusan'] : '';
$catatan = isset($_POST['catatan_admin']) ? trim($_POST['catatan_admin']) : '';

if (!in_array($keputusan, ['selesaikan', 'peringatan', 'blokir'], true)) {
    die("Keputusan tidak valid.");
}
if ($catatan === '') {
    die("Catatan keputusan wajib diisi. <a href='../pages/transaksi-admin/admin-laporan-sengketa.php'>Kembali</a>");
}

$l = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT l.*, u.peran AS peran_terlapor FROM laporan l JOIN users u ON l.id_terlapor = u.id_user WHERE l.id_laporan = $id"));
if (!$l) {
    die("Laporan tidak ditemukan.");
}
if ($l['status'] === 'selesai') {
    die("Laporan sudah diselesaikan.");
}
if ($l['peran_terlapor'] === 'admin') {
    die("Akun admin tidak bisa ditindak dari halaman ini.");
}

$id_terlapor = (int)$l['id_terlapor'];

mysqli_begin_transaction($koneksi);
$stmt = mysqli_prepare($koneksi, "UPDATE laporan SET status='selesai', keputusan=?, catatan_admin=? WHERE id_laporan=?");
mysqli_stmt_bind_param($stmt, "ssi", $keputusan, $catatan, $id);
mysqli_stmt_execute($stmt);

if ($l['jenis'] === 'sengketa' && $l['id_peminjaman']) {
    $id_peminjaman = (int)$l['id_peminjaman'];
    mysqli_query($koneksi, "UPDATE peminjaman SET status='selesai' WHERE id_peminjaman = $id_peminjaman AND status = 'sengketa'");
}

if ($keputusan === 'peringatan') {
    mysqli_query($koneksi, "UPDATE users SET skor_kepercayaan = GREATEST(0, skor_kepercayaan - 10) WHERE id_user = $id_terlapor");
} elseif ($keputusan === 'blokir') {
    mysqli_query($koneksi, "UPDATE users SET status_akun='diblokir' WHERE id_user = $id_terlapor");
}
mysqli_commit($koneksi);

pindah("pages/transaksi-admin/admin-laporan-sengketa.php?tab=selesai&ok=1");
?>