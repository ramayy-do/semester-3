<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - Maido Barbershop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <section class="section-padding">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-md-6">
                    <h2 class="mb-4 text-gold">Kirim Pesan</h2>
                    <p class="mb-4">Punya pertanyaan atau ingin booking khusus? Isi form di bawah ini.</p>
                    
                    <form action="proses_pesan.php" method="POST" class="maido-card p-4">
                        <div class="mb-3">
                            <label class="form-label text-gold">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control bg-dark text-white border-secondary" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-gold">Alamat Email</label>
                            <input type="email" name="email" class="form-control bg-dark text-white border-secondary" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-gold">Pesan / Request</label>
                            <textarea name="pesan" class="form-control bg-dark text-white border-secondary" rows="4" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-maido w-100">Kirim Sekarang</button>
                    </form>
                </div>

                <div class="col-md-6">
                    <h2 class="mb-4 text-gold">Visit Us</h2>
                    <div class="d-flex mb-4">
                        <div class="me-3 fs-3">📍</div>
                        <div>
                            <h5>Lokasi</h5>
                            <p>Jl. Imam Bonjol No.207, Pendirikan Kidul, Kec. Semarang Tengah, Kota Semarang, Jawa Tengah 50131<br>(Belakang Kampus Udinus Semarang)</p>
                        </div>
                    </div>
                    <div class="d-flex mb-4">
                        <div class="me-3 fs-3">⏰</div>
                        <div>
                            <h5>Jam Operasional</h5>
                            <p>Senin - Jumat: 10.00 - 21.00<br>Sabtu - Minggu: 09.00 - 22.00</p>
                        </div>
                    </div>
                    <div class="d-flex mb-4">
                        <div class="me-3 fs-3">📞</div>
                        <div>
                            <h5>Kontak Cepat</h5>
                            <p>WhatsApp: 8888-9999-0000<br>Instagram: @ramayy_do</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2026 Maido Barbershop</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>