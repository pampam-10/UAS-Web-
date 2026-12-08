<?php
include '../../cek_login.php';
$menu_aktif = '';
$saya = (int)$_SESSION['id_user'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : $saya;
$milik_sendiri = ($id == $saya);

$u = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM users WHERE id_user = $id AND peran = 'pengguna' AND (status_akun = 'disetujui' OR id_user = $saya)"));
if (!$u) {
    die("Pengguna tidak ditemukan");
}

$tab = isset($_GET['tab']) ? $_GET['tab'] : 'ulasan';
if (!in_array($tab, ['ulasan', 'request', 'jasa'])) {
    $tab = 'ulasan';
}

$st = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT ROUND(AVG(rating), 1) AS rata, COUNT(*) AS jml FROM ulasan WHERE id_penerima = $id"));
$selesai = jumlah($koneksi, "SELECT COUNT(*) AS jml FROM peminjaman WHERE status = 'selesai' AND (id_pemilik = $id OR id_peminjam = $id)")
  + jumlah($koneksi, "SELECT COUNT(*) AS jml FROM pesanan_jasa ps JOIN jasa j ON ps.id_jasa = j.id_jasa WHERE ps.status = 'selesai' AND (ps.id_pemesan = $id OR j.id_penyedia = $id)");
$syarat_jasa = $milik_sendiri ? "" : " AND j.status = 'aktif'";
$n_request = jumlah($koneksi, "SELECT COUNT(*) AS jml FROM request WHERE id_peminta = $id AND status <> 'dibatalkan'");
$n_jasa = jumlah($koneksi, "SELECT COUNT(*) AS jml FROM jasa j WHERE j.id_penyedia = $id" . $syarat_jasa);

function bulan_tahun($tanggal) {
    $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $t = strtotime($tanggal);
    return $bulan[(int)date('n', $t)] . ' ' . date('Y', $t);
}

$tampil_modal = isset($_GET['lapor']) && !$milik_sendiri;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($u['nama_lengkap']) ?> - Surpin</title>
  <link href="https://fonts.googleapis.com/css?family=Inter:400,500,600,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>/assets/css/surpin.css">
</head>
<body>
<div class="halaman">
<?php include '../../layout/navbar.php'; ?>
<main class="konten">

<?php if (isset($_GET['dilaporkan'])) { ?>
<div class="info biru"><?= ikon('centang', 18) ?><p>Laporanmu sudah terkirim dan akan ditinjau admin.</p></div>
<?php } ?>

<div class="profil-kepala">
<span class="avatar avatar-besar"><?= ikon('user', 20) ?></span>
<div class="profil-info">
<h1 class="profil-nama"><?= h($u['nama_lengkap']) ?></h1>
<div class="baris-lencana" style="gap:8px">
<span class="lencana"><?= ikon('perisai', 12) ?> Terverifikasi KTP</span>
<?php if ($u['jenis_pengguna'] == 'mahasiswa') { ?>
<span class="lencana"><?= ikon('topi', 12) ?> Mahasiswa</span>
<?php } ?>
</div>
<span class="sub">Bergabung sejak <?= bulan_tahun($u['tgl_daftar']) ?><?= $u['kota'] != "" ? ' · ' . h($u['kota']) : '' ?></span>
</div>
<?php if (!$milik_sendiri) { ?>
<a href="?id=<?= $id ?>&lapor=1" class="tombol tombol-kedua">Laporkan</a>
<?php } ?>
</div>

<div class="statistik statistik-4">
<div class="kartu-stat"><span>Skor kepercayaan</span><strong><?= $u['skor_kepercayaan'] ?></strong><small>Dipakai untuk rekomendasi tawaran</small></div>
<div class="kartu-stat"><span>Rating rata-rata</span><strong><?= $st['jml'] > 0 ? $st['rata'] : '-' ?></strong><small>Dari <?= $st['jml'] ?> ulasan</small></div>
<div class="kartu-stat"><span>Transaksi selesai</span><strong><?= $selesai ?></strong><small>Barang dan jasa</small></div>
<div class="kartu-stat"><span>Keterlambatan</span><strong><?= $u['jumlah_terlambat'] ?> kali</strong><small>Tercatat otomatis oleh sistem</small></div>
</div>

<div class="tab-baris">
<a href="?id=<?= $id ?>&tab=ulasan" class="tab <?= $tab == 'ulasan' ? 'aktif' : '' ?>">Ulasan (<?= $st['jml'] ?>)</a>
<a href="?id=<?= $id ?>&tab=request" class="tab <?= $tab == 'request' ? 'aktif' : '' ?>">Request (<?= $n_request ?>)</a>
<a href="?id=<?= $id ?>&tab=jasa" class="tab <?= $tab == 'jasa' ? 'aktif' : '' ?>">Jasa (<?= $n_jasa ?>)</a>
</div>

<?php if ($tab == 'ulasan') {
    $ulasan = mysqli_query($koneksi, "SELECT l.*, p.nama_lengkap FROM ulasan l JOIN users p ON l.id_pemberi = p.id_user WHERE l.id_penerima = $id ORDER BY l.tgl_ulasan DESC");
?>
<div>
<?php if ($st['jml'] == 0) { ?>
<p class="sub">Belum ada ulasan.</p>
<?php } ?>
<?php while ($l = mysqli_fetch_assoc($ulasan)) { ?>
<div class="ulasan">
<span class="avatar"><?= ikon('user', 20) ?></span>
<div class="ulasan-isi">
<div class="baris-ulasan">
<strong><?= h($l['nama_lengkap']) ?></strong>
<div class="rating"><?= ikon('bintang', 16) ?><strong><?= number_format($l['rating'], 1) ?></strong></div>
<span class="kecil"><?= tgl($l['tgl_ulasan']) ?></span>
</div>
<p><?= h($l['komentar']) ?></p>
</div>
</div>
<?php } ?>
</div>
<?php } ?>

<?php if ($tab == 'request') {
    $q = mysqli_query($koneksi, "SELECT r.*, u.nama_lengkap, (SELECT COUNT(*) FROM tawaran t WHERE t.id_request = r.id_request) AS jml FROM request r JOIN users u ON r.id_peminta = u.id_user WHERE r.id_peminta = $id AND r.status <> 'dibatalkan' ORDER BY r.tgl_dipasang DESC");
?>
<?php if ($n_request == 0) { ?>
<p class="sub">Belum ada request.</p>
<?php } ?>
<div class="grid-3">
<?php while ($r = mysqli_fetch_assoc($q)) { include '../../layout/kartu_request.php'; } ?>
</div>
<?php } ?>

<?php if ($tab == 'jasa') {
    $q = mysqli_query($koneksi, "SELECT j.*, u.nama_lengkap,
      (SELECT ROUND(AVG(rating), 1) FROM ulasan WHERE id_penerima = j.id_penyedia) AS rata,
      (SELECT COUNT(*) FROM ulasan WHERE id_penerima = j.id_penyedia) AS jml_ulasan,
      (SELECT file_portofolio FROM portofolio_jasa WHERE id_jasa = j.id_jasa ORDER BY id_portofolio LIMIT 1) AS sampul
      FROM jasa j JOIN users u ON j.id_penyedia = u.id_user
      WHERE j.id_penyedia = $id $syarat_jasa ORDER BY j.id_jasa DESC");
?>
<?php if ($n_jasa == 0) { ?>
<p class="sub">Belum ada jasa.</p>
<?php } ?>
<div class="grid-3">
<?php while ($j = mysqli_fetch_assoc($q)) { include '../../layout/kartu_jasa.php'; } ?>
</div>
<?php } ?>

</main>
<?php include '../../layout/footer.php'; ?>

<?php if ($tampil_modal) { ?>
<a href="?id=<?= $id ?>" class="lapisan"></a>
<div class="modal">
<div class="modal-kepala">
<h2>Laporkan <?= h($u['nama_lengkap']) ?></h2>
<a href="?id=<?= $id ?>" title="Tutup"><?= ikon('silang', 20) ?></a>
</div>
<form method="post" action="<?= $base ?>/proses/laporan.php" class="form" style="gap:16px">
<input type="hidden" name="jenis" value="laporan_pengguna">
<input type="hidden" name="id_terlapor" value="<?= $id ?>">
<input type="hidden" name="id_peminjaman" value="0">
<div class="kolom">
<label>Alasan laporan</label>
<textarea name="alasan" class="isian" placeholder="Jelaskan apa yang terjadi" required></textarea>
</div>
<div class="tombol-baris">
<a href="?id=<?= $id ?>" class="tombol tombol-kedua">Batal</a>
<button type="submit" class="tombol">Kirim Laporan</button>
</div>
</form>
</div>
<?php } ?>

</div>
</body>
</html>