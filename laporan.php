<?php
require_once 'config/database.php';
include 'includes/header.php';

if (!isAdmin()) {
    header("Location: dashboard.php");
    exit();
}

// [SEMUA LOGIKA BACKEND TETAP SAMA]
// ... backend tetap sama ...
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-700"><i class="bi bi-bar-chart text-primary"></i> Laporan</h2>
                <p class="text-muted">Analisis data penyewaan dan pendapatan.</p>
            </div>
        </div>
    </div>
</div>

<!-- Filter -->
<div class="card-modern mb-4">
    <div class="card-body-modern">
        <form method="GET" action="" class="row g-3">
            <div class="col-md-4">
                <label class="fw-600 mb-1">Tahun</label>
                <select name="tahun" class="filter-select w-100">
                    <?php for ($i = date('Y'); $i >= 2020; $i--): ?>
                        <option value="<?php echo $i; ?>" <?php echo $i == $tahun ? 'selected' : ''; ?>>
                            <?php echo $i; ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="fw-600 mb-1">Bulan</label>
                <select name="bulan" class="filter-select w-100">
                    <option value="">Semua Bulan</option>
                    <?php for ($i = 1; $i <= 12; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php echo $i == $bulan ? 'selected' : ''; ?>>
                            <?php echo date('F', mktime(0, 0, 0, $i, 1)); ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary btn-modern w-100">
                    <i class="bi bi-filter"></i> Tampilkan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Statistik -->
<div class="stats-grid">
    <div class="stat-card-modern">
        <div class="stat-icon-wrap green">
            <i class="bi bi-currency-dollar"></i>
        </div>
        <p class="stat-value"><?php echo formatRupiah($pendapatan); ?></p>
        <p class="stat-label">Total Pendapatan</p>
    </div>
    <div class="stat-card-modern">
        <div class="stat-icon-wrap blue">
            <i class="bi bi-clipboard"></i>
        </div>
        <p class="stat-value"><?php echo $total_sewa; ?></p>
        <p class="stat-label">Total Sewa</p>
    </div>
    <div class="stat-card-modern">
        <div class="stat-icon-wrap purple">
            <i class="bi bi-people"></i>
        </div>
        <p class="stat-value"><?php echo $total_customer; ?></p>
        <p class="stat-label">Total Customer</p>
    </div>
</div>

<!-- Grafik & Populer -->
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5><i class="bi bi-graph-up text-primary"></i> Grafik Sewa Per Bulan</h5>
            </div>
            <div class="card-body-modern">
                <canvas id="laporanChart" height="220"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5><i class="bi bi-trophy text-warning"></i> Kendaraan Terpopuler</h5>
            </div>
            <div class="card-body-modern" style="max-height: 320px; overflow-y: auto;">
                <?php if (numRows($kendaraan_terpopuler) > 0): ?>
                    <?php while($row = fetch($kendaraan_terpopuler)): ?>
                        <div class="border-bottom pb-2 mb-2">
                            <strong><?php echo $row['merk'] . ' ' . $row['model']; ?></strong>
                            <br>
                            <small>
                                Sewa: <?php echo $row['jumlah_sewa']; ?> kali
                                <br>
                                Pendapatan: <?php echo formatRupiah($row['total_pendapatan']); ?>
                            </small>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-center text-muted py-3">Belum ada data</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Detail -->
<div class="card-modern mt-4">
    <div class="card-header-modern d-flex justify-content-between align-items-center">
        <h5><i class="bi bi-table"></i> Detail Laporan</h5>
        <button class="btn btn-sm btn-outline-primary" onclick="window.print()">
            <i class="bi bi-printer"></i> Cetak
        </button>
    </div>
    <div class="card-body-modern">
        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Bulan</th>
                        <th>Jumlah Sewa</th>
                        <th>Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($i = 0; $i < 12; $i++): ?>
                        <tr>
                            <td><?php echo date('F', mktime(0, 0, 0, $i + 1, 1)); ?></td>
                            <td><?php echo $data_bulan[$i]['total']; ?></td>
                            <td><?php echo formatRupiah($data_bulan[$i]['pendapatan']); ?></td>
                        </tr>
                    <?php endfor; ?>
                </tbody>
                <tfoot>
                    <tr class="table-active">
                        <th>Total</th>
                        <th><?php echo array_sum(array_column($data_bulan, 'total')); ?></th>
                        <th><?php echo formatRupiah(array_sum(array_column($data_bulan, 'pendapatan'))); ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('laporanChart').getContext('2d');
    const dataBulan = <?php echo json_encode($data_bulan); ?>;
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [
                {
                    label: 'Jumlah Sewa',
                    data: dataBulan.map(d => d.total),
                    backgroundColor: 'rgba(37, 99, 235, 0.7)',
                    borderColor: 'rgba(37, 99, 235, 1)',
                    borderWidth: 2,
                    borderRadius: 6,
                    yAxisID: 'y'
                },
                {
                    label: 'Pendapatan (Rp)',
                    data: dataBulan.map(d => d.pendapatan),
                    backgroundColor: 'rgba(5, 150, 105, 0.7)',
                    borderColor: 'rgba(5, 150, 105, 1)',
                    borderWidth: 2,
                    borderRadius: 6,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    position: 'left',
                    ticks: { stepSize: 1 }
                },
                y1: {
                    beginAtZero: true,
                    position: 'right',
                    grid: { drawOnChartArea: false },
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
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