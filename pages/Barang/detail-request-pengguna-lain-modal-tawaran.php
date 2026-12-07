<?php
include '../../cek_login.php';
$menu_aktif = 'request';
$id = (int)$_GET['id'];
$saya = (int)$_SESSION['id_user'];

$r = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT r.*, k.nama_kategori, u.nama_lengkap, u.jenis_pengguna, u.skor_kepercayaan FROM request r JOIN users u ON r.id_peminta = u.id_user JOIN kategori k ON r.id_kategori = k.id_kategori WHERE r.id_request = $id"));
if (!$r) {
    die("Request tidak ditemukan");
}
if ($r['id_peminta'] == $saya) {
    pindah("pages/barang/detail-request-pemilik.php?id=$id");
}

$jml = jumlah($koneksi, "SELECT COUNT(*) AS jml FROM tawaran WHERE id_request = $id");
$sudah = jumlah($koneksi, "SELECT COUNT(*) AS jml FROM tawaran WHERE id_request = $id AND id_penawar = $saya") > 0;
$terbuka = in_array($r['status'], ['open', 'ada_tawaran']);
$tampil_modal = isset($_GET['ajukan']) && !$sudah && $terbuka;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($r['nama_barang']) ?> - Surpin</title>
  <link href="https://fonts.googleapis.com/css?family=Inter:400,500,600,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>/assets/css/surpin.css">
</head>
<body>
<div class="halaman">
<?php include '../../layout/navbar.php'; ?>
<main class="konten">

<div class="jejak">
<a href="papan-request.php">Papan Request</a>
<span>/</span>
<span><?= h($r['nama_barang']) ?></span>
</div>

<div class="dua-kolom">

<div class="kartu kartu-detail">
<div><?= chip_html($r['status']) ?></div>
<h1 class="judul-kartu-detail"><?= h($r['nama_barang']) ?></h1>
<p><?= h($r['deskripsi']) ?></p>
<div class="garis"></div>
<div class="baris-info"><span>Kategori</span><span><?= h($r['nama_kategori']) ?></span></div>
<div class="baris-info"><span>Dibutuhkan sampai</span><span><?= tgl($r['tgl_sampai']) ?></span></div>
<div class="baris-info"><span>Dipasang</span><span><?= tgl($r['tgl_dipasang']) ?></span></div>
<div class="baris-info"><span>Jumlah tawaran</span><span><?= $jml ?></span></div>
<?php if ($r['catatan'] != "") { ?>
<div class="baris-info"><span>Catatan</span><span><?= h($r['catatan']) ?></span></div>
<?php } ?>
<<<<<<< HEAD
<div class="garis"></div>
<div class="peminta-besar">
<span class="avatar"><?= ikon('user', 20) ?></span>
<div class="tumpuk" style="gap:2px">
<div class="baris-nama">
<strong><?= h($r['nama_lengkap']) ?></strong>
<span class="lencana"><?= ikon('perisai', 12) ?> Terverifikasi</span>
</div>
<span class="kecil">Skor kepercayaan <?= $r['skor_kepercayaan'] ?> · <?= ucfirst($r['jenis_pengguna']) ?></span>
=======
<div class="divider-823"></div>
<div class="frame-824">
<div class="avatar" style="background-color: rgba(231, 244, 239, 1)">
<div class="icon-user-826">
<images src="<?= $base ?>/assets/images/vector-827.svg" class="vector-827" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-828.svg" class="vector-828" alt="vector" />
</div>
</div>
<div class="frame-829">
<div class="frame-830">
<p class="text-831"><span class="text-rgb-24-60-56"><?= h($r['nama_lengkap']) ?></span></p>
<div class="badge-verified" style="background-color: rgba(229, 245, 235, 1); border: 1px solid rgba(229, 245, 235, 1); border-radius: 20px">
<div class="icon-shield-833">
<images src="<?= $base ?>/assets/images/vector-834.svg" class="vector-834" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-835.svg" class="vector-835" alt="vector" />
</div>
<p class="text-836"><span class="text-rgb-22-112-76">Terverifikasi</span></p>
</div>
</div>
<p class="text-837"><span class="text-rgb-88-111-107">Skor kepercayaan <?= $r['skor_kepercayaan'] ?> · <?= ucfirst($r['jenis_pengguna']) ?></span></p>
>>>>>>> c5ab660a84314c76b46965d4700302e074c12c27
</div>
</div>
</div>

