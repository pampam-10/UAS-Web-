<?php
include 'cek_login.php';

$req = mysqli_query($koneksi, "SELECT r.*, u.nama_lengkap, (SELECT COUNT(*) FROM tawaran t WHERE t.id_request = r.id_request) AS jml FROM request r JOIN users u ON r.id_peminta = u.id_user WHERE r.status IN ('open','ada_tawaran') ORDER BY r.tgl_dipasang DESC LIMIT 3");
$daftar_req = [];
while ($r = mysqli_fetch_assoc($req)) {
    $daftar_req[] = $r;
}

$jas = mysqli_query($koneksi, "SELECT j.*, u.nama_lengkap,
  (SELECT ROUND(AVG(rating), 1) FROM ulasan WHERE id_penerima = j.id_penyedia) AS rata,
  (SELECT COUNT(*) FROM ulasan WHERE id_penerima = j.id_penyedia) AS jml_ulasan,
  (SELECT file_portofolio FROM portofolio_jasa WHERE id_jasa = j.id_jasa ORDER BY id_portofolio LIMIT 1) AS sampul
  FROM jasa j JOIN users u ON j.id_penyedia = u.id_user
  WHERE j.status = 'aktif'
  ORDER BY COALESCE(rata, 0) DESC, jml_ulasan DESC LIMIT 3");
$daftar_jasa = [];
while ($j = mysqli_fetch_assoc($jas)) {
    $daftar_jasa[] = $j;
}

$akhiran = ['per project' => '', 'per jam' => '/jam', 'per hari' => '/hari'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Surpin</title>
  <link href="https://fonts.googleapis.com/css?family=Inter&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>/assets/css/style.css">
</head>
<body>
<div class="01-beranda-1">
<?php include 'navbar.php'; ?>

<div class="hero-15">
<div class="statuschip" style="background-color: rgba(229, 245, 235, 1); border: 1px solid rgba(229, 245, 235, 1); border-radius: 20px">
<p class="text-17"><span class="text-rgb-22-112-76">Platform pinjam barang &amp; jasa sekitar kampus</span></p>
</div>
<p class="text-18"><span class="text-rgb-24-60-56">Pinjam barang dan cari jasa dari orang sekitar kampus</span></p>
<p class="text-19"><span class="text-rgb-88-111-107">Pasang kebutuhanmu di papan request, terima tawaran dari pengguna terverifikasi, lalu pilih yang paling terpercaya.</span></p>
<div class="frame-20">
<a href="<?= $base ?>/pages/barang/papan-request.php" style="text-decoration:none">
<div class="button-primary" style="background-color: rgba(13, 128, 117, 1); box-shadow: 0px 3px 8px rgba(13, 115, 102, 0.16); border-radius: 10px">
<p class="text-22"><span class="text-white">Lihat Papan Request</span></p>
</div>
</a>
<a href="<?= $base ?>/pages/jasa-profil/katalog-jasa.php" style="text-decoration:none">
<div class="button-secondary" style="border: 1px solid rgba(220, 231, 227, 1); border-radius: 10px">
<p class="text-24"><span class="text-rgb-24-60-56">Cari Jasa</span></p>
</div>
</a>
</div>
<div class="frame-25">
<div class="frame-26">
<div class="icon-shield-27">
<images src="<?= $base ?>/assets/images/vector-28.svg" class="vector-28" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-29.svg" class="vector-29" alt="vector" />
</div>
<p class="text-30"><span class="text-rgb-24-60-56">Akun terverifikasi KTP</span></p>
</div>
<div class="frame-31">
<div class="icon-shield-32">
<images src="<?= $base ?>/assets/images/vector-33.svg" class="vector-33" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-34.svg" class="vector-34" alt="vector" />
</div>
<p class="text-35"><span class="text-rgb-24-60-56">Bukti foto setiap serah terima</span></p>
</div>
<div class="frame-36">
<div class="icon-shield-37">
<images src="<?= $base ?>/assets/images/vector-38.svg" class="vector-38" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-39.svg" class="vector-39" alt="vector" />
</div>
<p class="text-40"><span class="text-rgb-24-60-56">Skor kepercayaan dari riwayat transaksi</span></p>
</div>
</div>
<images src="<?= $base ?>/assets/images/node-41.png" class="node-41" alt="kebersamaan-komunitas-kampus" />
</div>

<div class="cara-kerja-42">
<div class="frame-43">
<p class="text-44"><span class="text-rgb-24-60-56">Cara Kerja</span></p>
</div>
<div class="frame-45">
<div class="frame-46">
<div class="frame-47"><p class="text-48"><span class="text-white">1</span></p></div>
<p class="text-49"><span class="text-rgb-24-60-56">Pasang request</span></p>
<p class="text-50"><span class="text-rgb-88-111-107">Tulis barang yang dibutuhkan dan sampai kapan.</span></p>
</div>
<div class="frame-51">
<div class="frame-52"><p class="text-53"><span class="text-white">2</span></p></div>
<p class="text-54"><span class="text-rgb-24-60-56">Terima tawaran</span></p>
<p class="text-55"><span class="text-rgb-88-111-107">Pengguna lain menawarkan barangnya beserta foto.</span></p>
</div>
<div class="frame-56">
<div class="frame-57"><p class="text-58"><span class="text-white">3</span></p></div>
<p class="text-59"><span class="text-rgb-24-60-56">Pilih yang terpercaya</span></p>
<p class="text-60"><span class="text-rgb-88-111-107">Lihat skor kepercayaan, rating, dan riwayat.</span></p>
</div>
<div class="frame-61">
<div class="frame-62"><p class="text-63"><span class="text-white">4</span></p></div>
<p class="text-64"><span class="text-rgb-24-60-56">Serah terima</span></p>
<p class="text-65"><span class="text-rgb-88-111-107">Unggah foto bukti saat menyerahkan dan mengembalikan.</span></p>
</div>
</div>
</div>

<div class="request-terbaru-66">
<div class="frame-67">
<p class="text-68"><span class="text-rgb-24-60-56">Request Terbaru</span></p>
<a href="<?= $base ?>/pages/barang/papan-request.php" style="text-decoration:none"><p class="text-69"><span class="text-rgb-24-60-56">Lihat semua</span></p></a>
</div>
<?php if (count($daftar_req) == 0) { ?>
<p class="text-76"><span class="text-rgb-88-111-107">Belum ada request. Jadilah yang pertama membuat request.</span></p>
<?php } ?>
<div class="frame-70">
<?php foreach ($daftar_req as $r) {
    $chip = chip_status($r['status']);
    $tujuan = ($r['id_peminta'] == $_SESSION['id_user']) ? 'detail-request-pemilik.php' : 'detail-request-pengguna-lain.php';
?>
<a href="<?= $base ?>/pages/barang/<?= $tujuan ?>?id=<?= $r['id_request'] ?>" style="flex:1 1 0;min-width:0;display:flex;text-decoration:none">
<div class="card-request" style="border: 1px solid rgba(220, 231, 227, 1); box-shadow: 0px 5px 20px rgba(13, 56, 46, 0.06); border-radius: 16px">
<div class="top-72">
<p class="text-73"><span class="text-rgb-24-60-56"><?= h($r['nama_barang']) ?></span></p>
<div class="statuschip" style="background-color: <?= $chip[1] ?>; border: 1px solid <?= $chip[1] ?>">
<p class="text-75"><span class="<?= $chip[2] ?>"><?= $chip[0] ?></span></p>
</div>
</div>
<p class="text-76"><span class="text-rgb-88-111-107"><?= h($r['deskripsi']) ?></span></p>
<div class="meta-77">
<p class="text-78"><span class="text-rgb-88-111-107">Butuh sampai <?= tgl($r['tgl_sampai']) ?></span></p>
<p class="text-79"><span class="text-rgb-24-60-56"><?= $r['jml'] == 0 ? 'Belum ada tawaran' : $r['jml'] . ' tawaran' ?></span></p>
</div>
<div class="divider-80"></div>
<div class="requester-81">
<div class="avatar" style="background-color: rgba(231, 244, 239, 1)">
<div class="icon-user-83">
<images src="<?= $base ?>/assets/images/vector-84.svg" class="vector-84" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-85.svg" class="vector-85" alt="vector" />
</div>
</div>
<p class="text-86"><span class="text-rgb-24-60-56"><?= h($r['nama_lengkap']) ?></span></p>
<div class="badge-verified" style="background-color: rgba(229, 245, 235, 1); border: 1px solid rgba(229, 245, 235, 1); border-radius: 20px">
<div class="icon-shield-88">
<images src="<?= $base ?>/assets/images/vector-89.svg" class="vector-89" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-90.svg" class="vector-90" alt="vector" />
</div>
<p class="text-91"><span class="text-rgb-24-60-56">Terverifikasi</span></p>
</div>
</div>
</div>
</a>
<?php } ?>
</div>
</div>

<div class="jasa-populer-134">
<div class="frame-135">
<p class="text-136"><span class="text-rgb-24-60-56">Jasa Populer</span></p>
<a href="<?= $base ?>/pages/jasa-profil/katalog-jasa.php" style="text-decoration:none"><p class="text-137"><span class="text-rgb-24-60-56">Lihat semua</span></p></a>
</div>
<?php if (count($daftar_jasa) == 0) { ?>
<p class="text-76"><span class="text-rgb-88-111-107">Belum ada jasa yang aktif.</span></p>
<?php } ?>
<div class="frame-138">
<?php foreach ($daftar_jasa as $j) { ?>
<a href="<?= $base ?>/pages/jasa-profil/detail-jasa.php?id=<?= $j['id_jasa'] ?>" style="flex:1 1 0;min-width:0;display:flex;text-decoration:none">
<div class="card-service" style="border: 1px solid rgba(220, 231, 227, 1); box-shadow: 0px 5px 20px rgba(13, 56, 46, 0.06); border-radius: 16px; overflow:hidden">
<?php if ($j['sampul'] != "") { ?>
<images src="<?= $base ?>/uploads/<?= h($j['sampul']) ?>" class="image-placeholder" alt="sampul jasa" style="height:160px;object-fit:cover">
<?php } else { ?>
<div class="image-placeholder" style="height:160px;background-color:#e7f4ef"></div>
<?php } ?>
<div class="body-141">
<p class="text-142"><span class="text-rgb-24-60-56"><?= h($j['nama_jasa']) ?></span></p>
<div class="provider-143">
<p class="text-144"><span class="text-rgb-88-111-107">oleh <?= h($j['nama_lengkap']) ?></span></p>
<div class="badge-verified" style="background-color: rgba(229, 245, 235, 1); border: 1px solid rgba(229, 245, 235, 1); border-radius: 20px">
<div class="icon-shield-146">
<images src="<?= $base ?>/assets/images/vector-147.svg" class="vector-147" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-148.svg" class="vector-148" alt="vector" />
</div>
<p class="text-149"><span class="text-rgb-24-60-56">Terverifikasi</span></p>
</div>
</div>
<div class="rating">
<div class="icon-star-151">
<images src="<?= $base ?>/assets/images/vector-152.svg" class="vector-152" alt="vector" />
</div>
<p class="text-153"><span class="text-rgb-24-60-56"><?= $j['jml_ulasan'] > 0 ? $j['rata'] : '-' ?></span></p>
<p class="text-154"><span class="text-rgb-88-111-107">(<?= $j['jml_ulasan'] ?> ulasan)</span></p>
</div>
<div class="divider-155"></div>
<div class="price-156">
<p class="text-157"><span class="text-rgb-88-111-107">Mulai dari</span></p>
<p class="text-158"><span class="text-rgb-24-60-56">Rp<?= number_format($j['harga_mulai'], 0, ',', '.') ?><?= $akhiran[$j['satuan']] ?></span></p>
</div>
</div>
</div>
</a>
<?php } ?>
</div>
</div>

<?php include 'footer.php'; ?>
</div>
</body>
</html>