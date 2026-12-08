<?php
include '../../cek_admin.php';

$tab = isset($_GET['tab']) ? $_GET['tab'] : 'sengketa';
if (!in_array($tab, ['sengketa', 'pengguna', 'selesai'])) {
    $tab = 'sengketa';
}
$id_dipilih = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!function_exists('hitung')) {
function hitung($koneksi, $sql) {
    $hasil = mysqli_fetch_assoc(mysqli_query($koneksi, $sql));
    return (int)$hasil['jml'];
}
}

if (!function_exists('chip_laporan')) {
function chip_laporan($jenis, $status) {
    $merah = ['rgba(252, 235, 235, 1)', 'text-rgb-181-65-65'];
    $kuning = ['rgba(255, 243, 217, 1)', 'text-rgb-148-97-20'];
    $biru = ['rgba(234, 242, 252, 1)', 'text-rgb-50-107-160'];
    $hijau = ['rgba(229, 245, 235, 1)', 'text-rgb-22-112-76'];

    if ($status == 'selesai') {
        return array_merge(['SELESAI', 'statuschip'], $hijau);
    }
    if ($jenis == 'sengketa') {
        return array_merge(['SENGKETA', 'statuschip-strong'], $merah);
    }
    if ($status == 'diproses') {
        return array_merge(['DIPROSES', 'statuschip'], $biru);
    }
    return array_merge(['BARU', 'statuschip'], $kuning);
}
}

// Detail laporan yang dipilih (dibuka admin -> status baru menjadi diproses)
$detail = null;
if ($id_dipilih > 0) {
    $detail = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT l.*,
      a.nama_lengkap AS pelapor, b.nama_lengkap AS terlapor, b.email AS email_terlapor,
      b.skor_kepercayaan AS skor_terlapor, b.status_akun AS akun_terlapor, b.peran AS peran_terlapor,
      p.tenggat, p.tgl_diserahkan, p.tgl_dikembalikan, r.nama_barang,
      pm.nama_lengkap AS peminjam_nama, pk.nama_lengkap AS pemilik_nama
      FROM laporan l
      JOIN users a ON l.id_pelapor = a.id_user
      JOIN users b ON l.id_terlapor = b.id_user
      LEFT JOIN peminjaman p ON l.id_peminjaman = p.id_peminjaman
      LEFT JOIN tawaran t ON p.id_tawaran = t.id_tawaran
      LEFT JOIN request r ON t.id_request = r.id_request
      LEFT JOIN users pm ON p.id_peminjam = pm.id_user
      LEFT JOIN users pk ON p.id_pemilik = pk.id_user
      WHERE l.id_laporan = $id_dipilih"));
    if ($detail) {
        if ($detail['status'] == 'baru') {
            mysqli_query($koneksi, "UPDATE laporan SET status='diproses' WHERE id_laporan = $id_dipilih");
            $detail['status'] = 'diproses';
        }
        if (!isset($_GET['tab'])) {
            if ($detail['status'] == 'selesai') {
                $tab = 'selesai';
            } else {
                $tab = ($detail['jenis'] == 'sengketa') ? 'sengketa' : 'pengguna';
            }
        }
    }
}

// Hitungan untuk sidebar dan tab
$jml_akun = hitung($koneksi, "SELECT COUNT(*) AS jml FROM users WHERE status_akun = 'menunggu'");
$jml_jasa = hitung($koneksi, "SELECT COUNT(*) AS jml FROM jasa WHERE status = 'menunggu'");
$jml_sengketa = hitung($koneksi, "SELECT COUNT(*) AS jml FROM laporan WHERE jenis = 'sengketa' AND status <> 'selesai'");
$jml_pengguna = hitung($koneksi, "SELECT COUNT(*) AS jml FROM laporan WHERE jenis = 'laporan_pengguna' AND status <> 'selesai'");
$jml_laporan = $jml_sengketa + $jml_pengguna;

if ($tab == 'sengketa') {
    $kondisi = "l.jenis = 'sengketa' AND l.status <> 'selesai'";
} elseif ($tab == 'pengguna') {
    $kondisi = "l.jenis = 'laporan_pengguna' AND l.status <> 'selesai'";
} else {
    $kondisi = "l.status = 'selesai'";
}

