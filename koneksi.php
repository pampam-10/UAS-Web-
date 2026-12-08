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

function jumlah($koneksi, $sql) {
    $hasil = mysqli_fetch_assoc(mysqli_query($koneksi, $sql));
    return (int)$hasil['jml'];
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

function ikon($nama, $ukuran = 16) {
    $bentuk = [
        'perisai' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
        'user' => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'bintang' => '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>',
        'centang' => '<polyline points="20 6 9 17 4 12"/>',
        'jam' => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
        'cari' => '<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
        'unggah' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/>',
        'peringatan' => '<path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>',
        'silang' => '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
        'topi' => '<path d="M22 10L12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 2 9 2 12 0v-5"/>',
        'gambar' => '<rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/>'
    ];
    return '<svg class="ikon" width="' . $ukuran . '" height="' . $ukuran . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . $bentuk[$nama] . '</svg>';
}

function chip_html($status) {
    $daftar = [
        'open' => ['OPEN', 'chip-hijau'],
        'ada_tawaran' => ['ADA TAWARAN', 'chip-kuning'],
        'disepakati' => ['DISEPAKATI', 'chip-biru'],
        'selesai' => ['SELESAI', 'chip-hijau'],
        'dibatalkan' => ['DIBATALKAN', 'chip-merah']
    ];
    $c = $daftar[$status];
    return '<span class="chip ' . $c[1] . '">' . $c[0] . '</span>';
}

function stepper($nama_langkah, $tahap) {
    $html = '<div class="stepper">';
    foreach ($nama_langkah as $i => $nama) {
        $no = $i + 1;
        if ($i > 0) {
            $html .= '<span class="langkah-garis' . ($no <= $tahap ? ' selesai' : '') . '"></span>';
        }
        $kelas = '';
        if ($no < $tahap) {
            $kelas = ' selesai';
        } elseif ($no == $tahap) {
            $kelas = ' sekarang';
        }
        $isi = ($no < $tahap) ? ikon('centang', 14) : $no;
        $html .= '<div class="langkah' . $kelas . '"><span class="langkah-bulat">' . $isi . '</span><span>' . h($nama) . '</span></div>';
    }
    return $html . '</div>';
}
?>