<<<<<<< HEAD
<div class="kartu kartu-tengah">
<?= ikon('perisai', 32) ?>
=======
<div class="frame-838">
<div class="frame-839">
<div class="icon-shield-840">
<images src="<?= $base ?>/assets/images/vector-841.svg" class="vector-841" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-842.svg" class="vector-842" alt="vector" />
</div>
>>>>>>> c5ab660a84314c76b46965d4700302e074c12c27
<?php if ($sudah) { ?>
<h2 class="judul-bagian">Tawaran terkirim</h2>
<p class="sub">Kamu sudah mengajukan tawaran. Tunggu <?= h($r['nama_lengkap']) ?> memilih tawaran yang paling cocok.</p>
<?php } elseif (!$terbuka) { ?>
<h2 class="judul-bagian">Request ditutup</h2>
<p class="sub">Request ini sudah tidak menerima tawaran baru.</p>
<?php } else { ?>
<h2 class="judul-bagian">Punya barang ini?</h2>
<p class="sub">Ajukan tawaran dengan foto barang. <?= h($r['nama_lengkap']) ?> akan memilih tawaran yang paling cocok.</p>
<a href="?id=<?= $id ?>&ajukan=1" class="tombol">Ajukan Tawaran</a>
<?php } ?>
<p class="kecil"><?= $jml ?> orang sudah mengajukan tawaran</p>
</div>

</div>
</main>
<?php include '../../layout/footer.php'; ?>

<?php if ($tampil_modal) { ?>
<<<<<<< HEAD
<a href="?id=<?= $id ?>" class="lapisan"></a>
<div class="modal">
<div class="modal-kepala">
<h2>Ajukan Tawaran</h2>
<a href="?id=<?= $id ?>" title="Tutup"><?= ikon('silang', 20) ?></a>
=======
<a href="?id=<?= $id ?>" class="overlay-851"></a>
<div class="modal-ajukan-tawaran-852">
<div class="frame-853">
<p class="text-854"><span class="text-rgb-24-60-56">Ajukan Tawaran</span></p>
<a href="?id=<?= $id ?>" style="text-decoration:none">
<div class="icon-x-855">
<images src="<?= $base ?>/assets/images/vector-856.svg" class="vector-856" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-857.svg" class="vector-857" alt="vector" />
>>>>>>> c5ab660a84314c76b46965d4700302e074c12c27
</div>
<p class="sub">Untuk request: <?= h($r['nama_barang']) ?></p>
<form method="post" enctype="multipart/form-data" action="<?= $base ?>/proses/tawaran.php" class="form" style="gap:16px">
<input type="hidden" name="id_request" value="<?= $id ?>">
<div class="kolom">
<label>Foto barang</label>
<label class="unggah-area">
<input type="file" name="foto" accept="image/png,image/jpeg" required>
<?= ikon('unggah', 24) ?>
<span class="unggah-teks">Klik untuk unggah</span>
<span class="unggah-bantu">JPG atau PNG, maks. 2 MB</span>
</label>
</div>
<div class="kolom">
<label>Catatan</label>
<textarea name="catatan" class="isian" placeholder="Kondisi barang, lokasi serah terima, dll."></textarea>
</div>
<div class="kolom">
<label>Usulan tenggat pengembalian</label>
<input type="date" name="tenggat_usulan" class="isian" min="<?= date('Y-m-d') ?>" required>
</div>
<div class="info biru">
<?= ikon('perisai', 18) ?>
<p>Tawaranmu ditampilkan berdasarkan skor kepercayaan. Nomor WhatsApp baru terlihat setelah tawaran dipilih.</p>
</div>
<<<<<<< HEAD
<div class="tombol-baris">
<a href="?id=<?= $id ?>" class="tombol tombol-kedua">Batal</a>
<button type="submit" class="tombol">Kirim Tawaran</button>
=======
<div class="info-876">
<div class="icon-shield-877">
<images src="<?= $base ?>/assets/images/vector-878.svg" class="vector-878" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-879.svg" class="vector-879" alt="vector" />
</div>
<p class="text-880"><span class="text-rgb-24-60-56">Tawaranmu ditampilkan berdasarkan skor kepercayaan. Nomor WhatsApp baru terlihat setelah tawaran dipilih.</span></p>
</div>
<div class="frame-881">
<a href="?id=<?= $id ?>" style="text-decoration:none">
<div class="button-secondary" style="border: 1px solid rgba(220, 231, 227, 1); border-radius: 10px">
<p class="text-883"><span class="text-rgb-24-60-56">Batal</span></p>
</div>
</a>
<button type="submit" class="button-primary" style="border:none;cursor:pointer;background-color: rgba(13, 128, 117, 1); box-shadow: 0px 3px 8px rgba(13, 115, 102, 0.16); border-radius: 10px">
<p class="text-885"><span class="text-white">Kirim Tawaran</span></p>
</button>
>>>>>>> c5ab660a84314c76b46965d4700302e074c12c27
</div>
</form>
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
<?php } ?>

</div>
</body>
</html>