<?php
// mengecek login (security)
session_start();    
include 'config/koneksi.php'; //panggil jembatan

// cek apakah tombol ditekan
if (isset($_POST['submit_login'])) {
 
    // 1. ambil data & bersihkan (penjaga/security)
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // 2. Query SQL (Mencari data di tabel users)
    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    
    // 3. Hitung baris data yang ketemu
    $cek = mysqli_num_rows($query);

    // 4. Logika Penentu
    if ($cek > 0) { // if ketemu -> pw benar
        $_SESSION['username'] = $username; // Simpan nama di sesi
        $_SESSION['status'] = "login";     // Beri stempel "SUDAH LOGIN"
        header("location: dashboard.php"); // Tendang
    } else {
        echo "<script>alert('Username atau Password Salah!'); window.location='login.php';</script>";
    }
}
?>