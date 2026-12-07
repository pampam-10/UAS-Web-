<?php
include '../../koneksi.php';
if (!isset($_SESSION['id_daftar']) || !isset($_SESSION['otp_lolos'])) {
    pindah("pages/akun/daftar-otp.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verifikasi Identitas - Surpin</title>
  <link href="https://fonts.googleapis.com/css?family=Inter:400,500,600,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>/assets/css/surpin.css">
</head>
<body>
<div class="halaman">
<header class="auth-header">
<a href="<?= $base ?>/index.php" class="navbar-logo">Surpin</a>
<span class="sub">Butuh bantuan?</span>
</header>
<main class="auth-isi auth-isi-pendek">
<div class="kartu kartu-auth auth-kartu-720">
<?= stepper(['Data Akun', 'OTP', 'Identitas'], 3) ?>
<div class="kepala-kartu">
<h1 class="judul-kartu">Verifikasi Identitas</h1>
<p class="sub">Surpin terbuka untuk mahasiswa dan masyarakat, jadi setiap akun diverifikasi dengan KTP agar satu orang hanya punya satu akun.</p>
</div>
<form method="post" enctype="multipart/form-data" action="<?= $base ?>/proses/identitas.php" class="form">
<div class="kolom-dua">
<div class="kolom">
<label>Foto KTP</label>
<label class="unggah-area">
<input type="file" name="ktp" accept="image/png,image/jpeg" required>
<?= ikon('unggah', 24) ?>
<span class="unggah-teks">Klik untuk unggah</span>
<span class="unggah-bantu">JPG atau PNG, maks. 2 MB</span>
</label>
</div>
<div class="kolom">
<label>Selfie sambil memegang KTP</label>
<label class="unggah-area">
<input type="file" name="selfie" accept="image/png,image/jpeg" required>
<?= ikon('unggah', 24) ?>
<span class="unggah-teks">Klik untuk unggah</span>
<span class="unggah-bantu">JPG atau PNG, maks. 2 MB</span>
</label>
</div>
</div>
<div class="kolom">
<label>Foto KTM (opsional, khusus mahasiswa)</label>
<label class="unggah-area">
<input type="file" name="ktm" accept="image/png,image/jpeg">
<?= ikon('unggah', 24) ?>
<span class="unggah-teks">Klik untuk unggah</span>
<span class="unggah-bantu">JPG atau PNG, maks. 2 MB</span>
</label>
</div>
<div class="kolom">
<label>NIK</label>
<input type="text" name="nik" class="isian" maxlength="16" pattern="[0-9]{16}" inputmode="numeric" placeholder="16 digit sesuai KTP" required>
</div>
<div class="info">
<?= ikon('perisai', 18) ?>
<p>Foto KTP dan selfie hanya dapat dilihat admin dan dihapus setelah akun disetujui. NIK disimpan dalam bentuk terenkripsi. Verifikasi diperiksa maksimal 1x24 jam.</p>
</div>
<label class="centang"><input type="checkbox" name="setuju" required> Saya setuju data KTP digunakan untuk verifikasi akun</label>
<button type="submit" class="tombol tombol-penuh">Kirim untuk Diverifikasi</button>
</form>
</div>
</main>
</div>
<script>
document.querySelectorAll('.unggah-area input').forEach(function (el) {
  el.addEventListener('change', function () {
    var teks = this.parentNode.querySelector('.unggah-teks');
    if (this.files.length > 0) {
      teks.textContent = this.files[0].name;
    }
  });
});
</script>
</body>
</html>