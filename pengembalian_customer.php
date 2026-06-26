<?php
ob_start();
require_once 'config/database.php';
include 'includes/header.php';

if (!isCustomer()) {
    ob_end_clean();
    header("Location: dashboard_customer.php");
    exit();
}

$id_user = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'ajukan_kembali') {
        $id_sewa = escape($_POST['id_sewa']);
        
        $cek = query("SELECT s.*, k.merk, k.model, k.plat_nomor 
                      FROM sewa s 
                      JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan 
                      WHERE s.id_sewa = '$id_sewa' AND s.id_user = '$id_user' AND s.status = 'disetujui'");
        
        if (numRows($cek) > 0) {
            $sewa = fetch($cek);
            $sql = "UPDATE sewa SET status = 'pengembalian' WHERE id_sewa = '$id_sewa'";
            if (query($sql)) {
                $_SESSION['message'] = 'Pengembalian ' . $sewa['merk'] . ' ' . $sewa['model'] . ' berhasil diajukan!';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = 'Gagal mengajukan pengembalian!';
                $_SESSION['message_type'] = 'danger';
            }
        } else {
            $_SESSION['message'] = 'Data sewa tidak ditemukan!';
            $_SESSION['message_type'] = 'danger';
        }
        
        header("Location: pengembalian_customer.php");
        exit();
    }
}

