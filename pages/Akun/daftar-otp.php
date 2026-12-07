<?php
include '../../koneksi.php';
$tahap = isset($_SESSION['id_daftar']) ? 2 : 1;

$wa_samar = "";
if ($tahap == 2) {
    $u = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT no_wa FROM users WHERE id_user = " . (int)$_SESSION['id_daftar']));
    $wa_samar = substr($u['no_wa'], 0, 4) . '****' . substr($u['no_wa'], -4);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar - Surpin</title>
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
<div class="kartu kartu-auth auth-kartu-480">
<?= stepper(['Data Akun', 'OTP', 'Identitas'], $tahap) ?>

<?php if ($tahap == 1) { ?>

<div class="kepala-kartu">
<h1 class="judul-kartu">Buat akun</h1>
<p class="sub">Isi data diri untuk mulai meminjam dan meminjamkan.</p>
</div>
<form method="post" action="<?= $base ?>/proses/daftar.php" class="form">
<div class="kolom">
<label>Nama lengkap</label>
<input type="text" name="nama" class="isian" placeholder="Sesuai KTP" required>
</div>
<div class="kolom">
<label>Email</label>
<input type="email" name="email" class="isian" placeholder="nama@email.com" required>
</div>
<div class="kolom">
<label>Nomor WhatsApp</label>
<input type="text" name="no_wa" class="isian" placeholder="08xxxxxxxxxx" required>
</div>
<div class="kolom">
<label>Password</label>
<input type="password" name="password" class="isian" placeholder="Minimal 8 karakter" required>
</div>
<div class="kolom">
<label>Konfirmasi password</label>
<input type="password" name="konfirmasi" class="isian" placeholder="Ulangi password" required>
</div>
<button type="submit" class="tombol tombol-penuh">Kirim OTP</button>
</form>
<div class="baris-tengah">
<span class="sub">Sudah punya akun?</span>
<a href="masuk.php" class="tautan-garis">Masuk</a>
</div>

<?php } else { ?>

<div class="kepala-kartu">
<h1 class="judul-kartu">Verifikasi nomor WhatsApp</h1>
<p class="sub">Kode 6 digit sudah dikirim ke <?= h($wa_samar) ?>.</p>
<p class="kecil">Mode simulasi, kode kamu: <strong><?= $_SESSION['otp_demo'] ?></strong></p>
</div>
<form method="post" action="<?= $base ?>/proses/otp.php" class="form">
<div class="otp-baris">
<input type="text" name="otp[]" class="otp-kotak" maxlength="1" inputmode="numeric" autocomplete="off" required autofocus>
<input type="text" name="otp[]" class="otp-kotak" maxlength="1" inputmode="numeric" autocomplete="off" required>
<input type="text" name="otp[]" class="otp-kotak" maxlength="1" inputmode="numeric" autocomplete="off" required>
<input type="text" name="otp[]" class="otp-kotak" maxlength="1" inputmode="numeric" autocomplete="off" required>
<input type="text" name="otp[]" class="otp-kotak" maxlength="1" inputmode="numeric" autocomplete="off" required>
<input type="text" name="otp[]" class="otp-kotak" maxlength="1" inputmode="numeric" autocomplete="off" required>
</div>
<button type="submit" class="tombol tombol-penuh">Verifikasi</button>
</form>
<div class="baris-tengah sub">
<span>Tidak menerima kode?</span>
<span class="tebal">Kirim ulang (00:59)</span>
</div>
<script>
var kotak = document.querySelectorAll('.otp-kotak');
kotak.forEach(function (el, i) {
  el.addEventListener('input', function () {
    if (el.value.length == 1 && i < kotak.length - 1) {
      kotak[i + 1].focus();
    }
  });
  el.addEventListener('keydown', function (e) {
    if (e.key == 'Backspace' && el.value == '' && i > 0) {
      kotak[i - 1].focus();
    }
  });
});
</script>

<?php } ?>

</div>
</main>
</div>
</body>
</html>