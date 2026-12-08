<?php
include '../../cek_admin.php';

$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';
$id_dipilih = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!function_exists('hitung')) {
function hitung($koneksi, $sql) {
    $hasil = mysqli_fetch_assoc(mysqli_query($koneksi, $sql));
    return (int)$hasil['jml'];
}
}

if (!function_exists('samarkan_wa')) {
function samarkan_wa($no) {
    if (strlen($no) <= 8) {
        return $no;
    }
    return substr($no, 0, 4) . '****' . substr($no, -4);
}
}

if (!function_exists('menu_admin')) {
function menu_admin($href, $teks, $aktif, $kelas_aktif, $kelas_biasa) {
    if ($aktif) {
        echo '<a href="' . $href . '" style="text-decoration:none"><div class="admin-menu-active" style="background-color: rgba(231, 244, 239, 1)"><p class="' . $kelas_aktif . '"><span class="text-rgb-13-128-117">' . $teks . '</span></p></div></a>';
    } else {
        echo '<a href="' . $href . '" style="text-decoration:none"><div class="admin-menu-default"><p class="' . $kelas_biasa . '"><span class="text-rgb-24-60-56">' . $teks . '</span></p></div></a>';
    }
}
}

// Akun yang sudah mengirim KTP dan menunggu pemeriksaan
$syarat = "u.status_akun = 'menunggu' AND u.peran = 'pengguna' AND u.foto_ktp IS NOT NULL AND u.foto_ktp <> ''";
$kondisi = $syarat;
if ($cari != '') {
    $cari_aman = mysqli_real_escape_string($koneksi, $cari);
    $kondisi .= " AND (u.nama_lengkap LIKE '%$cari_aman%' OR u.email LIKE '%$cari_aman%')";
}

$jml_menunggu = hitung($koneksi, "SELECT COUNT(*) AS jml FROM users u WHERE $syarat");

// Kolom tgl_keputusan opsional (lihat catatan ALTER TABLE)
$ada_kolom = mysqli_num_rows(mysqli_query($koneksi, "SHOW COLUMNS FROM users LIKE 'tgl_keputusan'")) > 0;
if ($ada_kolom) {
    $label_setuju = 'Disetujui hari ini';
    $label_tolak = 'Ditolak hari ini';
    $jml_setuju = hitung($koneksi, "SELECT COUNT(*) AS jml FROM users WHERE status_akun = 'disetujui' AND peran = 'pengguna' AND DATE(tgl_keputusan) = CURDATE()");
    $jml_tolak = hitung($koneksi, "SELECT COUNT(*) AS jml FROM users WHERE status_akun = 'ditolak' AND DATE(tgl_keputusan) = CURDATE()");
} else {
    $label_setuju = 'Disetujui';
    $label_tolak = 'Ditolak';
    $jml_setuju = hitung($koneksi, "SELECT COUNT(*) AS jml FROM users WHERE status_akun = 'disetujui' AND peran = 'pengguna'");
    $jml_tolak = hitung($koneksi, "SELECT COUNT(*) AS jml FROM users WHERE status_akun = 'ditolak'");
}

$jml_jasa = hitung($koneksi, "SELECT COUNT(*) AS jml FROM jasa WHERE status = 'menunggu'");
$jml_laporan = hitung($koneksi, "SELECT COUNT(*) AS jml FROM laporan WHERE status <> 'selesai'");