$sewa_aktif = query("
    SELECT s.*, k.merk, k.model, k.plat_nomor, k.gambar, k.warna, k.tahun
    FROM sewa s 
    JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan 
    WHERE s.id_user = '$id_user' 
    AND s.status = 'disetujui'
    ORDER BY s.tanggal_selesai ASC
");

$pengembalian_diajukan = query("
    SELECT s.*, k.merk, k.model, k.plat_nomor, k.gambar
    FROM sewa s 
    JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan 
    WHERE s.id_user = '$id_user' 
    AND s.status = 'pengembalian'
    ORDER BY s.updated_at DESC
");

$riwayat_pengembalian = query("
    SELECT s.*, k.merk, k.model, k.plat_nomor
    FROM sewa s 
    JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan 
    WHERE s.id_user = '$id_user' 
    AND s.status = 'selesai'
    ORDER BY s.updated_at DESC
    LIMIT 10
");
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-700"><i class="bi bi-arrow-return-left text-primary"></i> Pengembalian Kendaraan</h2>
                <p class="text-muted">Ajukan pengembalian kendaraan yang sudah Anda sewa.</p>
            </div>
        </div>
    </div>
</div>

<?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-<?php echo $_SESSION['message_type']; ?> alert-dismissible fade show">
        <?php echo $_SESSION['message']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
<?php endif; ?>

<!-- Sewa Aktif -->
<div class="card-modern mb-4">
    <div class="card-header-modern bg-success bg-opacity-10">
        <h5 class="text-success"><i class="bi bi-car-front"></i> Sewa Aktif</h5>
        <span class="badge bg-success"><?php echo numRows($sewa_aktif); ?> kendaraan</span>
    </div>
    <div class="card-body-modern">
        <?php if (numRows($sewa_aktif) > 0): ?>
            <div class="row">
                <?php while($row = fetch($sewa_aktif)): ?>
                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="vehicle-card">
                            <div class="vehicle-image" style="height: 150px;">
                                <?php if ($row['gambar']): ?>
                                    <img src="uploads/<?php echo $row['gambar']; ?>" alt="<?php echo $row['merk']; ?>">
                                <?php else: ?>
                                    <img src="assets/images/placeholder-car.jpg" alt="Car">
                                <?php endif; ?>
                                <span class="vehicle-badge rented">DISEWA</span>
                            </div>
                            <div class="vehicle-body">
                                <h5 class="vehicle-title"><?php echo $row['merk'] . ' ' . $row['model']; ?></h5>
                                <p class="vehicle-meta">
                                    <i class="bi bi-tag"></i> <?php echo $row['plat_nomor']; ?>
                                </p>
                                <div class="vehicle-price small">
                                    <?php echo date('d/m/Y', strtotime($row['tanggal_mulai'])); ?> - 
                                    <?php echo date('d/m/Y', strtotime($row['tanggal_selesai'])); ?>
                                    <br>
                                    <span class="text-warning"><?php echo $row['total_hari']; ?> hari</span>
                                    <br>
                                    <strong><?php echo formatRupiah($row['total_biaya']); ?></strong>
                                </div>
                            </div>
                            <div class="vehicle-footer">
                                <button class="btn btn-warning btn-modern w-100" onclick="ajukanKembali(<?php echo $row['id_sewa']; ?>, '<?php echo $row['merk'] . ' ' . $row['model']; ?>')">
                                    <i class="bi bi-arrow-return-left"></i> Ajukan Pengembalian
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info text-center py-4">
                <i class="bi bi-info-circle" style="font-size: 2rem;"></i>
                <p class="mt-2">Tidak ada sewa aktif.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Pengembalian Diajukan -->
<div class="card-modern mb-4">
    <div class="card-header-modern bg-warning bg-opacity-10">
        <h5 class="text-warning"><i class="bi bi-clock-history"></i> Pengembalian Diajukan</h5>
        <span class="badge bg-warning text-dark"><?php echo numRows($pengembalian_diajukan); ?> menunggu</span>
    </div>
    <div class="card-body-modern">
        <?php if (numRows($pengembalian_diajukan) > 0): ?>
            <div class="table-responsive">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Kendaraan</th>
                            <th>Plat</th>
                            <th>Tanggal Sewa</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = fetch($pengembalian_diajukan)): ?>
                            <tr>
                                <td><?php echo $row['merk'] . ' ' . $row['model']; ?></td>
                                <td><strong><?php echo $row['plat_nomor']; ?></strong></td>
                                <td>
                                    <?php echo date('d/m/Y', strtotime($row['tanggal_mulai'])); ?>
                                    - <?php echo date('d/m/Y', strtotime($row['tanggal_selesai'])); ?>
                                </td>
                                <td>
                                    <span class="badge-status warning">
                                        <i class="bi bi-clock"></i> MENUNGGU VERIFIKASI
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-center text-muted py-3">Tidak ada pengembalian yang menunggu verifikasi.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Riwayat -->
<div class="card-modern">
    <div class="card-header-modern bg-info bg-opacity-10">
        <h5 class="text-info"><i class="bi bi-clock-history"></i> Riwayat Pengembalian</h5>
    </div>
    <div class="card-body-modern">
        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Kendaraan</th>
                        <th>Plat</th>
                        <th>Tanggal Sewa</th>
                        <th>Durasi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (numRows($riwayat_pengembalian) > 0): ?>
                        <?php while($row = fetch($riwayat_pengembalian)): ?>
                            <tr>
                                <td><?php echo $row['merk'] . ' ' . $row['model']; ?></td>
                                <td><strong><?php echo $row['plat_nomor']; ?></strong></td>
                                <td>
                                    <?php echo date('d/m/Y', strtotime($row['tanggal_mulai'])); ?>
                                    - <?php echo date('d/m/Y', strtotime($row['tanggal_selesai'])); ?>
                                </td>
                                <td><?php echo $row['total_hari']; ?> hari</td>
                                <td>
                                    <span class="badge-status success">
                                        <i class="bi bi-check-circle"></i> SELESAI
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-3 text-muted">Belum ada riwayat pengembalian</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<form id="formAjukan" method="POST" style="display: none;">
    <input type="hidden" name="action" value="ajukan_kembali">
    <input type="hidden" name="id_sewa" id="id_sewa_ajukan">
</form>

<script>
function ajukanKembali(id, namaKendaraan) {
    if (confirm('Ajukan pengembalian ' + namaKendaraan + '?')) {
        document.getElementById('id_sewa_ajukan').value = id;
        document.getElementById('formAjukan').submit();
    }
}

function toggleSidebar() {
    const sidebar = document.getElementById('sidebarWrapper');
    const backdrop = document.getElementById('sidebarBackdrop');
    sidebar.classList.toggle('show');
    backdrop.classList.toggle('show');
}
</script>

<?php 
include 'includes/footer.php';
if (ob_get_level()) {
    ob_end_flush();
}
?>