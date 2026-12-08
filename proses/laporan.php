<?php
include '../cek_login.php';
wajib_post("index.php");

$saya = (int)$_SESSION['id_user'];
$jenis = (isset($_POST['jenis']) && $_POST['jenis'] === 'sengketa') ? 'sengketa' : 'laporan_pengguna';
$alasan = isset($_POST['alasan']) ? trim($_POST['alasan']) : '';

if ($alasan === '') {
    die("Alasan wajib diisi.");
}

if ($jenis === 'sengketa') {
    $id_peminjaman = isset($_POST['id_peminjaman']) ? (int)$_POST['id_peminjaman'] : 0;
    $p = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman = $id_peminjaman"));
    if (!$p || ((int)$p['id_pemilik'] !== $saya && (int)$p['id_peminjam'] !== $saya) || !in_array($p['status'], ['diserahkan', 'dipinjam', 'dikembalikan'], true)) {
        die("Komplain tidak bisa diajukan.");
    }
    $id_terlapor = ((int)$p['id_pemilik'] === $saya) ? (int)$p['id_peminjam'] : (int)$p['id_pemilik'];

    mysqli_begin_transaction($koneksi);
    $stmt = mysqli_prepare($koneksi, "INSERT INTO laporan (id_pelapor, id_terlapor, id_peminjaman, jenis, alasan) VALUES (?, ?, ?, 'sengketa', ?)");
    mysqli_stmt_bind_param($stmt, "iiis", $saya, $id_terlapor, $id_peminjaman, $alasan);
    mysqli_stmt_execute($stmt);

    mysqli_query($koneksi, "UPDATE peminjaman SET status='sengketa' WHERE id_peminjaman = $id_peminjaman");
    mysqli_commit($koneksi);

    $tab = ((int)$p['id_pemilik'] === $saya) ? 'pinjamkan' : 'pinjam';
    pindah("pages/transaksi-admin/transaksi-saya.php?tab=$tab");
}

$id_terlapor = isset($_POST['id_terlapor']) ? (int)$_POST['id_terlapor'] : 0;
if ($id_terlapor <= 0 || $id_terlapor === $saya) {
    die("Pengguna yang dilaporkan tidak valid.");
}
$target = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT peran FROM users WHERE id_user = $id_terlapor"));
if (!$target || $target['peran'] !== 'pengguna') {
    die("Pengguna tidak ditemukan.");
}

$stmt = mysqli_prepare($koneksi, "INSERT INTO laporan (id_pelapor, id_terlapor, jenis, alasan) VALUES (?, ?, 'laporan_pengguna', ?)");
mysqli_stmt_bind_param($stmt, "iis", $saya, $id_terlapor, $alasan);
mysqli_stmt_execute($stmt);

pindah("pages/jasa-profil/profil-pengguna.php?id=$id_terlapor&dilaporkan=1");
?>