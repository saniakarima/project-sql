<?php
require_once 'config/database.php';
session_start();

if (isset($_SESSION['user_id'])) {
    // Redirect berdasarkan role
    if ($_SESSION['role'] == 'admin') {
        header("Location: dashboard_admin.php");
    } else {
        header("Location: dashboard_customer.php");
    }
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = escape($_POST['username']);
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM users WHERE username = '$username' OR email = '$username'";
    $result = query($sql);
    
    if (numRows($result) > 0) {
        $user = fetch($result);
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama'] = $user['nama_lengkap'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['email'] = $user['email'];
            
            // Redirect berdasarkan role
            if ($user['role'] == 'admin') {
                header("Location: dashboard_admin.php");
            } else {
                header("Location: dashboard_customer.php");
            }
            exit();
        } else {
            $error = 'Password salah!';
        }
    } else {
        $error = 'Username/Email tidak ditemukan!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RentCar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap');
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="container">
            <div class="row g-0 align-items-center">
                <!-- Form Login -->
                <div class="col-lg-6">
                    <div class="login-container">
                        <div class="login-card">
                            <div class="login-brand">
                                <div class="brand-icon">
                                    <i class="bi bi-car-front"></i>
                                </div>
                                <h2>Rent<span>Car</span></h2>
                                <p>Sistem Penyewaan Kendaraan</p>
                            </div>
                            
                            <?php if ($error): ?>
                                <div class="alert alert-danger alert-dismissible fade show">
                                    <i class="bi bi-exclamation-triangle"></i> <?php echo $error; ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>
                            
                            <form method="POST" action="">
                                <div class="form-group">
                                    <label for="username">Username atau Email</label>
                                    <div class="input-group-modern">
                                        <span class="input-icon"><i class="bi bi-person"></i></span>
                                        <input type="text" class="form-control" id="username" name="username" required placeholder="Masukkan username atau email">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <div class="input-group-modern">
                                        <span class="input-icon"><i class="bi bi-lock"></i></span>
                                        <input type="password" class="form-control" id="password" name="password" required placeholder="Masukkan password">
                                    </div>
                                </div>
                                <button type="submit" class="btn-login">
                                    <i class="bi bi-box-arrow-in-right"></i> Login
                                </button>
                            </form>
                            
                            <div class="login-footer">
                                <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
                                
                                <div class="demo-accounts">
                                    <small class="d-block mb-1 text-center text-muted"><i class="bi bi-info-circle"></i> Akun Demo:</small>
                                    <div class="demo-item">
                                        <span class="demo-label">Admin:</span>
                                        <span class="demo-value">admin / admin123</span>
                                    </div>
                                    <div class="demo-item">
                                        <span class="demo-label">Customer:</span>
                                        <span class="demo-value">customer / customer123</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Ilustrasi -->
                <div class="col-lg-6 login-illustration">
                    <div class="text-center">
                        <img src="assets/images/login-illustration.svg" alt="Car Illustration" class="img-fluid" style="max-width: 80%;">
                        <h3>Sewa Kendaraan Mudah & Cepat</h3>
                        <p>Dapatkan kendaraan impian Anda dengan proses yang mudah dan terpercaya</p>
                        <div class="d-flex justify-content-center gap-3 mt-3">
                            <span class="badge bg-primary-custom text-white px-3 py-2">✓ Tanpa Ribet</span>
                            <span class="badge bg-primary-custom text-white px-3 py-2">✓ Harga Terbaik</span>
                            <span class="badge bg-primary-custom text-white px-3 py-2">✓ 24/7 Support</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle sidebar function for mobile
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebarWrapper');
            const backdrop = document.getElementById('sidebarBackdrop');
            sidebar.classList.toggle('show');
            backdrop.classList.toggle('show');
        }
    </script>
</body>
</html>