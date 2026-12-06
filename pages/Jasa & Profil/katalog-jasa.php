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
while ($j = mysqli_fetch_assoc($q)) {
    $daftar[] = $j;
}

$kat_q = mysqli_query($koneksi, "SELECT * FROM kategori WHERE jenis = 'jasa'");
$daftar_kat = [];
while ($k = mysqli_fetch_assoc($kat_q)) {
    $daftar_kat[] = $k;
}

$akhiran = ['per project' => '', 'per jam' => '/jam', 'per hari' => '/hari'];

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
  <link href="https://fonts.googleapis.com/css?family=Inter&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>/assets/css/style.css">
</head>
<body>
<div class="09-katalog-jasa-949">
<?php include '../../navbar.php'; ?>
<div class="content-963">
<div class="frame-964">
<div class="frame-965">
<p class="text-966"><span class="text-rgb-24-60-56">Katalog Jasa</span></p>
<p class="text-967"><span class="text-rgb-88-111-107">Jasa dari pengguna terverifikasi. Pembayaran dilakukan langsung di luar Surpin.</span></p>
</div>
<a href="daftarkan-jasa.php" style="text-decoration:none">
<div class="button-primary" style="background-color: rgba(13, 128, 117, 1); box-shadow: 0px 3px 8px rgba(13, 115, 102, 0.16); border-radius: 10px">
<p class="text-969"><span class="text-white">Daftarkan Jasa</span></p>
</div>
</a>
</div>

<div class="frame-970">
<form method="get" style="display:contents">
<div class="search">
<div class="field-972">
<div class="icon-search-973">
<images src="<?= $base ?>/assets/images/vector-974.svg" class="vector-974" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-975.svg" class="vector-975" alt="vector" />
</div>
<input type="text" name="cari" value="<?= h($cari) ?>" class="isian" placeholder="Cari jasa, misalnya edit video...">
</div>
</div>
<div class="select">
<p class="text-978"><span class="text-rgb-24-60-56">Kategori</span></p>
<div class="field-979">
<select name="kat" class="isian" onchange="this.form.submit()">
<option value="0">Semua kategori</option>
<?php foreach ($daftar_kat as $k) { ?>
<option value="<?= $k['id_kategori'] ?>" <?= $kat == $k['id_kategori'] ? 'selected' : '' ?>><?= h($k['nama_kategori']) ?></option>
<?php } ?>
</select>
</div>
</div>
<div class="select">
<p class="text-984"><span class="text-rgb-24-60-56">Urutkan</span></p>
<div class="field-985">
<select name="urut" class="isian" onchange="this.form.submit()">
<option value="rating" <?= $urut == 'rating' ? 'selected' : '' ?>>Rating tertinggi</option>
<option value="murah" <?= $urut == 'murah' ? 'selected' : '' ?>>Harga termurah</option>
<option value="baru" <?= $urut == 'baru' ? 'selected' : '' ?>>Terbaru</option>
</select>
</div>
</div>
<button type="submit" style="display:none"></button>
</form>
</div>

<div class="frame-989">
<a href="<?= tautan_kat(0) ?>" style="text-decoration:none">
<?php if ($kat == 0) { ?>
<div class="statuschip-strong" style="background-color: rgba(13, 128, 117, 1); border-radius: 20px"><p class="text-991"><span class="text-white">Semua</span></p></div>
<?php } else { ?>
<div class="statuschip" style="background-color: rgba(255, 255, 255, 1); border: 1px solid rgba(220, 231, 227, 1); border-radius: 20px"><p class="text-993"><span class="text-rgb-88-111-107">Semua</span></p></div>
<?php } ?>
</a>
<?php foreach ($daftar_kat as $k) { ?>
<a href="<?= tautan_kat($k['id_kategori']) ?>" style="text-decoration:none">
<?php if ($kat == $k['id_kategori']) { ?>
<div class="statuschip-strong" style="background-color: rgba(13, 128, 117, 1); border-radius: 20px"><p class="text-991"><span class="text-white"><?= h($k['nama_kategori']) ?></span></p></div>
<?php } else { ?>
<div class="statuschip" style="background-color: rgba(255, 255, 255, 1); border: 1px solid rgba(220, 231, 227, 1); border-radius: 20px"><p class="text-993"><span class="text-rgb-88-111-107"><?= h($k['nama_kategori']) ?></span></p></div>
<?php } ?>
</a>
<?php } ?>
</div>

<?php if (count($daftar) == 0) { ?>
<p class="text-967"><span class="text-rgb-88-111-107">Belum ada jasa yang cocok dengan pencarianmu.</span></p>
<?php } ?>

<?php foreach (array_chunk($daftar, 3) as $baris) { ?>
<div class="frame-1004">
<?php foreach ($baris as $j) { ?>
<a href="detail-jasa.php?id=<?= $j['id_jasa'] ?>" style="flex:1 1 0;min-width:0;display:flex;text-decoration:none">
<div class="card-service" style="border: 1px solid rgba(220, 231, 227, 1); box-shadow: 0px 5px 20px rgba(13, 56, 46, 0.055); border-radius: 16px; overflow:hidden">
<?php if ($j['sampul'] != "") { ?>
<images src="<?= $base ?>/uploads/<?= h($j['sampul']) ?>" class="image-placeholder" alt="sampul jasa" style="height:160px;object-fit:cover">
<?php } else { ?>
<div class="image-placeholder" style="height:160px;background-color:#e7f4ef"></div>
<?php } ?>
<div class="body-1007">
<p class="text-1008"><span class="text-rgb-24-60-56"><?= h($j['nama_jasa']) ?></span></p>
<div class="provider-1009">
<p class="text-1010"><span class="text-rgb-88-111-107">oleh <?= h($j['nama_lengkap']) ?></span></p>
<div class="badge-verified" style="background-color: rgba(229, 245, 235, 1); border: 1px solid rgba(229, 245, 235, 1); border-radius: 20px">
<div class="icon-shield-1012">
<images src="<?= $base ?>/assets/images/vector-1013.svg" class="vector-1013" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-1014.svg" class="vector-1014" alt="vector" />
</div>
<p class="text-1015"><span class="text-rgb-22-112-76">Terverifikasi</span></p>
</div>
</div>
<div class="rating">
<div class="icon-star-1017">
<images src="<?= $base ?>/assets/images/vector-1018.svg" class="vector-1018" alt="vector" />
</div>
<p class="text-1019"><span class="text-rgb-24-60-56"><?= $j['jml_ulasan'] > 0 ? $j['rata'] : '-' ?></span></p>
<p class="text-1020"><span class="text-rgb-88-111-107">(<?= $j['jml_ulasan'] ?> ulasan)</span></p>
</div>
<div class="divider-1021"></div>
<div class="price-1022">
<p class="text-1023"><span class="text-rgb-88-111-107">Mulai dari</span></p>
<p class="text-1024"><span class="text-rgb-24-60-56">Rp<?= number_format($j['harga_mulai'], 0, ',', '.') ?><?= $akhiran[$j['satuan']] ?></span></p>
</div>
</div>
</div>
</a>
<?php } ?>
<?php for ($i = count($baris); $i < 3; $i++) { ?>
<div style="flex:1 1 0"></div>
<?php } ?>
</div>
<?php } ?>

</div>
<?php include '../../footer.php'; ?>
</div>
</body>
</html>