<?php
require_once 'config/database.php';
include 'includes/header.php';

if (!isCustomer()) {
    header("Location: dashboard_admin.php");
    exit();
}

// Filter
$filter = '';
if (isset($_GET['filter_jenis']) && $_GET['filter_jenis'] != '') {
    $filter .= " AND jenis = '" . escape($_GET['filter_jenis']) . "'";
}
if (isset($_GET['search']) && $_GET['search'] != '') {
    $search = escape($_GET['search']);
    $filter .= " AND (merk LIKE '%$search%' OR model LIKE '%$search%' OR plat_nomor LIKE '%$search%')";
}

$sql = "SELECT * FROM kendaraan WHERE 1=1 $filter ORDER BY id_kendaraan DESC";
$kendaraan = query($sql);
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-700"><i class="bi bi-car-front text-primary"></i> Daftar Kendaraan</h2>
                <p class="text-muted">Pilih kendaraan yang ingin Anda sewa.</p>
            </div>
        </div>
        
        <!-- Filter -->
        <div class="card-modern mb-4">
            <div class="card-body-modern">
                <form method="GET" action="" class="row g-3">
                    <div class="col-md-4">
                        <select name="filter_jenis" class="filter-select">
                            <option value="">Semua Jenis</option>
                            <option value="mobil" <?php echo (isset($_GET['filter_jenis']) && $_GET['filter_jenis'] == 'mobil') ? 'selected' : ''; ?>>Mobil</option>
                            <option value="motor" <?php echo (isset($_GET['filter_jenis']) && $_GET['filter_jenis'] == 'motor') ? 'selected' : ''; ?>>Motor</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <input type="text" class="search-input" name="search" placeholder="Cari merk/model/plat..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary btn-modern w-100">
                            <i class="bi bi-search"></i> Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Daftar Kendaraan -->
        <div class="row">
            <?php if (numRows($kendaraan) > 0): ?>
                <?php while($row = fetch($kendaraan)): ?>
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                        <div class="vehicle-card">
                            <div class="vehicle-image">
                                <?php if ($row['gambar']): ?>
                                    <img src="uploads/<?php echo $row['gambar']; ?>" alt="<?php echo $row['merk']; ?>">
                                <?php else: ?>
                                    <img src="assets/images/placeholder-car.jpg" alt="Car">
                                <?php endif; ?>
                                <span class="vehicle-badge <?php 
                                    echo $row['status'] == 'tersedia' ? 'available' : 
                                        ($row['status'] == 'disewa' ? 'rented' : 'maintenance'); 
                                ?>">
                                    <?php echo strtoupper($row['status']); ?>
                                </span>
                            </div>
                            <div class="vehicle-body">
                                <h5 class="vehicle-title"><?php echo $row['merk'] . ' ' . $row['model']; ?></h5>
                                <p class="vehicle-meta">
                                    <i class="bi bi-tag"></i> <?php echo $row['plat_nomor']; ?> &bull; 
                                    <i class="bi bi-calendar"></i> <?php echo $row['tahun']; ?> &bull; 
                                    <i class="bi bi-palette"></i> <?php echo $row['warna']; ?>
                                </p>
                                <div class="vehicle-price">
                                    <?php echo formatRupiah($row['harga_sewa_per_hari']); ?>
                                    <small>/hari</small>
                                </div>
                            </div>
                            <div class="vehicle-footer">
                                <?php if ($row['status'] == 'tersedia'): ?>
                                    <a href="sewa_customer.php?kendaraan=<?php echo $row['id_kendaraan']; ?>" class="btn btn-primary btn-modern">
                                        <i class="bi bi-cart-plus"></i> Sewa Sekarang
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-modern w-100" disabled>
                                        <i class="bi bi-x-circle"></i> Tidak Tersedia
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center py-4">
                        <i class="bi bi-info-circle" style="font-size: 2rem;"></i>
                        <p class="mt-2">Tidak ada kendaraan ditemukan.</p>
                    </div>
                </div>
            <?php endif; ?>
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