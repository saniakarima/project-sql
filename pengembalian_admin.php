<?php
ob_start();
require_once 'config/database.php';
include 'includes/header.php';

// Cek apakah admin
if (!isAdmin()) {
    ob_end_clean();
    header("Location: dashboard_customer.php");
    exit();
}

$message = '';
$message_type = '';

// Proses verifikasi pengembalian oleh admin
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'verifikasi') {
        $id_sewa = escape($_POST['id_sewa']);
        $kondisi = escape($_POST['kondisi']);
        $catatan = escape($_POST['catatan']);
        
        // Ambil data sewa
        $sewa_data = fetch(query("SELECT id_kendaraan FROM sewa WHERE id_sewa = '$id_sewa'"));
        
        // Update status sewa menjadi selesai
        $sql = "UPDATE sewa SET status = 'selesai', updated_at = NOW() WHERE id_sewa = '$id_sewa'";
        if (query($sql)) {
            // Update status kendaraan menjadi tersedia
            query("UPDATE kendaraan SET status = 'tersedia' WHERE id_kendaraan = '{$sewa_data['id_kendaraan']}'");
            
            $_SESSION['message'] = 'Pengembalian berhasil diverifikasi! Kendaraan sudah tersedia kembali.';
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = 'Gagal verifikasi pengembalian: ' . mysqli_error($conn);
            $_SESSION['message_type'] = 'danger';
        }
        
        ob_end_clean();
        header("Location: pengembalian_admin.php");
        exit();
    }
}

