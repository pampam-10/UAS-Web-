<?php
session_start();
$base = "/UAS-Web-";
$koneksi = mysqli_connect("localhost:8080", "root", "", "db_surpin");
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

function pindah($tujuan) {
    global $base;
    header("Location: " . $base . "/" . $tujuan);
    exit;
}

function h($teks) {
    return htmlspecialchars($teks);
}

function simpan_foto($file) {
    if ($file['error'] != 0) {
        return "";
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png']) || $file['size'] > 2000000 || !getimagesize($file['tmp_name'])) {
        die("File harus gambar JPG atau PNG, maksimal 2 MB");
    }
    $nama = time() . "_" . rand(1000, 9999) . "." . $ext;
    move_uploaded_file($file['tmp_name'], __DIR__ . "/uploads/" . $nama);
    return $nama;
}
?>