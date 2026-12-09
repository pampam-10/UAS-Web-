<?php
include '../../cek_login.php';
$menu_aktif = 'request';
$id = (int)$_GET['id'];
$saya = (int)$_SESSION['id_user'];

$r = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT r.*, k.nama_kategori, u.nama_lengkap,
  (SELECT foto_barang FROM tawaran WHERE id_request = r.id_request AND foto_barang <> '' ORDER BY (status = 'dipilih') DESC, id_tawaran ASC LIMIT 1) AS foto_barang
  FROM request r JOIN users u ON r.id_peminta = u.id_user JOIN kategori k ON r.id_kategori = k.id_kategori WHERE r.id_request = $id"));
if (!$r) {
    die("Request tidak ditemukan");
}
if ($r['id_peminta'] != $saya) {
    pindah("pages/barang/detail-request-pengguna-lain.php?id=$id");
}

$tawaran = mysqli_query($koneksi, "SELECT t.*, u.nama_lengkap, u.skor_kepercayaan, u.jumlah_terlambat,
  (SELECT ROUND(AVG(rating), 1) FROM ulasan WHERE id_penerima = u.id_user) AS rata,
  (SELECT COUNT(*) FROM ulasan WHERE id_penerima = u.id_user) AS jml_ulasan,
  (SELECT COUNT(*) FROM peminjaman WHERE status = 'selesai' AND (id_pemilik = u.id_user OR id_peminjam = u.id_user)) AS jml_selesai
  FROM tawaran t JOIN users u ON t.id_penawar = u.id_user
  WHERE t.id_request = $id ORDER BY u.skor_kepercayaan DESC");
$daftar = [];
while ($t = mysqli_fetch_assoc($tawaran)) {
    $daftar[] = $t;
}
$masih_buka = in_array($r['status'], ['open', 'ada_tawaran']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($r['nama_barang']) ?> - Surpin</title>
  <link href="https://fonts.googleapis.com/css?family=Inter:400,500,600,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>/assets/css/surpin.css">
</head>
<body>
<div class="halaman">
<?php include '../../layout/navbar.php'; ?>
<main class="konten">

<div class="jejak">
<a href="papan-request.php">Papan Request</a>
<span>/</span>
<span><?= h($r['nama_barang']) ?></span>
</div>

<div class="dua-kolom">

<div class="kartu kartu-detail">
<div><?= chip_html($r['status']) ?></div>
<h1 class="judul-kartu-detail"><?= h($r['nama_barang']) ?></h1>
<p style="line-height:1.5"><?= h($r['deskripsi']) ?></p>
<?php if (!empty($r['foto_barang'])) { ?>
<img src="<?= $base ?>/uploads/<?= h($r['foto_barang']) ?>" class="detail-foto" alt="<?= h($r['nama_barang']) ?>">
<?php } else { ?>
<div class="detail-foto sampul-kosong"><?= ikon('gambar', 36) ?></div>
<?php } ?>
<div class="garis"></div>
<div class="baris-info"><span>Kategori</span><span><?= h($r['nama_kategori']) ?></span></div>
<div class="baris-info"><span>Dibutuhkan sampai</span><span><?= tgl($r['tgl_sampai']) ?></span></div>
<div class="baris-info"><span>Dipasang</span><span><?= tgl($r['tgl_dipasang']) ?></span></div>
<div class="baris-info"><span>Jumlah tawaran</span><span><?= count($daftar) ?></span></div>
<?php if ($r['catatan'] != "") { ?>
<div class="baris-info"><span>Catatan</span><span><?= h($r['catatan']) ?></span></div>
<?php } ?>
<div class="garis"></div>
<div class="peminta-besar">
<span class="avatar"><?= ikon('user', 20) ?></span>
<div class="tumpuk" style="gap:2px">
<div class="baris-nama">
<strong><?= h($r['nama_lengkap']) ?></strong>
<span class="lencana"><?= ikon('perisai', 12) ?> Terverifikasi</span>
</div>
<span class="kecil">Kamu (pemilik request)</span>
</div>
</div>
<?php if ($masih_buka) { ?>
<div class="dua-tombol">
<a href="buat-request.php?edit=<?= $id ?>" class="tombol tombol-kedua">Edit Request</a>
<form method="post" action="<?= $base ?>/proses/batal_request.php" onsubmit="return confirm('Batalkan request ini? Semua tawaran akan ditolak.')">
<input type="hidden" name="id_request" value="<?= $id ?>">
<button type="submit" class="tombol tombol-kedua">Batalkan</button>
</form>
</div>
<?php } ?>
<?php if ($r['status'] == 'disepakati') { ?>
<a href="<?= $base ?>/pages/transaksi-admin/transaksi-saya.php" class="tautan-garis">Lihat di Transaksi Saya</a>
<?php } ?>
</div>

<div class="tumpuk">
<div class="baris-antara">
<h2 class="judul-bagian">Tawaran Masuk (<?= count($daftar) ?>)</h2>
<span class="sub">Diurutkan berdasarkan skor kepercayaan</span>
</div>

<?php if (count($daftar) == 0) { ?>
<p class="sub">Belum ada tawaran masuk.</p>
<?php } ?>

<?php foreach ($daftar as $no => $x) {
    $rekomendasi = ($no == 0 && $x['status'] == 'diajukan' && $masih_buka);
?>
<div class="kartu-tawaran <?= $rekomendasi ? 'unggulan' : '' ?>">
<?php if ($x['foto_barang'] != "") { ?>
<img src="<?= $base ?>/uploads/<?= h($x['foto_barang']) ?>" class="tawaran-foto" alt="foto barang">
<?php } else { ?>
<div class="tawaran-foto sampul-kosong"><?= ikon('gambar', 32) ?></div>
<?php } ?>
<div class="tawaran-isi">
<div class="baris-lencana">
<strong class="nama-tawaran"><?= h($x['nama_lengkap']) ?></strong>
<span class="lencana"><?= ikon('perisai', 12) ?> Terverifikasi</span>
<?php if ($rekomendasi) { ?>
<span class="lencana lencana-rekomendasi"><?= ikon('bintang', 12) ?> Direkomendasikan</span>
<?php } ?>
<?php if ($x['status'] == 'dipilih') { ?>
<span class="chip chip-hijau">DIPILIH</span>
<?php } elseif ($x['status'] == 'ditolak') { ?>
<span class="chip chip-merah">DITOLAK</span>
<?php } ?>
</div>
<div class="baris-skor">
<strong>Skor kepercayaan <?= $x['skor_kepercayaan'] ?></strong>
<div class="rating">
<?= ikon('bintang', 16) ?>
<strong><?= $x['jml_ulasan'] > 0 ? $x['rata'] : '-' ?></strong>
<span>(<?= $x['jml_ulasan'] ?> ulasan)</span>
</div>
<span class="kecil"><?= $x['jml_selesai'] ?> transaksi selesai · <?= $x['jumlah_terlambat'] == 0 ? 'tidak pernah terlambat' : $x['jumlah_terlambat'] . ' kali terlambat' ?></span>
</div>
<p class="tawaran-catatan"><?= h($x['catatan']) ?></p>
<span class="kecil">Usulan tenggat: <?= tgl($x['tenggat_usulan']) ?></span>
</div>
<?php if ($masih_buka && $x['status'] == 'diajukan') { ?>
<form method="post" action="<?= $base ?>/proses/pilih_tawaran.php" onsubmit="return confirm('Pilih tawaran ini? Tawaran lain akan otomatis ditolak.')">
<input type="hidden" name="id_tawaran" value="<?= $x['id_tawaran'] ?>">
<button type="submit" class="tombol tombol-kartu">Pilih Tawaran</button>
</form>
<?php } ?>
</div>
<?php } ?>

<div class="info biru">
<?= ikon('perisai', 18) ?>
<p>Setelah kamu memilih satu tawaran, tawaran lain otomatis ditolak dan nomor WhatsApp kedua pihak akan ditampilkan di halaman Transaksi Saya.</p>
</div>
</div>

</div>
</main>
<?php include '../../layout/footer.php'; ?>
</div>
</body>
</html>