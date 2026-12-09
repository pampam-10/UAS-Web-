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

$semua = isset($_GET['semua']);
$batas = $semua ? "" : "LIMIT 3";
$ulasan = mysqli_query($koneksi, "SELECT l.*, p.nama_lengkap FROM ulasan l JOIN users p ON l.id_pemberi = p.id_user WHERE l.id_penerima = " . (int)$j['id_penyedia'] . " ORDER BY l.tgl_ulasan DESC $batas");

$akhiran = ['per project' => '', 'per jam' => '/jam', 'per hari' => '/hari'];
$tampil_modal = isset($_GET['pesan']) && !$milik_sendiri;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($j['nama_jasa']) ?> - Surpin</title>
  <link href="https://fonts.googleapis.com/css?family=Inter:400,500,600,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>/assets/css/surpin.css">
</head>
<body>
<div class="halaman">
<?php include '../../layout/navbar.php'; ?>
<main class="konten">

<div class="jejak">
<a href="katalog-jasa.php">Katalog Jasa</a>
<span>/</span>
<a href="katalog-jasa.php?kat=<?= $j['id_kategori'] ?>"><?= h($j['nama_kategori']) ?></a>
<span>/</span>
<span><?= h($j['nama_jasa']) ?></span>
</div>

<div class="utama-samping">

<div class="kolom-utama">
<?php if (count($foto) > 0) { ?>
<img id="galeri-utama" src="<?= $base ?>/uploads/<?= h($foto[0]) ?>" class="galeri-besar" alt="portofolio">
<?php } else { ?>
<div class="galeri-besar sampul-kosong"><?= ikon('gambar', 32) ?></div>
<?php } ?>
<?php if (count($foto) > 1) { ?>
<div class="galeri-kecil">
<?php foreach (array_slice($foto, 0, 4) as $idx => $nama_foto) { ?>
<img src="<?= $base ?>/uploads/<?= h($nama_foto) ?>" class="<?= $idx == 0 ? 'aktif' : '' ?>" onclick="document.getElementById('galeri-utama').src=this.src;document.querySelectorAll('.galeri-kecil img').forEach(function(e){e.classList.remove('aktif')});this.classList.add('aktif');" alt="portofolio">
<?php } ?>
</div>
<?php } ?>

<div class="blok-judul-jasa">
<h1 class="judul-halaman"><?= h($j['nama_jasa']) ?></h1>
<div class="baris-meta-jasa">
<div class="rating">
<?= ikon('bintang', 16) ?>
<strong><?= $j['jml_ulasan'] > 0 ? $j['rata'] : '-' ?></strong>
<span>(<?= $j['jml_ulasan'] ?> ulasan)</span>
</div>
<?php if ($j['status'] == 'aktif') { ?>
<span class="lencana"><?= ikon('perisai', 12) ?> Jasa terverifikasi</span>
<?php } else { ?>
<span class="chip chip-kuning">MENUNGGU VERIFIKASI</span>
<?php } ?>
<span class="chip chip-hijau"><?= h($j['nama_kategori']) ?></span>
</div>
</div>

<div class="garis"></div>
<h2 class="judul-seksi">Deskripsi</h2>
<p><?= nl2br(h($j['deskripsi'])) ?></p>

<h2 class="judul-seksi">Yang kamu dapat</h2>
<div class="daftar-centang">
<div><?= ikon('centang', 16) ?> <span>Estimasi pengerjaan <?= h($j['estimasi']) ?></span></div>
<div><?= ikon('centang', 16) ?> <span>Harga mulai Rp<?= number_format($j['harga_mulai'], 0, ',', '.') ?> <?= h($j['satuan']) ?></span></div>
<div><?= ikon('centang', 16) ?> <span>Pembayaran langsung dengan penyedia</span></div>
</div>

<div class="garis"></div>
<div class="baris-antara">
<h2 class="judul-seksi">Ulasan (<?= $j['jml_ulasan'] ?>)</h2>
<?php if (!$semua && $j['jml_ulasan'] > 3) { ?>
<a href="?id=<?= $id ?>&semua=1" class="tautan-garis">Lihat semua</a>
<?php } ?>
</div>
<div>
<?php if ($j['jml_ulasan'] == 0) { ?>
<p class="sub">Belum ada ulasan.</p>
<?php } ?>
<?php while ($l = mysqli_fetch_assoc($ulasan)) { ?>
<div class="ulasan">
<span class="avatar"><?= ikon('user', 20) ?></span>
<div class="ulasan-isi">
<div class="baris-ulasan">
<strong><?= h($l['nama_lengkap']) ?></strong>
<div class="rating"><?= ikon('bintang', 16) ?><strong><?= number_format($l['rating'], 1) ?></strong></div>
<span class="kecil"><?= tgl($l['tgl_ulasan']) ?></span>
</div>
<p><?= h($l['komentar']) ?></p>
</div>
</div>
<?php } ?>
</div>
</div>

