<?php
include_once __DIR__ . '/cek_login.php';
if (!isset($_SESSION['peran']) || $_SESSION['peran'] !== 'admin') {
    pindah("index.php");
}
?>