<?php
require_once 'config/database.php';
include 'includes/header.php';

$id_user = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Query riwayat berdasarkan role
if ($role == 'admin') {
    $sql = "SELECT s.*, u.nama_lengkap, k.merk, k.model, k.plat_nomor 
            FROM sewa s 
            JOIN users u ON s.id_user = u.id_user 
            JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan 
            WHERE s.status IN ('selesai', 'batal') 
            ORDER BY s.created_at DESC";
} else {
    $sql = "SELECT s.*, k.merk, k.model, k.plat_nomor 
            FROM sewa s 
            JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan 
            WHERE s.id_user = '$id_user' AND s.status IN ('selesai', 'batal') 
            ORDER BY s.created_at DESC";
}

$riwayat = query($sql);
?>

<div class="row">
    <div class="col-12">
        <h2><i class="bi bi-clock-history"></i> Riwayat Sewa</h2>
        <hr>
        
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <?php if ($role == 'admin'): ?>
                                    <th>Customer</th>
                                <?php endif; ?>
                                <th>Kendaraan</th>
                                <th>Plat</th>
                                <th>Tanggal Sewa</th>
                                <th>Total Hari</th>
                                <th>Total Biaya</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (numRows($riwayat) > 0): ?>
                                <?php $no = 1; while($row = fetch($riwayat)): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <?php if ($role == 'admin'): ?>
                                            <td><?php echo $row['nama_lengkap']; ?></td>
                                        <?php endif; ?>
                                        <td><?php echo $row['merk'] . ' ' . $row['model']; ?></td>
                                        <td><strong><?php echo $row['plat_nomor']; ?></strong></td>
                                        <td>
                                            <?php echo date('d/m/Y', strtotime($row['tanggal_mulai'])); ?>
                                            - <?php echo date('d/m/Y', strtotime($row['tanggal_selesai'])); ?>
                                        </td>
                                        <td><?php echo $row['total_hari']; ?> hari</td>
                                        <td><?php echo formatRupiah($row['total_biaya']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $row['status'] == 'selesai' ? 'success' : 'danger'; ?>">
                                                <?php echo $row['status']; ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="<?php echo $role == 'admin' ? 8 : 7; ?>" class="text-center">
                                        Belum ada riwayat sewa
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>