<?php
$host = "localhost"; // Alamat server
$user = "root";
$pass = "";
$db   = "maido_db";  // Nama database tujuan

// Perintah inti untuk menyambungkan
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek jika gagal
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>