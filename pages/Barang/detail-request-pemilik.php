<?php
include '../../cek_login.php';
$menu_aktif = 'request';
$id = (int)$_GET['id'];
$saya = (int)$_SESSION['id_user'];

$r = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT r.*, k.nama_kategori, u.nama_lengkap, u.jenis_pengguna, u.skor_kepercayaan FROM request r JOIN users u ON r.id_peminta = u.id_user JOIN kategori k ON r.id_kategori = k.id_kategori WHERE r.id_request = $id"));
if (!$r) {
    die("Request tidak ditemukan");
}
if ($r['id_peminta'] != $saya) {
    pindah("pages/barang/detail-request-pengguna-lain.php?id=$id");
}

$chip = chip_status($r['status']);
$tawaran = mysqli_query($koneksi, "SELECT t.*, u.nama_lengkap, u.skor_kepercayaan, u.jumlah_terlambat,
  (SELECT ROUND(AVG(rating), 1) FROM ulasan WHERE id_penerima = u.id_user) AS rata,
  (SELECT COUNT(*) FROM ulasan WHERE id_penerima = u.id_user) AS jml_ulasan,
  (SELECT COUNT(*) FROM peminjaman WHERE status = 'selesai' AND (id_pemilik = u.id_user OR id_peminjam = u.id_user)) AS jml_selesai
  FROM tawaran t JOIN users u ON t.id_penawar = u.id_user
  WHERE t.id_request = $id ORDER BY u.skor_kepercayaan DESC");
$daftar = [];
while ($t = mysqli_fetch_assoc($tawaran)) {
    $daftar[] = $t;
}
$masih_buka = in_array($r['status'], ['open', 'ada_tawaran']);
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
<div class="node-643">
<?php include '../../navbar.php'; ?>
<div class="content-657">
<div class="frame-658">
<a href="papan-request.php" style="text-decoration:none"><p class="text-659"><span class="text-rgb-88-111-107">Papan Request</span></p></a>
<p class="text-660"><span class="text-rgb-88-111-107">/</span></p>
<p class="text-661"><span class="text-rgb-24-60-56"><?= h($r['nama_barang']) ?></span></p>
</div>
<div class="frame-662">

<div class="frame-663">
<div class="statuschip" style="background-color: <?= $chip[1] ?>; border: 1px solid <?= $chip[1] ?>; border-radius: 20px">
<p class="text-665"><span class="<?= $chip[2] ?>"><?= $chip[0] ?></span></p>
</div>
<p class="text-666"><span class="text-rgb-24-60-56"><?= h($r['nama_barang']) ?></span></p>
<p class="text-667"><span class="text-rgb-24-60-56"><?= h($r['deskripsi']) ?></span></p>
<div class="divider-669"></div>
<div class="frame-670">
<p class="text-671"><span class="text-rgb-88-111-107">Kategori</span></p>
<p class="text-672"><span class="text-rgb-24-60-56"><?= h($r['nama_kategori']) ?></span></p>
</div>
<div class="frame-673">
<p class="text-674"><span class="text-rgb-88-111-107">Dibutuhkan sampai</span></p>
<p class="text-675"><span class="text-rgb-24-60-56"><?= tgl($r['tgl_sampai']) ?></span></p>
</div>
<div class="frame-676">
<p class="text-677"><span class="text-rgb-88-111-107">Dipasang</span></p>
<p class="text-678"><span class="text-rgb-24-60-56"><?= tgl($r['tgl_dipasang']) ?></span></p>
</div>
<div class="frame-679">
<p class="text-680"><span class="text-rgb-88-111-107">Jumlah tawaran</span></p>
<p class="text-681"><span class="text-rgb-24-60-56"><?= count($daftar) ?></span></p>
</div>
<?php if ($r['catatan'] != "") { ?>
<div class="frame-670">
<p class="text-671"><span class="text-rgb-88-111-107">Catatan</span></p>
<p class="text-672"><span class="text-rgb-24-60-56"><?= h($r['catatan']) ?></span></p>
</div>
<?php } ?>
<div class="divider-682"></div>
<div class="frame-683">
<div class="avatar" style="background-color: rgba(231, 244, 239, 1)">
<div class="icon-user-685">
<images src="<?= $base ?>/assets/images/vector-686.svg" class="vector-686" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-687.svg" class="vector-687" alt="vector" />
</div>
</div>
<div class="frame-688">
<div class="frame-689">
<p class="text-690"><span class="text-rgb-24-60-56"><?= h($r['nama_lengkap']) ?></span></p>
<div class="badge-verified" style="background-color: rgba(229, 245, 235, 1); border: 1px solid rgba(229, 245, 235, 1); border-radius: 20px">
<div class="icon-shield-692">
<images src="<?= $base ?>/assets/images/vector-693.svg" class="vector-693" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-694.svg" class="vector-694" alt="vector" />
</div>
<p class="text-695"><span class="text-rgb-22-112-76">Terverifikasi</span></p>
</div>
</div>
<p class="text-696"><span class="text-rgb-88-111-107">Kamu (pemilik request)</span></p>
</div>
</div>
<?php if ($masih_buka) { ?>
<div class="frame-697">
<form method="post" action="<?= $base ?>/proses/batal_request.php" onsubmit="return confirm('Batalkan request ini? Semua tawaran akan ditolak.')">
<input type="hidden" name="id_request" value="<?= $id ?>">
<button type="submit" class="button-secondary" style="cursor:pointer;background:transparent;border: 1px solid rgba(220, 231, 227, 1); border-radius: 10px">
<p class="text-701"><span class="text-rgb-24-60-56">Batalkan</span></p>
</button>
</form>
</div>
<?php } ?>
<?php if ($r['status'] == 'disepakati') { ?>
<a href="<?= $base ?>/pages/transaksi-admin/transaksi-saya.php" style="text-decoration:none"><p class="text-672"><span class="text-rgb-13-128-117">Lihat di Transaksi Saya</span></p></a>
<?php } ?>
</div>

<div class="frame-702">
<div class="frame-703">
<p class="text-704"><span class="text-rgb-24-60-56">Tawaran Masuk (<?= count($daftar) ?>)</span></p>
<p class="text-705"><span class="text-rgb-88-111-107">Diurutkan berdasarkan skor kepercayaan</span></p>
</div>

<?php if (count($daftar) == 0) { ?>
<p class="text-705"><span class="text-rgb-88-111-107">Belum ada tawaran masuk.</span></p>
<?php } ?>

<?php foreach ($daftar as $no => $x) {
    $rekomendasi = ($no == 0 && $x['status'] == 'diajukan' && $masih_buka);
?>
<div class="card-offer" style="border: <?= $rekomendasi ? '2px' : '1px' ?> solid rgba(220, 231, 227, 1); box-shadow: 0px 5px 20px rgba(13, 56, 46, 0.055); border-radius: 16px">
<?php if ($x['foto_barang'] != "") { ?>
<images src="<?= $base ?>/uploads/<?= h($x['foto_barang']) ?>" alt="foto barang" style="width:96px;height:96px;object-fit:cover;border-radius:10px">
<?php } ?>
<div class="info-708" style="background-color:transparent">
<div class="frame-709">
<p class="text-710"><span class="text-rgb-24-60-56"><?= h($x['nama_lengkap']) ?></span></p>
<div class="badge-verified" style="background-color: rgba(229, 245, 235, 1); border: 1px solid rgba(229, 245, 235, 1); border-radius: 20px">
<div class="icon-shield-712">
<images src="<?= $base ?>/assets/images/vector-713.svg" class="vector-713" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-714.svg" class="vector-714" alt="vector" />
</div>
<p class="text-715"><span class="text-rgb-22-112-76">Terverifikasi</span></p>
</div>
<?php if ($rekomendasi) { ?>
<div class="badge-recommended" style="background-color: rgba(13, 128, 117, 1)">
<div class="icon-star-717">
<images src="<?= $base ?>/assets/images/vector-718.svg" class="vector-718" alt="vector" />
</div>
<p class="text-719"><span class="text-white">Direkomendasikan</span></p>
</div>
<?php } ?>
<?php if ($x['status'] == 'dipilih') { ?>
<div class="statuschip" style="background-color: rgba(229, 245, 235, 1); border: 1px solid rgba(229, 245, 235, 1); border-radius: 20px"><p class="text-715"><span class="text-rgb-22-112-76">DIPILIH</span></p></div>
<?php } elseif ($x['status'] == 'ditolak') { ?>
<div class="statuschip" style="background-color: rgba(252, 235, 235, 1); border: 1px solid rgba(252, 235, 235, 1); border-radius: 20px"><p class="text-715"><span class="text-rgb-181-65-65">DITOLAK</span></p></div>
<?php } ?>
</div>
<div class="frame-720">
<p class="text-721"><span class="text-rgb-24-60-56">Skor kepercayaan <?= $x['skor_kepercayaan'] ?></span></p>
<div class="rating">
<div class="icon-star-723">
<images src="<?= $base ?>/assets/images/vector-724.svg" class="vector-724" alt="vector" />
</div>
<p class="text-725"><span class="text-rgb-24-60-56"><?= $x['jml_ulasan'] > 0 ? $x['rata'] : '-' ?></span></p>
<p class="text-726"><span class="text-rgb-88-111-107">(<?= $x['jml_ulasan'] ?> ulasan)</span></p>
</div>
<p class="text-727"><span class="text-rgb-88-111-107"><?= $x['jml_selesai'] ?> transaksi selesai · <?= $x['jumlah_terlambat'] == 0 ? 'tidak pernah terlambat' : $x['jumlah_terlambat'] . ' kali terlambat' ?></span></p>
</div>
<p class="text-728"><span class="text-rgb-24-60-56"><?= h($x['catatan']) ?></span></p>
<p class="text-729"><span class="text-rgb-88-111-107">Usulan tenggat: <?= tgl($x['tenggat_usulan']) ?></span></p>
</div>
<?php if ($masih_buka && $x['status'] == 'diajukan') { ?>
<form method="post" action="<?= $base ?>/proses/pilih_tawaran.php" onsubmit="return confirm('Pilih tawaran ini? Tawaran lain akan otomatis ditolak.')">
<input type="hidden" name="id_tawaran" value="<?= $x['id_tawaran'] ?>">
<button type="submit" class="button-primary" style="border:none;cursor:pointer;background-color: rgba(13, 128, 117, 1)">
<p class="text-731"><span class="text-white">Pilih Tawaran</span></p>
</button>
</form>
<?php } ?>
</div>
<?php } ?>

<div class="info-776">
<div class="icon-shield-777">
<images src="<?= $base ?>/assets/images/vector-778.svg" class="vector-778" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-779.svg" class="vector-779" alt="vector" />
</div>
<p class="text-780"><span class="text-rgb-24-60-56">Setelah kamu memilih satu tawaran, tawaran lain otomatis ditolak dan nomor WhatsApp kedua pihak akan ditampilkan di halaman Transaksi Saya.</span></p>
</div>
</div>

</div>
</div>
<?php include '../../footer.php'; ?>
</div>
</body>
</html>