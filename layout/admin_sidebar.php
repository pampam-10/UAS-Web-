<?php
$admin_aktif = isset($admin_aktif) ? $admin_aktif : '';
$n_akun = jumlah($koneksi, "SELECT COUNT(*) AS jml FROM users WHERE status_akun = 'menunggu' AND foto_ktp <> ''");
$n_jasa = jumlah($koneksi, "SELECT COUNT(*) AS jml FROM jasa WHERE status = 'menunggu'");
$n_laporan = jumlah($koneksi, "SELECT COUNT(*) AS jml FROM laporan WHERE status <> 'selesai'");

$menu = [
    ['akun', 'admin-verifikasi-akun.php', 'Verifikasi Akun (' . $n_akun . ')'],
    ['jasa', 'admin-verifikasi-jasa.php', 'Verifikasi Jasa (' . $n_jasa . ')'],
    ['laporan', 'admin-laporan-sengketa.php', 'Laporan & Sengketa (' . $n_laporan . ')']
];
?>
<aside class="sidebar">
<div class="sidebar-atas">
<span class="footer-logo">Surpin</span>
<span class="chip chip-hijau">Admin</span>
</div>
<?php foreach ($menu as $m) { ?>
<a href="<?= $base ?>/pages/transaksi-admin/<?= $m[1] ?>" class="<?= $admin_aktif == $m[0] ? 'aktif' : '' ?>"><?= h($m[2]) ?></a>
<?php } ?>
<div class="sidebar-sisa"></div>
<a href="<?= $base ?>/proses/keluar.php">Keluar</a>
</aside>