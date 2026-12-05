<?php
include '../cek_login.php';
$saya = (int)$_SESSION['id_user'];
$jenis = ($_POST['jenis'] == 'sengketa') ? 'sengketa' : 'laporan_pengguna';
$alasan = trim($_POST['alasan']);
if ($alasan == "") {
    die("Alasan wajib diisi");
}

if ($jenis == 'sengketa') {
    $id_peminjaman = (int)$_POST['id_peminjaman'];
    $p = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman = $id_peminjaman"));
    if (!$p || ($p['id_pemilik'] != $saya && $p['id_peminjam'] != $saya) || !in_array($p['status'], ['diserahkan', 'dipinjam', 'dikembalikan'])) {
        die("Komplain tidak bisa diajukan");
    }
    $id_terlapor = ($p['id_pemilik'] == $saya) ? (int)$p['id_peminjam'] : (int)$p['id_pemilik'];

    $stmt = mysqli_prepare($koneksi, "INSERT INTO laporan (id_pelapor, id_terlapor, id_peminjaman, jenis, alasan) VALUES (?, ?, ?, 'sengketa', ?)");
    mysqli_stmt_bind_param($stmt, "iiis", $saya, $id_terlapor, $id_peminjaman, $alasan);
    mysqli_stmt_execute($stmt);

    mysqli_query($koneksi, "UPDATE peminjaman SET status='sengketa' WHERE id_peminjaman = $id_peminjaman");
    pindah("pages/transaksi-admin/transaksi-saya.php");
}

$id_terlapor = (int)$_POST['id_terlapor'];
if ($id_terlapor == $saya) {
    die("Tidak bisa melaporkan diri sendiri");
}

$stmt = mysqli_prepare($koneksi, "INSERT INTO laporan (id_pelapor, id_terlapor, jenis, alasan) VALUES (?, ?, 'laporan_pengguna', ?)");
mysqli_stmt_bind_param($stmt, "iis", $saya, $id_terlapor, $alasan);
mysqli_stmt_execute($stmt);

pindah("pages/jasa-profil/profil-pengguna.php?id=$id_terlapor&dilaporkan=1");
?>