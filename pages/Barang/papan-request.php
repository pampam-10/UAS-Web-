<?php
include '../../cek_login.php';
$menu_aktif = 'request';

$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';
$kat = isset($_GET['kat']) ? (int)$_GET['kat'] : 0;
$status = isset($_GET['status']) ? $_GET['status'] : '';
$urut = isset($_GET['urut']) ? $_GET['urut'] : 'baru';
$hal = isset($_GET['hal']) ? max(1, (int)$_GET['hal']) : 1;
$per_halaman = 9;

$where = "WHERE r.status IN ('open','ada_tawaran','disepakati')";
if ($cari != '') {
    $cari_aman = mysqli_real_escape_string($koneksi, $cari);
    $where .= " AND r.nama_barang LIKE '%$cari_aman%'";
}
if ($kat > 0) {
    $where .= " AND r.id_kategori = $kat";
}
if (in_array($status, ['open', 'ada_tawaran', 'disepakati'])) {
    $where .= " AND r.status = '$status'";
}
$urutan = ($urut == 'deadline') ? "r.tgl_sampai ASC" : "r.tgl_dipasang DESC";

$hasil_total = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM request r $where"));
$total = (int)$hasil_total['jml'];
$jumlah_hal = max(1, (int)ceil($total / $per_halaman));
if ($hal > $jumlah_hal) {
    $hal = $jumlah_hal;
}
$offset = ($hal - 1) * $per_halaman;

$q = mysqli_query($koneksi, "SELECT r.*, u.nama_lengkap, (SELECT COUNT(*) FROM tawaran t WHERE t.id_request = r.id_request) AS jml FROM request r JOIN users u ON r.id_peminta = u.id_user $where ORDER BY $urutan LIMIT $per_halaman OFFSET $offset");
$daftar = [];
while ($r = mysqli_fetch_assoc($q)) {
    $daftar[] = $r;
}

$kategori = mysqli_query($koneksi, "SELECT * FROM kategori WHERE jenis = 'barang'");

