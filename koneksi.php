<?php
// Konfigurasi database. Sesuaikan nilai berikut saat deploy ke hosting.
$host = 'sql105.infinityfree.com';
$user = 'if0_42370100';
$password = 'mT96E1atSyp';
$database = 'db_buku';

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}

mysqli_set_charset($koneksi, 'utf8mb4');
?>
