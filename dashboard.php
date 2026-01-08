<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Dashboard Admin</title>
</head>
<body>
    <?php 
    include 'navbar.php'; 
    include 'config/koneksi.php'; 

    // SECURITY CHECK (Penting!)
    // "Jika status di session bukan 'login', usir dia!"
    if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
        header("location: login.php");
        exit();
    }
    ?>
    <div class="container mt-5">
        <h1 class="text-warning">Data Pesan Masuk</h1>
        <div class="table-responsive w-100">
            <table class="table table-dark table-hover mt-4 border border-warning">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Pesan</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Ambil semua pesan, urutkan dari yang terbaru (DESC = Descending)
                    $data = mysqli_query($koneksi, "SELECT * FROM pesan ORDER BY tanggal DESC");
                   
                    // "Selama masih ada data ($d), ambil satu per satu dan tampilkan"
                    while($d = mysqli_fetch_array($data)){
                        echo "<tr>
                                <td>" . htmlspecialchars($d['nama']) . "</td>
                                <td>" . htmlspecialchars($d['email']) . "</td>
                                <td>" . htmlspecialchars($d['pesan']) . "</td>
                                <td>{$d['tanggal']}</td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>