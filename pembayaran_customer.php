<?php
require_once 'config/database.php';
include 'includes/header.php';

if (!isCustomer()) {
    header("Location: dashboard_admin.php");
    exit();
}

$id_user = $_SESSION['user_id'];

// Proses pembayaran
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $id_sewa = escape($_POST['id_sewa']);
        $metode_pembayaran = escape($_POST['metode_pembayaran']);
        $jumlah = escape($_POST['jumlah']);
        
        $bukti = '';
        if ($_FILES['bukti_pembayaran']['error'] == 0) {
            $target_dir = "uploads/bukti/";
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            $bukti = time() . '_' . basename($_FILES['bukti_pembayaran']['name']);
            move_uploaded_file($_FILES['bukti_pembayaran']['tmp_name'], $target_dir . $bukti);
        }
        
        $sql = "INSERT INTO pembayaran (id_sewa, metode_pembayaran, jumlah, bukti_pembayaran, status) 
                VALUES ('$id_sewa', '$metode_pembayaran', '$jumlah', '$bukti', 'pending')";
        
        if (query($sql)) {
            $_SESSION['message'] = 'Pembayaran berhasil dikirim! Menunggu konfirmasi admin.';
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = 'Gagal mengirim pembayaran!';
            $_SESSION['message_type'] = 'danger';
        }
        header("Location: pembayaran_customer.php");
        exit();
    }
}

