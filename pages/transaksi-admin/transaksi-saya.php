<?php
include '../../cek_login.php';
$menu_aktif = 'transaksi';
$saya = (int)$_SESSION['id_user'];
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'pinjam';
if (!in_array($tab, ['pinjam', 'pinjamkan', 'jasa'])) {
    $tab = 'pinjam';
}
date_default_timezone_set('Asia/Jakarta');
$hari_ini = date('Y-m-d');

// Konfirmasi otomatis: barang yang sudah diserahkan > 24 jam dianggap diterima
mysqli_query($koneksi, "UPDATE peminjaman SET status='dipinjam' WHERE status='diserahkan' AND tgl_diserahkan <= (NOW() - INTERVAL 1 DAY)");

if (!function_exists('hitung')) {
function hitung($koneksi, $sql) {
    $hasil = mysqli_fetch_assoc(mysqli_query($koneksi, $sql));
    return (int)$hasil['jml'];
}
}

if (!function_exists('link_wa')) {
function link_wa($no) {
    return 'https://wa.me/' . preg_replace('/^0/', '62', $no);
}
}

if (!function_exists('hitung_mundur')) {
function hitung_mundur($detik) {
    $detik = max(0, (int)$detik);
    return '<span class="hitung-mundur" data-detik="' . $detik . '">' . gmdate('H:i:s', $detik) . '</span>';
}
}

if (!function_exists('chip_transaksi')) {
function chip_transaksi($status, $terlambat) {
    $merah = ['rgba(252, 235, 235, 1)', 'text-rgb-181-65-65', 'statuschip-strong'];
    $biru = ['rgba(234, 242, 252, 1)', 'text-rgb-50-107-160', 'statuschip'];
    $hijau = ['rgba(229, 245, 235, 1)', 'text-rgb-22-112-76', 'statuschip'];
    $kuning = ['rgba(255, 243, 217, 1)', 'text-rgb-148-97-20', 'statuschip'];

    if ($terlambat) {
        return array_merge(['TERLAMBAT'], $merah);
    }
    $daftar = [
        'disepakati' => array_merge(['DISEPAKATI'], $biru),
        'diserahkan' => array_merge(['DISERAHKAN'], $biru),
        'dipinjam' => array_merge(['DIPINJAM'], $biru),
        'dikembalikan' => array_merge(['DIKEMBALIKAN'], $biru),
        'selesai' => array_merge(['SELESAI'], $hijau),
        'sengketa' => array_merge(['SENGKETA'], $merah),
        'diajukan' => array_merge(['DIAJUKAN'], $kuning),
        'diterima' => array_merge(['DITERIMA'], $biru),
        'dikerjakan' => array_merge(['DIKERJAKAN'], $biru),
        'ditolak' => array_merge(['DITOLAK'], $merah),
        'dibatalkan' => array_merge(['DIBATALKAN'], $merah)
    ];
    return $daftar[$status];
}
}

if (!function_exists('stepper')) {
function stepper($urutan, $nama, $status) {
    global $base;
    $posisi = array_search($status, $urutan);
    $semua = ($status == 'selesai');

    echo '<div class="stepper-1570">';
    foreach ($urutan as $i => $kode) {
        if ($i > 0) {
            if ($semua || $i <= $posisi) {
                echo '<div class="step-connector-done"><div class="line-1577"></div></div>';
            } else {
                echo '<div class="step-connector"><div class="line-1583"></div></div>';
            }
        }
        if ($semua || $i < $posisi) {
            echo '<div class="step-done"><div class="frame-1572"><div class="icon-check-1573"><img src="' . $base . '/assets/images/vector-1574.svg" class="vector-1574" alt="vector" /></div></div><p class="text-1575"><span class="text-rgb-24-60-56">' . $nama[$i] . '</span></p></div>';
        } elseif ($i == $posisi) {
            echo '<div class="step-current"><div class="frame-1579"><p class="text-1580"><span class="text-rgb-24-60-56">' . ($i + 1) . '</span></p></div><p class="text-1581"><span class="text-rgb-24-60-56">' . $nama[$i] . '</span></p></div>';
        } else {
            echo '<div class="step-todo"><div class="frame-1585"><p class="text-1586"><span class="text-rgb-88-111-107">' . ($i + 1) . '</span></p></div><p class="text-1587"><span class="text-rgb-88-111-107">' . $nama[$i] . '</span></p></div>';
        }
    }
    echo '</div>';
}
}

