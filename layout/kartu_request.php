<?php $tujuan = ($r['id_peminta'] == $_SESSION['id_user']) ? 'detail-request-pemilik.php' : 'detail-request-pengguna-lain.php'; ?>
<a href="<?= $base ?>/pages/barang/<?= $tujuan ?>?id=<?= $r['id_request'] ?>" class="kartu-request">
<div class="kartu-atas">
<h3><?= h($r['nama_barang']) ?></h3>
<?= chip_html($r['status']) ?>
</div>
<p class="kartu-deskripsi"><?= h($r['deskripsi']) ?></p>
<div class="kartu-meta">
<span>Butuh sampai <?= tgl($r['tgl_sampai']) ?></span>
<strong><?= $r['jml'] == 0 ? 'Belum ada tawaran' : $r['jml'] . ' tawaran' ?></strong>
</div>
<div class="garis"></div>
<div class="peminta">
<span class="avatar avatar-kecil"><?= ikon('user', 16) ?></span>
<span class="tebal"><?= h($r['nama_lengkap']) ?></span>
<span class="lencana"><?= ikon('perisai', 12) ?> Terverifikasi</span>
</div>
</a>