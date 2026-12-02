<?php
include __DIR__ . '/cek_login.php';
if ($_SESSION['peran'] != 'admin') {
    die("Khusus admin");
}
?>