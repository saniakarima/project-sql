<?php
require_once 'config/database.php';
include 'includes/header.php';

if (!isCustomer()) {
    header("Location: dashboard_admin.php");
    exit();
}

$id_user = $_SESSION['user_id'];
$message = '';
$message_type = '';

// Proses ajukan sewa
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $id_kendaraan = escape($_POST['id_kendaraan']);
        $tanggal_mulai = escape($_POST['tanggal_mulai']);
        $tanggal_selesai = escape($_POST['tanggal_selesai']);
        $total_hari = escape($_POST['total_hari']);
        $total_biaya = escape($_POST['total_biaya']);
        
        // Cek ketersediaan kendaraan
        $cek = query("SELECT status FROM kendaraan WHERE id_kendaraan = '$id_kendaraan'");
        $status = fetch($cek);
        
        if ($status['status'] == 'tersedia') {
            $sql = "INSERT INTO sewa (id_user, id_kendaraan, tanggal_mulai, tanggal_selesai, total_hari, total_biaya, status) 
                    VALUES ('$id_user', '$id_kendaraan', '$tanggal_mulai', '$tanggal_selesai', '$total_hari', '$total_biaya', 'pending')";
            
            if (query($sql)) {
                $_SESSION['message'] = 'Sewa berhasil diajukan! Silakan lakukan pembayaran.';
                $_SESSION['message_type'] = 'success';
                header("Location: sewa_customer.php");
                exit();
            } else {
                $message = 'Gagal mengajukan sewa: ' . mysqli_error($conn);
                $message_type = 'danger';
            }
        } else {
            $message = 'Kendaraan sudah tidak tersedia!';
            $message_type = 'danger';
        }
    }
}

$selected_kendaraan = isset($_GET['kendaraan']) ? $_GET['kendaraan'] : '';
$kendaraan_data = null;
if ($selected_kendaraan) {
    $kendaraan_data = fetch(query("SELECT * FROM kendaraan WHERE id_kendaraan = '$selected_kendaraan' AND status = 'tersedia'"));
}

$kendaraan_tersedia = query("SELECT * FROM kendaraan WHERE status = 'tersedia' ORDER BY merk");
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-700"><i class="bi bi-cart-plus text-primary"></i> Sewa Kendaraan</h2>
                <p class="text-muted">Isi form di bawah untuk mengajukan sewa kendaraan.</p>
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

<?php if ($message): ?>
    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show">
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5><i class="bi bi-pencil text-primary"></i> Form Sewa</h5>
                <span class="badge bg-primary-custom">Step 1-4</span>
            </div>
            <div class="card-body-modern">
                <!-- Progress Steps -->
                <div class="d-flex justify-content-between mb-4">
                    <div class="text-center" style="flex: 1;">
                        <div class="bg-primary-custom text-white rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 32px; height: 32px; font-size: 14px; font-weight: 700;">1</div>
                        <small class="text-primary fw-600">Pilih</small>
                    </div>
                    <div class="text-center" style="flex: 1; position: relative;">
                        <div class="bg-primary-custom text-white rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 32px; height: 32px; font-size: 14px; font-weight: 700;">2</div>
                        <small class="text-primary fw-600">Tanggal</small>
                    </div>
                    <div class="text-center" style="flex: 1;">
                        <div class="bg-primary-custom text-white rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 32px; height: 32px; font-size: 14px; font-weight: 700;">3</div>
                        <small class="text-primary fw-600">Konfirmasi</small>
                    </div>
                    <div class="text-center" style="flex: 1;">
                        <div class="bg-primary-custom text-white rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 32px; height: 32px; font-size: 14px; font-weight: 700;">4</div>
                        <small class="text-primary fw-600">Bayar</small>
                    </div>
                </div>
                
                <form method="POST" onsubmit="return validateForm()">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="mb-3">
                        <label for="id_kendaraan" class="fw-600 mb-1">Pilih Kendaraan</label>
                        <select name="id_kendaraan" id="id_kendaraan" class="form-select filter-select" required onchange="updateHarga()">
                            <option value="">-- Pilih Kendaraan --</option>
                            <?php 
                            mysqli_data_seek($kendaraan_tersedia, 0);
                            while($k = fetch($kendaraan_tersedia)): 
                            ?>
                                <option value="<?php echo $k['id_kendaraan']; ?>" 
                                        data-harga="<?php echo $k['harga_sewa_per_hari']; ?>"
                                        <?php echo ($selected_kendaraan && $selected_kendaraan == $k['id_kendaraan']) ? 'selected' : ''; ?>>
                                    <?php echo $k['merk'] . ' ' . $k['model']; ?> 
                                    (<?php echo formatRupiah($k['harga_sewa_per_hari']); ?>/hari)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_mulai" class="fw-600 mb-1">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control search-input" required onchange="hitungTotal()" min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_selesai" class="fw-600 mb-1">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control search-input" required onchange="hitungTotal()" min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="total_hari" class="fw-600 mb-1">Total Hari</label>
                            <input type="number" name="total_hari" id="total_hari" class="form-control bg-light" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="total_biaya" class="fw-600 mb-1">Total Biaya</label>
                            <div class="input-group">
                                <span class="input-group-text bg-primary-custom text-white">Rp</span>
                                <input type="text" name="total_biaya_display" id="total_biaya_display" class="form-control bg-light" readonly style="font-weight: 700; color: var(--primary);">
                            </div>
                            <input type="hidden" name="total_biaya" id="total_biaya" value="">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-success btn-modern w-100 mt-2" style="padding: 14px;">
                        <i class="bi bi-check-circle"></i> Ajukan Sewa
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-5">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5><i class="bi bi-info-circle text-info"></i> Informasi</h5>
            </div>
            <div class="card-body-modern">
                <h6 class="fw-700"><i class="bi bi-clipboard"></i> Cara Sewa:</h6>
                <ol class="mb-3">
                    <li>Pilih kendaraan yang tersedia</li>
                    <li>Tentukan tanggal mulai dan selesai</li>
                    <li>Klik "Ajukan Sewa"</li>
                    <li>Lakukan pembayaran di menu Pembayaran</li>
                </ol>
                <hr>
                <h6 class="fw-700"><i class="bi bi-shield-check"></i> Ketentuan:</h6>
                <ul>
                    <li>Minimal sewa 1 hari</li>
                    <li>Pembayaran setelah ajukan sewa</li>
                    <li>Sewa aktif setelah admin setuju</li>
                </ul>
                <hr>
                <div class="bg-light rounded-12 p-3">
                    <small class="text-muted">
                        <i class="bi bi-headset"></i> Butuh bantuan? Hubungi CS kami
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let hargaPerHari = 0;

