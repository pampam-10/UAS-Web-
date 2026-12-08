<?php
include '../../cek_admin.php';
$admin_aktif = 'jasa';

$q = mysqli_query($koneksi, "SELECT j.*, u.nama_lengkap, k.nama_kategori FROM jasa j JOIN users u ON j.id_penyedia = u.id_user JOIN kategori k ON j.id_kategori = k.id_kategori WHERE j.status = 'menunggu' ORDER BY j.tgl_diajukan");
$daftar = [];
while ($row = mysqli_fetch_assoc($q)) {
    $daftar[] = $row;
}

$pilih = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$j = null;
foreach ($daftar as $row) {
    if ($row['id_jasa'] == $pilih) {
        $j = $row;
    }
}
if ($j == null && count($daftar) > 0) {
    $j = $daftar[0];
}

$foto = [];
if ($j) {
    $po = mysqli_query($koneksi, "SELECT file_portofolio FROM portofolio_jasa WHERE id_jasa = " . (int)$j['id_jasa']);
    while ($f = mysqli_fetch_assoc($po)) {
        $foto[] = $f['file_portofolio'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verifikasi Jasa - Admin Surpin</title>
  <link href="https://fonts.googleapis.com/css?family=Inter:400,500,600,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>/assets/css/surpin.css">
</head>
<body>
<div class="halaman">
<div class="admin">
<?php include '../../layout/admin_sidebar.php'; ?>
<main class="admin-utama">

<div class="kepala-kartu">
<h1 class="judul-halaman">Verifikasi Jasa</h1>
<p class="sub"><?= count($daftar) ?> jasa menunggu pemeriksaan portofolio.</p>
</div>

<div class="tabel">
<div class="tabel-kepala k5">
<span>NAMA JASA</span><span>PENYEDIA</span><span>KATEGORI</span><span>DIAJUKAN</span><span class="sel-kanan">AKSI</span>
</div>
<?php if (count($daftar) == 0) { ?>
<div class="tabel-baris"><span class="sub">Tidak ada jasa yang menunggu verifikasi.</span></div>
<?php } ?>
<?php foreach ($daftar as $row) { ?>
<div class="tabel-baris k5 <?= ($j && $j['id_jasa'] == $row['id_jasa']) ? 'dipilih' : '' ?>">
<span><?= h($row['nama_jasa']) ?></span>
<span><?= h($row['nama_lengkap']) ?></span>
<span><?= h($row['nama_kategori']) ?></span>
<span><?= tgl($row['tgl_diajukan']) ?></span>
<span class="sel-kanan"><a href="?id=<?= $row['id_jasa'] ?>" class="tombol tombol-kedua">Tinjau</a></span>
</div>
<?php } ?>
</div>

<?php if ($j) { ?>
<div class="panel-detail">
<div class="baris-antara">
<h2 class="judul-panel">Detail · <?= h($j['nama_jasa']) ?></h2>
<span class="chip chip-kuning">MENUNGGU</span>
</div>
<div class="kolom">
<label>Portofolio (<?= count($foto) ?> file)</label>
<div class="baris-foto">
<?php foreach ($foto as $nama_foto) { ?>
<a href="<?= $base ?>/uploads/<?= h($nama_foto) ?>" target="_blank"><img src="<?= $base ?>/uploads/<?= h($nama_foto) ?>" class="foto-bukti" style="width:260px" alt="portofolio"></a>
<?php } ?>
</div>
</div>
<div class="detail-tiga" style="grid-template-columns:2fr 1fr">
<div class="kolom">
<label>Deskripsi</label>
<p><?= nl2br(h($j['deskripsi'])) ?></p>
</div>
<div class="kolom-info">
<div class="baris-info"><span>Penyedia</span><span><?= h($j['nama_lengkap']) ?> (terverifikasi KTP)</span></div>
<div class="baris-info"><span>Harga mulai dari</span><span>Rp<?= number_format($j['harga_mulai'], 0, ',', '.') ?> / <?= h(str_replace('per ', '', $j['satuan'])) ?></span></div>
<div class="baris-info"><span>Estimasi</span><span><?= h($j['estimasi']) ?></span></div>
</div>
</div>
<form method="post" action="<?= $base ?>/proses/admin.php" class="form" style="gap:20px">
<input type="hidden" name="jenis" value="jasa">
<input type="hidden" name="id" value="<?= $j['id_jasa'] ?>">
<div class="kolom">
<label>Alasan (wajib jika ditolak)</label>
<textarea name="alasan" class="isian" placeholder="Contoh: portofolio tidak sesuai dengan jasa yang didaftarkan"></textarea>
</div>
<div class="tombol-baris">
<button type="submit" name="aksi" value="tolak" class="tombol tombol-bahaya">Tolak</button>
<button type="submit" name="aksi" value="setujui" class="tombol">Setujui Jasa</button>
</div>
</form>
</div>
<?php } ?>

</main>
</div>
</div>
</body>
</html>