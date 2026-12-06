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

$chip = chip_status($r['status']);
$jml = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM tawaran WHERE id_request = $id"));
$sudah = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_tawaran FROM tawaran WHERE id_request = $id AND id_penawar = $saya")) > 0;
$terbuka = in_array($r['status'], ['open', 'ada_tawaran']);
$tampil_modal = isset($_GET['ajukan']) && !$sudah && $terbuka;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($r['nama_barang']) ?> - Surpin</title>
  <link href="https://fonts.googleapis.com/css?family=Inter&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>/assets/css/style.css">
</head>
<body>
<div class="node-784">
<?php include '../../navbar.php'; ?>
<div class="content-798">
<div class="frame-799">
<a href="papan-request.php" style="text-decoration:none"><p class="text-800"><span class="text-rgb-88-111-107">Papan Request</span></p></a>
<p class="text-801"><span class="text-rgb-88-111-107">/</span></p>
<p class="text-802"><span class="text-rgb-24-60-56"><?= h($r['nama_barang']) ?></span></p>
</div>
<div class="frame-803">

<div class="frame-804">
<div class="statuschip" style="background-color: <?= $chip[1] ?>; border: 1px solid <?= $chip[1] ?>; border-radius: 20px">
<p class="text-806"><span class="<?= $chip[2] ?>"><?= $chip[0] ?></span></p>
</div>
<p class="text-807"><span class="text-rgb-24-60-56"><?= h($r['nama_barang']) ?></span></p>
<p class="text-808"><span class="text-rgb-24-60-56"><?= h($r['deskripsi']) ?></span></p>
<div class="divider-810"></div>
<div class="frame-811">
<p class="text-812"><span class="text-rgb-88-111-107">Kategori</span></p>
<p class="text-813"><span class="text-rgb-24-60-56"><?= h($r['nama_kategori']) ?></span></p>
</div>
<div class="frame-814">
<p class="text-815"><span class="text-rgb-88-111-107">Dibutuhkan sampai</span></p>
<p class="text-816"><span class="text-rgb-24-60-56"><?= tgl($r['tgl_sampai']) ?></span></p>
</div>
<div class="frame-817">
<p class="text-818"><span class="text-rgb-88-111-107">Dipasang</span></p>
<p class="text-819"><span class="text-rgb-24-60-56"><?= tgl($r['tgl_dipasang']) ?></span></p>
</div>
<div class="frame-820">
<p class="text-821"><span class="text-rgb-88-111-107">Jumlah tawaran</span></p>
<p class="text-822"><span class="text-rgb-24-60-56"><?= $jml['jml'] ?></span></p>
</div>
<?php if ($r['catatan'] != "") { ?>
<div class="frame-811">
<p class="text-812"><span class="text-rgb-88-111-107">Catatan</span></p>
<p class="text-813"><span class="text-rgb-24-60-56"><?= h($r['catatan']) ?></span></p>
</div>
<?php } ?>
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
</div>
</div>
</div>

<div class="frame-838">
<div class="frame-839">
<div class="icon-shield-840">
<images src="<?= $base ?>/assets/images/vector-841.svg" class="vector-841" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-842.svg" class="vector-842" alt="vector" />
</div>
<?php if ($sudah) { ?>
<p class="text-843"><span class="text-rgb-24-60-56">Tawaran terkirim</span></p>
<p class="text-844"><span class="text-rgb-88-111-107">Kamu sudah mengajukan tawaran untuk request ini. Tunggu <?= h($r['nama_lengkap']) ?> memilih tawaran.</span></p>
<?php } elseif (!$terbuka) { ?>
<p class="text-843"><span class="text-rgb-24-60-56">Request ditutup</span></p>
<p class="text-844"><span class="text-rgb-88-111-107">Request ini sudah tidak menerima tawaran baru.</span></p>
<?php } else { ?>
<p class="text-843"><span class="text-rgb-24-60-56">Punya barang ini?</span></p>
<p class="text-844"><span class="text-rgb-88-111-107">Ajukan tawaran dengan foto barang. <?= h($r['nama_lengkap']) ?> akan memilih tawaran yang paling cocok.</span></p>
<a href="?id=<?= $id ?>&ajukan=1" style="text-decoration:none">
<div class="button-primary" style="background-color: rgba(13, 128, 117, 1); box-shadow: 0px 3px 8px rgba(13, 115, 102, 0.16); border-radius: 10px">
<p class="text-846"><span class="text-white">Ajukan Tawaran</span></p>
</div>
</a>
<?php } ?>
<p class="text-847"><span class="text-rgb-88-111-107"><?= $jml['jml'] ?> orang sudah mengajukan tawaran</span></p>
</div>
</div>

</div>
</div>
<?php include '../../footer.php'; ?>

<?php if ($tampil_modal) { ?>
<a href="?id=<?= $id ?>" class="overlay-851"></a>
<div class="modal-ajukan-tawaran-852">
<div class="frame-853">
<p class="text-854"><span class="text-rgb-24-60-56">Ajukan Tawaran</span></p>
<a href="?id=<?= $id ?>" style="text-decoration:none">
<div class="icon-x-855">
<images src="<?= $base ?>/assets/images/vector-856.svg" class="vector-856" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-857.svg" class="vector-857" alt="vector" />
</div>
</a>
</div>
<p class="text-858"><span class="text-rgb-88-111-107">Untuk request: <?= h($r['nama_barang']) ?></span></p>
<form method="post" enctype="multipart/form-data" action="<?= $base ?>/proses/tawaran.php" style="display:flex;flex-direction:column;gap:16px;width:100%">
<input type="hidden" name="id_request" value="<?= $id ?>">
<div class="uploadbox">
<p class="text-860"><span class="text-rgb-24-60-56">Foto barang</span></p>
<div class="drop-area-861">
<input type="file" name="foto" class="isian" accept="image/png,image/jpeg" required>
</div>
</div>
<div class="textarea">
<p class="text-869"><span class="text-rgb-24-60-56">Catatan</span></p>
<div class="field-870">
<textarea name="catatan" class="isian" placeholder="Kondisi barang, lokasi serah terima, dll."></textarea>
</div>
</div>
<div class="input">
<p class="text-873"><span class="text-rgb-24-60-56">Usulan tenggat pengembalian</span></p>
<div class="field-874">
<input type="date" name="tenggat_usulan" class="isian" min="<?= date('Y-m-d') ?>" required>
</div>
</div>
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
</div>
</form>
</div>
<?php } ?>

</div>
</body>
</html>