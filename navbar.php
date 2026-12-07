<?php $menu_aktif = isset($menu_aktif) ? $menu_aktif : ''; ?>
<div class="navbar" style="border: 1px solid rgba(220, 231, 227, 1)">
<a href="<?= $base ?>/index.php" style="text-decoration:none"><p class="text-388"><span class="text-rgb-13-128-117">Surpin</span></p></a>
<div class="menu-389">
<a href="<?= $base ?>/pages/barang/papan-request.php" style="text-decoration:none"><p class="text-390"><span class="<?= $menu_aktif == 'request' ? 'text-rgb-13-128-117' : 'text-rgb-88-111-107' ?>">Papan Request</span></p></a>
<a href="<?= $base ?>/pages/jasa-profil/katalog-jasa.php" style="text-decoration:none"><p class="text-391"><span class="<?= $menu_aktif == 'jasa' ? 'text-rgb-13-128-117' : 'text-rgb-88-111-107' ?>">Katalog Jasa</span></p></a>
<a href="<?= $base ?>/pages/transaksi-admin/transaksi-saya.php" style="text-decoration:none"><p class="text-392"><span class="<?= $menu_aktif == 'transaksi' ? 'text-rgb-13-128-117' : 'text-rgb-88-111-107' ?>">Transaksi Saya</span></p></a>
</div>
<div class="actions-393">
<a href="<?= $base ?>/pages/barang/buat-request.php" style="text-decoration:none">
<div class="button-primary" style="background-color: rgba(13, 128, 117, 1); box-shadow: 0px 3px 8px rgba(13, 115, 102, 0.16); border-radius: 10px">
<p class="text-395"><span class="text-white">Buat Request</span></p>
</div>
</a>
<a href="<?= $base ?>/pages/jasa-profil/profil-pengguna.php" style="text-decoration:none" title="<?= h($_SESSION['nama']) ?>">
<div class="avatar" style="background-color: rgba(231, 244, 239, 1)">
<div class="icon-user-397">
<images src="<?= $base ?>/assets/images/vector-398.svg" class="vector-398" alt="vector" />
<images src="<?= $base ?>/assets/images/vector-399.svg" class="vector-399" alt="vector" />
</div>
</div>
</a>
<a href="<?= $base ?>/proses/keluar.php" style="text-decoration:none;font-family:Inter,sans-serif;font-size:14px;color:#586f6b">Keluar</a>
</div>
</div>