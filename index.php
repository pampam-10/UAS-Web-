<?php
include 'cek_login.php';

$req = mysqli_query($koneksi, "SELECT r.*, u.nama_lengkap, (SELECT COUNT(*) FROM tawaran t WHERE t.id_request = r.id_request) AS jml FROM request r JOIN users u ON r.id_peminta = u.id_user WHERE r.status IN ('open','ada_tawaran') ORDER BY r.tgl_dipasang DESC LIMIT 3");
$daftar_req = [];
while ($r = mysqli_fetch_assoc($req)) {
    $daftar_req[] = $r;
}

$jas = mysqli_query($koneksi, "SELECT j.*, u.nama_lengkap,
  (SELECT ROUND(AVG(rating), 1) FROM ulasan WHERE id_penerima = j.id_penyedia) AS rata,
  (SELECT COUNT(*) FROM ulasan WHERE id_penerima = j.id_penyedia) AS jml_ulasan,
  (SELECT file_portofolio FROM portofolio_jasa WHERE id_jasa = j.id_jasa ORDER BY id_portofolio LIMIT 1) AS sampul
  FROM jasa j JOIN users u ON j.id_penyedia = u.id_user
  WHERE j.status = 'aktif'
  ORDER BY COALESCE(rata, 0) DESC, jml_ulasan DESC LIMIT 3");
$daftar_jasa = [];
while ($j = mysqli_fetch_assoc($jas)) {
    $daftar_jasa[] = $j;
}

$akhiran = ['per project' => '', 'per jam' => '/jam', 'per hari' => '/hari'];
$menu_aktif = '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Surpin</title>
  <link href="https://fonts.googleapis.com/css?family=Inter:400,500,600,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>/assets/css/surpin.css">
</head>
<body>
<div class="halaman">
<?php include 'layout/navbar.php'; ?>

<section class="hero">
<div class="hero-teks">
<span class="chip chip-hijau">Platform pinjam barang &amp; jasa sekitar kampus</span>
<h1>Pinjam barang dan cari jasa dari orang sekitar kampus</h1>
<p class="hero-sub">Pasang kebutuhanmu di papan request, terima tawaran dari pengguna terverifikasi, lalu pilih yang paling terpercaya.</p>
<div class="hero-aksi">
<a href="<?= $base ?>/pages/barang/papan-request.php" class="tombol">Lihat Papan Request</a>
<a href="<?= $base ?>/pages/jasa-profil/katalog-jasa.php" class="tombol tombol-kedua">Cari Jasa</a>
</div>
<div class="hero-jaminan">
<span><?= ikon('perisai', 16) ?> Akun terverifikasi KTP</span>
<span><?= ikon('perisai', 16) ?> Bukti foto setiap serah terima</span>
<span><?= ikon('perisai', 16) ?> Skor kepercayaan dari riwayat transaksi</span>
</div>
</div>
<images class="hero-gambar" src="<?= $base ?>/assets/images/node-41.png" alt="Kebersamaan komunitas kampus">
</section>

<section class="bagian">
<div class="bagian-kepala"><h2>Cara Kerja</h2></div>
<div class="grid-4">
<div class="kartu kartu-kecil kartu-kerja">
<span class="nomor-bulat">1</span>
<h3>Pasang request</h3>
<p class="sub">Tulis barang yang dibutuhkan dan sampai kapan.</p>
</div>
<div class="kartu kartu-kecil kartu-kerja">
<span class="nomor-bulat">2</span>
<h3>Terima tawaran</h3>
<p class="sub">Pengguna lain menawarkan barangnya beserta foto.</p>
</div>
<div class="kartu kartu-kecil kartu-kerja">
<span class="nomor-bulat">3</span>
<h3>Pilih yang terpercaya</h3>
<p class="sub">Lihat skor kepercayaan, rating, dan riwayat.</p>
</div>
<div class="kartu kartu-kecil kartu-kerja">
<span class="nomor-bulat">4</span>
<h3>Serah terima</h3>
<p class="sub">Unggah foto bukti saat menyerahkan dan mengembalikan.</p>
</div>
</div>
</section>

<section class="bagian">
<div class="bagian-kepala">
<h2>Request Terbaru</h2>
<a href="<?= $base ?>/pages/barang/papan-request.php">Lihat semua</a>
</div>
<?php if (count($daftar_req) == 0) { ?>
<p class="sub">Belum ada request. Jadilah yang pertama membuat request.</p>
<?php } ?>
<div class="grid-3">
<?php foreach ($daftar_req as $r) {
    $tujuan = ($r['id_peminta'] == $_SESSION['id_user']) ? 'detail-request-pemilik.php' : 'detail-request-pengguna-lain.php';
?>
<a href="<?= $base ?>/pages/barang/<?= $tujuan ?>?id=<?= $r['id_request'] ?>" class="kartu-request">
<div class="kartu-atas">
<h3><?= h($r['nama_barang']) ?></h3>
<?= chip_html($r['status']) ?>
</div>
<p class="kartu-deskripsi"><?= h($r['deskripsi']) ?></p>
<div class="kartu-meta">
<span>Butuh sampai <?= tgl($r['tgl_sampai']) ?></span>
<strong><?= $r['jml'] == 0 ? 'Belum ada tawaran' : $r['jml'] . ' tawaran' ?></strong>
</div>
<div class="garis"></div>
<div class="peminta">
<span class="avatar avatar-kecil"><?= ikon('user', 16) ?></span>
<span class="tebal"><?= h($r['nama_lengkap']) ?></span>
<span class="lencana"><?= ikon('perisai', 12) ?> Terverifikasi</span>
</div>
</a>
<?php } ?>
</div>
</section>

<section class="bagian">
<div class="bagian-kepala">
<h2>Jasa Populer</h2>
<a href="<?= $base ?>/pages/jasa-profil/katalog-jasa.php">Lihat semua</a>
</div>
<?php if (count($daftar_jasa) == 0) { ?>
<p class="sub">Belum ada jasa yang aktif.</p>
<?php } ?>
<div class="grid-3">
<?php foreach ($daftar_jasa as $j) { ?>
<a href="<?= $base ?>/pages/jasa-profil/detail-jasa.php?id=<?= $j['id_jasa'] ?>" class="kartu-jasa">
<?php if ($j['sampul'] != "") { ?>
<images src="<?= $base ?>/uploads/<?= h($j['sampul']) ?>" class="sampul" alt="sampul jasa">
<?php } else { ?>
<div class="sampul sampul-kosong"><?= ikon('gambar', 32) ?></div>
<?php } ?>
<div class="kartu-jasa-isi">
<h3><?= h($j['nama_jasa']) ?></h3>
<div class="penyedia">
<span>oleh <?= h($j['nama_lengkap']) ?></span>
<span class="lencana"><?= ikon('perisai', 12) ?> Terverifikasi</span>
</div>
<div class="rating">
<?= ikon('bintang', 16) ?>
<strong><?= $j['jml_ulasan'] > 0 ? $j['rata'] : '-' ?></strong>
<span>(<?= $j['jml_ulasan'] ?> ulasan)</span>
</div>
<div class="garis"></div>
<div class="harga">
<span>Mulai dari</span>
<strong>Rp<?= number_format($j['harga_mulai'], 0, ',', '.') ?><?= $akhiran[$j['satuan']] ?></strong>
</div>
</div>
</a>
<?php } ?>
</div>
</section>

<?php include 'layout/footer.php'; ?>
</div>
</body>
</html>