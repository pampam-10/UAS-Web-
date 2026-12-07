<?php $menu_aktif = isset($menu_aktif) ? $menu_aktif : ''; ?>
<header class="navbar">
<a href="<?= $base ?>/index.php" class="navbar-logo">Surpin</a>
<nav class="navbar-menu">
<a href="<?= $base ?>/pages/barang/papan-request.php" class="<?= $menu_aktif == 'request' ? 'aktif' : '' ?>">Papan Request</a>
<a href="<?= $base ?>/pages/jasa-profil/katalog-jasa.php" class="<?= $menu_aktif == 'jasa' ? 'aktif' : '' ?>">Katalog Jasa</a>
<a href="<?= $base ?>/pages/transaksi-admin/transaksi-saya.php" class="<?= $menu_aktif == 'transaksi' ? 'aktif' : '' ?>">Transaksi Saya</a>
</nav>
<div class="navbar-aksi">
<a href="<?= $base ?>/pages/barang/buat-request.php" class="tombol">Buat Request</a>
<details class="menu-avatar">
<summary class="avatar" title="<?= h($_SESSION['nama']) ?>"><?= ikon('user', 20) ?></summary>
<div class="menu-turun">
<a href="<?= $base ?>/pages/jasa-profil/profil-pengguna.php">Profil Saya</a>
<a href="<?= $base ?>/proses/keluar.php">Keluar</a>
</div>
</details>
</div>
</header>