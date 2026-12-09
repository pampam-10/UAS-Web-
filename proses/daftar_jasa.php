<?php
include '../cek_login.php';
wajib_post("pages/jasa-profil/daftarkan-jasa.php");

$saya = (int)$_SESSION['id_user'];
$id_kategori = isset($_POST['id_kategori']) ? (int)$_POST['id_kategori'] : 0;
$nama_jasa = isset($_POST['nama_jasa']) ? trim($_POST['nama_jasa']) : '';
$deskripsi = isset($_POST['deskripsi']) ? trim($_POST['deskripsi']) : '';
$harga = isset($_POST['harga_mulai']) ? (int)$_POST['harga_mulai'] : -1;
$satuan = isset($_POST['satuan']) ? $_POST['satuan'] : '';
$estimasi = isset($_POST['estimasi']) ? trim($_POST['estimasi']) : '';

if ($nama_jasa === '' || $deskripsi === '' || $estimasi === '') {
    die("Nama jasa, deskripsi, dan estimasi wajib diisi. <a href='../pages/jasa-profil/daftarkan-jasa.php'>Kembali</a>");
}
$cek = mysqli_query($koneksi, "SELECT id_kategori FROM kategori WHERE id_kategori = $id_kategori AND jenis = 'jasa'");
if (mysqli_num_rows($cek) === 0) {
    die("Kategori tidak valid.");
}
if (!in_array($satuan, ['per project', 'per jam', 'per hari'], true)) {
    die("Satuan harga tidak valid.");
}
if ($harga < 0) {
    die("Harga tidak boleh negatif.");
}

$nama_files = [];
if (isset($_FILES['portofolio']) && is_array($_FILES['portofolio']['name'])) {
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
        if ($nama_file !== '') {
            $nama_files[] = $nama_file;
        }
    }
}
if (count($nama_files) === 0) {
    die("Unggah minimal satu portofolio. <a href='../pages/jasa-profil/daftarkan-jasa.php'>Kembali</a>");
}

mysqli_begin_transaction($koneksi);
$stmt = mysqli_prepare($koneksi, "INSERT INTO jasa (id_penyedia, id_kategori, nama_jasa, deskripsi, harga_mulai, satuan, estimasi) VALUES (?, ?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "iississ", $saya, $id_kategori, $nama_jasa, $deskripsi, $harga, $satuan, $estimasi);
mysqli_stmt_execute($stmt);
$id_jasa = (int)mysqli_insert_id($koneksi);

$stmt_foto = mysqli_prepare($koneksi, "INSERT INTO portofolio_jasa (id_jasa, file_portofolio) VALUES (?, ?)");
foreach ($nama_files as $nama_file) {
    mysqli_stmt_bind_param($stmt_foto, "is", $id_jasa, $nama_file);
    mysqli_stmt_execute($stmt_foto);
}
mysqli_commit($koneksi);

pindah("pages/jasa-profil/daftarkan-jasa.php?ok=1");
?>