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
  <link href="https://fonts.googleapis.com/css?family=Inter&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<div class="node-318">
<div class="header-auth" style="border: 1px solid rgba(220, 231, 227, 1)">
<p class="text-320"><span class="text-rgb-13-128-117">Surpin</span></p>
<p class="text-321"><span class="text-rgb-88-111-107">Butuh bantuan?</span></p>
</div>
<div class="body-322">
<div class="frame-323">
<div class="stepper-324">
<div class="step-done">
<div class="frame-326">
<div class="icon-check-327">
<images src="../../assets/images/vector-328.svg" class="vector-328" alt="vector" />
</div>
</div>
<p class="text-329"><span class="text-rgb-24-60-56">Data Akun</span></p>
</div>
<div class="step-connector-done">
<div class="line-331"></div>
</div>
<div class="step-done">
<div class="frame-333">
<div class="icon-check-334">
<images src="../../assets/images/vector-335.svg" class="vector-335" alt="vector" />
</div>
</div>
<p class="text-336"><span class="text-rgb-24-60-56">OTP</span></p>
</div>
<div class="step-connector-done">
<div class="line-338"></div>
</div>
<div class="step-current">
<div class="frame-340">
<p class="text-341"><span class="text-rgb-24-60-56">3</span></p>
</div>
<p class="text-342"><span class="text-rgb-24-60-56">Identitas</span></p>
</div>
</div>
<div class="frame-343">
<p class="text-344"><span class="text-rgb-24-60-56">Verifikasi Identitas</span></p>
<p class="text-345"><span class="text-rgb-88-111-107">Surpin terbuka untuk mahasiswa dan masyarakat, jadi setiap akun diverifikasi dengan KTP agar satu orang hanya punya satu akun.</span></p>
</div>
<form method="post" enctype="multipart/form-data" action="../../proses/identitas.php" style="display:contents">
<div class="frame-346">
<div class="uploadbox">
<p class="text-348"><span class="text-rgb-24-60-56">Foto KTP</span></p>
<div class="drop-area-349">
<input type="file" name="ktp" class="isian" accept="image/png,image/jpeg" required>
</div>
</div>
<div class="uploadbox">
<p class="text-357"><span class="text-rgb-24-60-56">Selfie sambil memegang KTP</span></p>
<div class="drop-area-358">
<input type="file" name="selfie" class="isian" accept="image/png,image/jpeg" required>
</div>
</div>
</div>
<div class="input">
<p class="text-257"><span class="text-rgb-24-60-56">NIK</span></p>
<div class="field-258">
<input type="text" name="nik" maxlength="16" class="isian" placeholder="16 digit sesuai KTP" required>
</div>
</div>
<div class="uploadbox">
<p class="text-366"><span class="text-rgb-24-60-56">Foto KTM (opsional, khusus mahasiswa)</span></p>
<div class="drop-area-367">
<input type="file" name="ktm" class="isian" accept="image/png,image/jpeg">
</div>
</div>
<div class="info-374">
<div class="icon-shield-375">
<images src="../../assets/images/vector-376.svg" class="vector-376" alt="vector" />
<images src="../../assets/images/vector-377.svg" class="vector-377" alt="vector" />
</div>
<p class="text-378"><span class="text-rgb-24-60-56">Foto KTP dan selfie hanya dapat dilihat admin dan dihapus setelah akun disetujui. NIK disimpan dalam bentuk terenkripsi. Verifikasi diperiksa maksimal 1x24 jam.</span></p>
</div>
<div class="checkbox-checked">
<input type="checkbox" name="setuju" required>
<p class="text-383"><span class="text-rgb-24-60-56">Saya setuju data KTP digunakan untuk verifikasi akun</span></p>
</div>
<button type="submit" class="button-primary" style="border:none;cursor:pointer;background-color: rgba(13, 128, 117, 1); box-shadow: 0px 3px 8px rgba(13, 115, 102, 0.16); border-radius: 10px">
<p class="text-385"><span class="text-white">Kirim untuk Diverifikasi</span></p>
</button>
</form>
</div>
</div>
</div>
</body>
</html>