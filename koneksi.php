<?php
session_start();
$base = "/UAS-Web-";
$koneksi = mysqli_connect("localhost", "root", "", "db_surpin");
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

function tgl($tanggal) {
    $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($tanggal);
    return date('j', $t) . ' ' . $bulan[(int)date('n', $t)] . ' ' . date('Y', $t);
}

function chip_status($status) {
    $daftar = [
        'open' => ['OPEN', 'rgba(229, 245, 235, 1)', 'text-rgb-22-112-76'],
        'ada_tawaran' => ['ADA TAWARAN', 'rgba(255, 243, 217, 1)', 'text-rgb-148-97-20'],
        'disepakati' => ['DISEPAKATI', 'rgba(234, 242, 252, 1)', 'text-rgb-50-107-160'],
        'selesai' => ['SELESAI', 'rgba(229, 245, 235, 1)', 'text-rgb-22-112-76'],
        'dibatalkan' => ['DIBATALKAN', 'rgba(252, 235, 235, 1)', 'text-rgb-181-65-65']
    ];
    return $daftar[$status];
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