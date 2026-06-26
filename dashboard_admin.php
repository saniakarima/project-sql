<?php
// Mulai session di awal
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config/database.php';

// CEK LOGIN - Jika belum login, redirect ke login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// CEK ROLE - Jika bukan admin, redirect ke customer
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: dashboard_customer.php");
    exit();
}

include 'includes/header.php';

// Statistik untuk Admin
$total_kendaraan = fetch(query("SELECT COUNT(*) as total FROM kendaraan"))['total'];
$total_tersedia = fetch(query("SELECT COUNT(*) as total FROM kendaraan WHERE status = 'tersedia'"))['total'];
$total_disewa = fetch(query("SELECT COUNT(*) as total FROM kendaraan WHERE status = 'disewa'"))['total'];
$total_customer = fetch(query("SELECT COUNT(*) as total FROM users WHERE role = 'customer'"))['total'];
$total_sewa = fetch(query("SELECT COUNT(*) as total FROM sewa"))['total'];
$total_pendapatan = fetch(query("SELECT SUM(total_biaya) as total FROM sewa WHERE status = 'selesai'"))['total'];
$pending_sewa = fetch(query("SELECT COUNT(*) as total FROM sewa WHERE status = 'pending'"))['total'];

// Data untuk grafik
$sewa_per_bulan = [];
for ($i = 1; $i <= 12; $i++) {
    $sql = "SELECT COUNT(*) as total FROM sewa WHERE MONTH(created_at) = $i AND YEAR(created_at) = YEAR(CURRENT_DATE)";
    $result = query($sql);
    $row = fetch($result);
    $sewa_per_bulan[] = $row['total'] ?? 0;
}

