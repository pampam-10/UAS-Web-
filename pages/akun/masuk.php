<?php include '../../koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk - Surpin</title>
  <link href="https://fonts.googleapis.com/css?family=Inter:400,500,600,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>/assets/css/surpin.css">
</head>
<body>
<div class="halaman">
<header class="auth-header">
<a href="<?= $base ?>/index.php" class="navbar-logo">Surpin</a>
<span class="sub">Butuh bantuan?</span>
</header>
<main class="auth-isi">
<div class="kartu kartu-auth auth-kartu">
<div class="kepala-kartu">
<h1 class="judul-kartu">Masuk ke Surpin</h1>
<p class="sub">Pinjam barang dan jasa dari orang sekitar kampus.</p>
</div>
<?php if (isset($_GET['terkirim'])) { ?>
<div class="info"><?= ikon('centang', 18) ?><p>Data identitas terkirim! Akunmu akan diperiksa admin maksimal 1x24 jam.</p></div>
<?php } ?>
<form method="post" action="<?= $base ?>/proses/masuk.php" class="form">
<div class="kolom">
<label>Email</label>
<input type="email" name="email" class="isian" placeholder="nama@email.com" required>
</div>
<div class="kolom">
<label>Password</label>
<input type="password" name="password" class="isian" placeholder="Masukkan password" required>
</div>
<div class="baris-antara">
<label class="centang"><input type="checkbox" name="ingat"> Ingat saya</label>
<span class="tautan-garis">Lupa password?</span>
</div>
<button type="submit" class="tombol tombol-penuh">Masuk</button>
</form>
<div class="baris-tengah">
<span class="sub">Belum punya akun?</span>
<a href="daftar-otp.php" class="tautan-garis">Daftar</a>
</div>
</div>
</main>
</div>
</body>
</html>