// Ambil pengembalian yang diajukan customer (status = 'pengembalian')
$pengembalian_diajukan = query("
    SELECT s.*, u.nama_lengkap, u.email, u.no_telepon, u.alamat,
           k.merk, k.model, k.plat_nomor, k.gambar, k.tahun, k.warna
    FROM sewa s 
    JOIN users u ON s.id_user = u.id_user 
    JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan 
    WHERE s.status = 'pengembalian'
    ORDER BY s.updated_at ASC
");

// Ambil riwayat pengembalian yang sudah selesai
$riwayat_pengembalian = query("
    SELECT s.*, u.nama_lengkap, k.merk, k.model, k.plat_nomor
    FROM sewa s 
    JOIN users u ON s.id_user = u.id_user 
    JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan 
    WHERE s.status = 'selesai'
    ORDER BY s.updated_at DESC
    LIMIT 20
");
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-700"><i class="bi bi-arrow-return-left text-primary-custom"></i> Verifikasi Pengembalian</h2>
                <p class="text-muted">Verifikasi pengembalian kendaraan yang diajukan oleh customer.</p>
            </div>
        </div>
    </div>
</div>

<?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-<?php echo $_SESSION['message_type']; ?> alert-dismissible fade show">
        <i class="bi bi-<?php echo $_SESSION['message_type'] == 'success' ? 'check-circle' : 'exclamation-triangle'; ?>"></i>
        <?php echo $_SESSION['message']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
<?php endif; ?>

<!-- Pengembalian yang Diajukan Customer -->
<div class="card mb-4">
    <div class="card-header-modern">
        <h5>
            <i class="bi bi-clock-history text-primary-custom"></i> Pengembalian Diajukan Customer
        </h5>
        <span class="badge bg-primary-custom-soft"><?php echo numRows($pengembalian_diajukan); ?> Menunggu Verifikasi</span>
    </div>
    <div class="card-body">
        <?php if (numRows($pengembalian_diajukan) > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Customer</th>
                            <th>Kendaraan</th>
                            <th>Plat</th>
                            <th>Tanggal Sewa</th>
                            <th>Total Biaya</th>
                            <th>Tanggal Diajukan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while($row = fetch($pengembalian_diajukan)): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td>
                                    <strong><?php echo $row['nama_lengkap']; ?></strong><br>
                                    <small class="text-muted"><?php echo $row['email']; ?></small><br>
                                    <small><i class="bi bi-phone"></i> <?php echo $row['no_telepon']; ?></small>
                                </td>
                                <td>
                                    <strong><?php echo $row['merk'] . ' ' . $row['model']; ?></strong><br>
                                    <small class="text-muted">Tahun: <?php echo $row['tahun']; ?></small>
                                </td>
                                <td><strong><?php echo $row['plat_nomor']; ?></strong></td>
                                <td>
                                    <?php echo date('d/m/Y', strtotime($row['tanggal_mulai'])); ?>
                                    - <?php echo date('d/m/Y', strtotime($row['tanggal_selesai'])); ?>
                                    <br>
                                    <span class="badge bg-secondary"><?php echo $row['total_hari']; ?> hari</span>
                                </td>
                                <td><?php echo formatRupiah($row['total_biaya']); ?></td>
                                <td>
                                    <?php echo date('d/m/Y H:i', strtotime($row['updated_at'])); ?>
                                    <br>
                                    <span class="badge bg-warning text-dark mt-1">
                                        <i class="bi bi-clock"></i> Menunggu
                                    </span>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-success mb-1" onclick="openVerifikasi(<?php echo $row['id_sewa']; ?>, '<?php echo addslashes($row['merk'] . ' ' . $row['model']); ?>', '<?php echo addslashes($row['nama_lengkap']); ?>')">
                                        <i class="bi bi-check-circle"></i> Verifikasi
                                    </button>
                                    <button type="button" class="btn btn-sm btn-info mb-1" onclick="detailSewa(<?php echo $row['id_sewa']; ?>)">
                                        <i class="bi bi-eye"></i> Detail
                                    </button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-success text-center py-5" style="background-color: rgba(52, 211, 153, 0.05) !important; border: 1px solid rgba(52, 211, 153, 0.15) !important;">
                <i class="bi bi-check-circle text-success" style="font-size: 3rem;"></i>
                <h5 class="mt-3 text-success">Tidak ada pengembalian yang menunggu verifikasi.</h5>
                <p class="text-muted mb-0">Semua kendaraan saat ini sudah dikembalikan dengan tertib.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Riwayat Pengembalian -->
<div class="card">
    <div class="card-header-modern">
        <h5>
            <i class="bi bi-check-circle-fill text-success"></i> Riwayat Pengembalian Selesai
        </h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>Kendaraan</th>
                        <th>Plat</th>
                        <th>Durasi</th>
                        <th>Total Biaya</th>
                        <th>Tanggal Selesai</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (numRows($riwayat_pengembalian) > 0): ?>
                        <?php $no = 1; while($row = fetch($riwayat_pengembalian)): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><strong><?php echo $row['nama_lengkap']; ?></strong></td>
                                <td><?php echo $row['merk'] . ' ' . $row['model']; ?></td>
                                <td><strong><?php echo $row['plat_nomor']; ?></strong></td>
                                <td><?php echo $row['total_hari']; ?> hari</td>
                                <td><?php echo formatRupiah($row['total_biaya']); ?></td>
                                <td>
                                    <?php if ($row['updated_at']): ?>
                                        <?php echo date('d/m/Y H:i', strtotime($row['updated_at'])); ?>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle"></i> SELESAI
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada riwayat pengembalian</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Verifikasi -->
<div class="modal fade" id="verifikasiModal" tabindex="-1" aria-labelledby="verifikasiModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" id="formVerifikasi">
                <div class="modal-header">
                    <h5 class="modal-title" id="verifikasiModalLabel">
                        <i class="bi bi-check-circle text-success"></i> Verifikasi Pengembalian
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="verifikasi">
                    <input type="hidden" name="id_sewa" id="verifikasi_id_sewa" value="">
                    
                    <div class="alert alert-info" id="verifikasi_info_alert">
                        <i class="bi bi-info-circle"></i>
                        <span id="verifikasi_info">Konfirmasi pengembalian kendaraan</span>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Kondisi Kendaraan</label>
                        <select name="kondisi" class="form-select" required>
                            <option value="baik">Baik</option>
                            <option value="rusak_ringan">Rusak Ringan</option>
                            <option value="rusak_berat">Rusak Berat</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Catatan (Opsional)</label>
                        <textarea name="catatan" class="form-control" rows="2" placeholder="Tambahkan catatan jika ada kerusakan..."></textarea>
                    </div>
                    
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle text-warning"></i>
                        <small>Setelah diverifikasi, status kendaraan akan berubah menjadi <strong>TERSEDIA</strong> dan status sewa menjadi <strong>SELESAI</strong>.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-modern" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-modern">
                        <i class="bi bi-check-circle"></i> Konfirmasi Kembali
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailModalLabel">
                    <i class="bi bi-info-circle text-primary-custom"></i> Detail Sewa
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="detailContent">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary-custom" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-modern" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function openVerifikasi(id, namaKendaraan, namaCustomer) {
    // Set value ke hidden input
    document.getElementById('verifikasi_id_sewa').value = id;
    document.getElementById('verifikasi_info').innerHTML = 
        'Verifikasi pengembalian <strong>' + namaKendaraan + '</strong> oleh <strong>' + namaCustomer + '</strong>';
    
    // Buka modal menggunakan Bootstrap 5
    var myModal = new bootstrap.Modal(document.getElementById('verifikasiModal'));
    myModal.show();
}

function detailSewa(id) {
    // Buka modal detail
    var myModal = new bootstrap.Modal(document.getElementById('detailModal'));
    myModal.show();
    
    // Load content via AJAX
    document.getElementById('detailContent').innerHTML = 
        '<div class="text-center py-4"><div class="spinner-border text-primary-custom" role="status"><span class="visually-hidden">Loading...</span></div></div>';
    
    $.get('ajax/detail_sewa.php?id=' + id, function(data) {
        document.getElementById('detailContent').innerHTML = data;
    });
}

// Pastikan modal bisa ditutup dengan tombol
document.addEventListener('DOMContentLoaded', function() {
    // Inisialisasi semua modal
    var modals = document.querySelectorAll('.modal');
    modals.forEach(function(modal) {
        var modalInstance = new bootstrap.Modal(modal);
    });
});
</script>

<?php 
include 'includes/footer.php';
if (ob_get_level()) {
    ob_end_flush();
}
?>