// 5 sewa terakhir
$sewa_terakhir = query("
    SELECT s.*, u.nama_lengkap, k.merk, k.model, k.plat_nomor 
    FROM sewa s 
    JOIN users u ON s.id_user = u.id_user 
    JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan 
    ORDER BY s.created_at DESC 
    LIMIT 5
");
?>

<!-- Statistics Cards -->
<div class="stats-grid">
    <div class="stat-card-modern">
        <div class="stat-icon-wrap blue">
            <i class="bi bi-car-front"></i>
        </div>
        <p class="stat-value"><?php echo $total_kendaraan; ?></p>
        <p class="stat-label">Total Kendaraan</p>
        <span class="stat-change up">
            <i class="bi bi-arrow-up"></i> <?php echo $total_tersedia; ?> tersedia
        </span>
    </div>
    <div class="stat-card-modern">
        <div class="stat-icon-wrap green">
            <i class="bi bi-check-circle"></i>
        </div>
        <p class="stat-value"><?php echo $total_disewa; ?></p>
        <p class="stat-label">Sedang Disewa</p>
        <span class="stat-change up">
            <i class="bi bi-arrow-up"></i> Aktif
        </span>
    </div>
    <div class="stat-card-modern">
        <div class="stat-icon-wrap purple">
            <i class="bi bi-people"></i>
        </div>
        <p class="stat-value"><?php echo $total_customer; ?></p>
        <p class="stat-label">Total Customer</p>
        <span class="stat-change up">
            <i class="bi bi-arrow-up"></i> Terdaftar
        </span>
    </div>
    <div class="stat-card-modern">
        <div class="stat-icon-wrap orange">
            <i class="bi bi-currency-dollar"></i>
        </div>
        <p class="stat-value"><?php echo formatRupiah($total_pendapatan ?? 0); ?></p>
        <p class="stat-label">Total Pendapatan</p>
        <span class="stat-change up">
            <i class="bi bi-arrow-up"></i> +12%
        </span>
    </div>
</div>

<!-- Row 2 -->
<div class="stats-grid">
    <div class="stat-card-modern">
        <div class="stat-icon-wrap teal">
            <i class="bi bi-clipboard"></i>
        </div>
        <p class="stat-value"><?php echo $total_sewa; ?></p>
        <p class="stat-label">Total Sewa</p>
    </div>
    <div class="stat-card-modern">
        <div class="stat-icon-wrap red">
            <i class="bi bi-hourglass-split"></i>
        </div>
        <p class="stat-value"><?php echo $pending_sewa; ?></p>
        <p class="stat-label">Sewa Pending</p>
        <span class="stat-change down">
            <i class="bi bi-arrow-down"></i> Perlu konfirmasi
        </span>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5><i class="bi bi-graph-up text-primary-custom"></i> Grafik Sewa Per Bulan</h5>
                <span class="badge bg-primary-custom-soft">Tahun <?php echo date('Y'); ?></span>
            </div>
            <div class="card-body-modern">
                <canvas id="sewaChart" height="250"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5><i class="bi bi-clock-history text-primary-custom"></i> Sewa Terakhir</h5>
            </div>
            <div class="card-body-modern" style="max-height: 320px; overflow-y: auto;">
                <?php if (numRows($sewa_terakhir) > 0): ?>
                    <?php while($row = fetch($sewa_terakhir)): ?>
                        <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-2">
                            <div>
                                <strong><?php echo $row['nama_lengkap']; ?></strong><br>
                                <small class="text-muted"><?php echo $row['merk'] . ' ' . $row['model']; ?></small>
                            </div>
                            <span class="badge-status <?php 
                                echo $row['status'] == 'selesai' ? 'success' : 
                                    ($row['status'] == 'pending' ? 'warning' : 
                                    ($row['status'] == 'batal' ? 'danger' : 'info')); 
                            ?>">
                                <?php echo strtoupper($row['status']); ?>
                            </span>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-center text-muted py-4">Belum ada sewa</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5><i class="bi bi-lightning-fill text-warning"></i> Quick Actions</h5>
            </div>
            <div class="card-body-modern">
                <div class="d-flex flex-wrap gap-2">
                    <a href="kendaraan.php" class="btn btn-primary btn-modern">
                        <i class="bi bi-plus-circle"></i> Tambah Kendaraan
                    </a>
                    <a href="sewa_admin.php" class="btn btn-success btn-modern">
                        <i class="bi bi-clipboard"></i> Kelola Sewa
                    </a>
                    <a href="pembayaran_admin.php" class="btn btn-info btn-modern text-white">
                        <i class="bi bi-credit-card"></i> Kelola Pembayaran
                    </a>
                    <a href="laporan.php" class="btn btn-warning btn-modern">
                        <i class="bi bi-bar-chart"></i> Lihat Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('sewaChart').getContext('2d');
    
    // Gradasi modern untuk Bar Chart (Peach to Orange)
    let gradient = ctx.createLinearGradient(0, 0, 0, 250);
    gradient.addColorStop(0, 'rgba(255, 165, 112, 0.85)'); // Primary light accent
    gradient.addColorStop(1, 'rgba(230, 130, 77, 0.25)'); // Primary dark accent

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [{
                label: 'Jumlah Sewa',
                data: <?php echo json_encode($sewa_per_bulan); ?>,
                backgroundColor: gradient,
                borderColor: '#FFA570',
                borderWidth: 2,
                borderRadius: 6,
                hoverBackgroundColor: '#FFA570'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                x: {
                    grid: {
                        color: 'rgba(255, 255, 255, 0.05)'
                    },
                    ticks: {
                        color: '#8E9AAF'
                    }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        color: '#8E9AAF'
                    },
                    grid: {
                        color: 'rgba(255, 255, 255, 0.05)'
                    }
                }
            }
        }
    });
});

function toggleSidebar() {
    const sidebar = document.getElementById('sidebarWrapper');
    const backdrop = document.getElementById('sidebarBackdrop');
    sidebar.classList.toggle('show');
    backdrop.classList.toggle('show');
}
</script>

<?php include 'includes/footer.php'; ?>