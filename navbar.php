<?php if(session_status() === PHP_SESSION_NONE) session_start(); ?>
<header class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="home.php">
      <img src="img/logoMaido.png" alt="Logo" class="logo-img">
      <span style="font-family: 'Playfair Display', serif; font-weight: bold; font-size: 1.5rem; color: #D4AF37;">MAIDO BARBERSHOP</span>
    </a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav align-items-center">
        <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="layanan.php">Layanan</a></li>
        <li class="nav-item"><a class="nav-link" href="produk.php">Produk</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Kontak</a></li>

        <?php if(isset($_SESSION['status']) && $_SESSION['status'] == "login"): ?>
            <li class="nav-item ms-lg-3"><a href="dashboard.php" class="btn btn-sm btn-outline-warning">Dashboard</a></li>
            <li class="nav-item ms-2"><a href="logout.php" class="btn btn-sm btn-danger">Logout</a></li>
        <?php else: ?>
            <li class="nav-item ms-lg-3"><a href="login.php" class="nav-link text-gold">Login Admin</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</header>