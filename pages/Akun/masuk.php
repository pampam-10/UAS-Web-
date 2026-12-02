<?php include '../../koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk - Surpin</title>
  <link href="https://fonts.googleapis.com/css?family=Inter&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<div class="02-masuk-202">
<div class="header-auth" style="border: 1px solid rgba(220, 231, 227, 1)">
<p class="text-204"><span class="text-rgb-13-128-117">Surpin</span></p>
<p class="text-205"><span class="text-rgb-88-111-107">Butuh bantuan?</span></p>
</div>
<div class="body-206">
<div class="frame-207">
<div class="frame-208">
<p class="text-209"><span class="text-rgb-24-60-56">Masuk ke Surpin</span></p>
<p class="text-210"><span class="text-rgb-88-111-107">Pinjam barang dan jasa dari orang sekitar kampus.</span></p>
</div>
<form method="post" action="../../proses/masuk.php" style="display:contents">
<div class="input">
<p class="text-212"><span class="text-rgb-24-60-56">Email</span></p>
<div class="field-213">
<input type="email" name="email" class="isian" placeholder="nama@email.com" required>
</div>
</div>
<div class="input">
<p class="text-216"><span class="text-rgb-24-60-56">Password</span></p>
<div class="field-217">
<input type="password" name="password" class="isian" placeholder="Masukkan password" required>
</div>
</div>
<div class="frame-219">
<div class="checkbox">
<div class="frame-221"></div>
<p class="text-222"><span class="text-rgb-24-60-56">Ingat saya</span></p>
</div>
<p class="text-223"><span class="text-rgb-24-60-56">Lupa password?</span></p>
</div>
<button type="submit" class="button-primary" style="border:none;cursor:pointer;background-color: rgba(13, 128, 117, 1); box-shadow: 0px 3px 8px rgba(13, 115, 102, 0.16); border-radius: 10px">
<p class="text-225"><span class="text-white">Masuk</span></p>
</button>
</form>
<div class="frame-226">
<p class="text-227"><span class="text-rgb-88-111-107">Belum punya akun?</span></p>
<a href="daftar-otp.php" style="text-decoration:none"><p class="text-228"><span class="text-rgb-24-60-56">Daftar</span></p></a>
</div>
</div>
</div>
</div>
</body>
</html>