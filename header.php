<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database untuk fungsi
require_once 'config/database.php';

// Ambil inisial untuk avatar
$inisial = '';
if (isset($_SESSION['nama'])) {
    $nama_parts = explode(' ', $_SESSION['nama']);
    $inisial = strtoupper(substr($nama_parts[0], 0, 1));
    if (isset($nama_parts[1])) {
        $inisial .= strtoupper(substr($nama_parts[1], 0, 1));
    }
}

// Cek apakah user sudah login
$isLoggedIn = isset($_SESSION['user_id']);
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
$isCustomer = isset($_SESSION['role']) && $_SESSION['role'] == 'customer';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Sewa Kendaraan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .sidebar-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            color: var(--text-primary);
            padding: 4px 8px;
            cursor: pointer;
        }
        @media (max-width: 992px) {
            .sidebar-toggle {
                display: block;
            }
        }
        .sidebar-backdrop {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
            z-index: 1039;
            transition: var(--transition);
        }
        .sidebar-backdrop.show {
            display: block;
        }
    </style>
</head>
<body>

<!-- Sidebar Backdrop for Mobile -->
<div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>

<!-- Sidebar wrapper -->
<nav class="sidebar-wrapper" id="sidebarWrapper">
    <div class="sidebar-brand">
        <div class="brand-icon">
            <i class="bi bi-car-front"></i>
        </div>
        <div class="brand-text">Sewa<span>Kendaraan</span></div>
    </div>
    
    <div class="sidebar-menu">
        <?php if ($isAdmin): ?>
            <!-- MENU ADMIN -->
            <div class="menu-label">Main Menu</div>
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard_admin.php' ? 'active' : ''; ?>" href="dashboard_admin.php">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'kendaraan.php' ? 'active' : ''; ?>" href="kendaraan.php">
                <i class="bi bi-car-front"></i> Kendaraan
            </a>
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'sewa_admin.php' ? 'active' : ''; ?>" href="sewa_admin.php">
                <i class="bi bi-clipboard"></i> Penyewaan
            </a>
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'pembayaran_admin.php' ? 'active' : ''; ?>" href="pembayaran_admin.php">
                <i class="bi bi-credit-card"></i> Pembayaran
            </a>
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'pengembalian_admin.php' ? 'active' : ''; ?>" href="pengembalian_admin.php">
                <i class="bi bi-arrow-return-left"></i> Pengembalian
            </a>
            
            <div class="menu-label mt-3">Laporan</div>
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'laporan.php' ? 'active' : ''; ?>" href="laporan.php">
                <i class="bi bi-bar-chart"></i> Laporan
            </a>
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'riwayat_admin.php' ? 'active' : ''; ?>" href="riwayat_admin.php">
                <i class="bi bi-clock-history"></i> Riwayat
            </a>
            
            <a class="nav-link logout-link" href="logout.php">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        <?php elseif ($isCustomer): ?>
            <!-- MENU CUSTOMER -->
            <div class="menu-label">Main Menu</div>
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard_customer.php' ? 'active' : ''; ?>" href="dashboard_customer.php">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'kendaraan_customer.php' ? 'active' : ''; ?>" href="kendaraan_customer.php">
                <i class="bi bi-car-front"></i> Lihat Kendaraan
            </a>
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'sewa_customer.php' ? 'active' : ''; ?>" href="sewa_customer.php">
                <i class="bi bi-clipboard"></i> Sewa Kendaraan
            </a>
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'pembayaran_customer.php' ? 'active' : ''; ?>" href="pembayaran_customer.php">
                <i class="bi bi-credit-card"></i> Pembayaran
            </a>
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'pengembalian_customer.php' ? 'active' : ''; ?>" href="pengembalian_customer.php">
                <i class="bi bi-arrow-return-left"></i> Pengembalian
            </a>
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'riwayat_customer.php' ? 'active' : ''; ?>" href="riwayat_customer.php">
                <i class="bi bi-clock-history"></i> Riwayat Saya
            </a>
            
            <a class="nav-link logout-link" href="logout.php">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        <?php else: ?>
            <!-- Belum Login -->
            <div class="menu-label">Menu</div>
            <a class="nav-link" href="login.php">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </a>
            <a class="nav-link" href="register.php">
                <i class="bi bi-person-plus"></i> Register
            </a>
        <?php endif; ?>
    </div>
</nav>

<!-- Main Content Area -->
<div class="main-content">
    <!-- Topbar -->
    <header class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="sidebar-toggle" id="sidebarToggle" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>
            <div class="page-title">
                <h1>
                    <?php 
                    $page_name = basename($_SERVER['PHP_SELF'], '.php');
                    $title_map = [
                        'dashboard_admin' => 'Dashboard Admin',
                        'dashboard_customer' => 'Dashboard Customer',
                        'kendaraan' => 'Kelola Kendaraan',
                        'kendaraan_customer' => 'Daftar Kendaraan',
                        'sewa_admin' => 'Kelola Penyewaan',
                        'sewa_customer' => 'Sewa Kendaraan',
                        'pembayaran_admin' => 'Kelola Pembayaran',
                        'pembayaran_customer' => 'Pembayaran Saya',
                        'pengembalian_admin' => 'Verifikasi Pengembalian',
                        'pengembalian_customer' => 'Pengembalian Kendaraan',
                        'laporan' => 'Laporan',
                        'riwayat_admin' => 'Riwayat',
                        'riwayat_customer' => 'Riwayat Saya'
                    ];
                    echo isset($title_map[$page_name]) ? $title_map[$page_name] : 'Dashboard';
                    ?>
                </h1>
                <p class="text-muted">
                    <?php 
                    if (isset($_SESSION['nama'])) {
                        echo 'Selamat datang, ' . $_SESSION['nama'];
                    }
                    ?>
                </p>
            </div>
        </div>
        <div class="topbar-right">
            <button class="notification-btn" title="Notifikasi">
                <i class="bi bi-bell text-white"></i>
                <span class="badge-dot"></span>
            </button>
            <?php if ($isLoggedIn): ?>
            <div class="user-profile">
                <div class="avatar"><?php echo $inisial; ?></div>
                <div class="user-info">
                    <div class="name"><?php echo isset($_SESSION['nama']) ? $_SESSION['nama'] : 'User'; ?></div>
                    <div class="role"><?php echo isset($_SESSION['role']) ? ucfirst($_SESSION['role']) : 'Guest'; ?></div>
                </div>
                <i class="bi bi-chevron-down" style="font-size: 12px; color: var(--text-secondary);"></i>
            </div>
            <?php endif; ?>
        </div>
    </header>

    <!-- Page Content Area -->
    <div class="page-content">