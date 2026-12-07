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

$total = jumlah($koneksi, "SELECT COUNT(*) AS jml FROM request r $where");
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

function daftar_halaman($hal, $jumlah) {
    $pilih = [1, $hal - 1, $hal, $hal + 1, $jumlah];
    $hasil = [];
    foreach ($pilih as $p) {
        if ($p >= 1 && $p <= $jumlah && !in_array($p, $hasil)) {
            $hasil[] = $p;
        }
    }
    sort($hasil);
    $keluar = [];
    foreach ($hasil as $i => $p) {
        if ($i > 0 && $p - $hasil[$i - 1] > 1) {
            $keluar[] = '…';
        }
        $keluar[] = $p;
    }
    return $keluar;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Papan Request - Surpin</title>
  <link href="https://fonts.googleapis.com/css?family=Inter:400,500,600,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>/assets/css/surpin.css">
</head>
<body>
<div class="halaman">
<?php include '../../layout/navbar.php'; ?>
<main class="konten">

<div class="kepala-halaman">
<div class="kepala-kartu">
<h1 class="judul-halaman">Papan Request</h1>
<p class="sub">Barang yang sedang dibutuhkan pengguna di sekitar kampus.</p>
</div>
<a href="buat-request.php" class="tombol">Buat Request</a>
</div>

<<<<<<< HEAD
<form method="get" class="saring">
<div class="cari">
<?= ikon('cari', 18) ?>
=======
<div class="frame-407">
<form method="get" style="display:contents">
<div class="search">
<div class="field-409">
<div class="icon-search-410">
<images src="<?= $base ?>/assets/images/vector-411.svg" class="vector-411" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-412.svg" class="vector-412" alt="vector" />
</div>
>>>>>>> c5ab660a84314c76b46965d4700302e074c12c27
<input type="text" name="cari" value="<?= h($cari) ?>" class="isian" placeholder="Cari nama barang...">
</div>
<div class="kolom">
<label>Kategori</label>
<select name="kat" class="isian" onchange="this.form.submit()">
<option value="0">Semua kategori</option>
<?php while ($k = mysqli_fetch_assoc($kategori)) { ?>
<option value="<?= $k['id_kategori'] ?>" <?= $kat == $k['id_kategori'] ? 'selected' : '' ?>><?= h($k['nama_kategori']) ?></option>
<?php } ?>
</select>
</div>
<div class="kolom">
<label>Status</label>
<select name="status" class="isian" onchange="this.form.submit()">
<option value="">Semua status</option>
<option value="open" <?= $status == 'open' ? 'selected' : '' ?>>Open</option>
<option value="ada_tawaran" <?= $status == 'ada_tawaran' ? 'selected' : '' ?>>Ada tawaran</option>
<option value="disepakati" <?= $status == 'disepakati' ? 'selected' : '' ?>>Disepakati</option>
</select>
</div>
<div class="kolom">
<label>Urutkan</label>
<select name="urut" class="isian" onchange="this.form.submit()">
<option value="baru" <?= $urut == 'baru' ? 'selected' : '' ?>>Terbaru</option>
<option value="deadline" <?= $urut == 'deadline' ? 'selected' : '' ?>>Tenggat terdekat</option>
</select>
</div>
<button type="submit" style="display:none"></button>
</form>

<p class="sub">Menampilkan <?= count($daftar) ?> dari <?= $total ?> request</p>

<?php if (count($daftar) == 0) { ?>
<p class="sub">Belum ada request yang cocok dengan pencarianmu.</p>
<?php } ?>

<div class="grid-3">
<?php foreach ($daftar as $r) {
    $tujuan = ($r['id_peminta'] == $_SESSION['id_user']) ? 'detail-request-pemilik.php' : 'detail-request-pengguna-lain.php';
?>
<<<<<<< HEAD
<a href="<?= $tujuan ?>?id=<?= $r['id_request'] ?>" class="kartu-request">
<div class="kartu-atas">
<h3><?= h($r['nama_barang']) ?></h3>
<?= chip_html($r['status']) ?>
=======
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
>>>>>>> c5ab660a84314c76b46965d4700302e074c12c27
</div>
<p class="kartu-deskripsi"><?= h($r['deskripsi']) ?></p>
<div class="kartu-meta">
<span>Butuh sampai <?= tgl($r['tgl_sampai']) ?></span>
<strong><?= $r['jml'] == 0 ? 'Belum ada tawaran' : $r['jml'] . ' tawaran' ?></strong>
</div>
<div class="garis"></div>
<div class="peminta">
<span class="avatar avatar-kecil"><?= ikon('user', 16) ?></span>
<span class="tebal"><?= h($r['nama_lengkap']) ?></span>
<span class="lencana"><?= ikon('perisai', 12) ?> Terverifikasi</span>
</div>
</a>
<?php } ?>
</div>

<?php if ($jumlah_hal > 1) { ?>
<div class="paging">
<?php if ($hal > 1) { ?>
<a href="<?= tautan_hal($hal - 1) ?>" class="tombol tombol-kedua">Sebelumnya</a>
<?php } ?>
<?php foreach (daftar_halaman($hal, $jumlah_hal) as $p) { ?>
<?php if ($p === '…') { ?>
<span class="nomor">…</span>
<?php } else { ?>
<a href="<?= tautan_hal($p) ?>" class="nomor <?= $p == $hal ? 'aktif' : '' ?>"><?= $p ?></a>
<?php } ?>
<?php } ?>
<?php if ($hal < $jumlah_hal) { ?>
<a href="<?= tautan_hal($hal + 1) ?>" class="tombol tombol-kedua">Berikutnya</a>
<?php } ?>
</div>
<?php } ?>

</main>
<?php include '../../layout/footer.php'; ?>
</div>
</body>
</html>