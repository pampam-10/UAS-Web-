<?php
include '../../cek_login.php';
$menu_aktif = 'request';
$kategori = mysqli_query($koneksi, "SELECT * FROM kategori WHERE jenis = 'barang'");

$edit = null;
if (isset($_GET['edit'])) {
    $id_edit = (int)$_GET['edit'];
    $edit = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM request WHERE id_request = $id_edit AND id_peminta = " . (int)$_SESSION['id_user'] . " AND status IN ('open','ada_tawaran')"));
    if (!$edit) {
        die("Request tidak bisa diubah");
    }
}

function nilai($edit, $kolom) {
    return $edit ? h($edit[$kolom]) : '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $edit ? 'Edit Request' : 'Buat Request' ?> - Surpin</title>
  <link href="https://fonts.googleapis.com/css?family=Inter:400,500,600,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>/assets/css/surpin.css">
</head>
<body>
<div class="halaman">
<?php include '../../layout/navbar.php'; ?>
<main class="konten">

<div class="jejak">
<a href="papan-request.php">Papan Request</a>
<span>/</span>
<span><?= $edit ? 'Edit Request' : 'Buat Request' ?></span>
</div>

<div class="kartu kartu-auth kartu-form">
<div class="kepala-kartu">
<h1 class="judul-kartu"><?= $edit ? 'Edit Request' : 'Buat Request' ?></h1>
<p class="sub">Tulis barang yang kamu butuhkan. Pengguna lain bisa menawarkan barangnya.</p>
</div>
<form method="post" action="<?= $base ?>/proses/request.php" class="form">
<?php if ($edit) { ?>
<input type="hidden" name="id_request" value="<?= $edit['id_request'] ?>">
<?php } ?>
<div class="kolom">
<label>Nama barang</label>
<input type="text" name="nama_barang" value="<?= nilai($edit, 'nama_barang') ?>" class="isian" placeholder="Contoh: Pita kuning 2 meter" required>
</div>
<div class="kolom">
<label>Kategori</label>
<select name="id_kategori" class="isian" required>
<?php while ($k = mysqli_fetch_assoc($kategori)) { ?>
<option value="<?= $k['id_kategori'] ?>" <?= ($edit && $edit['id_kategori'] == $k['id_kategori']) ? 'selected' : '' ?>><?= h($k['nama_kategori']) ?></option>
<?php } ?>
</select>
</div>
<div class="kolom">
<label>Deskripsi</label>
<textarea name="deskripsi" class="isian" placeholder="Jelaskan kebutuhan, ukuran, atau kondisi barang yang dicari" required><?= nilai($edit, 'deskripsi') ?></textarea>
</div>
<div class="kolom-dua">
<div class="kolom">
<label>Dibutuhkan mulai</label>
<input type="date" name="tgl_mulai" value="<?= nilai($edit, 'tgl_mulai') ?>" class="isian" <?= $edit ? '' : 'min="' . date('Y-m-d') . '"' ?> required>
</div>
<div class="kolom">
<label>Dibutuhkan sampai</label>
<input type="date" name="tgl_sampai" value="<?= nilai($edit, 'tgl_sampai') ?>" class="isian" <?= $edit ? '' : 'min="' . date('Y-m-d') . '"' ?> required>
</div>
</div>
<div class="kolom">
<label>Catatan (opsional)</label>
<textarea name="catatan" class="isian" placeholder="Contoh: bisa ambil di gedung FIK"><?= nilai($edit, 'catatan') ?></textarea>
</div>
<div class="info biru">
<?= ikon('perisai', 18) ?>
<p>Request bisa dihapus selama belum ada tawaran yang dipilih. Setelah disepakati, request hanya bisa dibatalkan dengan alasan.</p>
</div>
<<<<<<< HEAD
<div class="tombol-baris">
<a href="<?= $edit ? 'detail-request-pemilik.php?id=' . $edit['id_request'] : 'papan-request.php' ?>" class="tombol tombol-kedua">Batal</a>
<button type="submit" class="tombol"><?= $edit ? 'Simpan Perubahan' : 'Pasang Request' ?></button>
=======
<div class="input">
<p class="text-929"><span class="text-rgb-24-60-56">Dibutuhkan sampai</span></p>
<div class="field-930">
<input type="date" name="tgl_sampai" class="isian" min="<?= date('Y-m-d') ?>" required>
</div>
</div>
</div>
<div class="textarea">
<p class="text-933"><span class="text-rgb-24-60-56">Catatan (opsional)</span></p>
<div class="field-934">
<textarea name="catatan" class="isian" placeholder="Contoh: bisa ambil di gedung FIK"></textarea>
</div>
</div>
<div class="info-936">
<div class="icon-shield-937">
<images src="<?= $base ?>/assets/images/vector-938.svg" class="vector-938" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-939.svg" class="vector-939" alt="vector" />
</div>
<p class="text-940"><span class="text-rgb-24-60-56">Request bisa dihapus selama belum ada tawaran yang dipilih. Setelah disepakati, request hanya bisa dibatalkan dengan alasan.</span></p>
</div>
<div class="frame-941">
<a href="papan-request.php" style="text-decoration:none">
<div class="button-secondary" style="border: 1px solid rgba(220, 231, 227, 1); border-radius: 10px">
<p class="text-943"><span class="text-rgb-24-60-56">Batal</span></p>
</div>
</a>
<button type="submit" class="button-primary" style="border:none;cursor:pointer;background-color: rgba(13, 128, 117, 1); box-shadow: 0px 3px 8px rgba(13, 115, 102, 0.16); border-radius: 10px">
<p class="text-945"><span class="text-white">Pasang Request</span></p>
</button>
>>>>>>> c5ab660a84314c76b46965d4700302e074c12c27
</div>
</form>
</div>

</main>
<?php include '../../layout/footer.php'; ?>
</div>
</body>
</html>