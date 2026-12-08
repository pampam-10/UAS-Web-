<?php
include '../../cek_admin.php';
$admin_aktif = 'laporan';

$tab = isset($_GET['tab']) ? $_GET['tab'] : 'sengketa';
if (!in_array($tab, ['sengketa', 'laporan', 'selesai'])) {
    $tab = 'sengketa';
}

$syarat = [
    'sengketa' => "l.jenis = 'sengketa' AND l.status <> 'selesai'",
    'laporan' => "l.jenis = 'laporan_pengguna' AND l.status <> 'selesai'",
    'selesai' => "l.status = 'selesai'"
];
$n_sengketa = jumlah($koneksi, "SELECT COUNT(*) AS jml FROM laporan l WHERE " . $syarat['sengketa']);
$n_laporan = jumlah($koneksi, "SELECT COUNT(*) AS jml FROM laporan l WHERE " . $syarat['laporan']);

$q = mysqli_query($koneksi, "SELECT l.*, a.nama_lengkap AS pelapor, b.nama_lengkap AS terlapor, b.skor_kepercayaan, b.status_akun, r.nama_barang
  FROM laporan l
  JOIN users a ON l.id_pelapor = a.id_user
  JOIN users b ON l.id_terlapor = b.id_user
  LEFT JOIN peminjaman p ON l.id_peminjaman = p.id_peminjaman
  LEFT JOIN tawaran t ON p.id_tawaran = t.id_tawaran
  LEFT JOIN request r ON t.id_request = r.id_request
  WHERE " . $syarat[$tab] . " ORDER BY l.tgl_laporan DESC");
$daftar = [];
while ($row = mysqli_fetch_assoc($q)) {
    $daftar[] = $row;
}

$pilih = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$l = null;
foreach ($daftar as $row) {
    if ($row['id_laporan'] == $pilih) {
        $l = $row;
    }
}
if ($l == null && count($daftar) > 0) {
    $l = $daftar[0];
}

$pj = null;
$serah = null;
$kembali = null;
if ($l && $l['id_peminjaman']) {
    $idp = (int)$l['id_peminjaman'];
    $pj = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman = $idp"));
    $qb = mysqli_query($koneksi, "SELECT * FROM bukti_foto WHERE id_peminjaman = $idp ORDER BY tgl_unggah");
    while ($b = mysqli_fetch_assoc($qb)) {
        if ($b['jenis'] == 'serah_terima' && $serah == null) {
            $serah = $b;
        }
        if ($b['jenis'] == 'pengembalian' && $kembali == null) {
            $kembali = $b;
        }
    }
}

function chip_laporan($status, $jenis) {
    if ($status == 'selesai') {
        return '<span class="chip chip-hijau">SELESAI</span>';
    }
    if ($jenis == 'sengketa') {
        return '<span class="chip chip-merah">SENGKETA</span>';
    }
    return '<span class="chip chip-kuning">BARU</span>';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan &amp; Sengketa - Admin Surpin</title>
  <link href="https://fonts.googleapis.com/css?family=Inter:400,500,600,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>/assets/css/surpin.css">
</head>
<body>
<div class="halaman">
<div class="admin">
<?php include '../../layout/admin_sidebar.php'; ?>
<main class="admin-utama">

<div class="kepala-kartu">
<h1 class="judul-halaman">Laporan &amp; Sengketa</h1>
<p class="sub">Tinjau komplain transaksi dan laporan pengguna.</p>
</div>

<div class="tab-baris">
<a href="?tab=sengketa" class="tab <?= $tab == 'sengketa' ? 'aktif' : '' ?>">Sengketa (<?= $n_sengketa ?>)</a>
<a href="?tab=laporan" class="tab <?= $tab == 'laporan' ? 'aktif' : '' ?>">Laporan Pengguna (<?= $n_laporan ?>)</a>
<a href="?tab=selesai" class="tab <?= $tab == 'selesai' ? 'aktif' : '' ?>">Selesai</a>
</div>

<div class="tabel">
<div class="tabel-kepala k6">
<span>PELAPOR</span><span>TERLAPOR</span><span>TRANSAKSI</span><span>ALASAN</span><span>STATUS</span><span class="sel-kanan">AKSI</span>
</div>
<?php if (count($daftar) == 0) { ?>
<div class="tabel-baris"><span class="sub">Tidak ada data di tab ini.</span></div>
<?php } ?>
<?php foreach ($daftar as $row) { ?>
<div class="tabel-baris k6 <?= ($l && $l['id_laporan'] == $row['id_laporan']) ? 'dipilih' : '' ?>">
<span><?= h($row['pelapor']) ?></span>
<span><?= h($row['terlapor']) ?></span>
<span><?= $row['nama_barang'] != "" ? h($row['nama_barang']) : '-' ?></span>
<span><?= h($row['alasan']) ?></span>
<span><?= chip_laporan($row['status'], $row['jenis']) ?></span>
<span class="sel-kanan"><a href="?tab=<?= $tab ?>&id=<?= $row['id_laporan'] ?>" class="tombol tombol-kedua">Tinjau</a></span>
</div>
<?php } ?>
</div>

<?php if ($l) { ?>
<div class="panel-detail">
<div class="baris-antara">
<h2 class="judul-panel"><?= $l['jenis'] == 'sengketa' ? 'Sengketa · ' . h($l['nama_barang']) . ' (' . h($l['pelapor']) . ' → ' . h($l['terlapor']) . ')' : 'Laporan · ' . h($l['pelapor']) . ' → ' . h($l['terlapor']) ?></h2>
<?= chip_laporan($l['status'], $l['jenis']) ?>
</div>

<?php if ($pj) { ?>
<div class="baris-foto">
<div class="kolom">
<label>Foto serah terima<?= $serah ? ' · ' . tgl($serah['tgl_unggah']) : '' ?></label>
<?php if ($serah) { ?>
<a href="<?= $base ?>/uploads/<?= h($serah['file_foto']) ?>" target="_blank"><img src="<?= $base ?>/uploads/<?= h($serah['file_foto']) ?>" class="foto-bukti" style="width:346px" alt="serah terima"></a>
<?php } else { ?>
<span class="sub">Belum ada foto.</span>
<?php } ?>
</div>
<div class="kolom">
<label>Foto pengembalian<?= $kembali ? ' · ' . tgl($kembali['tgl_unggah']) : '' ?></label>
<?php if ($kembali) { ?>
<a href="<?= $base ?>/uploads/<?= h($kembali['file_foto']) ?>" target="_blank"><img src="<?= $base ?>/uploads/<?= h($kembali['file_foto']) ?>" class="foto-bukti" style="width:346px" alt="pengembalian"></a>
<?php } else { ?>
<span class="sub">Belum ada foto.</span>
<?php } ?>
</div>
</div>
<?php } ?>

<div class="detail-tiga" style="grid-template-columns:2fr 1fr">
<div class="kolom">
<label>Isi <?= $l['jenis'] == 'sengketa' ? 'komplain' : 'laporan' ?></label>
<p><?= h($l['alasan']) ?></p>
</div>
<div class="kolom-info">
<?php if ($pj) { ?>
<div class="baris-info"><span>Tenggat</span><span><?= tgl($pj['tenggat']) ?></span></div>
<div class="baris-info"><span>Dikembalikan</span><span><?= $pj['tgl_dikembalikan'] ? tgl($pj['tgl_dikembalikan']) : 'Belum' ?></span></div>
<?php } ?>
<div class="baris-info"><span>Diajukan</span><span><?= tgl($l['tgl_laporan']) ?></span></div>
<div class="baris-info"><span>Skor kepercayaan terlapor</span><span><?= $l['skor_kepercayaan'] ?></span></div>
<div class="baris-info"><span>Status akun terlapor</span><span><?= h($l['status_akun']) ?></span></div>
</div>
</div>

<?php if ($l['status'] == 'selesai') { ?>
<div class="info biru">
<?= ikon('centang', 18) ?>
<p>Keputusan admin: <strong><?= h($l['keputusan']) ?></strong>. <?= h($l['catatan_admin']) ?></p>
</div>
<?php } else { ?>
<form method="post" action="<?= $base ?>/proses/admin.php" class="form" style="gap:20px">
<input type="hidden" name="jenis" value="laporan">
<input type="hidden" name="id" value="<?= $l['id_laporan'] ?>">
<input type="hidden" name="tab" value="<?= $tab ?>">
<div class="kolom">
<label>Catatan keputusan admin</label>
<textarea name="alasan" class="isian" placeholder="Tulis hasil peninjauan dan keputusan"></textarea>
</div>
<div class="tombol-baris">
<button type="submit" name="aksi" value="selesaikan" class="tombol tombol-kedua">Selesaikan</button>
<button type="submit" name="aksi" value="peringatan" class="tombol tombol-kedua">Beri Peringatan</button>
<button type="submit" name="aksi" value="blokir" class="tombol tombol-bahaya" onclick="return confirm('Blokir akun terlapor?')">Blokir Akun</button>
</div>
</form>
<?php } ?>
</div>
<?php } ?>

</main>
</div>
</div>
</body>
</html>