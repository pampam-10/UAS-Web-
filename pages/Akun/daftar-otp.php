<?php include '../../koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar - Surpin</title>
  <link href="https://fonts.googleapis.com/css?family=Inter&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<div class="03-daftar-otp-229">
<div class="header-auth" style="border: 1px solid rgba(220, 231, 227, 1)">
<p class="text-231"><span class="text-rgb-13-128-117">Surpin</span></p>
<p class="text-232"><span class="text-rgb-88-111-107">Butuh bantuan?</span></p>
</div>
<div class="body-233">
<div class="frame-234">

<?php if (!isset($_SESSION['id_daftar'])) { ?>

<div class="frame-235">
<div class="stepper-236">
<div class="step-current">
<div class="frame-238">
<p class="text-239"><span class="text-rgb-24-60-56">1</span></p>
</div>
<p class="text-240"><span class="text-rgb-24-60-56">Data Akun</span></p>
</div>
<div class="step-connector">
<div class="line-242"></div>
</div>
<div class="step-todo">
<div class="frame-244">
<p class="text-245"><span class="text-rgb-88-111-107">2</span></p>
</div>
<p class="text-246"><span class="text-rgb-88-111-107">OTP</span></p>
</div>
<div class="step-connector">
<div class="line-248"></div>
</div>
<div class="step-todo">
<div class="frame-250">
<p class="text-251"><span class="text-rgb-88-111-107">3</span></p>
</div>
<p class="text-252"><span class="text-rgb-88-111-107">Identitas</span></p>
</div>
</div>
<div class="frame-253">
<p class="text-254"><span class="text-rgb-24-60-56">Buat akun</span></p>
<p class="text-255"><span class="text-rgb-88-111-107">Isi data diri untuk mulai meminjam dan meminjamkan.</span></p>
</div>
<form method="post" action="../../proses/daftar.php" style="display:contents">
<div class="input">
<p class="text-257"><span class="text-rgb-24-60-56">Nama lengkap</span></p>
<div class="field-258">
<input type="text" name="nama" class="isian" placeholder="Sesuai KTP" required>
</div>
</div>
<div class="input">
<p class="text-261"><span class="text-rgb-24-60-56">Email</span></p>
<div class="field-262">
<input type="email" name="email" class="isian" placeholder="nama@email.com" required>
</div>
</div>
<div class="input">
<p class="text-265"><span class="text-rgb-24-60-56">Nomor WhatsApp</span></p>
<div class="field-266">
<input type="text" name="no_wa" class="isian" placeholder="08xxxxxxxxxx" required>
</div>
</div>
<div class="input">
<p class="text-257"><span class="text-rgb-24-60-56">Jenis pengguna</span></p>
<div class="field-258">
<select name="jenis" class="isian">
<option value="mahasiswa">Mahasiswa</option>
<option value="umum">Umum</option>
</select>
</div>
</div>
<div class="input">
<p class="text-269"><span class="text-rgb-24-60-56">Password</span></p>
<div class="field-270">
<input type="password" name="password" class="isian" placeholder="Minimal 8 karakter" required>
</div>
</div>
<div class="input">
<p class="text-273"><span class="text-rgb-24-60-56">Konfirmasi password</span></p>
<div class="field-274">
<input type="password" name="konfirmasi" class="isian" placeholder="Ulangi password" required>
</div>
</div>
<button type="submit" class="button-primary" style="border:none;cursor:pointer;background-color: rgba(13, 128, 117, 1); box-shadow: 0px 3px 8px rgba(13, 115, 102, 0.16); border-radius: 10px">
<p class="text-277"><span class="text-white">Kirim OTP</span></p>
</button>
</form>
<div class="frame-278">
<p class="text-279"><span class="text-rgb-88-111-107">Sudah punya akun?</span></p>
<a href="masuk.php" style="text-decoration:none"><p class="text-280"><span class="text-rgb-24-60-56">Masuk</span></p></a>
</div>
</div>

<?php } else { ?>

<div class="frame-281">
<div class="stepper-282">
<div class="step-done">
<div class="frame-284">
<div class="icon-check-285">
<images src="../../assets/images/vector-286.svg" class="vector-286" alt="vector" />
</div>
</div>
<p class="text-287"><span class="text-rgb-24-60-56">Data Akun</span></p>
</div>
<div class="step-connector-done">
<div class="line-289"></div>
</div>
<div class="step-current">
<div class="frame-291">
<p class="text-292"><span class="text-rgb-24-60-56">2</span></p>
</div>
<p class="text-293"><span class="text-rgb-24-60-56">OTP</span></p>
</div>
<div class="step-connector">
<div class="line-295"></div>
</div>
<div class="step-todo">
<div class="frame-297">
<p class="text-298"><span class="text-rgb-88-111-107">3</span></p>
</div>
<p class="text-299"><span class="text-rgb-88-111-107">Identitas</span></p>
</div>
</div>
<div class="frame-300">
<p class="text-301"><span class="text-rgb-24-60-56">Verifikasi nomor WhatsApp</span></p>
<p class="text-302"><span class="text-rgb-88-111-107">Kode simulasi: <?= $_SESSION['otp_demo'] ?></span></p>
</div>
<form method="post" action="../../proses/otp.php" style="display:contents">
<input type="text" name="otp" maxlength="6" class="isian" placeholder="Masukkan 6 digit kode" style="border:1px solid rgba(220,231,227,1);border-radius:10px;padding:12px" required>
<button type="submit" class="button-primary" style="border:none;cursor:pointer;background-color: rgba(13, 128, 117, 1); box-shadow: 0px 3px 8px rgba(13, 115, 102, 0.16); border-radius: 10px">
<p class="text-314"><span class="text-white">Verifikasi</span></p>
</button>
</form>
<div class="frame-315">
<p class="text-316"><span class="text-rgb-88-111-107">Tidak menerima kode?</span></p>
<p class="text-317"><span class="text-rgb-88-111-107">Kirim ulang (00:59)</span></p>
</div>
</div>

<?php } ?>

</div>
</div>
</div>
</body>
</html>