$pembayaran = query("
    SELECT p.*, s.id_sewa, k.merk, k.model, k.plat_nomor 
    FROM pembayaran p 
    JOIN sewa s ON p.id_sewa = s.id_sewa 
    JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan 
    WHERE s.id_user = '$id_user' 
    ORDER BY p.created_at DESC
");

$sewa_untuk_dibayar = query("
    SELECT s.id_sewa, k.merk, k.model, k.plat_nomor, s.total_biaya, 
           s.tanggal_mulai, s.tanggal_selesai, s.total_hari
    FROM sewa s 
    JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan 
    WHERE s.id_user = '$id_user' 
    AND s.status = 'disetujui' 
    AND NOT EXISTS (
        SELECT 1 FROM pembayaran p 
        WHERE p.id_sewa = s.id_sewa 
        AND p.status = 'lunas'
    )
    ORDER BY s.created_at DESC
");
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-700"><i class="bi bi-credit-card text-primary"></i> Pembayaran Saya</h2>
                <p class="text-muted">Lakukan pembayaran untuk sewa yang sudah disetujui admin.</p>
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

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5><i class="bi bi-plus-circle text-primary"></i> Bayar Sewa</h5>
                <span class="badge bg-primary-custom">Invoice</span>
            </div>
            <div class="card-body-modern">
                <?php if (numRows($sewa_untuk_dibayar) > 0): ?>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="add">
                        
                        <div class="mb-3">
                            <label for="id_sewa" class="fw-600 mb-1">Pilih Sewa yang Akan Dibayar</label>
                            <select name="id_sewa" id="id_sewa" class="form-select filter-select" required onchange="updateJumlah()">
                                <option value="">-- Pilih Sewa --</option>
                                <?php while($s = fetch($sewa_untuk_dibayar)): ?>
                                    <option value="<?php echo $s['id_sewa']; ?>" 
                                            data-jumlah="<?php echo $s['total_biaya']; ?>">
                                        <?php echo $s['merk'] . ' ' . $s['model']; ?> - 
                                        <?php echo date('d/m/Y', strtotime($s['tanggal_mulai'])); ?> s/d 
                                        <?php echo date('d/m/Y', strtotime($s['tanggal_selesai'])); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="metode_pembayaran" class="fw-600 mb-1">Metode Pembayaran</label>
                                <select name="metode_pembayaran" class="form-select filter-select" required>
                                    <option value="tunai">Tunai</option>
                                    <option value="transfer">Transfer Bank</option>
                                    <option value="e-wallet">E-Wallet</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="jumlah" class="fw-600 mb-1">Jumlah yang Harus Dibayar</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-primary-custom text-white">Rp</span>
                                    <input type="text" name="jumlah_display" id="jumlah_display" class="form-control bg-light" readonly style="font-weight: 700; color: var(--primary);">
                                </div>
                                <input type="hidden" name="jumlah" id="jumlah" value="">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="bukti_pembayaran" class="fw-600 mb-1">Upload Bukti Pembayaran</label>
                            <input type="file" name="bukti_pembayaran" class="form-control" accept="image/*" required>
                            <small class="text-muted">Upload foto bukti transfer/struk pembayaran</small>
                        </div>
                        
                        <button type="submit" class="btn btn-success btn-modern w-100" style="padding: 14px;">
                            <i class="bi bi-check-circle"></i> Kirim Pembayaran
                        </button>
                    </form>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> 
                        <?php
                        $sewa_pending = fetch(query("
                            SELECT COUNT(*) as total FROM sewa 
                            WHERE id_user = '$id_user' AND status = 'pending'
                        "))['total'];
                        
                        if ($sewa_pending > 0) {
                            echo 'Anda memiliki sewa yang masih menunggu persetujuan admin.';
                        } else {
                            echo 'Tidak ada sewa yang perlu dibayar. Silakan ajukan sewa terlebih dahulu.';
                        }
                        ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-lg-5">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5><i class="bi bi-clock-history text-info"></i> Riwayat Pembayaran</h5>
            </div>
            <div class="card-body-modern" style="max-height: 400px; overflow-y: auto;">
                <?php if (numRows($pembayaran) > 0): ?>
                    <?php while($row = fetch($pembayaran)): ?>
                        <div class="border-bottom pb-3 mb-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <strong><?php echo $row['merk'] . ' ' . $row['model']; ?></strong>
                                    <br>
                                    <small class="text-muted"><?php echo $row['plat_nomor']; ?></small>
                                </div>
                                <span class="badge-status <?php 
                                    echo $row['status'] == 'lunas' ? 'success' : 
                                        ($row['status'] == 'pending' ? 'warning' : 'danger'); 
                                ?>">
                                    <?php echo strtoupper($row['status']); ?>
                                </span>
                            </div>
                            <div class="mt-1">
                                <small>
                                    Jumlah: <strong><?php echo formatRupiah($row['jumlah']); ?></strong><br>
                                    Metode: <?php echo ucfirst($row['metode_pembayaran']); ?>
                                </small>
                            </div>
                            <?php if ($row['bukti_pembayaran']): ?>
                                <a href="uploads/bukti/<?php echo $row['bukti_pembayaran']; ?>" target="_blank" class="btn btn-sm btn-outline-info mt-1">
                                    <i class="bi bi-eye"></i> Lihat Bukti
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-center text-muted py-4">Belum ada riwayat pembayaran</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Info Pembayaran -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card-modern border border-warning">
            <div class="card-header-modern bg-warning bg-opacity-10">
                <h5 class="text-warning"><i class="bi bi-info-circle"></i> Informasi Pembayaran</h5>
            </div>
            <div class="card-body-modern">
                <div class="row">
                    <div class="col-md-4">
                        <h6 class="fw-700"><i class="bi bi-bank"></i> Transfer Bank</h6>
                        <ul class="list-unstyled">
                            <li>BCA: 1234567890</li>
                            <li>BNI: 9876543210</li>
                            <li>Mandiri: 5678901234</li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <h6 class="fw-700"><i class="bi bi-wallet"></i> E-Wallet</h6>
                        <ul class="list-unstyled">
                            <li>OVO: 081234567890</li>
                            <li>Gopay: 081234567890</li>
                            <li>DANA: 081234567890</li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <h6 class="fw-700"><i class="bi bi-clock"></i> Proses</h6>
                        <ol class="small">
                            <li>Ajukan sewa</li>
                            <li>Tunggu admin setuju</li>
                            <li>Bayar & upload bukti</li>
                            <li>Tunggu konfirmasi</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateJumlah() {
    const select = document.getElementById('id_sewa');
    const selected = select.options[select.selectedIndex];
    const jumlahDisplay = document.getElementById('jumlah_display');
    const jumlahHidden = document.getElementById('jumlah');
    
    if (selected && selected.dataset.jumlah) {
        const jumlah = parseFloat(selected.dataset.jumlah);
        jumlahDisplay.value = jumlah.toLocaleString('id-ID');
        jumlahHidden.value = jumlah;
    } else {
        jumlahDisplay.value = '';
        jumlahHidden.value = '';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    updateJumlah();
});

function toggleSidebar() {
    const sidebar = document.getElementById('sidebarWrapper');
    const backdrop = document.getElementById('sidebarBackdrop');
    sidebar.classList.toggle('show');
    backdrop.classList.toggle('show');
}
</script>

<?php include 'includes/footer.php'; ?>