$pesan_pinjam = [
    'pinjam' => [
        'disepakati' => '{lawan} akan menyerahkan barang dan mengunggah foto serah terima. Hubungi lewat WhatsApp untuk mengatur lokasi.',
        'diserahkan' => '{lawan} sudah menyerahkan barang dan mengunggah foto. Konfirmasi otomatis dalam {mundur}. Setelah itu kamu masih punya 3 hari untuk mengajukan sengketa.',
        'dipinjam' => 'Barang sedang kamu pinjam. Kembalikan sebelum {tenggat} dan unggah foto pengembalian.',
        'dikembalikan' => 'Kamu sudah mengembalikan barang. Menunggu {lawan} mengonfirmasi.',
        'selesai' => 'Transaksi selesai. Terima kasih!',
        'sengketa' => 'Transaksi sedang disengketakan, menunggu keputusan admin.'
    ],
    'pinjamkan' => [
        'disepakati' => 'Serahkan barang ke {lawan} dan unggah foto serah terima.',
        'diserahkan' => 'Menunggu {lawan} mengonfirmasi barang diterima. Konfirmasi otomatis dalam {mundur}.',
        'dipinjam' => 'Barang sedang dipinjam {lawan}. Tenggat {tenggat}.',
        'dikembalikan' => '{lawan} sudah mengembalikan barang. Periksa kondisinya, lalu konfirmasi selesai.',
        'selesai' => 'Transaksi selesai.',
        'sengketa' => 'Transaksi sedang disengketakan, menunggu keputusan admin.'
    ]
];

$pesan_jasa = [
    'pemesan' => [
        'diajukan' => 'Menunggu {lawan} menerima pesananmu.',
        'diterima' => '{lawan} menerima pesananmu. Hubungi lewat WhatsApp untuk membahas detail dan pembayaran.',
        'dikerjakan' => 'Pesananmu sedang dikerjakan {lawan}.',
        'selesai' => 'Pesanan selesai. Terima kasih!',
        'ditolak' => '{lawan} menolak pesananmu.',
        'dibatalkan' => 'Pesanan dibatalkan.'
    ],
    'penyedia' => [
        'diajukan' => '{lawan} memesan jasamu. Terima atau tolak pesanan ini.',
        'diterima' => 'Kamu menerima pesanan ini. Hubungi {lawan} lewat WhatsApp, lalu mulai kerjakan.',
        'dikerjakan' => 'Selesaikan pesanan, lalu tandai selesai.',
        'selesai' => 'Pesanan selesai.',
        'ditolak' => 'Kamu menolak pesanan ini.',
        'dibatalkan' => '{lawan} membatalkan pesanan.'
    ]
];

$jml_pinjam = hitung($koneksi, "SELECT COUNT(*) AS jml FROM peminjaman WHERE id_peminjam = $saya");
$jml_pinjamkan = hitung($koneksi, "SELECT COUNT(*) AS jml FROM peminjaman WHERE id_pemilik = $saya");
$jml_jasa = hitung($koneksi, "SELECT COUNT(*) AS jml FROM pesanan_jasa ps JOIN jasa j ON ps.id_jasa = j.id_jasa WHERE ps.id_pemesan = $saya OR j.id_penyedia = $saya");

