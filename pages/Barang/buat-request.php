<?php
include '../../cek_login.php';
$menu_aktif = 'request';
$kategori = mysqli_query($koneksi, "SELECT * FROM kategori WHERE jenis = 'barang'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Buat Request - Surpin</title>
  <link href="https://fonts.googleapis.com/css?family=Inter&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>/assets/css/style.css">
</head>
<body>
<div class="08-buat-request-886">
<?php include '../../navbar.php'; ?>
<div class="content-900">
<div class="frame-901">
<a href="papan-request.php" style="text-decoration:none"><p class="text-902"><span class="text-rgb-88-111-107">Papan Request</span></p></a>
<p class="text-903"><span class="text-rgb-88-111-107">/</span></p>
<p class="text-904"><span class="text-rgb-24-60-56">Buat Request</span></p>
</div>
<div class="frame-905">
<div class="frame-906">
<p class="text-907"><span class="text-rgb-24-60-56">Buat Request</span></p>
<p class="text-908"><span class="text-rgb-88-111-107">Tulis barang yang kamu butuhkan. Pengguna lain bisa menawarkan barangnya.</span></p>
</div>
<form method="post" action="<?= $base ?>/proses/request.php" style="display:contents">
<div class="input">
<p class="text-910"><span class="text-rgb-24-60-56">Nama barang</span></p>
<div class="field-911">
<input type="text" name="nama_barang" class="isian" placeholder="Contoh: Pita kuning 2 meter" required>
</div>
</div>
<div class="select">
<p class="text-914"><span class="text-rgb-24-60-56">Kategori</span></p>
<div class="field-915">
<select name="id_kategori" class="isian" required>
<?php while ($k = mysqli_fetch_assoc($kategori)) { ?>
<option value="<?= $k['id_kategori'] ?>"><?= h($k['nama_kategori']) ?></option>
<?php } ?>
</select>
</div>
</div>
<div class="textarea">
<p class="text-920"><span class="text-rgb-24-60-56">Deskripsi</span></p>
<div class="field-921">
<textarea name="deskripsi" class="isian" placeholder="Jelaskan kebutuhan, ukuran, atau kondisi barang yang dicari" required></textarea>
</div>
</div>
<div class="frame-923">
<div class="input">
<p class="text-925"><span class="text-rgb-24-60-56">Dibutuhkan mulai</span></p>
<div class="field-926">
<input type="date" name="tgl_mulai" class="isian" min="<?= date('Y-m-d') ?>" required>
</div>
</div>
<div class="input">
<p class="text-929"><span class="text-rgb-24-60-56">Dibutuhkan sampai</span></p>
<div class="field-930">
<input type="date" name="tgl_sampai" class="isian" min="<?= date('Y-m-d') ?>" required>
</div>
</div>
</div>
<div class="textarea">
<p class="text-933"><span class="text-rgb-24-60-56">Catatan (opsional)</span></p>
<div class="field-934">
<textarea name="catatan" class="isian" placeholder="Contoh: bisa ambil di gedung FIK"></textarea>
</div>
</div>
<div class="info-936">
<div class="icon-shield-937">
<images src="<?= $base ?>/assets/images/vector-938.svg" class="vector-938" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-939.svg" class="vector-939" alt="vector" />
</div>
<p class="text-940"><span class="text-rgb-24-60-56">Request bisa dihapus selama belum ada tawaran yang dipilih. Setelah disepakati, request hanya bisa dibatalkan dengan alasan.</span></p>
</div>
<div class="frame-941">
<a href="papan-request.php" style="text-decoration:none">
<div class="button-secondary" style="border: 1px solid rgba(220, 231, 227, 1); border-radius: 10px">
<p class="text-943"><span class="text-rgb-24-60-56">Batal</span></p>
</div>
</a>
<button type="submit" class="button-primary" style="border:none;cursor:pointer;background-color: rgba(13, 128, 117, 1); box-shadow: 0px 3px 8px rgba(13, 115, 102, 0.16); border-radius: 10px">
<p class="text-945"><span class="text-white">Pasang Request</span></p>
</button>
</div>
</form>
</div>
</div>
<?php include '../../footer.php'; ?>
</div>
</body>
</html>