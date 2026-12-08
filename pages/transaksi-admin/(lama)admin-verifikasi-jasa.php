<?php
include '../../cek_admin.php';

$id_dipilih = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!function_exists('hitung')) {
function hitung($koneksi, $sql) {
    $hasil = mysqli_fetch_assoc(mysqli_query($koneksi, $sql));
    return (int)$hasil['jml'];
}
}

if (!function_exists('menu_admin')) {
function menu_admin($href, $teks, $aktif, $kelas) {
    if ($aktif) {
        echo '<a href="' . $href . '" style="text-decoration:none"><div class="admin-menu-active" style="background-color: rgba(231, 244, 239, 1)"><p class="' . $kelas . '"><span class="text-rgb-13-128-117">' . $teks . '</span></p></div></a>';
    } else {
        echo '<a href="' . $href . '" style="text-decoration:none"><div class="admin-menu-default"><p class="' . $kelas . '"><span class="text-rgb-24-60-56">' . $teks . '</span></p></div></a>';
    }
}
}

$jml_akun = hitung($koneksi, "SELECT COUNT(*) AS jml FROM users WHERE status_akun = 'menunggu' AND peran = 'pengguna' AND foto_ktp IS NOT NULL AND foto_ktp <> ''");
$jml_jasa = hitung($koneksi, "SELECT COUNT(*) AS jml FROM jasa WHERE status = 'menunggu'");
$jml_laporan = hitung($koneksi, "SELECT COUNT(*) AS jml FROM laporan WHERE status <> 'selesai'");

