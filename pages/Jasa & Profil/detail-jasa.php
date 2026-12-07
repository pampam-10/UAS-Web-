<?php
include '../../cek_login.php';
$menu_aktif = 'jasa';
$id = (int)$_GET['id'];
$saya = (int)$_SESSION['id_user'];

$j = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT j.*, k.nama_kategori, u.nama_lengkap, u.jenis_pengguna, u.skor_kepercayaan, u.jumlah_terlambat,
  (SELECT ROUND(AVG(rating), 1) FROM ulasan WHERE id_penerima = u.id_user) AS rata,
  (SELECT COUNT(*) FROM ulasan WHERE id_penerima = u.id_user) AS jml_ulasan,
  ((SELECT COUNT(*) FROM peminjaman WHERE status = 'selesai' AND (id_pemilik = u.id_user OR id_peminjam = u.id_user))
   + (SELECT COUNT(*) FROM pesanan_jasa ps JOIN jasa jj ON ps.id_jasa = jj.id_jasa WHERE ps.status = 'selesai' AND (ps.id_pemesan = u.id_user OR jj.id_penyedia = u.id_user))) AS jml_selesai
  FROM jasa j JOIN users u ON j.id_penyedia = u.id_user JOIN kategori k ON j.id_kategori = k.id_kategori
  WHERE j.id_jasa = $id"));

if (!$j || ($j['status'] != 'aktif' && $j['id_penyedia'] != $saya)) {
    die("Jasa tidak ditemukan");
}
$milik_sendiri = ($j['id_penyedia'] == $saya);

$foto = [];
$po = mysqli_query($koneksi, "SELECT file_portofolio FROM portofolio_jasa WHERE id_jasa = $id ORDER BY id_portofolio");
while ($f = mysqli_fetch_assoc($po)) {
    $foto[] = $f['file_portofolio'];
}

$ulasan = mysqli_query($koneksi, "SELECT l.*, p.nama_lengkap FROM ulasan l JOIN users p ON l.id_pemberi = p.id_user WHERE l.id_penerima = " . (int)$j['id_penyedia'] . " ORDER BY l.tgl_ulasan DESC LIMIT 5");