$q = mysqli_query($koneksi, "SELECT l.*, a.nama_lengkap AS pelapor, b.nama_lengkap AS terlapor, r.nama_barang
  FROM laporan l
  JOIN users a ON l.id_pelapor = a.id_user
  JOIN users b ON l.id_terlapor = b.id_user
  LEFT JOIN peminjaman p ON l.id_peminjaman = p.id_peminjaman
  LEFT JOIN tawaran t ON p.id_tawaran = t.id_tawaran
  LEFT JOIN request r ON t.id_request = r.id_request
  WHERE $kondisi ORDER BY l.id_laporan DESC");
$daftar = [];
while ($row = mysqli_fetch_assoc($q)) {
    $daftar[] = $row;
}

// Foto bukti terbaru untuk tiap jenis (serah terima & pengembalian)
$foto_serah = null;
$foto_kembali = null;
if ($detail && $detail['id_peminjaman']) {
    $qb = mysqli_query($koneksi, "SELECT b.*, u.nama_lengkap FROM bukti_foto b JOIN users u ON b.id_pengunggah = u.id_user
      WHERE b.id_peminjaman = " . (int)$detail['id_peminjaman'] . " ORDER BY b.tgl_unggah ASC");
    while ($b = mysqli_fetch_assoc($qb)) {
        if ($b['jenis'] == 'serah_terima') {
            $foto_serah = $b;
        } elseif ($b['jenis'] == 'pengembalian') {
            $foto_kembali = $b;
        }
    }
}

$gaya_kedua = 'cursor:pointer;background:transparent;border: 1px solid rgba(220, 231, 227, 1); border-radius: 10px';
$gaya_blokir = 'border:none;cursor:pointer;background-color: rgba(252, 235, 235, 1); box-shadow: 0px 3px 8px rgba(13, 115, 102, 0.16); border-radius: 10px';
$gaya_foto = 'width:100%;height:240px;object-fit:cover;border-radius:8px';

if (!function_exists('menu_admin')) {
function menu_admin($href, $teks, $aktif) {
    if ($aktif) {
        echo '<a href="' . $href . '" style="text-decoration:none"><div class="admin-menu-active" style="background-color: rgba(231, 244, 239, 1)"><p class="text-2034"><span class="text-rgb-13-128-117">' . $teks . '</span></p></div></a>';
    } else {
        echo '<a href="' . $href . '" style="text-decoration:none"><div class="admin-menu-default"><p class="text-2030"><span class="text-rgb-24-60-56">' . $teks . '</span></p></div></a>';
    }
}
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan &amp; Sengketa - Surpin Admin</title>
  <link href="https://fonts.googleapis.com/css?family=Inter&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>/assets/css/surpin.css">
</head>
<body>
<div class="node-2022">
<div class="admin-layout-2023">
<div class="sidebar-2024">
<div class="frame-2025">
<p class="text-2026"><span class="text-rgb-13-128-117">Surpin</span></p>
<div class="statuschip" style="background-color: rgba(229, 245, 235, 1); border: 1px solid rgba(229, 245, 235, 1); border-radius: 20px">
<p class="text-2028"><span class="text-rgb-22-112-76">Admin</span></p>
</div>
</div>
<?php
menu_admin('admin-verifikasi-akun.php', 'Verifikasi Akun (' . $jml_akun . ')', false);
menu_admin('admin-verifikasi-jasa.php', 'Verifikasi Jasa (' . $jml_jasa . ')', false);
menu_admin('admin-laporan-sengketa.php', 'Laporan &amp; Sengketa (' . $jml_laporan . ')', true);
?>
<div class="frame-2035"></div>
<a href="<?= $base ?>/proses/keluar.php" style="text-decoration:none">
<div class="admin-menu-default">
<p class="text-2037"><span class="text-rgb-24-60-56">Keluar</span></p>
</div>
</a>
</div>

<div class="main-2038">
<div class="frame-2039">
<p class="text-2040"><span class="text-rgb-24-60-56">Laporan &amp; Sengketa</span></p>
<p class="text-2041"><span class="text-rgb-88-111-107">Tinjau komplain transaksi dan laporan pengguna.</span></p>
<?php if (isset($_GET['ok'])) { ?>
<p class="text-2041"><span class="text-rgb-22-112-76">Keputusan tersimpan dan laporan dipindahkan ke tab Selesai.</span></p>
<?php } ?>
</div>

<div class="tabs-2042">
<a href="?tab=sengketa" style="text-decoration:none">
<div class="<?= $tab == 'sengketa' ? 'tab-active' : 'tab-inactive' ?>"<?= $tab == 'sengketa' ? ' style="background-color: rgba(231, 244, 239, 1); border: 1px solid rgba(220, 231, 227, 1)"' : '' ?>>
<p class="text-2044"><span class="<?= $tab == 'sengketa' ? 'text-rgb-13-128-117' : 'text-rgb-88-111-107' ?>">Sengketa (<?= $jml_sengketa ?>)</span></p>
</div>
</a>
<a href="?tab=pengguna" style="text-decoration:none">
<div class="<?= $tab == 'pengguna' ? 'tab-active' : 'tab-inactive' ?>"<?= $tab == 'pengguna' ? ' style="background-color: rgba(231, 244, 239, 1); border: 1px solid rgba(220, 231, 227, 1)"' : '' ?>>
<p class="text-2046"><span class="<?= $tab == 'pengguna' ? 'text-rgb-13-128-117' : 'text-rgb-88-111-107' ?>">Laporan Pengguna (<?= $jml_pengguna ?>)</span></p>
</div>
</a>
<a href="?tab=selesai" style="text-decoration:none">
<div class="<?= $tab == 'selesai' ? 'tab-active' : 'tab-inactive' ?>"<?= $tab == 'selesai' ? ' style="background-color: rgba(231, 244, 239, 1); border: 1px solid rgba(220, 231, 227, 1)"' : '' ?>>
<p class="text-2048"><span class="<?= $tab == 'selesai' ? 'text-rgb-13-128-117' : 'text-rgb-88-111-107' ?>">Selesai</span></p>
</div>
</a>
</div>

<div class="frame-2049">
<div class="frame-2050">
<div class="frame-2051"><p class="text-2052"><span class="text-rgb-88-111-107">PELAPOR</span></p></div>
<div class="frame-2053"><p class="text-2054"><span class="text-rgb-88-111-107">TERLAPOR</span></p></div>
<div class="frame-2055"><p class="text-2056"><span class="text-rgb-88-111-107">TRANSAKSI</span></p></div>
<div class="frame-2057"><p class="text-2058"><span class="text-rgb-88-111-107">ALASAN</span></p></div>
<div class="frame-2059"><p class="text-2060"><span class="text-rgb-88-111-107">STATUS</span></p></div>
<div class="frame-2061"><p class="text-2062"><span class="text-rgb-88-111-107">AKSI</span></p></div>
</div>

<?php if (count($daftar) == 0) { ?>
<div class="frame-2063">
<div class="frame-2064"><p class="text-2065"><span class="text-rgb-88-111-107">Tidak ada laporan di tab ini.</span></p></div>
</div>
<?php } ?>

<?php foreach ($daftar as $x) {
    $c = chip_laporan($x['jenis'], $x['status']);
?>
<div class="frame-2063">
<div class="frame-2064"><p class="text-2065"><span class="text-rgb-24-60-56"><?= h($x['pelapor']) ?></span></p></div>
<div class="frame-2066"><p class="text-2067"><span class="text-rgb-24-60-56"><?= h($x['terlapor']) ?></span></p></div>
<div class="frame-2068"><p class="text-2069"><span class="text-rgb-24-60-56"><?= $x['nama_barang'] != '' ? h($x['nama_barang']) : '-' ?></span></p></div>
<div class="frame-2070"><p class="text-2071"><span class="text-rgb-24-60-56"><?= h($x['alasan']) ?></span></p></div>
<div class="frame-2072">
<div class="<?= $c[1] ?>" style="background-color: <?= $c[2] ?>; border: 1px solid <?= $c[2] ?>; border-radius: 20px">
<p class="text-2074"><span class="<?= $c[3] ?>"><?= $c[0] ?></span></p>
</div>
</div>
<div class="frame-2075">
<a href="?tab=<?= $tab ?>&id=<?= $x['id_laporan'] ?>#detail" style="text-decoration:none">
<div class="button-secondary" style="border: 1px solid rgba(220, 231, 227, 1); border-radius: 10px">
<p class="text-2077"><span class="text-rgb-24-60-56">Tinjau</span></p>
</div>
</a>
</div>
</div>
<?php } ?>
</div>

<?php if ($id_dipilih > 0 && !$detail) { ?>
<p class="text-2041"><span class="text-rgb-181-65-65">Laporan tidak ditemukan.</span></p>
<?php } ?>

<?php if ($detail) {
    $cd = chip_laporan($detail['jenis'], $detail['status']);
    $sengketa = ($detail['jenis'] == 'sengketa');
    $judul = $sengketa
        ? 'Sengketa · ' . $detail['nama_barang'] . ' (' . $detail['pelapor'] . ' → ' . $detail['terlapor'] . ')'
        : 'Laporan pengguna · ' . $detail['pelapor'] . ' → ' . $detail['terlapor'];
    $selesai = ($detail['status'] == 'selesai');
?>
<div class="frame-2108" id="detail">
<div class="frame-2109">
<p class="text-2110"><span class="text-rgb-24-60-56"><?= h($judul) ?></span></p>
<div class="<?= $cd[1] ?>" style="background-color: <?= $cd[2] ?>; border: 1px solid <?= $cd[2] ?>; border-radius: 20px">
<p class="text-2112"><span class="<?= $cd[3] ?>"><?= $cd[0] ?></span></p>
</div>
</div>

<?php if ($sengketa) { ?>
<div class="frame-2113">
<div class="frame-2114">
<p class="text-2115"><span class="text-rgb-24-60-56">Foto serah terima<?= $foto_serah ? ' · ' . tgl($foto_serah['tgl_unggah']) . ' (oleh ' . h($foto_serah['nama_lengkap']) . ')' : '' ?></span></p>
<?php if ($foto_serah) { ?>
<a href="<?= $base ?>/uploads/<?= h($foto_serah['file_foto']) ?>" target="_blank"><img src="<?= $base ?>/uploads/<?= h($foto_serah['file_foto']) ?>" alt="foto serah terima" style="<?= $gaya_foto ?>"></a>
<?php } else { ?>
<div style="<?= $gaya_foto ?>;background-color:#e7f4ef;display:flex;align-items:center;justify-content:center;font-family:Inter,sans-serif;font-size:14px;color:#586f6b">Belum ada foto serah terima</div>
<?php } ?>
</div>
<div class="frame-2119">
<p class="text-2120"><span class="text-rgb-24-60-56">Foto pengembalian<?= $foto_kembali ? ' · ' . tgl($foto_kembali['tgl_unggah']) . ' (oleh ' . h($foto_kembali['nama_lengkap']) . ')' : '' ?></span></p>
<?php if ($foto_kembali) { ?>
<a href="<?= $base ?>/uploads/<?= h($foto_kembali['file_foto']) ?>" target="_blank"><img src="<?= $base ?>/uploads/<?= h($foto_kembali['file_foto']) ?>" alt="foto pengembalian" style="<?= $gaya_foto ?>"></a>
<?php } else { ?>
<div style="<?= $gaya_foto ?>;background-color:#e7f4ef;display:flex;align-items:center;justify-content:center;font-family:Inter,sans-serif;font-size:14px;color:#586f6b">Belum ada foto pengembalian</div>
<?php } ?>
</div>
</div>
<?php } ?>

<div class="frame-2124">
<div class="frame-2125">
<p class="text-2126"><span class="text-rgb-24-60-56"><?= $sengketa ? 'Isi komplain' : 'Isi laporan' ?></span></p>
<p class="text-2127"><span class="text-rgb-24-60-56"><?= nl2br(h($detail['alasan'])) ?></span></p>
</div>
<div class="frame-2128">
<?php if ($sengketa) { ?>
<div class="frame-2129">
<p class="text-2130"><span class="text-rgb-88-111-107">Tenggat</span></p>
<p class="text-2131"><span class="text-rgb-24-60-56"><?= $detail['tenggat'] ? tgl($detail['tenggat']) : '-' ?></span></p>
</div>
<div class="frame-2132">
<p class="text-2133"><span class="text-rgb-88-111-107">Dikembalikan</span></p>
<p class="text-2134"><span class="text-rgb-24-60-56"><?= $detail['tgl_dikembalikan'] ? tgl($detail['tgl_dikembalikan']) : 'Belum' ?></span></p>
</div>
<?php } else { ?>
<div class="frame-2129">
<p class="text-2130"><span class="text-rgb-88-111-107">Email terlapor</span></p>
<p class="text-2131"><span class="text-rgb-24-60-56"><?= h($detail['email_terlapor']) ?></span></p>
</div>
<div class="frame-2132">
<p class="text-2133"><span class="text-rgb-88-111-107">Status akun terlapor</span></p>
<p class="text-2134"><span class="text-rgb-24-60-56"><?= h(ucfirst($detail['akun_terlapor'])) ?></span></p>
</div>
<?php } ?>
<div class="frame-2135">
<p class="text-2136"><span class="text-rgb-88-111-107"><?= $sengketa ? 'Komplain diajukan' : 'Laporan diajukan' ?></span></p>
<p class="text-2137"><span class="text-rgb-24-60-56"><?= tgl($detail['tgl_laporan']) ?>, <?= date('H.i', strtotime($detail['tgl_laporan'])) ?></span></p>
</div>
<div class="frame-2138">
<p class="text-2139"><span class="text-rgb-88-111-107">Skor kepercayaan terlapor</span></p>
<p class="text-2140"><span class="text-rgb-24-60-56"><?= (int)$detail['skor_terlapor'] ?></span></p>
</div>
</div>
</div>

<?php if ($selesai) { ?>
<div class="frame-2124">
<div class="frame-2125">
<p class="text-2126"><span class="text-rgb-24-60-56">Keputusan admin</span></p>
<p class="text-2127"><span class="text-rgb-24-60-56"><?= h(ucfirst($detail['keputusan'])) ?> — <?= h($detail['catatan_admin']) ?></span></p>
</div>
</div>
<?php } elseif ($detail['peran_terlapor'] == 'admin') { ?>
<p class="text-2127"><span class="text-rgb-181-65-65">Terlapor adalah admin, laporan ini tidak bisa diputuskan dari halaman ini.</span></p>
<?php } else { ?>
<form method="post" action="<?= $base ?>/proses/admin_laporan.php" style="display:contents">
<input type="hidden" name="id_laporan" value="<?= $detail['id_laporan'] ?>">
<div class="textarea">
<p class="text-2142"><span class="text-rgb-24-60-56">Catatan keputusan admin</span></p>
<div class="field-2143">
<textarea name="catatan_admin" class="isian" placeholder="Tulis hasil peninjauan dan keputusan" required></textarea>
</div>
</div>
<div class="frame-2145">
<button type="submit" name="keputusan" value="selesaikan" class="button-secondary" style="<?= $gaya_kedua ?>">
<p class="text-2147"><span class="text-rgb-24-60-56">Selesaikan</span></p>
</button>
<button type="submit" name="keputusan" value="peringatan" class="button-secondary" style="<?= $gaya_kedua ?>" onclick="return confirm('Beri peringatan ke <?= h($detail['terlapor']) ?>? Skor kepercayaan akan berkurang 10.')">
<p class="text-2149"><span class="text-rgb-24-60-56">Beri Peringatan</span></p>
</button>
<button type="submit" name="keputusan" value="blokir" class="button-primary" style="<?= $gaya_blokir ?>" onclick="return confirm('Blokir akun <?= h($detail['terlapor']) ?>? Akun tidak bisa masuk lagi.')">
<p class="text-2151"><span class="text-rgb-181-65-65">Blokir Akun</span></p>
</button>
</div>
</form>
<?php } ?>
</div>
<?php } ?>

</div>
</div>
</div>
</body>
</html>