<div class="kartu kartu-detail">
<span class="kecil">Mulai dari</span>
<span class="harga-besar">Rp<?= number_format($j['harga_mulai'], 0, ',', '.') ?><?= $akhiran[$j['satuan']] ?></span>
<div class="baris-meta-jasa" style="gap:6px">
<?= ikon('jam', 16) ?>
<span>Estimasi <?= h($j['estimasi']) ?></span>
</div>

<?php if ($milik_sendiri) { ?>
<p class="kecil" style="text-align:center"><?= $j['status'] == 'aktif' ? 'Ini jasa milikmu. Pesanan masuk bisa kamu lihat di Transaksi Saya.' : 'Ini jasa milikmu. Jasa belum tampil di katalog sampai diverifikasi admin.' ?></p>
<?php } else { ?>
<a href="?id=<?= $id ?>&pesan=1" class="tombol tombol-penuh">Pesan Jasa</a>
<p class="kecil" style="text-align:center">Pembayaran dilakukan langsung dengan penyedia. Nomor WhatsApp tampil setelah pesanan diterima.</p>
<?php } ?>

<div class="garis"></div>
<div class="peminta-besar">
<span class="avatar"><?= ikon('user', 20) ?></span>
<div class="tumpuk" style="gap:4px">
<strong><?= h($j['nama_lengkap']) ?></strong>
<div class="baris-lencana" style="gap:6px">
<span class="lencana"><?= ikon('perisai', 12) ?> Terverifikasi</span>
<?php if ($j['jenis_pengguna'] == 'mahasiswa') { ?>
<span class="lencana"><?= ikon('topi', 12) ?> Mahasiswa</span>
<?php } ?>
</div>
</div>
</div>

<div class="stat-dua">
<div class="stat-kotak"><span>Skor kepercayaan</span><strong><?= $j['skor_kepercayaan'] ?></strong></div>
<div class="stat-kotak"><span>Rating</span><strong><?= $j['jml_ulasan'] > 0 ? $j['rata'] : '-' ?></strong></div>
</div>
<div class="stat-dua">
<div class="stat-kotak"><span>Transaksi selesai</span><strong><?= $j['jml_selesai'] ?></strong></div>
<div class="stat-kotak"><span>Terlambat</span><strong><?= $j['jumlah_terlambat'] ?> kali</strong></div>
</div>
<a href="profil-pengguna.php?id=<?= $j['id_penyedia'] ?>" class="tombol tombol-kedua tombol-penuh">Lihat Profil</a>
</div>

</div>
</main>
<?php include '../../layout/footer.php'; ?>

<?php if ($tampil_modal) { ?>
<a href="?id=<?= $id ?>" class="lapisan"></a>
<div class="modal">
<div class="modal-kepala">
<h2>Pesan Jasa</h2>
<a href="?id=<?= $id ?>" title="Tutup"><?= ikon('silang', 20) ?></a>
</div>
<p class="sub"><?= h($j['nama_jasa']) ?> · oleh <?= h($j['nama_lengkap']) ?></p>
<form method="post" action="<?= $base ?>/proses/pesan_jasa.php" class="form" style="gap:16px">
<input type="hidden" name="id_jasa" value="<?= $id ?>">
<div class="kolom">
<label>Catatan kebutuhan</label>
<textarea name="catatan" class="isian" placeholder="Jelaskan detail pekerjaan, tenggat waktu, atau tautan bahan..." required></textarea>
</div>
<div class="info biru">
<?= ikon('perisai', 18) ?>
<p>Pembayaran dilakukan langsung dengan penyedia. Nomor WhatsApp tampil di halaman Transaksi Saya setelah pesanan diterima.</p>
</div>
<div class="tombol-baris">
<a href="?id=<?= $id ?>" class="tombol tombol-kedua">Batal</a>
<button type="submit" class="tombol">Kirim Pesanan</button>
</div>
</form>
</div>
<?php } ?>

</div>
</body>
</html>