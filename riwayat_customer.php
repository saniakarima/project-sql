<?php
require_once 'config/database.php';
include 'includes/header.php';

if (!isCustomer()) {
    header("Location: dashboard_admin.php");
    exit();
}

$id_user = $_SESSION['user_id'];

$sql = "SELECT s.*, k.merk, k.model, k.plat_nomor, 
        (SELECT status FROM pembayaran WHERE id_sewa = s.id_sewa ORDER BY id_pembayaran DESC LIMIT 1) as status_pembayaran
        FROM sewa s 
        JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan 
        WHERE s.id_user = '$id_user' 
        ORDER BY s.created_at DESC";

$riwayat = query($sql);
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-700"><i class="bi bi-clock-history text-primary"></i> Riwayat Sewa Saya</h2>
                <p class="text-muted">Semua riwayat sewa kendaraan yang pernah Anda lakukan.</p>
            </div>
        </div>
        
        <div class="card-modern">
            <div class="card-header-modern">
                <h5><i class="bi bi-table"></i> Daftar Riwayat</h5>
                <span class="badge bg-primary-custom"><?php echo numRows($riwayat); ?> transaksi</span>
            </div>
            <div class="card-body-modern">
                <div class="table-responsive">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Kendaraan</th>
                                <th>Plat</th>
                                <th>Tanggal Sewa</th>
                                <th>Durasi</th>
                                <th>Total Biaya</th>
                                <th>Status Sewa</th>
                                <th>Status Bayar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (numRows($riwayat) > 0): ?>
                                <?php $no = 1; while($row = fetch($riwayat)): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo $row['merk'] . ' ' . $row['model']; ?></td>
                                        <td><strong><?php echo $row['plat_nomor']; ?></strong></td>
                                        <td>
                                            <?php echo date('d/m/Y', strtotime($row['tanggal_mulai'])); ?>
                                            - <?php echo date('d/m/Y', strtotime($row['tanggal_selesai'])); ?>
                                        </td>
                                        <td><?php echo $row['total_hari']; ?> hari</td>
                                        <td><?php echo formatRupiah($row['total_biaya']); ?></td>
                                        <td>
                                            <span class="badge-status <?php 
                                                echo $row['status'] == 'selesai' ? 'success' : 
                                                    ($row['status'] == 'pending' ? 'warning' : 
                                                    ($row['status'] == 'disetujui' ? 'info' : 'danger')); 
                                            ?>">
                                                <?php echo strtoupper($row['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($row['status_pembayaran']): ?>
                                                <span class="badge-status <?php 
                                                    echo $row['status_pembayaran'] == 'lunas' ? 'success' : 
                                                        ($row['status_pembayaran'] == 'pending' ? 'warning' : 'danger'); 
                                                ?>">
                                                    <?php echo strtoupper($row['status_pembayaran']); ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="badge-status secondary">Belum Bayar</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">Belum ada riwayat sewa</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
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