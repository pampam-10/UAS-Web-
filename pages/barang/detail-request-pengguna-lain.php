<?php
include '../../cek_login.php';
$menu_aktif = 'request';
$id = (int)$_GET['id'];
$saya = (int)$_SESSION['id_user'];

$r = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT r.*, k.nama_kategori, u.nama_lengkap, u.jenis_pengguna, u.skor_kepercayaan,
  (SELECT foto_barang FROM tawaran WHERE id_request = r.id_request AND foto_barang <> '' ORDER BY (status = 'dipilih') DESC, id_tawaran ASC LIMIT 1) AS foto_barang
  FROM request r JOIN users u ON r.id_peminta = u.id_user JOIN kategori k ON r.id_kategori = k.id_kategori WHERE r.id_request = $id"));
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
<p style="line-height:1.5"><?= h($r['deskripsi']) ?></p>
<?php if (!empty($r['foto_barang'])) { ?>
<img src="<?= $base ?>/uploads/<?= h($r['foto_barang']) ?>" class="detail-foto" alt="<?= h($r['nama_barang']) ?>">
<?php } else { ?>
<div class="detail-foto sampul-kosong"><?= ikon('gambar', 36) ?></div>
<?php } ?>
<div class="garis"></div>
<div class="baris-info"><span>Kategori</span><span><?= h($r['nama_kategori']) ?></span></div>
<div class="baris-info"><span>Dibutuhkan sampai</span><span><?= tgl($r['tgl_sampai']) ?></span></div>
<div class="baris-info"><span>Dipasang</span><span><?= tgl($r['tgl_dipasang']) ?></span></div>
<div class="baris-info"><span>Jumlah tawaran</span><span><?= $jml ?></span></div>
<?php if ($r['catatan'] != "") { ?>
<div class="baris-info"><span>Catatan</span><span><?= h($r['catatan']) ?></span></div>
<?php } ?>
<div class="garis"></div>
<div class="peminta-besar">
<span class="avatar"><?= ikon('user', 20) ?></span>
<div class="tumpuk" style="gap:2px">
<div class="baris-nama">
<strong><?= h($r['nama_lengkap']) ?></strong>
<span class="lencana"><?= ikon('perisai', 12) ?> Terverifikasi</span>
</div>
<span class="kecil">Skor kepercayaan <?= $r['skor_kepercayaan'] ?> · <?= ucfirst($r['jenis_pengguna']) ?></span>
</div>
</div>
</div>

<div class="kartu kartu-tengah">
<?= ikon('perisai', 32) ?>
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
<a href="?id=<?= $id ?>" class="lapisan"></a>
<div class="modal">
<div class="modal-kepala">
<h2>Ajukan Tawaran</h2>
<a href="?id=<?= $id ?>" title="Tutup"><?= ikon('silang', 20) ?></a>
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
<div class="tombol-baris">
<a href="?id=<?= $id ?>" class="tombol tombol-kedua">Batal</a>
<button type="submit" class="tombol">Kirim Tawaran</button>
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