function tautan_hal($nomor) {
    $param = $_GET;
    $param['hal'] = $nomor;
    return '?' . http_build_query($param);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Papan Request - Surpin</title>
  <link href="https://fonts.googleapis.com/css?family=Inter&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>/assets/css/style.css">
</head>
<body>
<div class="05-papan-request-386">
<?php include '../../navbar.php'; ?>
<div class="content-400">
<div class="frame-401">
<div class="frame-402">
<p class="text-403"><span class="text-rgb-24-60-56">Papan Request</span></p>
<p class="text-404"><span class="text-rgb-88-111-107">Barang yang sedang dibutuhkan pengguna di sekitar kampus.</span></p>
</div>
<a href="buat-request.php" style="text-decoration:none">
<div class="button-primary" style="background-color: rgba(13, 128, 117, 1); box-shadow: 0px 3px 8px rgba(13, 115, 102, 0.16); border-radius: 10px">
<p class="text-406"><span class="text-white">Buat Request</span></p>
</div>
</a>
</div>

<div class="frame-407">
<form method="get" style="display:contents">
<div class="search">
<div class="field-409">
<div class="icon-search-410">
<images src="<?= $base ?>/assets/images/vector-411.svg" class="vector-411" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-412.svg" class="vector-412" alt="vector" />
</div>
<input type="text" name="cari" value="<?= h($cari) ?>" class="isian" placeholder="Cari nama barang...">
</div>
</div>
<div class="select">
<p class="text-415"><span class="text-rgb-24-60-56">Kategori</span></p>
<div class="field-416">
<select name="kat" class="isian" onchange="this.form.submit()">
<option value="0">Semua kategori</option>
<?php while ($k = mysqli_fetch_assoc($kategori)) { ?>
<option value="<?= $k['id_kategori'] ?>" <?= $kat == $k['id_kategori'] ? 'selected' : '' ?>><?= h($k['nama_kategori']) ?></option>
<?php } ?>
</select>
</div>
</div>
<div class="select">
<p class="text-421"><span class="text-rgb-24-60-56">Status</span></p>
<div class="field-422">
<select name="status" class="isian" onchange="this.form.submit()">
<option value="">Semua status</option>
<option value="open" <?= $status == 'open' ? 'selected' : '' ?>>Open</option>
<option value="ada_tawaran" <?= $status == 'ada_tawaran' ? 'selected' : '' ?>>Ada tawaran</option>
<option value="disepakati" <?= $status == 'disepakati' ? 'selected' : '' ?>>Disepakati</option>
</select>
</div>
</div>
<div class="select">
<p class="text-427"><span class="text-rgb-24-60-56">Urutkan</span></p>
<div class="field-428">
<select name="urut" class="isian" onchange="this.form.submit()">
<option value="baru" <?= $urut == 'baru' ? 'selected' : '' ?>>Terbaru</option>
<option value="deadline" <?= $urut == 'deadline' ? 'selected' : '' ?>>Tenggat terdekat</option>
</select>
</div>
</div>
<button type="submit" style="display:none"></button>
</form>
</div>

<p class="text-432"><span class="text-rgb-88-111-107">Menampilkan <?= count($daftar) ?> dari <?= $total ?> request</span></p>

<?php if (count($daftar) == 0) { ?>
<p class="text-432"><span class="text-rgb-88-111-107">Belum ada request yang cocok dengan pencarianmu.</span></p>
<?php } ?>

<?php foreach (array_chunk($daftar, 3) as $baris) { ?>
<div class="frame-433">
<?php foreach ($baris as $r) {
    $chip = chip_status($r['status']);
    $tujuan = ($r['id_peminta'] == $_SESSION['id_user']) ? 'detail-request-pemilik.php' : 'detail-request-pengguna-lain.php';
?>
<a href="<?= $tujuan ?>?id=<?= $r['id_request'] ?>" style="flex:1 1 0;min-width:0;display:flex;text-decoration:none">
<div class="card-request" style="border: 1px solid rgba(220, 231, 227, 1); box-shadow: 0px 5px 20px rgba(13, 56, 46, 0.055); border-radius: 16px">
<div class="top-435">
<p class="text-436"><span class="text-rgb-24-60-56"><?= h($r['nama_barang']) ?></span></p>
<div class="statuschip" style="background-color: <?= $chip[1] ?>; border: 1px solid <?= $chip[1] ?>">
<p class="text-438"><span class="<?= $chip[2] ?>"><?= $chip[0] ?></span></p>
</div>
</div>
<p class="text-439"><span class="text-rgb-88-111-107"><?= h($r['deskripsi']) ?></span></p>
<div class="meta-440">
<p class="text-441"><span class="text-rgb-88-111-107">Butuh sampai <?= tgl($r['tgl_sampai']) ?></span></p>
<p class="text-442"><span class="text-rgb-24-60-56"><?= $r['jml'] == 0 ? 'Belum ada tawaran' : $r['jml'] . ' tawaran' ?></span></p>
</div>
<div class="divider-443"></div>
<div class="requester-444">
<div class="avatar" style="background-color: rgba(231, 244, 239, 1)">
<div class="icon-user-446">
<images src="<?= $base ?>/assets/images/vector-447.svg" class="vector-447" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-448.svg" class="vector-448" alt="vector" />
</div>
</div>
<p class="text-449"><span class="text-rgb-24-60-56"><?= h($r['nama_lengkap']) ?></span></p>
<div class="badge-verified" style="background-color: rgba(229, 245, 235, 1); border: 1px solid rgba(229, 245, 235, 1); border-radius: 20px">
<div class="icon-shield-451">
<images src="<?= $base ?>/assets/images/vector-452.svg" class="vector-452" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-453.svg" class="vector-453" alt="vector" />
</div>
<p class="text-454"><span class="text-rgb-22-112-76">Terverifikasi</span></p>
</div>
</div>
</div>
</a>
<?php } ?>
<?php for ($i = count($baris); $i < 3; $i++) { ?>
<div style="flex:1 1 0"></div>
<?php } ?>
</div>
<?php } ?>

<div class="frame-625">
<?php if ($hal > 1) { ?>
<a href="<?= tautan_hal($hal - 1) ?>" style="text-decoration:none">
<div class="button-secondary" style="border: 1px solid rgba(220, 231, 227, 1); border-radius: 10px">
<p class="text-627"><span class="text-rgb-24-60-56">Sebelumnya</span></p>
</div>
</a>
<?php } ?>
<?php for ($i = 1; $i <= $jumlah_hal; $i++) { ?>
<a href="<?= tautan_hal($i) ?>" style="text-decoration:none">
<?php if ($i == $hal) { ?>
<div class="frame-628"><p class="text-629"><span class="text-white"><?= $i ?></span></p></div>
<?php } else { ?>
<div class="frame-630"><p class="text-631"><span class="text-rgb-24-60-56"><?= $i ?></span></p></div>
<?php } ?>
</a>
<?php } ?>
<?php if ($hal < $jumlah_hal) { ?>
<a href="<?= tautan_hal($hal + 1) ?>" style="text-decoration:none">
<div class="button-secondary" style="border: 1px solid rgba(220, 231, 227, 1); border-radius: 10px">
<p class="text-639"><span class="text-rgb-24-60-56">Berikutnya</span></p>
</div>
</a>
<?php } ?>
</div>
</div>
<?php include '../../footer.php'; ?>
</div>
</body>
</html>