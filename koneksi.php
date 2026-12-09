<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$doc_root = isset($_SERVER['DOCUMENT_ROOT']) ? str_replace('\\', '/', rtrim($_SERVER['DOCUMENT_ROOT'], '/\\')) : '';
$app_root = str_replace('\\', '/', __DIR__);
if ($doc_root !== '' && stripos($app_root, $doc_root) === 0) {
    $base = substr($app_root, strlen($doc_root));
} else {
    $base = "/UAS-Web-";
}

$koneksi = mysqli_connect("localhost", "root", "", "db_surpin");
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
mysqli_set_charset($koneksi, "utf8mb4");

function pindah($tujuan) {
    global $base;
    header("Location: " . $base . "/" . ltrim($tujuan, '/'));
    exit;
}

function wajib_post($kembali = "index.php") {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        pindah($kembali);
    }
}

function h($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

function jumlah($koneksi, $sql) {
    $q = mysqli_query($koneksi, $sql);
    if (!$q) {
        return 0;
    }
    $hasil = mysqli_fetch_assoc($q);
    return $hasil ? (int)$hasil['jml'] : 0;
}

function tgl($tanggal) {
    if (!$tanggal) {
        return '-';
    }
    $t = strtotime($tanggal);
    if (!$t) {
        return '-';
    }
    $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    return date('j', $t) . ' ' . $bulan[(int)date('n', $t)] . ' ' . date('Y', $t);
}

function simpan_foto($file) {
    if (!isset($file) || !is_array($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return "";
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        die("Gagal mengunggah gambar (pastikan ukuran maksimal 2 MB).");
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $info = @getimagesize($file['tmp_name']);
    if (!in_array($ext, ['jpg', 'jpeg', 'png'], true) || $file['size'] > 2000000 || !$info || !in_array($info['mime'], ['image/jpeg', 'image/png'], true)) {
        die("File harus berupa gambar JPG atau PNG dengan ukuran maksimal 2 MB.");
    }
    $dir = __DIR__ . "/uploads";
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $nama = time() . "_" . random_int(1000, 9999) . "." . $ext;
    if (!move_uploaded_file($file['tmp_name'], $dir . "/" . $nama)) {
        die("Gagal menyimpan file gambar ke server.");
    }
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
    $isi = isset($bentuk[$nama]) ? $bentuk[$nama] : '';
    return '<svg class="ikon" width="' . (int)$ukuran . '" height="' . (int)$ukuran . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . $isi . '</svg>';
}

function chip_html($status) {
    $daftar = [
        'open' => ['OPEN', 'chip-hijau'],
        'ada_tawaran' => ['ADA TAWARAN', 'chip-kuning'],
        'disepakati' => ['DISEPAKATI', 'chip-biru'],
        'selesai' => ['SELESAI', 'chip-hijau'],
        'dibatalkan' => ['DIBATALKAN', 'chip-merah']
    ];
    $c = isset($daftar[$status]) ? $daftar[$status] : [strtoupper((string)$status), 'chip-biru'];
    return '<span class="chip ' . $c[1] . '">' . h($c[0]) . '</span>';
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