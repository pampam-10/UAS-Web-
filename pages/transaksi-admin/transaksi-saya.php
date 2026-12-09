<?php
include '../../cek_login.php';
$menu_aktif = 'transaksi';
$saya = (int)$_SESSION['id_user'];
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'pinjam';
if (!in_array($tab, ['pinjam', 'pinjamkan', 'jasa'])) {
    $tab = 'pinjam';
}
$hari_ini = date('Y-m-d');
$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : '';
$id_aksi = isset($_GET['id']) ? (int)$_GET['id'] : 0;

function link_wa($no) {
    return 'https://wa.me/' . preg_replace('/^0/', '62', $no);
}

function chip_transaksi($status, $terlambat) {
    if ($terlambat) {
        return '<span class="chip chip-merah">TERLAMBAT</span>';
    }
    $daftar = [
        'disepakati' => ['DISEPAKATI', 'chip-biru'],
        'diserahkan' => ['DISERAHKAN', 'chip-biru'],
        'dipinjam' => ['DIPINJAM', 'chip-biru'],
        'dikembalikan' => ['DIKEMBALIKAN', 'chip-biru'],
        'selesai' => ['SELESAI', 'chip-hijau'],
        'sengketa' => ['SENGKETA', 'chip-merah'],
        'diajukan' => ['DIAJUKAN', 'chip-kuning'],
        'diterima' => ['DITERIMA', 'chip-biru'],
        'dikerjakan' => ['DIKERJAKAN', 'chip-biru'],
        'ditolak' => ['DITOLAK', 'chip-merah'],
        'dibatalkan' => ['DIBATALKAN', 'chip-merah']
    ];
    $c = $daftar[$status];
    return '<span class="chip ' . $c[1] . '">' . $c[0] . '</span>';
}

function tahap_stepper($urutan, $status) {
    $i = array_search($status, $urutan);
    if ($i === false) {
        return 0;
    }
    return ($status == 'selesai') ? count($urutan) + 1 : $i + 1;
}

$urutan_pinjam = ['disepakati', 'diserahkan', 'dipinjam', 'dikembalikan', 'selesai'];
$nama_pinjam = ['Disepakati', 'Diserahkan', 'Dipinjam', 'Dikembalikan', 'Selesai'];
$urutan_jasa = ['diajukan', 'diterima', 'dikerjakan', 'selesai'];
$nama_jasa_langkah = ['Diajukan', 'Diterima', 'Dikerjakan', 'Selesai'];

$pesan_pinjam = [
    'pinjam' => [
        'disepakati' => '{lawan} akan menyerahkan barang dan mengunggah foto serah terima. Hubungi lewat WhatsApp untuk mengatur lokasi.',
        'diserahkan' => '{lawan} sudah menyerahkan barang dan mengunggah foto. Periksa barangnya, lalu konfirmasi diterima.',
        'dikembalikan' => 'Kamu sudah mengembalikan barang. Menunggu {lawan} mengonfirmasi.',
        'sengketa' => 'Transaksi sedang disengketakan, menunggu keputusan admin.'
    ],
    'pinjamkan' => [
        'disepakati' => 'Serahkan barang ke {lawan} dan unggah foto serah terima.',
        'diserahkan' => 'Menunggu {lawan} mengonfirmasi barang diterima.',
        'dikembalikan' => '{lawan} sudah mengembalikan barang. Periksa kondisinya, lalu konfirmasi selesai.',
        'sengketa' => 'Transaksi sedang disengketakan, menunggu keputusan admin.'
    ]
];

$pesan_jasa = [
    'pemesan' => [
        'diajukan' => 'Menunggu {lawan} menerima pesananmu.',
        'diterima' => '{lawan} menerima pesananmu. Hubungi lewat WhatsApp untuk membahas detail dan pembayaran.',
        'dikerjakan' => 'Pesananmu sedang dikerjakan {lawan}.',
        'ditolak' => '{lawan} menolak pesananmu.',
        'dibatalkan' => 'Pesanan dibatalkan.'
    ],
    'penyedia' => [
        'diajukan' => '{lawan} memesan jasamu. Terima atau tolak pesanan ini.',
        'diterima' => 'Kamu menerima pesanan ini. Hubungi {lawan} lewat WhatsApp, lalu mulai kerjakan.',
        'dikerjakan' => 'Selesaikan pesanan, lalu tandai selesai.',
        'ditolak' => 'Kamu menolak pesanan ini.',
        'dibatalkan' => '{lawan} membatalkan pesanan.'
    ]
];