function updateHarga() {
    const select = document.getElementById('id_kendaraan');
    const selected = select.options[select.selectedIndex];
    if (selected && selected.dataset.harga) {
        hargaPerHari = parseFloat(selected.dataset.harga);
        hitungTotal();
    } else {
        hargaPerHari = 0;
        document.getElementById('total_hari').value = '';
        document.getElementById('total_biaya_display').value = '';
        document.getElementById('total_biaya').value = '';
    }
}

function hitungTotal() {
    const mulai = document.getElementById('tanggal_mulai').value;
    const selesai = document.getElementById('tanggal_selesai').value;
    
    if (mulai && selesai && hargaPerHari > 0) {
        const start = new Date(mulai);
        const end = new Date(selesai);
        const diffTime = Math.abs(end - start);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
        
        if (diffDays > 0) {
            document.getElementById('total_hari').value = diffDays;
            const total = diffDays * hargaPerHari;
            document.getElementById('total_biaya_display').value = total.toLocaleString('id-ID');
            document.getElementById('total_biaya').value = total;
        }
    }
}

function validateForm() {
    const kendaraan = document.getElementById('id_kendaraan').value;
    const mulai = document.getElementById('tanggal_mulai').value;
    const selesai = document.getElementById('tanggal_selesai').value;
    const totalBiaya = document.getElementById('total_biaya').value;
    
    if (!kendaraan) {
        alert('Silakan pilih kendaraan!');
        return false;
    }
    if (!mulai || !selesai) {
        alert('Silakan pilih tanggal mulai dan selesai!');
        return false;
    }
    if (!totalBiaya || totalBiaya <= 0) {
        alert('Total biaya tidak valid!');
        return false;
    }
    return confirm('Konfirmasi sewa dengan total Rp ' + document.getElementById('total_biaya_display').value + '?');
}

document.addEventListener('DOMContentLoaded', function() {
    <?php if ($selected_kendaraan && $kendaraan_data): ?>
        hargaPerHari = <?php echo $kendaraan_data['harga_sewa_per_hari']; ?>;
        hitungTotal();
    <?php endif; ?>
});

function toggleSidebar() {
    const sidebar = document.getElementById('sidebarWrapper');
    const backdrop = document.getElementById('sidebarBackdrop');
    sidebar.classList.toggle('show');
    backdrop.classList.toggle('show');
}
</script>

<?php include 'includes/footer.php'; ?>