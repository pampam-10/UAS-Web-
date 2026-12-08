<?php
include '../../cek_admin.php';
$admin_aktif = 'akun';

$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';
$where = "WHERE status_akun = 'menunggu' AND foto_ktp <> ''";
if ($cari != '') {
    $cari_aman = mysqli_real_escape_string($koneksi, $cari);
    $where .= " AND (nama_lengkap LIKE '%$cari_aman%' OR email LIKE '%$cari_aman%')";
}
$q = mysqli_query($koneksi, "SELECT * FROM users $where ORDER BY tgl_daftar");
$daftar = [];
while ($row = mysqli_fetch_assoc($q)) {
    $daftar[] = $row;
}

$n_menunggu = jumlah($koneksi, "SELECT COUNT(*) AS jml FROM users WHERE status_akun = 'menunggu' AND foto_ktp <> ''");
$n_setuju = jumlah($koneksi, "SELECT COUNT(*) AS jml FROM users WHERE status_akun = 'disetujui' AND peran = 'pengguna'");
$n_tolak = jumlah($koneksi, "SELECT COUNT(*) AS jml FROM users WHERE status_akun = 'ditolak'");

$pilih = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$u = null;
foreach ($daftar as $row) {
    if ($row['id_user'] == $pilih) {
        $u = $row;
    }
}
if ($u == null && count($daftar) > 0) {
    $u = $daftar[0];
}
$ganda = 0;
if ($u) {
    $nik_aman = mysqli_real_escape_string($koneksi, $u['nik']);
    $ganda = jumlah($koneksi, "SELECT COUNT(*) AS jml FROM users WHERE nik = '$nik_aman' AND id_user <> " . (int)$u['id_user']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verifikasi Akun - Admin Surpin</title>
  <link href="https://fonts.googleapis.com/css?family=Inter:400,500,600,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>/assets/css/surpin.css">
</head>
<body>
<div class="halaman">
<div class="admin">
<?php include '../../layout/admin_sidebar.php'; ?>
<main class="admin-utama">

<div class="kepala-admin">
<div class="kepala-kartu">
<h1 class="judul-halaman">Verifikasi Akun</h1>
<p class="sub"><?= $n_menunggu ?> akun menunggu pemeriksaan KTP dan selfie.</p>
</div>
<form method="get" class="cari">
<?= ikon('cari', 18) ?>
<input type="text" name="cari" value="<?= h($cari) ?>" class="isian" placeholder="Cari nama atau email...">
</form>
</div>

<div class="statistik">
<div class="kartu-stat"><span>Menunggu</span><strong><?= $n_menunggu ?></strong></div>
<div class="kartu-stat"><span>Disetujui</span><strong><?= $n_setuju ?></strong></div>
<div class="kartu-stat"><span>Ditolak</span><strong><?= $n_tolak ?></strong></div>
</div>

<div class="tabel">
<div class="tabel-kepala k-akun">
<span>NAMA</span><span>TANGGAL DAFTAR</span><span>JENIS PENGGUNA</span><span>STATUS</span><span class="sel-kanan">AKSI</span>
</div>
<?php if (count($daftar) == 0) { ?>
<div class="tabel-baris"><span class="sub">Tidak ada akun yang menunggu verifikasi.</span></div>
<?php } ?>
<?php foreach ($daftar as $row) { ?>
<div class="tabel-baris k-akun <?= ($u && $u['id_user'] == $row['id_user']) ? 'dipilih' : '' ?>">
<span><?= h($row['nama_lengkap']) ?></span>
<span><?= tgl($row['tgl_daftar']) ?></span>
<span><?= ucfirst($row['jenis_pengguna']) ?></span>
<span><span class="chip chip-kuning">MENUNGGU</span></span>
<span class="sel-kanan"><a href="?id=<?= $row['id_user'] ?>&cari=<?= urlencode($cari) ?>" class="tombol tombol-kedua">Tinjau</a></span>
</div>
<?php } ?>
</div>

<?php if ($u) { ?>
<div class="panel-detail">
<div class="baris-antara">
<h2 class="judul-panel">Detail · <?= h($u['nama_lengkap']) ?></h2>
<span class="chip chip-kuning">MENUNGGU</span>
</div>
<div class="detail-tiga">
<div class="kolom">
<label>Foto KTP</label>
<a href="<?= $base ?>/uploads/<?= h($u['foto_ktp']) ?>" target="_blank"><img src="<?= $base ?>/uploads/<?= h($u['foto_ktp']) ?>" class="foto-bukti" alt="foto ktp"></a>
</div>
<div class="kolom">
<label>Selfie sambil memegang KTP</label>
<a href="<?= $base ?>/uploads/<?= h($u['foto_selfie']) ?>" target="_blank"><img src="<?= $base ?>/uploads/<?= h($u['foto_selfie']) ?>" class="foto-bukti" alt="selfie"></a>
</div>
<div class="kolom-info">
<div class="baris-info"><span>NIK</span><span>Tersimpan terenkripsi</span></div>
<div class="baris-info"><span>Email</span><span><?= h($u['email']) ?></span></div>
<div class="baris-info"><span>WhatsApp</span><span><?= h($u['no_wa']) ?></span></div>
<div class="baris-info"><span>Jenis pengguna</span><span><?= ucfirst($u['jenis_pengguna']) ?></span></div>
<div class="baris-info"><span>KTM</span><span><?php if ($u['foto_ktm'] != "") { ?><a href="<?= $base ?>/uploads/<?= h($u['foto_ktm']) ?>" target="_blank" class="tautan-garis">Terlampir</a><?php } else { ?>Tidak ada<?php } ?></span></div>
<div class="baris-info"><span>Cek NIK ganda</span><span><?= $ganda == 0 ? 'Tidak ditemukan' : 'Ditemukan ' . $ganda . ' akun lain' ?></span></div>
</div>
</div>
<form method="post" action="<?= $base ?>/proses/admin.php" class="form" style="gap:20px">
<input type="hidden" name="jenis" value="akun">
<input type="hidden" name="id" value="<?= $u['id_user'] ?>">
<div class="kolom">
<label>Alasan (wajib jika ditolak)</label>
<textarea name="alasan" class="isian" placeholder="Contoh: foto KTP buram, wajah tidak terlihat jelas"></textarea>
</div>
<div class="tombol-baris">
<button type="submit" name="aksi" value="tolak" class="tombol tombol-bahaya">Tolak</button>
<button type="submit" name="aksi" value="setujui" class="tombol">Setujui Akun</button>
</div>
</form>
</div>
<?php } ?>

</main>
</div>
</div>
</body>
</html>