$n_pinjam = jumlah($koneksi, "SELECT COUNT(*) AS jml FROM peminjaman WHERE id_peminjam = $saya");
$n_pinjamkan = jumlah($koneksi, "SELECT COUNT(*) AS jml FROM peminjaman WHERE id_pemilik = $saya");
$n_jasa = jumlah($koneksi, "SELECT COUNT(*) AS jml FROM pesanan_jasa ps JOIN jasa j ON ps.id_jasa = j.id_jasa WHERE ps.id_pemesan = $saya OR j.id_penyedia = $saya");

if ($tab == 'jasa') {
    $q = mysqli_query($koneksi, "SELECT ps.*, j.nama_jasa, j.id_penyedia,
      (SELECT file_portofolio FROM portofolio_jasa WHERE id_jasa = j.id_jasa ORDER BY id_portofolio LIMIT 1) AS sampul,
      up.nama_lengkap AS penyedia, up.no_wa AS wa_penyedia,
      um.nama_lengkap AS pemesan, um.no_wa AS wa_pemesan,
      (SELECT COUNT(*) FROM ulasan l WHERE l.id_pesanan = ps.id_pesanan AND l.id_pemberi = $saya) AS sudah_ulas
      FROM pesanan_jasa ps JOIN jasa j ON ps.id_jasa = j.id_jasa
      JOIN users up ON j.id_penyedia = up.id_user
      JOIN users um ON ps.id_pemesan = um.id_user
      WHERE ps.id_pemesan = $saya OR j.id_penyedia = $saya
      ORDER BY ps.id_pesanan DESC");
} else {
    $kolom_saya = ($tab == 'pinjam') ? 'p.id_peminjam' : 'p.id_pemilik';
    $kolom_lawan = ($tab == 'pinjam') ? 'p.id_pemilik' : 'p.id_peminjam';
    $q = mysqli_query($koneksi, "SELECT p.*, r.nama_barang, t.foto_barang,
      u.nama_lengkap AS lawan, u.no_wa AS wa_lawan,
      (SELECT COUNT(*) FROM ulasan l WHERE l.id_peminjaman = p.id_peminjaman AND l.id_pemberi = $saya) AS sudah_ulas
      FROM peminjaman p JOIN tawaran t ON p.id_tawaran = t.id_tawaran
      JOIN request r ON t.id_request = r.id_request
      JOIN users u ON u.id_user = $kolom_lawan
      WHERE $kolom_saya = $saya
      ORDER BY p.id_peminjaman DESC");
}
$daftar = [];
while ($row = mysqli_fetch_assoc($q)) {
    $daftar[] = $row;
}

$modal = '';
$judul_modal = '';
if ($aksi == 'komplain' && $id_aksi > 0) {
    $m = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT r.nama_barang FROM peminjaman p JOIN tawaran t ON p.id_tawaran = t.id_tawaran JOIN request r ON t.id_request = r.id_request WHERE p.id_peminjaman = $id_aksi AND (p.id_pemilik = $saya OR p.id_peminjam = $saya) AND p.status IN ('diserahkan','dipinjam','dikembalikan')"));
    if ($m) {
        $modal = 'komplain';
        $judul_modal = $m['nama_barang'];
    }
}
if ($aksi == 'ulas' && $id_aksi > 0) {
    if ($tab == 'jasa') {
        $m = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT j.nama_jasa AS nama FROM pesanan_jasa ps JOIN jasa j ON ps.id_jasa = j.id_jasa WHERE ps.id_pesanan = $id_aksi AND ps.id_pemesan = $saya AND ps.status = 'selesai'"));
    } else {
        $m = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT r.nama_barang AS nama FROM peminjaman p JOIN tawaran t ON p.id_tawaran = t.id_tawaran JOIN request r ON t.id_request = r.id_request WHERE p.id_peminjaman = $id_aksi AND p.id_peminjam = $saya AND p.status = 'selesai'"));
    }
    if ($m) {
        $modal = 'ulas';
        $judul_modal = $m['nama'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Transaksi Saya - Surpin</title>
  <link href="https://fonts.googleapis.com/css?family=Inter:400,500,600,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>/assets/css/surpin.css">
</head>
<body>
<div class="halaman">
<?php include '../../layout/navbar.php'; ?>
<main class="konten">

<div class="kepala-kartu">
<h1 class="judul-halaman">Transaksi Saya</h1>
<p class="sub">Pantau peminjaman barang dan pesanan jasa. Nomor WhatsApp tampil setelah transaksi disepakati.</p>
</div>

<div class="tab-baris">
<a href="?tab=pinjam" class="tab <?= $tab == 'pinjam' ? 'aktif' : '' ?>">Saya Pinjam (<?= $n_pinjam ?>)</a>
<a href="?tab=pinjamkan" class="tab <?= $tab == 'pinjamkan' ? 'aktif' : '' ?>">Saya Pinjamkan (<?= $n_pinjamkan ?>)</a>
<a href="?tab=jasa" class="tab <?= $tab == 'jasa' ? 'aktif' : '' ?>">Pesanan Jasa (<?= $n_jasa ?>)</a>
</div>

<?php if (count($daftar) == 0) { ?>
<p class="sub">Belum ada transaksi di tab ini.</p>
<?php } ?>

<?php if ($tab != 'jasa') { foreach ($daftar as $p) {
    $terlambat = in_array($p['status'], ['diserahkan', 'dipinjam']) && $p['tenggat'] < $hari_ini;
    $hari_telat = (int)((strtotime($hari_ini) - strtotime($p['tenggat'])) / 86400);
    $peran = ($tab == 'pinjam') ? 'peminjam' : 'pemilik';
    $teks = '';
    if (isset($pesan_pinjam[$tab][$p['status']])) {
        $teks = str_replace('{lawan}', $p['lawan'], $pesan_pinjam[$tab][$p['status']]);
    }
    $bukti = [];
    $qb = mysqli_query($koneksi, "SELECT * FROM bukti_foto WHERE id_peminjaman = " . (int)$p['id_peminjaman'] . " ORDER BY tgl_unggah");
    while ($b = mysqli_fetch_assoc($qb)) {
        $bukti[] = $b;
    }
    $tampil_banner = $terlambat || $teks != '';
?>
<div class="kartu kartu-transaksi">
<div class="transaksi-kepala">
<?php if ($p['foto_barang'] != "") { ?>
<img src="<?= $base ?>/uploads/<?= h($p['foto_barang']) ?>" class="transaksi-foto" alt="foto barang">
<?php } else { ?>
<?php if (!empty($s['sampul'])) { ?>
<img src="<?= $base ?>/uploads/<?= h($s['sampul']) ?>" class="transaksi-foto" alt="sampul jasa">
<?php } else { ?>
<div class="transaksi-foto sampul-kosong"><?= ikon('gambar', 32) ?></div>
<?php } ?>
<?php } ?>
<div class="transaksi-judul">
<h3><?= h($p['nama_barang']) ?></h3>
<?php
$sisa_hari = (int)((strtotime($p['tenggat']) - strtotime($hari_ini)) / 86400);
if ($p['status'] == 'selesai' && !empty($p['tgl_dikembalikan'])) {
    $info_tgl = 'Selesai ' . tgl($p['tgl_dikembalikan']);
} elseif (in_array($p['status'], ['diserahkan', 'dipinjam']) && $sisa_hari > 0) {
    $info_tgl = 'Tenggat ' . tgl($p['tenggat']) . ' · ' . $sisa_hari . ' hari lagi';
} else {
    $info_tgl = 'Tenggat ' . tgl($p['tenggat']);
}
?>
<span class="kecil"><?= $tab == 'pinjam' ? 'Dipinjam dari ' : 'Dipinjam oleh ' ?><?= h($p['lawan']) ?> · <?= $info_tgl ?></span>
</div>
<?= chip_transaksi($p['status'], $terlambat) ?>
</div>

<?php $tahap = tahap_stepper($urutan_pinjam, $p['status']); if ($tahap > 0) { echo stepper($nama_pinjam, $tahap); } ?>

<?php if ($tampil_banner) { ?>
<div class="banner-aksi <?= $terlambat ? 'banner-bahaya' : '' ?>">
<?= $terlambat ? ikon('peringatan', 20) : ikon('jam', 20) ?>
<p><?php if ($terlambat) { ?>Melewati tenggat <?= $hari_telat ?> hari. <?= $peran == 'peminjam' ? 'Keterlambatan tercatat di profilmu dan memengaruhi skor kepercayaan. Segera kembalikan barang.' : h($p['lawan']) . ' belum mengembalikan barang.' ?><?php } else { ?><?= h($teks) ?><?php } ?></p>
<?php if ($terlambat && $peran == 'peminjam' && $p['status'] == 'dipinjam') { ?>
<form method="post" enctype="multipart/form-data" action="<?= $base ?>/proses/transaksi.php">
<input type="hidden" name="id_peminjaman" value="<?= $p['id_peminjaman'] ?>">
<input type="hidden" name="aksi" value="kembalikan">
<label class="tombol">Unggah Foto Pengembalian<input type="file" name="foto" accept="image/png,image/jpeg" hidden onchange="if(this.files.length)this.form.submit()"></label>
</form>
<?php } elseif (in_array($p['status'], ['diserahkan', 'dipinjam', 'dikembalikan'])) { ?>
<a href="?tab=<?= $tab ?>&aksi=komplain&id=<?= $p['id_peminjaman'] ?>" class="tombol tombol-kedua">Komplain</a>
<?php } ?>
<?php if ($peran == 'peminjam' && $p['status'] == 'diserahkan') { ?>
<form method="post" action="<?= $base ?>/proses/transaksi.php">
<input type="hidden" name="id_peminjaman" value="<?= $p['id_peminjaman'] ?>">
<button type="submit" name="aksi" value="terima" class="tombol">Konfirmasi Diterima</button>
</form>
<?php } ?>
<?php if ($peran == 'pemilik' && $p['status'] == 'dikembalikan') { ?>
<form method="post" action="<?= $base ?>/proses/transaksi.php">
<input type="hidden" name="id_peminjaman" value="<?= $p['id_peminjaman'] ?>">
<button type="submit" name="aksi" value="selesai" class="tombol">Konfirmasi Selesai</button>
</form>
<?php } ?>
</div>
<?php } ?>

<div class="aksi">
<a href="<?= link_wa($p['wa_lawan']) ?>" target="_blank" class="tombol tombol-kedua">Hubungi via WhatsApp</a>

<?php if ($peran == 'pemilik' && $p['status'] == 'disepakati') { ?>
<form method="post" enctype="multipart/form-data" action="<?= $base ?>/proses/transaksi.php">
<input type="hidden" name="id_peminjaman" value="<?= $p['id_peminjaman'] ?>">
<input type="hidden" name="aksi" value="serahkan">
<label class="tombol">Serahkan Barang<input type="file" name="foto" accept="image/png,image/jpeg" hidden onchange="if(this.files.length)this.form.submit()"></label>
</form>
<?php } ?>

<?php if ($peran == 'peminjam' && $p['status'] == 'dipinjam' && !$terlambat) { ?>
<form method="post" enctype="multipart/form-data" action="<?= $base ?>/proses/transaksi.php">
<input type="hidden" name="id_peminjaman" value="<?= $p['id_peminjaman'] ?>">
<input type="hidden" name="aksi" value="kembalikan">
<label class="tombol">Kembalikan Barang<input type="file" name="foto" accept="image/png,image/jpeg" hidden onchange="if(this.files.length)this.form.submit()"></label>
</form>
<?php } ?>

<?php if (in_array($p['status'], ['disepakati', 'diserahkan', 'dipinjam', 'dikembalikan'])) { ?>
<form method="post" enctype="multipart/form-data" action="<?= $base ?>/proses/transaksi.php">
<input type="hidden" name="id_peminjaman" value="<?= $p['id_peminjaman'] ?>">
<input type="hidden" name="aksi" value="bukti">
<label class="tombol tombol-kedua">Unggah Foto Bukti<input type="file" name="foto" accept="image/png,image/jpeg" hidden onchange="if(this.files.length)this.form.submit()"></label>
</form>
<?php } ?>

<?php if ($peran == 'peminjam' && $p['status'] == 'selesai' && $p['sudah_ulas'] == 0) { ?>
<a href="?tab=pinjam&aksi=ulas&id=<?= $p['id_peminjaman'] ?>" class="tombol">Beri Ulasan</a>
<?php } ?>

<?php if (count($bukti) > 0) { ?>
<details class="bukti">
<summary>Lihat bukti foto (<?= count($bukti) ?>)</summary>
<div class="baris-foto">
<?php foreach ($bukti as $b) { ?>
<a href="<?= $base ?>/uploads/<?= h($b['file_foto']) ?>" target="_blank" title="<?= h($b['jenis']) ?>"><img src="<?= $base ?>/uploads/<?= h($b['file_foto']) ?>" alt="bukti"></a>
<?php } ?>
</div>
</details>
<?php } ?>
</div>
</div>
<?php } } ?>

<?php if ($tab == 'jasa') { foreach ($daftar as $s) {
    $penyedia = ($s['id_penyedia'] == $saya);
    $lawan = $penyedia ? $s['pemesan'] : $s['penyedia'];
    $wa = $penyedia ? $s['wa_pemesan'] : $s['wa_penyedia'];
    $teks = str_replace('{lawan}', $lawan, $pesan_jasa[$penyedia ? 'penyedia' : 'pemesan'][$s['status']]);
    $tahap = tahap_stepper($urutan_jasa, $s['status']);
    $tampil_wa = in_array($s['status'], ['diterima', 'dikerjakan', 'selesai']);
?>
<div class="kartu kartu-transaksi">
<div class="transaksi-kepala">
<?php if (!empty($s['sampul'])) { ?>
<img src="<?= $base ?>/uploads/<?= h($s['sampul']) ?>" class="transaksi-foto" alt="sampul jasa">
<?php } else { ?>
<div class="transaksi-foto sampul-kosong"><?= ikon('gambar', 32) ?></div>
<?php } ?>
<div class="transaksi-judul">
<h3><?= h($s['nama_jasa']) ?></h3>
<span class="kecil"><?= $penyedia ? 'Dipesan oleh ' : 'Penyedia: ' ?><?= h($lawan) ?> · <?= tgl($s['tgl_pesan']) ?></span>
</div>
<?= chip_transaksi($s['status'], false) ?>
</div>

<?php if ($tahap > 0) { echo stepper($nama_jasa_langkah, $tahap); } ?>

<?php if ($s['status'] != 'selesai') { ?>
<div class="banner-aksi">
<?= ikon('jam', 20) ?>
<p><?= h($teks) ?> Catatan pesanan: <?= h($s['catatan']) ?></p>
<?php if ($penyedia) { ?>
<form method="post" action="<?= $base ?>/proses/pesanan.php" class="form-sebaris">
<input type="hidden" name="id_pesanan" value="<?= $s['id_pesanan'] ?>">
<?php if ($s['status'] == 'diajukan') { ?>
<button type="submit" name="aksi" value="tolak" class="tombol tombol-kedua">Tolak</button>
<button type="submit" name="aksi" value="terima" class="tombol">Terima</button>
<?php } ?>
<?php if ($s['status'] == 'diterima') { ?>
<button type="submit" name="aksi" value="kerjakan" class="tombol">Mulai Kerjakan</button>
<?php } ?>
<?php if ($s['status'] == 'dikerjakan') { ?>
<button type="submit" name="aksi" value="selesai" class="tombol">Tandai Selesai</button>
<?php } ?>
</form>
<?php } elseif ($s['status'] == 'diajukan') { ?>
<form method="post" action="<?= $base ?>/proses/pesanan.php" onsubmit="return confirm('Batalkan pesanan ini?')">
<input type="hidden" name="id_pesanan" value="<?= $s['id_pesanan'] ?>">
<button type="submit" name="aksi" value="batal" class="tombol tombol-kedua">Batalkan</button>
</form>
<?php } ?>
</div>
<?php } ?>

<?php if ($tampil_wa || (!$penyedia && $s['status'] == 'selesai' && $s['sudah_ulas'] == 0)) { ?>
<div class="aksi">
<?php if ($tampil_wa) { ?>
<a href="<?= link_wa($wa) ?>" target="_blank" class="tombol tombol-kedua">Hubungi via WhatsApp</a>
<?php } ?>
<?php if (!$penyedia && $s['status'] == 'selesai' && $s['sudah_ulas'] == 0) { ?>
<a href="?tab=jasa&aksi=ulas&id=<?= $s['id_pesanan'] ?>" class="tombol">Beri Ulasan</a>
<?php } ?>
</div>
<?php } ?>
</div>
<?php } } ?>

</main>
<?php include '../../layout/footer.php'; ?>

<?php if ($modal == 'komplain') { ?>
<a href="?tab=<?= $tab ?>" class="lapisan"></a>
<div class="modal">
<div class="modal-kepala">
<h2>Komplain</h2>
<a href="?tab=<?= $tab ?>" title="Tutup"><?= ikon('silang', 20) ?></a>
</div>
<p class="sub">Untuk transaksi: <?= h($judul_modal) ?></p>
<form method="post" action="<?= $base ?>/proses/laporan.php" class="form" style="gap:16px">
<input type="hidden" name="jenis" value="sengketa">
<input type="hidden" name="id_peminjaman" value="<?= $id_aksi ?>">
<div class="kolom">
<label>Alasan komplain</label>
<textarea name="alasan" class="isian" placeholder="Jelaskan masalah yang terjadi" required></textarea>
</div>
<div class="tombol-baris">
<a href="?tab=<?= $tab ?>" class="tombol tombol-kedua">Batal</a>
<button type="submit" class="tombol">Kirim Komplain</button>
</div>
</form>
</div>
<?php } ?>

<?php if ($modal == 'ulas') { ?>
<a href="?tab=<?= $tab ?>" class="lapisan"></a>
<div class="modal">
<div class="modal-kepala">
<h2>Beri Ulasan</h2>
<a href="?tab=<?= $tab ?>" title="Tutup"><?= ikon('silang', 20) ?></a>
</div>
<p class="sub">Untuk: <?= h($judul_modal) ?></p>
<form method="post" action="<?= $base ?>/proses/ulasan.php" class="form" style="gap:16px">
<input type="hidden" name="<?= $tab == 'jasa' ? 'id_pesanan' : 'id_peminjaman' ?>" value="<?= $id_aksi ?>">
<div class="kolom">
<label>Rating</label>
<select name="rating" class="isian">
<option value="5">5 - Sangat baik</option>
<option value="4">4 - Baik</option>
<option value="3">3 - Cukup</option>
<option value="2">2 - Kurang</option>
<option value="1">1 - Buruk</option>
</select>
</div>
<div class="kolom">
<label>Komentar</label>
<textarea name="komentar" class="isian" placeholder="Ceritakan pengalamanmu" required></textarea>
</div>
<div class="tombol-baris">
<a href="?tab=<?= $tab ?>" class="tombol tombol-kedua">Batal</a>
<button type="submit" class="tombol">Kirim Ulasan</button>
</div>
</form>
</div>
<?php } ?>

</div>
</body>
</html>