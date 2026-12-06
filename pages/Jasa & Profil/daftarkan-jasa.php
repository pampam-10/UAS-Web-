<?php
include '../../cek_login.php';
$menu_aktif = 'jasa';
$kategori = mysqli_query($koneksi, "SELECT * FROM kategori WHERE jenis = 'jasa'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftarkan Jasa - Surpin</title>
  <link href="https://fonts.googleapis.com/css?family=Inter&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>/assets/css/style.css">
</head>
<body>
<div class="11-daftarkan-jasa-1354">
<?php include '../../navbar.php'; ?>
<div class="content-1368">
<div class="frame-1369">
<a href="katalog-jasa.php" style="text-decoration:none"><p class="text-1370"><span class="text-rgb-88-111-107">Katalog Jasa</span></p></a>
<p class="text-1371"><span class="text-rgb-88-111-107">/</span></p>
<p class="text-1372"><span class="text-rgb-24-60-56">Daftarkan Jasa</span></p>
</div>
<div class="frame-1373">
<div class="frame-1374">
<p class="text-1375"><span class="text-rgb-24-60-56">Daftarkan Jasa</span></p>
<p class="text-1376"><span class="text-rgb-88-111-107">Tawarkan keahlianmu ke pengguna lain di sekitar kampus.</span></p>
<?php if (isset($_GET['ok'])) { ?>
<p class="text-1376"><span class="text-rgb-22-112-76">Jasa terkirim dan menunggu verifikasi admin maksimal 1x24 jam.</span></p>
<?php } ?>
</div>
<form method="post" enctype="multipart/form-data" action="<?= $base ?>/proses/daftar_jasa.php" style="display:contents">
<div class="input">
<p class="text-1378"><span class="text-rgb-24-60-56">Nama jasa</span></p>
<div class="field-1379">
<input type="text" name="nama_jasa" class="isian" placeholder="Contoh: Jasa edit video presentasi" required>
</div>
</div>
<div class="select">
<p class="text-1382"><span class="text-rgb-24-60-56">Kategori</span></p>
<div class="field-1383">
<select name="id_kategori" class="isian" required>
<?php while ($k = mysqli_fetch_assoc($kategori)) { ?>
<option value="<?= $k['id_kategori'] ?>"><?= h($k['nama_kategori']) ?></option>
<?php } ?>
</select>
</div>
</div>
<div class="textarea">
<p class="text-1388"><span class="text-rgb-24-60-56">Deskripsi</span></p>
<div class="field-1389">
<textarea name="deskripsi" class="isian" placeholder="Jelaskan layanan, hasil yang didapat, dan batasan jasa" required></textarea>
</div>
</div>
<div class="frame-1391">
<div class="input">
<p class="text-1393"><span class="text-rgb-24-60-56">Harga mulai dari</span></p>
<div class="field-1394">
<input type="number" name="harga_mulai" min="0" class="isian" placeholder="Contoh: 50000" required>
</div>
</div>
<div class="select">
<p class="text-1397"><span class="text-rgb-24-60-56">Satuan harga</span></p>
<div class="field-1398">
<select name="satuan" class="isian">
<option value="per project">per project</option>
<option value="per jam">per jam</option>
<option value="per hari">per hari</option>
</select>
</div>
</div>
</div>
<div class="input">
<p class="text-1403"><span class="text-rgb-24-60-56">Estimasi pengerjaan</span></p>
<div class="field-1404">
<input type="text" name="estimasi" class="isian" placeholder="Contoh: 2-3 hari" required>
</div>
</div>
<div class="uploadbox">
<p class="text-1407"><span class="text-rgb-24-60-56">Portofolio / sertifikat (maksimal 5 file)</span></p>
<div class="drop-area-1408">
<input type="file" name="portofolio[]" class="isian" accept="image/png,image/jpeg" multiple required>
</div>
</div>
<div class="info-1415">
<div class="icon-shield-1416">
<images src="<?= $base ?>/assets/images/vector-1417.svg" class="vector-1417" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-1418.svg" class="vector-1418" alt="vector" />
</div>
<p class="text-1419"><span class="text-rgb-24-60-56">Jasa aktif setelah portofolio diverifikasi admin (maksimal 1x24 jam). Harga hanya sebagai informasi, pembayaran dilakukan langsung di luar Surpin.</span></p>
</div>
<div class="frame-1420">
<a href="katalog-jasa.php" style="text-decoration:none">
<div class="button-secondary" style="border: 1px solid rgba(220, 231, 227, 1); border-radius: 10px">
<p class="text-1422"><span class="text-rgb-24-60-56">Batal</span></p>
</div>
</a>
<button type="submit" class="button-primary" style="border:none;cursor:pointer;background-color: rgba(13, 128, 117, 1); box-shadow: 0px 3px 8px rgba(13, 115, 102, 0.16); border-radius: 10px">
<p class="text-1424"><span class="text-white">Daftarkan Jasa</span></p>
</button>
</div>
</form>
</div>
</div>
<?php include '../../footer.php'; ?>
</div>
</body>
</html>