$q = mysqli_query($koneksi, "SELECT u.id_user, u.nama_lengkap, u.email, u.tgl_daftar, u.jenis_pengguna
  FROM users u WHERE $kondisi ORDER BY u.tgl_daftar ASC");
$daftar = [];
while ($row = mysqli_fetch_assoc($q)) {
    $daftar[] = $row;
}

$detail = null;
$ganda = 0;
if ($id_dipilih > 0) {
    $detail = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT u.* FROM users u WHERE u.id_user = $id_dipilih AND $syarat"));
    if ($detail && $detail['nik'] != '') {
        $stmt = mysqli_prepare($koneksi, "SELECT COUNT(*) AS jml FROM users WHERE nik = ? AND id_user <> ?");
        mysqli_stmt_bind_param($stmt, "si", $detail['nik'], $id_dipilih);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        $ganda = (int)$hasil['jml'];
    }
}

$chip_menunggu = 'background-color: rgba(255, 243, 217, 1); border: 1px solid rgba(255, 243, 217, 1); border-radius: 20px';
$gaya_tolak = 'cursor:pointer;background-color: rgba(252, 235, 235, 1); border: 1px solid rgba(252, 235, 235, 1); border-radius: 10px';
$gaya_setuju = 'border:none;cursor:pointer;background-color: rgba(13, 128, 117, 1); box-shadow: 0px 3px 8px rgba(13, 115, 102, 0.16); border-radius: 10px';
$gaya_foto = 'width:100%;height:190px;object-fit:cover;border-radius:8px';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verifikasi Akun - Surpin Admin</title>
  <link href="https://fonts.googleapis.com/css?family=Inter&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>/assets/css/surpin.css">
</head>
<body>
<div class="node-1764">
<div class="admin-layout-1765">
<div class="sidebar-1766">
<div class="frame-1767">
<p class="text-1768"><span class="text-rgb-13-128-117">Surpin</span></p>
<div class="statuschip" style="background-color: rgba(229, 245, 235, 1); border: 1px solid rgba(229, 245, 235, 1); border-radius: 20px">
<p class="text-1770"><span class="text-rgb-22-112-76">Admin</span></p>
</div>
</div>
<?php
menu_admin('admin-verifikasi-akun.php', 'Verifikasi Akun (' . $jml_menunggu . ')', true, 'text-1772', 'text-1772');
menu_admin('admin-verifikasi-jasa.php', 'Verifikasi Jasa (' . $jml_jasa . ')', false, 'text-1774', 'text-1774');
menu_admin('admin-laporan-sengketa.php', 'Laporan &amp; Sengketa (' . $jml_laporan . ')', false, 'text-1776', 'text-1776');
?>
<div class="frame-1777"></div>
<a href="<?= $base ?>/proses/keluar.php" style="text-decoration:none">
<div class="admin-menu-default">
<p class="text-1779"><span class="text-rgb-24-60-56">Keluar</span></p>
</div>
</a>
</div>

<div class="main-1780">
<div class="frame-1781">
<div class="frame-1782">
<p class="text-1783"><span class="text-rgb-24-60-56">Verifikasi Akun</span></p>
<p class="text-1784"><span class="text-rgb-88-111-107"><?= $jml_menunggu ?> akun menunggu pemeriksaan KTP dan selfie.</span></p>
<?php if (isset($_GET['ok'])) { ?>
<p class="text-1784"><span class="text-rgb-22-112-76"><?= $_GET['ok'] == 'setuju' ? 'Akun disetujui.' : 'Akun ditolak.' ?></span></p>
<?php } ?>
</div>
<form method="get" style="display:contents">
<div class="search">
<div class="field-1786">
<div class="icon-search-1787">
<img src="<?= $base ?>/assets/images/vector-1788.svg" class="vector-1788" alt="vector" />
<img src="<?= $base ?>/assets/images/vector-1789.svg" class="vector-1789" alt="vector" />
</div>
<input type="text" name="cari" value="<?= h($cari) ?>" class="isian" placeholder="Cari nama atau email...">
</div>
</div>
</form>
</div>

<div class="frame-1791">
<div class="frame-1792">
<p class="text-1793"><span class="text-rgb-88-111-107">Menunggu</span></p>
<p class="text-1794"><span class="text-rgb-24-60-56"><?= $jml_menunggu ?></span></p>
</div>
<div class="frame-1795">
<p class="text-1796"><span class="text-rgb-88-111-107"><?= $label_setuju ?></span></p>
<p class="text-1797"><span class="text-rgb-24-60-56"><?= $jml_setuju ?></span></p>
</div>
<div class="frame-1798">
<p class="text-1799"><span class="text-rgb-88-111-107"><?= $label_tolak ?></span></p>
<p class="text-1800"><span class="text-rgb-24-60-56"><?= $jml_tolak ?></span></p>
</div>
</div>

<div class="frame-1801">
<div class="frame-1802">
<div class="frame-1803"><p class="text-1804"><span class="text-rgb-88-111-107">NAMA</span></p></div>
<div class="frame-1805"><p class="text-1806"><span class="text-rgb-88-111-107">TANGGAL DAFTAR</span></p></div>
<div class="frame-1807"><p class="text-1808"><span class="text-rgb-88-111-107">JENIS PENGGUNA</span></p></div>
<div class="frame-1809"><p class="text-1810"><span class="text-rgb-88-111-107">STATUS</span></p></div>
<div class="frame-1811"><p class="text-1812"><span class="text-rgb-88-111-107">AKSI</span></p></div>
</div>

<?php if (count($daftar) == 0) { ?>
<div class="frame-1813">
<div class="frame-1814"><p class="text-1815"><span class="text-rgb-88-111-107"><?= $cari != '' ? 'Tidak ada akun yang cocok dengan pencarian.' : 'Tidak ada akun yang menunggu verifikasi.' ?></span></p></div>
</div>
<?php } ?>

<?php foreach ($daftar as $x) { ?>
<div class="frame-1813">
<div class="frame-1814"><p class="text-1815"><span class="text-rgb-24-60-56"><?= h($x['nama_lengkap']) ?></span></p></div>
<div class="frame-1816"><p class="text-1817"><span class="text-rgb-24-60-56"><?= tgl($x['tgl_daftar']) ?></span></p></div>
<div class="frame-1818"><p class="text-1819"><span class="text-rgb-24-60-56"><?= h(ucfirst($x['jenis_pengguna'])) ?></span></p></div>
<div class="frame-1820">
<div class="statuschip" style="<?= $chip_menunggu ?>">
<p class="text-1822"><span class="text-rgb-148-97-20">MENUNGGU</span></p>
</div>
</div>
<div class="frame-1823">
<a href="?id=<?= $x['id_user'] ?><?= $cari != '' ? '&cari=' . urlencode($cari) : '' ?>#detail" style="text-decoration:none">
<div class="button-secondary" style="border: 1px solid rgba(220, 231, 227, 1); border-radius: 10px">
<p class="text-1825"><span class="text-rgb-24-60-56">Tinjau</span></p>
</div>
</a>
</div>
</div>
<?php } ?>
</div>

<?php if ($id_dipilih > 0 && !$detail) { ?>
<p class="text-1784"><span class="text-rgb-181-65-65">Akun tidak ditemukan atau sudah diproses.</span></p>
<?php } ?>

<?php if ($detail) { ?>
<div class="frame-1865" id="detail">
<div class="frame-1866">
<p class="text-1867"><span class="text-rgb-24-60-56">Detail · <?= h($detail['nama_lengkap']) ?></span></p>
<div class="statuschip" style="<?= $chip_menunggu ?>">
<p class="text-1869"><span class="text-rgb-148-97-20">MENUNGGU</span></p>
</div>
</div>

<div class="frame-1870">
<div class="frame-1871">
<p class="text-1872"><span class="text-rgb-24-60-56">Foto KTP</span></p>
<a href="<?= $base ?>/uploads/<?= h($detail['foto_ktp']) ?>" target="_blank"><img src="<?= $base ?>/uploads/<?= h($detail['foto_ktp']) ?>" alt="foto KTP" style="<?= $gaya_foto ?>"></a>
</div>
<div class="frame-1876">
<p class="text-1877"><span class="text-rgb-24-60-56">Selfie sambil memegang KTP</span></p>
<a href="<?= $base ?>/uploads/<?= h($detail['foto_selfie']) ?>" target="_blank"><img src="<?= $base ?>/uploads/<?= h($detail['foto_selfie']) ?>" alt="selfie dengan KTP" style="<?= $gaya_foto ?>"></a>
</div>
<div class="frame-1881">
<div class="frame-1882">
<p class="text-1883"><span class="text-rgb-88-111-107">NIK</span></p>
<p class="text-1884"><span class="text-rgb-24-60-56"><?= $detail['nik'] != '' ? 'Tersimpan (terenkripsi)' : '-' ?></span></p>
</div>
<div class="frame-1885">
<p class="text-1886"><span class="text-rgb-88-111-107">Email</span></p>
<p class="text-1887"><span class="text-rgb-24-60-56"><?= h($detail['email']) ?></span></p>
</div>
<div class="frame-1888">
<p class="text-1889"><span class="text-rgb-88-111-107">WhatsApp</span></p>
<p class="text-1890"><span class="text-rgb-24-60-56"><?= h(samarkan_wa($detail['no_wa'])) ?></span></p>
</div>
<div class="frame-1891">
<p class="text-1892"><span class="text-rgb-88-111-107">Jenis pengguna</span></p>
<p class="text-1893"><span class="text-rgb-24-60-56"><?= h(ucfirst($detail['jenis_pengguna'])) ?></span></p>
</div>
<div class="frame-1894">
<p class="text-1895"><span class="text-rgb-88-111-107">KTM</span></p>
<p class="text-1896"><span class="text-rgb-24-60-56"><?php if ($detail['foto_ktm'] != '') { ?><a href="<?= $base ?>/uploads/<?= h($detail['foto_ktm']) ?>" target="_blank" style="color:#0d8075">Lihat KTM</a><?php } else { ?>Tidak ada<?php } ?></span></p>
</div>
<div class="frame-1897">
<p class="text-1898"><span class="text-rgb-88-111-107">Cek NIK ganda</span></p>
<p class="text-1899"><span class="<?= $ganda > 0 ? 'text-rgb-181-65-65' : 'text-rgb-24-60-56' ?>"><?= $ganda > 0 ? 'Ditemukan di ' . $ganda . ' akun lain' : 'Tidak ditemukan' ?></span></p>
</div>
</div>
</div>

<form method="post" action="<?= $base ?>/proses/admin_akun.php" style="display:contents">
<input type="hidden" name="id_user" value="<?= $detail['id_user'] ?>">
<div class="textarea">
<p class="text-1901"><span class="text-rgb-24-60-56">Alasan (wajib jika ditolak)</span></p>
<div class="field-1902">
<textarea name="alasan" class="isian" placeholder="Contoh: foto KTP buram, wajah tidak terlihat jelas"></textarea>
</div>
</div>
<div class="frame-1904">
<button type="submit" name="aksi" value="tolak" class="button-secondary" style="<?= $gaya_tolak ?>" onclick="if (this.form.alasan.value.trim() == '') { alert('Isi alasan penolakan dulu.'); return false; } return confirm('Tolak akun ini?')">
<p class="text-1906"><span class="text-rgb-181-65-65">Tolak</span></p>
</button>
<button type="submit" name="aksi" value="setuju" class="button-primary" style="<?= $gaya_setuju ?>" onclick="return confirm('Setujui akun ini? Foto KTP dan selfie akan dihapus.')">
<p class="text-1908"><span class="text-white">Setujui Akun</span></p>
</button>
</div>
</form>
</div>
<?php } ?>

</div>
</div>
</div>
</body>
</html>
