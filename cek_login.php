<?php
include __DIR__ . '/koneksi.php';
if (!isset($_SESSION['id_user'])) {
    pindah("pages/akun/masuk.php");
}
?>