if ($tab == 'jasa') {
    $q = mysqli_query($koneksi, "SELECT ps.*, j.nama_jasa, j.id_penyedia,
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
      TIMESTAMPDIFF(SECOND, NOW(), DATE_ADD(p.tgl_diserahkan, INTERVAL 1 DAY)) AS sisa_detik,
      u.id_user AS id_lawan, u.nama_lengkap AS lawan, u.no_wa AS wa_lawan,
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

$tombol_utama = 'border:none;cursor:pointer;background-color: rgba(13, 128, 117, 1); box-shadow: 0px 3px 8px rgba(13, 115, 102, 0.16); border-radius: 10px';
$tombol_kedua = 'cursor:pointer;background:transparent;border: 1px solid rgba(220, 231, 227, 1); border-radius: 10px';
$gaya_ringkasan = 'cursor:pointer;font-family:Inter,sans-serif;font-size:14px;color:#183c38';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Transaksi Saya - Surpin</title>
  <link href="https://fonts.googleapis.com/css?family=Inter&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>/assets/css/surpin.css">
</head>
<body>
<div class="13-transaksi-saya-1537">
<?php include '../../navbar.php'; ?>
<div class="content-1551">
<div class="frame-1552">
<p class="text-1553"><span class="text-rgb-24-60-56">Transaksi Saya</span></p>
<p class="text-1554"><span class="text-rgb-88-111-107">Pantau peminjaman barang dan pesanan jasa. Nomor WhatsApp tampil setelah transaksi disepakati.</span></p>
</div>

<div class="tabs-1555">
<a href="?tab=pinjam" style="text-decoration:none">
<div class="<?= $tab == 'pinjam' ? 'tab-active' : 'tab-inactive' ?>"<?= $tab == 'pinjam' ? ' style="background-color: rgba(231, 244, 239, 1); border: 1px solid rgba(220, 231, 227, 1)"' : '' ?>>
<p class="text-1557"><span class="<?= $tab == 'pinjam' ? 'text-rgb-13-128-117' : 'text-rgb-88-111-107' ?>">Saya Pinjam (<?= $jml_pinjam ?>)</span></p>
</div>
</a>
<a href="?tab=pinjamkan" style="text-decoration:none">
<div class="<?= $tab == 'pinjamkan' ? 'tab-active' : 'tab-inactive' ?>"<?= $tab == 'pinjamkan' ? ' style="background-color: rgba(231, 244, 239, 1); border: 1px solid rgba(220, 231, 227, 1)"' : '' ?>>
<p class="text-1559"><span class="<?= $tab == 'pinjamkan' ? 'text-rgb-13-128-117' : 'text-rgb-88-111-107' ?>">Saya Pinjamkan (<?= $jml_pinjamkan ?>)</span></p>
</div>
</a>
<a href="?tab=jasa" style="text-decoration:none">
<div class="<?= $tab == 'jasa' ? 'tab-active' : 'tab-inactive' ?>"<?= $tab == 'jasa' ? ' style="background-color: rgba(231, 244, 239, 1); border: 1px solid rgba(220, 231, 227, 1)"' : '' ?>>
<p class="text-1561"><span class="<?= $tab == 'jasa' ? 'text-rgb-13-128-117' : 'text-rgb-88-111-107' ?>">Pesanan Jasa (<?= $jml_jasa ?>)</span></p>
</div>
</a>
</div>

<?php if (count($daftar) == 0) { ?>
<p class="text-1554"><span class="text-rgb-88-111-107">Belum ada transaksi di tab ini.</span></p>
<?php } ?>

<?php if ($tab != 'jasa') { foreach ($daftar as $p) {
    $terlambat = in_array($p['status'], ['diserahkan', 'dipinjam']) && $p['tenggat'] < $hari_ini;
    $hari_telat = (int)((strtotime($hari_ini) - strtotime($p['tenggat'])) / 86400);
    $c = chip_transaksi($p['status'], $terlambat);
    $teks = h(str_replace(['{lawan}', '{tenggat}'], [$p['lawan'], tgl($p['tenggat'])], $pesan_pinjam[$tab][$p['status']]));
    $teks = str_replace('{mundur}', hitung_mundur($p['sisa_detik']), $teks);
    $sisa_hari = (int)ceil((strtotime($p['tenggat']) - strtotime($hari_ini)) / 86400);
    if ($p['status'] == 'selesai') {
        $ket = 'Selesai ' . tgl($p['tgl_dikembalikan'] ? $p['tgl_dikembalikan'] : $p['tenggat']);
    } elseif ($terlambat) {
        $ket = 'Tenggat ' . tgl($p['tenggat']);
    } elseif (in_array($p['status'], ['diserahkan', 'dipinjam']) && $sisa_hari >= 0) {
        $ket = 'Tenggat ' . tgl($p['tenggat']) . ($sisa_hari == 0 ? ' · hari ini' : ' · ' . $sisa_hari . ' hari lagi');
    } else {
        $ket = 'Tenggat ' . tgl($p['tenggat']);
    }
    $bukti = [];
    $qb = mysqli_query($koneksi, "SELECT * FROM bukti_foto WHERE id_peminjaman = " . (int)$p['id_peminjaman'] . " ORDER BY tgl_unggah");
    while ($b = mysqli_fetch_assoc($qb)) {
        $bukti[] = $b;
    }
?>
<div class="frame-1562">
<div class="frame-1563">
<?php if ($p['foto_barang'] != "") { ?>
<img src="<?= $base ?>/uploads/<?= h($p['foto_barang']) ?>" alt="foto barang" style="width:64px;height:64px;flex:none;object-fit:cover;border-radius:10px">
<?php } else { ?>
<div style="width:64px;height:64px;flex:none;background-color:#e7f4ef;border-radius:10px"></div>
<?php } ?>
<div class="frame-1565">
<p class="text-1566"><span class="text-rgb-24-60-56"><?= h($p['nama_barang']) ?></span></p>
<p class="text-1567"><span class="text-rgb-88-111-107"><?= $tab == 'pinjam' ? 'Dipinjam dari ' : 'Dipinjam oleh ' ?><?= h($p['lawan']) ?> · <?= $ket ?></span></p>
</div>
<div class="<?= $c[3] ?>" style="background-color: <?= $c[1] ?>; border: 1px solid <?= $c[1] ?>; border-radius: 20px">
<p class="text-1569"><span class="<?= $c[2] ?>"><?= $c[0] ?></span></p>
</div>
</div>

<?php if ($p['status'] != 'sengketa') { stepper(['disepakati', 'diserahkan', 'dipinjam', 'dikembalikan', 'selesai'], ['Disepakati', 'Diserahkan', 'Dipinjam', 'Dikembalikan', 'Selesai'], $p['status']); } ?>

<div class="frame-1600">
<?php if ($terlambat) { ?>
<div class="icon-alert-1700">
<img src="<?= $base ?>/assets/images/vector-1701.svg" class="vector-1701" alt="vector" />
<img src="<?= $base ?>/assets/images/vector-1702.svg" class="vector-1702" alt="vector" />
<img src="<?= $base ?>/assets/images/vector-1703.svg" class="vector-1703" alt="vector" />
</div>
<p class="text-1604"><span class="text-rgb-24-60-56">Melewati tenggat <?= $hari_telat ?> hari. <?= $tab == 'pinjam' ? 'Keterlambatan tercatat di profilmu dan memengaruhi skor kepercayaan. Segera kembalikan barang.' : h($p['lawan']) . ' belum mengembalikan barang.' ?></span></p>
<?php } else { ?>
<div class="icon-clock-1601">
<img src="<?= $base ?>/assets/images/vector-1602.svg" class="vector-1602" alt="vector" />
<img src="<?= $base ?>/assets/images/vector-1603.svg" class="vector-1603" alt="vector" />
</div>
<p class="text-1604"><span class="text-rgb-24-60-56"><?= $teks ?></span></p>
<?php } ?>
</div>

<div class="frame-1609" style="flex-wrap:wrap;align-items:center">
<a href="<?= link_wa($p['wa_lawan']) ?>" target="_blank" style="text-decoration:none">
<div class="button-secondary" style="border: 1px solid rgba(220, 231, 227, 1); border-radius: 10px">
<p class="text-1611"><span class="text-rgb-24-60-56">Hubungi via WhatsApp</span></p>
</div>
</a>

<?php if ($tab == 'pinjamkan' && $p['status'] == 'disepakati') { ?>
<form method="post" enctype="multipart/form-data" action="<?= $base ?>/proses/transaksi.php" style="display:flex;gap:8px;align-items:center">
<input type="hidden" name="id_peminjaman" value="<?= $p['id_peminjaman'] ?>">
<input type="file" name="foto" accept="image/png,image/jpeg" required style="font-size:13px">
<button type="submit" name="aksi" value="serahkan" class="button-primary" style="<?= $tombol_utama ?>"><p class="text-1608"><span class="text-white">Serahkan Barang</span></p></button>
</form>
<?php } ?>

<?php if ($tab == 'pinjam' && $p['status'] == 'diserahkan') { ?>
<form method="post" action="<?= $base ?>/proses/transaksi.php">
<input type="hidden" name="id_peminjaman" value="<?= $p['id_peminjaman'] ?>">
<button type="submit" name="aksi" value="terima" class="button-primary" style="<?= $tombol_utama ?>"><p class="text-1608"><span class="text-white">Konfirmasi Diterima</span></p></button>
</form>
<?php } ?>

<?php if ($tab == 'pinjam' && $p['status'] == 'dipinjam') { ?>
<form method="post" enctype="multipart/form-data" action="<?= $base ?>/proses/transaksi.php" style="display:flex;gap:8px;align-items:center">
<input type="hidden" name="id_peminjaman" value="<?= $p['id_peminjaman'] ?>">
<input type="file" name="foto" accept="image/png,image/jpeg" required style="font-size:13px">
<button type="submit" name="aksi" value="kembalikan" class="button-primary" style="<?= $tombol_utama ?>"><p class="text-1608"><span class="text-white">Kembalikan Barang</span></p></button>
</form>
<?php } ?>

<?php if ($tab == 'pinjamkan' && $p['status'] == 'dikembalikan') { ?>
<form method="post" action="<?= $base ?>/proses/transaksi.php">
<input type="hidden" name="id_peminjaman" value="<?= $p['id_peminjaman'] ?>">
<button type="submit" name="aksi" value="selesai" class="button-primary" style="<?= $tombol_utama ?>"><p class="text-1608"><span class="text-white">Konfirmasi Selesai</span></p></button>
</form>
<?php } ?>

<?php if ($tab == 'pinjam' && $p['status'] == 'selesai' && $p['sudah_ulas'] == 0) { ?>
<details>
<summary style="<?= $gaya_ringkasan ?>">Beri Ulasan</summary>
<form method="post" action="<?= $base ?>/proses/ulasan.php" style="display:flex;gap:8px;align-items:center;margin-top:8px">
<input type="hidden" name="id_peminjaman" value="<?= $p['id_peminjaman'] ?>">
<select name="rating"><option>5</option><option>4</option><option>3</option><option>2</option><option>1</option></select>
<input type="text" name="komentar" placeholder="Tulis ulasan" required>
<button type="submit" class="button-primary" style="<?= $tombol_utama ?>"><p class="text-1608"><span class="text-white">Kirim</span></p></button>
</form>
</details>
<?php } ?>

<?php if (in_array($p['status'], ['diserahkan', 'dipinjam', 'dikembalikan'])) { ?>
<details>
<summary style="<?= $gaya_ringkasan ?>">Komplain</summary>
<form method="post" action="<?= $base ?>/proses/laporan.php" style="display:flex;gap:8px;align-items:center;margin-top:8px">
<input type="hidden" name="jenis" value="sengketa">
<input type="hidden" name="id_peminjaman" value="<?= $p['id_peminjaman'] ?>">
<input type="text" name="alasan" placeholder="Alasan komplain" required>
<button type="submit" class="button-secondary" style="<?= $tombol_kedua ?>"><p class="text-1606"><span class="text-rgb-24-60-56">Kirim Komplain</span></p></button>
</form>
</details>
<?php } ?>

<?php if (count($bukti) > 0) { ?>
<details>
<summary style="<?= $gaya_ringkasan ?>">Lihat bukti foto (<?= count($bukti) ?>)</summary>
<div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:8px">
<?php foreach ($bukti as $b) { ?>
<a href="<?= $base ?>/uploads/<?= h($b['file_foto']) ?>" target="_blank" title="<?= h($b['jenis']) ?>"><img src="<?= $base ?>/uploads/<?= h($b['file_foto']) ?>" alt="bukti" style="width:96px;height:96px;object-fit:cover;border-radius:8px"></a>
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
    $c = chip_transaksi($s['status'], false);
    $teks = str_replace('{lawan}', $lawan, $pesan_jasa[$penyedia ? 'penyedia' : 'pemesan'][$s['status']]);
    $tampil_wa = in_array($s['status'], ['diterima', 'dikerjakan', 'selesai']);
?>
<div class="frame-1562">
<div class="frame-1563">
<div class="frame-1565">
<p class="text-1566"><span class="text-rgb-24-60-56"><?= h($s['nama_jasa']) ?></span></p>
<p class="text-1567"><span class="text-rgb-88-111-107"><?= $penyedia ? 'Dipesan oleh ' : 'Penyedia: ' ?><?= h($lawan) ?> · <?= tgl($s['tgl_pesan']) ?></span></p>
</div>
<div class="<?= $c[3] ?>" style="background-color: <?= $c[1] ?>; border: 1px solid <?= $c[1] ?>; border-radius: 20px">
<p class="text-1569"><span class="<?= $c[2] ?>"><?= $c[0] ?></span></p>
</div>
</div>

<?php if (in_array($s['status'], ['diajukan', 'diterima', 'dikerjakan', 'selesai'])) { stepper(['diajukan', 'diterima', 'dikerjakan', 'selesai'], ['Diajukan', 'Diterima', 'Dikerjakan', 'Selesai'], $s['status']); } ?>

<div class="frame-1600">
<div class="icon-clock-1601">
<img src="<?= $base ?>/assets/images/vector-1602.svg" class="vector-1602" alt="vector" />
<img src="<?= $base ?>/assets/images/vector-1603.svg" class="vector-1603" alt="vector" />
</div>
<p class="text-1604"><span class="text-rgb-24-60-56"><?= h($teks) ?> Catatan pesanan: <?= h($s['catatan']) ?></span></p>
</div>

<div class="frame-1609" style="flex-wrap:wrap;align-items:center">
<?php if ($tampil_wa) { ?>
<a href="<?= link_wa($wa) ?>" target="_blank" style="text-decoration:none">
<div class="button-secondary" style="border: 1px solid rgba(220, 231, 227, 1); border-radius: 10px">
<p class="text-1611"><span class="text-rgb-24-60-56">Hubungi via WhatsApp</span></p>
</div>
</a>
<?php } ?>

<?php if ($penyedia) { ?>
<form method="post" action="<?= $base ?>/proses/pesanan.php" style="display:flex;gap:8px">
<input type="hidden" name="id_pesanan" value="<?= $s['id_pesanan'] ?>">
<?php if ($s['status'] == 'diajukan') { ?>
<button type="submit" name="aksi" value="terima" class="button-primary" style="<?= $tombol_utama ?>"><p class="text-1608"><span class="text-white">Terima</span></p></button>
<button type="submit" name="aksi" value="tolak" class="button-secondary" style="<?= $tombol_kedua ?>"><p class="text-1606"><span class="text-rgb-24-60-56">Tolak</span></p></button>
<?php } ?>
<?php if ($s['status'] == 'diterima') { ?>
<button type="submit" name="aksi" value="kerjakan" class="button-primary" style="<?= $tombol_utama ?>"><p class="text-1608"><span class="text-white">Mulai Kerjakan</span></p></button>
<?php } ?>
<?php if ($s['status'] == 'dikerjakan') { ?>
<button type="submit" name="aksi" value="selesai" class="button-primary" style="<?= $tombol_utama ?>"><p class="text-1608"><span class="text-white">Tandai Selesai</span></p></button>
<?php } ?>
</form>
<?php } else { ?>
<?php if ($s['status'] == 'diajukan') { ?>
<form method="post" action="<?= $base ?>/proses/pesanan.php" onsubmit="return confirm('Batalkan pesanan ini?')">
<input type="hidden" name="id_pesanan" value="<?= $s['id_pesanan'] ?>">
<button type="submit" name="aksi" value="batal" class="button-secondary" style="<?= $tombol_kedua ?>"><p class="text-1606"><span class="text-rgb-24-60-56">Batalkan</span></p></button>
</form>
<?php } ?>
<?php if ($s['status'] == 'selesai' && $s['sudah_ulas'] == 0) { ?>
<details>
<summary style="<?= $gaya_ringkasan ?>">Beri Ulasan</summary>
<form method="post" action="<?= $base ?>/proses/ulasan.php" style="display:flex;gap:8px;align-items:center;margin-top:8px">
<input type="hidden" name="id_pesanan" value="<?= $s['id_pesanan'] ?>">
<select name="rating"><option>5</option><option>4</option><option>3</option><option>2</option><option>1</option></select>
<input type="text" name="komentar" placeholder="Tulis ulasan" required>
<button type="submit" class="button-primary" style="<?= $tombol_utama ?>"><p class="text-1608"><span class="text-white">Kirim</span></p></button>
</form>
</details>
<?php } ?>
<?php } ?>
</div>
</div>
<?php } } ?>

</div>
<?php include '../../footer.php'; ?>
</div>
<script>
(function () {
  var daftar = document.querySelectorAll('.hitung-mundur');
  if (!daftar.length) return;
  function dua(n) { return (n < 10 ? '0' : '') + n; }
  setInterval(function () {
    daftar.forEach(function (el) {
      var d = parseInt(el.getAttribute('data-detik'), 10) - 1;
      if (d <= 0) { location.reload(); return; }
      el.setAttribute('data-detik', d);
      el.textContent = dua(Math.floor(d / 3600)) + ':' + dua(Math.floor(d % 3600 / 60)) + ':' + dua(d % 60);
    });
  }, 1000);
})();
</script>
</body>
</html>