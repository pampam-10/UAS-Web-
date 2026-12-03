<?php
include '../cek_login.php';
$saya = (int)$_SESSION['id_user'];
$id_kategori = (int)$_POST['id_kategori'];
$harga = (int)$_POST['harga_mulai'];

$cek = mysqli_query($koneksi, "SELECT id_kategori FROM kategori WHERE id_kategori = $id_kategori AND jenis = 'jasa'");
if (mysqli_num_rows($cek) == 0) {
    die("Kategori tidak valid");
}
if (!in_array($_POST['satuan'], ['per project', 'per jam', 'per hari'])) {
    die("Satuan harga tidak valid");
}
if ($harga < 0) {
    die("Harga tidak boleh negatif");
}

$nama_files = [];
foreach ($_FILES['portofolio']['name'] as $i => $nama_asli) {
    if (count($nama_files) >= 5) {
        break;
    }
    $file = [
        'name' => $_FILES['portofolio']['name'][$i],
        'tmp_name' => $_FILES['portofolio']['tmp_name'][$i],
        'size' => $_FILES['portofolio']['size'][$i],
        'error' => $_FILES['portofolio']['error'][$i]
    ];
    $nama_file = simpan_foto($file);
    if ($nama_file != "") {
        $nama_files[] = $nama_file;
    }
}
if (count($nama_files) == 0) {
    die("Unggah minimal satu portofolio. <a href='../pages/jasa-profil/daftarkan-jasa.php'>Kembali</a>");
}

$stmt = mysqli_prepare($koneksi, "INSERT INTO jasa (id_penyedia, id_kategori, nama_jasa, deskripsi, harga_mulai, satuan, estimasi) VALUES (?, ?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "iississ", $saya, $id_kategori, $_POST['nama_jasa'], $_POST['deskripsi'], $harga, $_POST['satuan'], $_POST['estimasi']);
mysqli_stmt_execute($stmt);
$id_jasa = mysqli_insert_id($koneksi);

foreach ($nama_files as $nama_file) {
    mysqli_query($koneksi, "INSERT INTO portofolio_jasa (id_jasa, file_portofolio) VALUES ($id_jasa, '$nama_file')");
}

pindah("pages/jasa-profil/daftarkan-jasa.php?ok=1");
?>