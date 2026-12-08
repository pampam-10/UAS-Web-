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
  <link href="https://fonts.googleapis.com/css?family=Inter:400,500,600,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>/assets/css/surpin.css">
</head>
<body>
<div class="halaman">
<?php include '../../layout/navbar.php'; ?>
<main class="konten">

<div class="jejak">
<a href="katalog-jasa.php">Katalog Jasa</a>
<span>/</span>
<span>Daftarkan Jasa</span>
</div>

<div class="kartu kartu-auth kartu-form">
<div class="kepala-kartu">
<h1 class="judul-kartu">Daftarkan Jasa</h1>
<p class="sub">Tawarkan keahlianmu ke pengguna lain di sekitar kampus.</p>
</div>
<?php if (isset($_GET['ok'])) { ?>
<div class="info"><?= ikon('centang', 18) ?><p>Jasa terkirim dan menunggu verifikasi admin maksimal 1x24 jam.</p></div>
<?php } ?>
<form method="post" enctype="multipart/form-data" action="<?= $base ?>/proses/daftar_jasa.php" class="form">
<div class="kolom">
<label>Nama jasa</label>
<input type="text" name="nama_jasa" class="isian" placeholder="Contoh: Jasa edit video presentasi" required>
</div>
<div class="kolom">
<label>Kategori</label>
<select name="id_kategori" class="isian" required>
<?php while ($k = mysqli_fetch_assoc($kategori)) { ?>
<option value="<?= $k['id_kategori'] ?>"><?= h($k['nama_kategori']) ?></option>
<?php } ?>
</select>
</div>
<div class="kolom">
<label>Deskripsi</label>
<textarea name="deskripsi" class="isian" placeholder="Jelaskan layanan, hasil yang didapat, dan batasan jasa" required></textarea>
</div>
<div class="kolom-dua">
<div class="kolom">
<label>Harga mulai dari</label>
<input type="number" name="harga_mulai" min="0" class="isian" placeholder="Contoh: 50000" required>
</div>
<div class="kolom">
<label>Satuan harga</label>
<select name="satuan" class="isian">
<option value="per project">per project</option>
<option value="per jam">per jam</option>
<option value="per hari">per hari</option>
</select>
</div>
</div>
<div class="kolom">
<label>Estimasi pengerjaan</label>
<input type="text" name="estimasi" class="isian" placeholder="Contoh: 2–3 hari" required>
</div>
<div class="kolom">
<label>Portofolio / sertifikat (bisa lebih dari satu)</label>
<label class="unggah-area">
<input type="file" name="portofolio[]" accept="image/png,image/jpeg" multiple required>
<?= ikon('unggah', 24) ?>
<span class="unggah-teks">Klik untuk unggah</span>
<span class="unggah-bantu">JPG atau PNG, maks. 2 MB</span>
</label>
</div>
<div class="info biru">
<?= ikon('perisai', 18) ?>
<p>Jasa aktif setelah portofolio diverifikasi admin (maksimal 1x24 jam). Harga hanya sebagai informasi, pembayaran dilakukan langsung di luar Surpin.</p>
</div>
<div class="tombol-baris">
<a href="katalog-jasa.php" class="tombol tombol-kedua">Batal</a>
<button type="submit" class="tombol">Daftarkan Jasa</button>
</div>
</form>
</div>

</main>
<?php include '../../layout/footer.php'; ?>
</div>
<script>
document.querySelectorAll('.unggah-area input').forEach(function (el) {
  el.addEventListener('change', function () {
    var teks = this.parentNode.querySelector('.unggah-teks');
    if (this.files.length > 1) {
      teks.textContent = this.files.length + ' file dipilih';
    } else if (this.files.length == 1) {
      teks.textContent = this.files[0].name;
    }
  });
});
</script>
</body>
</html>