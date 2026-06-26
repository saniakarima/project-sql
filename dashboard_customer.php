<?php
require_once 'config/database.php';

// Mulai session jika belum
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// CEK LOGIN - Jika belum login, redirect ke login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// CEK ROLE - Jika bukan customer, redirect ke admin
if ($_SESSION['role'] != 'customer') {
    header("Location: dashboard_admin.php");
    exit();
}

include 'includes/header.php';

$id_user = $_SESSION['user_id'];

// Statistik untuk Customer
$total_kendaraan = fetch(query("SELECT COUNT(*) as total FROM kendaraan WHERE status = 'tersedia'"))['total'];
$total_sewa_saya = fetch(query("SELECT COUNT(*) as total FROM sewa WHERE id_user = '$id_user'"))['total'];
$sewa_aktif = fetch(query("SELECT COUNT(*) as total FROM sewa WHERE id_user = '$id_user' AND status IN ('pending', 'disetujui')"))['total'];
$sewa_selesai = fetch(query("SELECT COUNT(*) as total FROM sewa WHERE id_user = '$id_user' AND status = 'selesai'"))['total'];

// Sewa terakhir customer
$sewa_terakhir = query("
    SELECT s.*, k.merk, k.model, k.plat_nomor, k.gambar 
    FROM sewa s 
    JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan 
    WHERE s.id_user = '$id_user' 
    ORDER BY s.created_at DESC 
    LIMIT 5
");

// Rekomendasi kendaraan (tersedia)
$rekomendasi = query("SELECT * FROM kendaraan WHERE status = 'tersedia' ORDER BY RAND() LIMIT 4");
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container-fluid px-0">
        <div class="row align-items-center">
            <div class="col-lg-6 hero-content">
                <h1 class="hero-title">Sewa Kendaraan <span>Mudah</span> & <span>Terpercaya</span></h1>
                <p class="hero-subtitle">
                    Dapatkan kendaraan impian Anda dengan proses yang cepat, mudah, dan aman. 
                    Tersedia berbagai pilihan mobil dan motor berkualitas.
                </p>
                <div class="hero-buttons">
                    <a href="sewa_customer.php" class="btn btn-primary btn-modern">
                        <i class="bi bi-cart-plus"></i> Sewa Sekarang
                    </a>
                    <a href="kendaraan_customer.php" class="btn btn-outline-primary btn-modern">
                        <i class="bi bi-eye"></i> Lihat Kendaraan
                    </a>
                </div>
            </div>
            <div class="col-lg-6 hero-image">
                <img src="assets/images/hero-car.svg" alt="Hero Car" class="img-fluid" style="max-width: 100%;">
            </div>
        </div>
    </div>
</section>

<!-- Feature Cards -->
<div class="features-grid">
    <div class="feature-card">
        <div class="feature-icon"><i class="bi bi-car-front"></i></div>
        <h5>Beragam Pilihan</h5>
        <p>Mobil & motor berkualitas dengan berbagai pilihan</p>
    </div>
    <div class="feature-card">
        <div class="feature-icon"><i class="bi bi-tag"></i></div>
        <h5>Harga Terbaik</h5>
        <p>Harga sewa kompetitif dengan kualitas terjamin</p>
    </div>
    <div class="feature-card">
        <div class="feature-icon"><i class="bi bi-clock-history"></i></div>
        <h5>Proses Mudah</h5>
        <p>Sewa kendaraan hanya dalam beberapa langkah</p>
    </div>
    <div class="feature-card">
        <div class="feature-icon"><i class="bi bi-shield-check"></i></div>
        <h5>Aman & Terpercaya</h5>
        <p>Sistem terpercaya dengan dukungan 24/7</p>
    </div>
</div>

<!-- Statistics Cards -->
<div class="stats-grid">
    <div class="stat-card-modern">
        <div class="stat-icon-wrap blue">
            <i class="bi bi-car-front"></i>
        </div>
        <p class="stat-value"><?php echo $total_kendaraan; ?></p>
        <p class="stat-label">Kendaraan Tersedia</p>
    </div>
    <div class="stat-card-modern">
        <div class="stat-icon-wrap green">
            <i class="bi bi-clipboard"></i>
        </div>
        <p class="stat-value"><?php echo $total_sewa_saya; ?></p>
        <p class="stat-label">Total Sewa Saya</p>
    </div>
    <div class="stat-card-modern">
        <div class="stat-icon-wrap orange">
            <i class="bi bi-clock"></i>
        </div>
        <p class="stat-value"><?php echo $sewa_aktif; ?></p>
        <p class="stat-label">Sewa Aktif</p>
    </div>
    <div class="stat-card-modern">
        <div class="stat-icon-wrap teal">
            <i class="bi bi-check-circle"></i>
        </div>
        <p class="stat-value"><?php echo $sewa_selesai; ?></p>
        <p class="stat-label">Sewa Selesai</p>
    </div>
</div>

<!-- Rekomendasi Kendaraan -->
<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-700 mb-3"><i class="bi bi-star-fill text-warning"></i> Rekomendasi Kendaraan</h4>
    </div>
    <?php if (numRows($rekomendasi) > 0): ?>
        <?php while($row = fetch($rekomendasi)): ?>
            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                <div class="vehicle-card">
                    <div class="vehicle-image">
                        <?php if ($row['gambar']): ?>
                            <img src="uploads/<?php echo $row['gambar']; ?>" alt="<?php echo $row['merk']; ?>">
                        <?php else: ?>
                            <img src="assets/images/placeholder-car.jpg" alt="Car">
                        <?php endif; ?>
                        <span class="vehicle-badge available">Tersedia</span>
                    </div>
                    <div class="vehicle-body">
                        <h5 class="vehicle-title"><?php echo $row['merk'] . ' ' . $row['model']; ?></h5>
                        <p class="vehicle-meta">
                            <i class="bi bi-tag"></i> <?php echo $row['plat_nomor']; ?>
                        </p>
                        <div class="vehicle-price">
                            <?php echo formatRupiah($row['harga_sewa_per_hari']); ?>
                            <small>/hari</small>
                        </div>
                    </div>
                    <div class="vehicle-footer">
                        <a href="sewa_customer.php?kendaraan=<?php echo $row['id_kendaraan']; ?>" class="btn btn-primary btn-modern">
                            <i class="bi bi-cart-plus"></i> Sewa
                        </a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-info">Belum ada kendaraan tersedia saat ini.</div>
        </div>
    <?php endif; ?>
</div>

<!-- Riwayat Sewa Terakhir -->
<div class="card-modern">
    <div class="card-header-modern">
        <h5><i class="bi bi-clock-history"></i> Riwayat Sewa Terakhir</h5>
        <a href="riwayat_customer.php" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="card-body-modern">
        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Kendaraan</th>
                        <th>Plat</th>
                        <th>Tanggal Sewa</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (numRows($sewa_terakhir) > 0): ?>
                        <?php while($row = fetch($sewa_terakhir)): ?>
                            <tr>
                                <td><?php echo $row['merk'] . ' ' . $row['model']; ?></td>
                                <td><strong><?php echo $row['plat_nomor']; ?></strong></td>
                                <td>
                                    <?php echo date('d/m/Y', strtotime($row['tanggal_mulai'])); ?>
                                    - <?php echo date('d/m/Y', strtotime($row['tanggal_selesai'])); ?>
                                </td>
                                <td><?php echo formatRupiah($row['total_biaya']); ?></td>
                                <td>
                                    <span class="badge-status <?php 
                                        echo $row['status'] == 'selesai' ? 'success' : 
                                            ($row['status'] == 'pending' ? 'warning' : 
                                            ($row['status'] == 'batal' ? 'danger' : 'info')); 
                                    ?>">
                                        <?php echo strtoupper($row['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada riwayat sewa</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebarWrapper');
    const backdrop = document.getElementById('sidebarBackdrop');
    sidebar.classList.toggle('show');
    backdrop.classList.toggle('show');
}
</script>

<?php include 'includes/footer.php'; ?>