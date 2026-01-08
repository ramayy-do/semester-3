<?php
// mengantar data contact --> database
include 'config/koneksi.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $pesan = mysqli_real_escape_string($koneksi, $_POST['pesan']);

    $sql = "INSERT INTO pesan (nama, email, pesan) VALUES ('$nama', '$email', '$pesan')";
    
    if (mysqli_query($koneksi, $sql)) {
        echo "<script>alert('Pesan berhasil terkirim!'); window.location='contact.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>