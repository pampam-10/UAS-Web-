<?php
include '../../cek_login.php';
$menu_aktif = 'jasa';

$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';
$kat = isset($_GET['kat']) ? (int)$_GET['kat'] : 0;
$urut = isset($_GET['urut']) ? $_GET['urut'] : 'rating';

$where = "WHERE j.status = 'aktif'";
if ($cari != '') {
    $cari_aman = mysqli_real_escape_string($koneksi, $cari);
    $where .= " AND (j.nama_jasa LIKE '%$cari_aman%' OR j.deskripsi LIKE '%$cari_aman%')";
}
if ($kat > 0) {
    $where .= " AND j.id_kategori = $kat";
}

if ($urut == 'murah') {
    $urutan = "j.harga_mulai ASC";
} elseif ($urut == 'baru') {
    $urutan = "j.id_jasa DESC";
} else {
    $urutan = "COALESCE(rata, 0) DESC, jml_ulasan DESC";
}

$q = mysqli_query($koneksi, "SELECT j.*, u.nama_lengkap,
  (SELECT ROUND(AVG(rating), 1) FROM ulasan WHERE id_penerima = j.id_penyedia) AS rata,
  (SELECT COUNT(*) FROM ulasan WHERE id_penerima = j.id_penyedia) AS jml_ulasan,
  (SELECT file_portofolio FROM portofolio_jasa WHERE id_jasa = j.id_jasa ORDER BY id_portofolio LIMIT 1) AS sampul
  FROM jasa j JOIN users u ON j.id_penyedia = u.id_user
  $where ORDER BY $urutan");
$daftar = [];
while ($row = mysqli_fetch_assoc($q)) {
    $daftar[] = $row;
}

$kat_q = mysqli_query($koneksi, "SELECT * FROM kategori WHERE jenis = 'jasa'");
$daftar_kat = [];
while ($k = mysqli_fetch_assoc($kat_q)) {
    $daftar_kat[] = $k;
}

function tautan_kat($id_kat) {
    $param = $_GET;
    $param['kat'] = $id_kat;
    return '?' . http_build_query($param);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Katalog Jasa - Surpin</title>
  <link href="https://fonts.googleapis.com/css?family=Inter:400,500,600,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>/assets/css/surpin.css">
</head>
<body>
<div class="halaman">
<?php include '../../layout/navbar.php'; ?>
<main class="konten">

<div class="kepala-halaman">
<div class="kepala-kartu">
<h1 class="judul-halaman">Katalog Jasa</h1>
<p class="sub">Jasa dari pengguna terverifikasi. Pembayaran dilakukan langsung di luar Surpin.</p>
</div>
<a href="daftarkan-jasa.php" class="tombol">Daftarkan Jasa</a>
</div>

<form method="get" class="saring saring-jasa">
<div class="cari">
<?= ikon('cari', 18) ?>
<input type="text" name="cari" value="<?= h($cari) ?>" class="isian" placeholder="Cari jasa, misalnya edit video...">
</div>
<div class="kolom">
<label>Kategori</label>
<select name="kat" class="isian" onchange="this.form.submit()">
<option value="0">Semua kategori</option>
<?php foreach ($daftar_kat as $k) { ?>
<option value="<?= $k['id_kategori'] ?>" <?= $kat == $k['id_kategori'] ? 'selected' : '' ?>><?= h($k['nama_kategori']) ?></option>
<?php } ?>
</select>
</div>
<div class="kolom">
<label>Urutkan</label>
<select name="urut" class="isian" onchange="this.form.submit()">
<option value="rating" <?= $urut == 'rating' ? 'selected' : '' ?>>Rating tertinggi</option>
<option value="murah" <?= $urut == 'murah' ? 'selected' : '' ?>>Harga termurah</option>
<option value="baru" <?= $urut == 'baru' ? 'selected' : '' ?>>Terbaru</option>
</select>
</div>
<button type="submit" style="display:none"></button>
</form>

<div class="baris-chip">
<a href="<?= tautan_kat(0) ?>" class="chip-pilih <?= $kat == 0 ? 'aktif' : '' ?>">Semua</a>
<?php foreach ($daftar_kat as $k) { ?>
<a href="<?= tautan_kat($k['id_kategori']) ?>" class="chip-pilih <?= $kat == $k['id_kategori'] ? 'aktif' : '' ?>"><?= h($k['nama_kategori']) ?></a>
<?php } ?>
</div>

<?php if (count($daftar) == 0) { ?>
<p class="sub">Belum ada jasa yang cocok dengan pencarianmu.</p>
<?php } ?>

<div class="grid-3">
<?php foreach ($daftar as $j) { include '../../layout/kartu_jasa.php'; } ?>
</div>

</main>
<?php include '../../layout/footer.php'; ?>
</div>
</body>
</html>