$q = mysqli_query($koneksi, "SELECT j.id_jasa, j.nama_jasa, j.tgl_diajukan, u.nama_lengkap, k.nama_kategori
  FROM jasa j JOIN users u ON j.id_penyedia = u.id_user JOIN kategori k ON j.id_kategori = k.id_kategori
  WHERE j.status = 'menunggu' ORDER BY j.tgl_diajukan ASC");
$daftar = [];
while ($row = mysqli_fetch_assoc($q)) {
    $daftar[] = $row;
}

$detail = null;
$foto = [];
if ($id_dipilih > 0) {
    $detail = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT j.*, u.nama_lengkap, u.status_akun, k.nama_kategori
      FROM jasa j JOIN users u ON j.id_penyedia = u.id_user JOIN kategori k ON j.id_kategori = k.id_kategori
      WHERE j.id_jasa = $id_dipilih AND j.status = 'menunggu'"));
    if ($detail) {
        $po = mysqli_query($koneksi, "SELECT file_portofolio FROM portofolio_jasa WHERE id_jasa = $id_dipilih ORDER BY id_portofolio");
        while ($f = mysqli_fetch_assoc($po)) {
            $foto[] = $f['file_portofolio'];
        }
    }
}

$chip_menunggu = 'background-color: rgba(255, 243, 217, 1); border: 1px solid rgba(255, 243, 217, 1); border-radius: 20px';
$gaya_tolak = 'cursor:pointer;background-color: rgba(252, 235, 235, 1); border: 1px solid rgba(252, 235, 235, 1); border-radius: 10px';
$gaya_setuju = 'border:none;cursor:pointer;background-color: rgba(13, 128, 117, 1); box-shadow: 0px 3px 8px rgba(13, 115, 102, 0.16); border-radius: 10px';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verifikasi Jasa - Surpin Admin</title>
  <link href="https://fonts.googleapis.com/css?family=Inter&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>/assets/css/surpin.css">
</head>
<body>
<div class="node-1909">
<div class="admin-layout-1910">
<div class="sidebar-1911">
<div class="frame-1912">
<p class="text-1913"><span class="text-rgb-13-128-117">Surpin</span></p>
<div class="statuschip" style="background-color: rgba(229, 245, 235, 1); border: 1px solid rgba(229, 245, 235, 1); border-radius: 20px">
<p class="text-1915"><span class="text-rgb-22-112-76">Admin</span></p>
</div>
</div>
<?php
menu_admin('admin-verifikasi-akun.php', 'Verifikasi Akun (' . $jml_akun . ')', false, 'text-1917');
menu_admin('admin-verifikasi-jasa.php', 'Verifikasi Jasa (' . $jml_jasa . ')', true, 'text-1919');
menu_admin('admin-laporan-sengketa.php', 'Laporan &amp; Sengketa (' . $jml_laporan . ')', false, 'text-1921');
?>
<div class="frame-1922"></div>
<a href="<?= $base ?>/proses/keluar.php" style="text-decoration:none">
<div class="admin-menu-default">
<p class="text-1924"><span class="text-rgb-24-60-56">Keluar</span></p>
</div>
</a>
</div>

<div class="main-1925">
<div class="frame-1926">
<p class="text-1927"><span class="text-rgb-24-60-56">Verifikasi Jasa</span></p>
<p class="text-1928"><span class="text-rgb-88-111-107"><?= $jml_jasa ?> jasa menunggu pemeriksaan portofolio.</span></p>
<?php if (isset($_GET['ok'])) { ?>
<p class="text-1928"><span class="text-rgb-22-112-76"><?= $_GET['ok'] == 'setuju' ? 'Jasa disetujui dan tampil di katalog.' : 'Jasa ditolak.' ?></span></p>
<?php } ?>
</div>

<div class="frame-1929">
<div class="frame-1930">
<div class="frame-1931"><p class="text-1932"><span class="text-rgb-88-111-107">NAMA JASA</span></p></div>
<div class="frame-1933"><p class="text-1934"><span class="text-rgb-88-111-107">PENYEDIA</span></p></div>
<div class="frame-1935"><p class="text-1936"><span class="text-rgb-88-111-107">KATEGORI</span></p></div>
<div class="frame-1937"><p class="text-1938"><span class="text-rgb-88-111-107">DIAJUKAN</span></p></div>
<div class="frame-1939"><p class="text-1940"><span class="text-rgb-88-111-107">AKSI</span></p></div>
</div>

<?php if (count($daftar) == 0) { ?>
<div class="frame-1941">
<div class="frame-1942"><p class="text-1943"><span class="text-rgb-88-111-107">Tidak ada jasa yang menunggu verifikasi.</span></p></div>
</div>
<?php } ?>

<?php foreach ($daftar as $x) { ?>
<div class="frame-1941">
<div class="frame-1942"><p class="text-1943"><span class="text-rgb-24-60-56"><?= h($x['nama_jasa']) ?></span></p></div>
<div class="frame-1944"><p class="text-1945"><span class="text-rgb-24-60-56"><?= h($x['nama_lengkap']) ?></span></p></div>
<div class="frame-1946"><p class="text-1947"><span class="text-rgb-24-60-56"><?= h($x['nama_kategori']) ?></span></p></div>
<div class="frame-1948"><p class="text-1949"><span class="text-rgb-24-60-56"><?= tgl($x['tgl_diajukan']) ?></span></p></div>
<div class="frame-1950">
<a href="?id=<?= $x['id_jasa'] ?>#detail" style="text-decoration:none">
<div class="button-secondary" style="border: 1px solid rgba(220, 231, 227, 1); border-radius: 10px">
<p class="text-1952"><span class="text-rgb-24-60-56">Tinjau</span></p>
</div>
</a>
</div>
</div>
<?php } ?>
</div>

<?php if ($id_dipilih > 0 && !$detail) { ?>
<p class="text-1928"><span class="text-rgb-181-65-65">Jasa tidak ditemukan atau sudah diproses.</span></p>
<?php } ?>

<?php if ($detail) { ?>
<div class="frame-1989" id="detail">
<div class="frame-1990">
<p class="text-1991"><span class="text-rgb-24-60-56">Detail · <?= h($detail['nama_jasa']) ?></span></p>
<div class="statuschip" style="<?= $chip_menunggu ?>">
<p class="text-1993"><span class="text-rgb-148-97-20">MENUNGGU</span></p>
</div>
</div>

<p class="text-1994"><span class="text-rgb-24-60-56">Portofolio (<?= count($foto) ?> file)</span></p>
<div class="frame-1995">
<?php if (count($foto) == 0) { ?>
<p class="text-1994"><span class="text-rgb-181-65-65">Penyedia belum mengunggah portofolio.</span></p>
<?php } ?>
<?php foreach ($foto as $nama_foto) { ?>
<a href="<?= $base ?>/uploads/<?= h($nama_foto) ?>" target="_blank" style="flex:1;min-width:0"><img src="<?= $base ?>/uploads/<?= h($nama_foto) ?>" alt="portofolio" style="width:100%;height:170px;object-fit:cover;border-radius:8px"></a>
<?php } ?>
</div>

<div class="frame-1999">
<div class="frame-2000">
<p class="text-2001"><span class="text-rgb-24-60-56">Deskripsi</span></p>
<p class="text-2002"><span class="text-rgb-24-60-56"><?= nl2br(h($detail['deskripsi'])) ?></span></p>
</div>
<div class="frame-2003">
<div class="frame-2004">
<p class="text-2005"><span class="text-rgb-88-111-107">Penyedia</span></p>
<p class="text-2006"><span class="text-rgb-24-60-56"><?= h($detail['nama_lengkap']) ?><?= $detail['status_akun'] == 'disetujui' ? ' (terverifikasi KTP)' : '' ?></span></p>
</div>
<div class="frame-2007">
<p class="text-2008"><span class="text-rgb-88-111-107">Harga mulai dari</span></p>
<p class="text-2009"><span class="text-rgb-24-60-56">Rp<?= number_format($detail['harga_mulai'], 0, ',', '.') ?> / <?= h(str_replace('per ', '', $detail['satuan'])) ?></span></p>
</div>
<div class="frame-2010">
<p class="text-2011"><span class="text-rgb-88-111-107">Estimasi</span></p>
<p class="text-2012"><span class="text-rgb-24-60-56"><?= h($detail['estimasi']) ?></span></p>
</div>
</div>
</div>

<form method="post" action="<?= $base ?>/proses/admin_jasa.php" style="display:contents">
<input type="hidden" name="id_jasa" value="<?= $detail['id_jasa'] ?>">
<div class="textarea">
<p class="text-2014"><span class="text-rgb-24-60-56">Alasan (wajib jika ditolak)</span></p>
<div class="field-2015">
<textarea name="alasan" class="isian" placeholder="Contoh: portofolio tidak sesuai dengan jasa yang didaftarkan"></textarea>
</div>
</div>
<div class="frame-2017">
<button type="submit" name="aksi" value="tolak" class="button-secondary" style="<?= $gaya_tolak ?>" onclick="if (this.form.alasan.value.trim() == '') { alert('Isi alasan penolakan dulu.'); return false; } return confirm('Tolak jasa ini?')">
<p class="text-2019"><span class="text-rgb-181-65-65">Tolak</span></p>
</button>
<button type="submit" name="aksi" value="setuju" class="button-primary" style="<?= $gaya_setuju ?>" onclick="return confirm('Setujui jasa ini? Jasa akan tampil di katalog.')">
<p class="text-2021"><span class="text-white">Setujui Jasa</span></p>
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
