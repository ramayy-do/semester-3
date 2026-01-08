<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Login Admin</title>
</head>
<body style="background: #050505; display: flex; align-items: center; min-height: 100vh;">
    
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="maido-card text-center p-5">
                    <img src="img/logoMaido.png" alt="Logo" style="width: 80px; margin-bottom: 20px;">
                    <h3 class="mb-4 text-gold">Admin Portal</h3>
                    
                    <form action="proses_login.php" method="POST">
                        <div class="mb-3 text-start">
                            <label class="form-label text-muted small">USERNAME</label>
                            <input type="text" name="username" class="form-control bg-dark text-white border-secondary" required>
                        </div>
                        <div class="mb-4 text-start">
                            <label class="form-label text-muted small">PASSWORD</label>
                            <input type="password" name="password" class="form-control bg-dark text-white border-secondary" required>
                        </div>
                        <button type="submit" name="submit_login" class="btn btn-maido w-100">ACCESS DASHBOARD</button>
                    </form>
                    
                    <div class="mt-4">
                        <a href="home.php" class="text-muted text-decoration-none small">← Kembali ke Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>