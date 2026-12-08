<?php $akhiran = ['per project' => '', 'per jam' => '/jam', 'per hari' => '/hari']; ?>
<a href="<?= $base ?>/pages/jasa-profil/detail-jasa.php?id=<?= $j['id_jasa'] ?>" class="kartu-jasa">
<?php if ($j['sampul'] != "") { ?>
<img src="<?= $base ?>/uploads/<?= h($j['sampul']) ?>" class="sampul" alt="sampul jasa">
<?php } else { ?>
<div class="sampul sampul-kosong"><?= ikon('gambar', 32) ?></div>
<?php } ?>
<div class="kartu-jasa-isi">
<h3><?= h($j['nama_jasa']) ?></h3>
<div class="penyedia">
<span>oleh <?= h($j['nama_lengkap']) ?></span>
<?php if ($j['status'] == 'aktif') { ?>
<span class="lencana"><?= ikon('perisai', 12) ?> Terverifikasi</span>
<?php } else { ?>
<span class="chip chip-kuning"><?= strtoupper($j['status']) ?></span>
<?php } ?>
</div>
<div class="rating">
<?= ikon('bintang', 16) ?>
<strong><?= $j['jml_ulasan'] > 0 ? $j['rata'] : '-' ?></strong>
<span>(<?= $j['jml_ulasan'] ?> ulasan)</span>
</div>
<div class="garis"></div>
<div class="harga">
<span>Mulai dari</span>
<strong>Rp<?= number_format($j['harga_mulai'], 0, ',', '.') ?><?= $akhiran[$j['satuan']] ?></strong>
</div>
</div>
</a>