$akhiran = ['per project' => '', 'per jam' => '/jam', 'per hari' => '/hari'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($j['nama_jasa']) ?> - Surpin</title>
  <link href="https://fonts.googleapis.com/css?family=Inter&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>/assets/css/style.css">
</head>
<body>
<div class="10-detail-jasa-1190">
<?php include '../../navbar.php'; ?>
<div class="content-1204">
<div class="frame-1205">
<a href="katalog-jasa.php" style="text-decoration:none"><p class="text-1206"><span class="text-rgb-88-111-107">Katalog Jasa</span></p></a>
<p class="text-1207"><span class="text-rgb-88-111-107">/</span></p>
<a href="katalog-jasa.php?kat=<?= $j['id_kategori'] ?>" style="text-decoration:none"><p class="text-1208"><span class="text-rgb-88-111-107"><?= h($j['nama_kategori']) ?></span></p></a>
<p class="text-1209"><span class="text-rgb-88-111-107">/</span></p>
<p class="text-1210"><span class="text-rgb-24-60-56"><?= h($j['nama_jasa']) ?></span></p>
</div>
<div class="frame-1211">

<div class="frame-1212">
<?php if (count($foto) > 0) { ?>
<images src="<?= $base ?>/uploads/<?= h($foto[0]) ?>" class="image-placeholder" alt="portofolio" style="height:320px;object-fit:cover;border-radius:12px">
<?php } else { ?>
<div class="image-placeholder" style="height:320px;background-color:#e7f4ef;border-radius:12px"></div>
<?php } ?>
<?php if (count($foto) > 1) { ?>
<div class="frame-1214">
<?php foreach (array_slice($foto, 1, 4) as $nama_foto) { ?>
<images src="<?= $base ?>/uploads/<?= h($nama_foto) ?>" class="image-placeholder" alt="portofolio" style="flex:1;min-width:0;height:80px;object-fit:cover;border-radius:8px">
<?php } ?>
</div>
<?php } ?>
<div class="frame-1219">
<p class="text-1220"><span class="text-rgb-24-60-56"><?= h($j['nama_jasa']) ?></span></p>
<div class="frame-1221">
<div class="rating">
<div class="icon-star-1223">
<images src="<?= $base ?>/assets/images/vector-1224.svg" class="vector-1224" alt="vector" />
</div>
<p class="text-1225"><span class="text-rgb-24-60-56"><?= $j['jml_ulasan'] > 0 ? $j['rata'] : '-' ?></span></p>
<p class="text-1226"><span class="text-rgb-88-111-107">(<?= $j['jml_ulasan'] ?> ulasan)</span></p>
</div>
<div class="badge-verified" style="background-color: rgba(229, 245, 235, 1); border: 1px solid rgba(229, 245, 235, 1); border-radius: 20px">
<div class="icon-shield-1228">
<images src="<?= $base ?>/assets/images/vector-1229.svg" class="vector-1229" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-1230.svg" class="vector-1230" alt="vector" />
</div>
<p class="text-1231"><span class="text-rgb-22-112-76"><?= $j['status'] == 'aktif' ? 'Jasa terverifikasi' : 'Menunggu verifikasi' ?></span></p>
</div>
<div class="statuschip" style="background-color: rgba(229, 245, 235, 1); border: 1px solid rgba(229, 245, 235, 1); border-radius: 20px">
<p class="text-1233"><span class="text-rgb-22-112-76"><?= h($j['nama_kategori']) ?></span></p>
</div>
</div>
</div>
<div class="divider-1234"></div>
<p class="text-1235"><span class="text-rgb-24-60-56">Deskripsi</span></p>
<p class="text-1236"><span class="text-rgb-24-60-56"><?= nl2br(h($j['deskripsi'])) ?></span></p>
<p class="text-1237"><span class="text-rgb-24-60-56">Yang kamu dapat</span></p>
<div class="frame-1238">
<div class="frame-1239">
<div class="icon-check-1240">
<images src="<?= $base ?>/assets/images/vector-1241.svg" class="vector-1241" alt="vector" />
</div>
<p class="text-1242"><span class="text-rgb-24-60-56">Estimasi pengerjaan <?= h($j['estimasi']) ?></span></p>
</div>
<div class="frame-1239">
<div class="icon-check-1240">
<images src="<?= $base ?>/assets/images/vector-1241.svg" class="vector-1241" alt="vector" />
</div>
<p class="text-1242"><span class="text-rgb-24-60-56">Harga mulai Rp<?= number_format($j['harga_mulai'], 0, ',', '.') ?> <?= h($j['satuan']) ?></span></p>
</div>
<div class="frame-1239">
<div class="icon-check-1240">
<images src="<?= $base ?>/assets/images/vector-1241.svg" class="vector-1241" alt="vector" />
</div>
<p class="text-1242"><span class="text-rgb-24-60-56">Pembayaran langsung dengan penyedia</span></p>
</div>
</div>
<div class="divider-1255"></div>
<div class="frame-1256">
<p class="text-1257"><span class="text-rgb-24-60-56">Ulasan (<?= $j['jml_ulasan'] ?>)</span></p>
</div>
<div class="frame-1259">
<?php if ($j['jml_ulasan'] == 0) { ?>
<p class="text-1236"><span class="text-rgb-88-111-107">Belum ada ulasan.</span></p>
<?php } ?>
<?php while ($l = mysqli_fetch_assoc($ulasan)) { ?>
<div class="review-item" style="border: 1px solid rgba(220, 231, 227, 1)">
<div class="avatar" style="background-color: rgba(231, 244, 239, 1)">
<div class="icon-user-1262">
<images src="<?= $base ?>/assets/images/vector-1263.svg" class="vector-1263" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-1264.svg" class="vector-1264" alt="vector" />
</div>
</div>
<div class="frame-1265">
<div class="frame-1266">
<p class="text-1267"><span class="text-rgb-24-60-56"><?= h($l['nama_lengkap']) ?></span></p>
<div class="rating">
<div class="icon-star-1269">
<images src="<?= $base ?>/assets/images/vector-1270.svg" class="vector-1270" alt="vector" />
</div>
<p class="text-1271"><span class="text-rgb-24-60-56"><?= number_format($l['rating'], 1) ?></span></p>
</div>
<p class="text-1273"><span class="text-rgb-88-111-107"><?= tgl($l['tgl_ulasan']) ?></span></p>
</div>
<p class="text-1274"><span class="text-rgb-24-60-56"><?= h($l['komentar']) ?></span></p>
</div>
</div>
<?php } ?>
</div>
</div>

<div class="frame-1305">
<p class="text-1306"><span class="text-rgb-88-111-107">Mulai dari</span></p>
<p class="text-1307"><span class="text-rgb-24-60-56">Rp<?= number_format($j['harga_mulai'], 0, ',', '.') ?><?= $akhiran[$j['satuan']] ?></span></p>
<div class="frame-1308">
<div class="icon-clock-1309">
<images src="<?= $base ?>/assets/images/vector-1310.svg" class="vector-1310" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-1311.svg" class="vector-1311" alt="vector" />
</div>
<p class="text-1312"><span class="text-rgb-24-60-56">Estimasi <?= h($j['estimasi']) ?></span></p>
</div>

<?php if ($milik_sendiri) { ?>
<p class="text-1315"><span class="text-rgb-88-111-107">Ini jasa milikmu. <?= $j['status'] == 'aktif' ? 'Pesanan masuk bisa kamu lihat di Transaksi Saya.' : 'Jasa belum tampil di katalog sampai diverifikasi admin.' ?></span></p>
<?php } else { ?>
<form method="post" action="<?= $base ?>/proses/pesan_jasa.php" style="display:flex;flex-direction:column;gap:12px;width:100%">
<input type="hidden" name="id_jasa" value="<?= $id ?>">
<textarea name="catatan" class="isian" placeholder="Tulis kebutuhanmu untuk penyedia" required style="border:1px solid rgba(220,231,227,1);border-radius:8px;padding:10px 12px;box-sizing:border-box"></textarea>
<button type="submit" class="button-primary" style="border:none;cursor:pointer;background-color: rgba(13, 128, 117, 1); box-shadow: 0px 3px 8px rgba(13, 115, 102, 0.16); border-radius: 10px">
<p class="text-1314"><span class="text-white">Pesan Jasa</span></p>
</button>
</form>
<p class="text-1315"><span class="text-rgb-88-111-107">Pembayaran dilakukan langsung dengan penyedia. Nomor WhatsApp tampil setelah pesanan diterima.</span></p>
<?php } ?>

<div class="divider-1316"></div>
<div class="frame-1317">
<div class="avatar" style="background-color: rgba(231, 244, 239, 1)">
<div class="icon-user-1319">
<images src="<?= $base ?>/assets/images/vector-1320.svg" class="vector-1320" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-1321.svg" class="vector-1321" alt="vector" />
</div>
</div>
<div class="frame-1322">
<p class="text-1323"><span class="text-rgb-24-60-56"><?= h($j['nama_lengkap']) ?></span></p>
<div class="frame-1324">
<div class="badge-verified" style="background-color: rgba(229, 245, 235, 1); border: 1px solid rgba(229, 245, 235, 1); border-radius: 20px">
<div class="icon-shield-1326">
<images src="<?= $base ?>/assets/images/vector-1327.svg" class="vector-1327" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-1328.svg" class="vector-1328" alt="vector" />
</div>
<p class="text-1329"><span class="text-rgb-22-112-76">Terverifikasi</span></p>
</div>
<?php if ($j['jenis_pengguna'] == 'mahasiswa') { ?>
<div class="badge-mahasiswa" style="background-color: rgba(229, 245, 235, 1); border: 1px solid rgba(229, 245, 235, 1); border-radius: 20px">
<div class="icon-cap-1331">
<images src="<?= $base ?>/assets/images/vector-1332.svg" class="vector-1332" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-1333.svg" class="vector-1333" alt="vector" />
</div>
<p class="text-1334"><span class="text-rgb-22-112-76">Mahasiswa</span></p>
</div>
<?php } ?>
</div>
</div>
</div>
<div class="frame-1335">
<div class="frame-1336">
<p class="text-1337"><span class="text-rgb-88-111-107">Skor kepercayaan</span></p>
<p class="text-1338"><span class="text-rgb-24-60-56"><?= $j['skor_kepercayaan'] ?></span></p>
</div>
<div class="frame-1339">
<p class="text-1340"><span class="text-rgb-88-111-107">Rating</span></p>
<p class="text-1341"><span class="text-rgb-24-60-56"><?= $j['jml_ulasan'] > 0 ? $j['rata'] : '-' ?></span></p>
</div>
</div>
<div class="frame-1342">
<div class="frame-1343">
<p class="text-1344"><span class="text-rgb-88-111-107">Transaksi selesai</span></p>
<p class="text-1345"><span class="text-rgb-24-60-56"><?= $j['jml_selesai'] ?></span></p>
</div>
<div class="frame-1346">
<p class="text-1347"><span class="text-rgb-88-111-107">Terlambat</span></p>
<p class="text-1348"><span class="text-rgb-24-60-56"><?= $j['jumlah_terlambat'] ?> kali</span></p>
</div>
</div>
<a href="profil-pengguna.php?id=<?= $j['id_penyedia'] ?>" style="text-decoration:none">
<div class="button-secondary" style="border: 1px solid rgba(220, 231, 227, 1); border-radius: 10px">
<p class="text-1350"><span class="text-rgb-24-60-56">Lihat Profil</span></p>
</div>
</a>
</div>

</div>
</div>
<?php include '../../footer.php'; ?>
</div>
</body>
</html>