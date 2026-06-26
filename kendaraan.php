<?php
// Mulai session di awal
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config/database.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: dashboard_customer.php");
    exit();
}

// Proses tambah/edit/hapus
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        
        if ($action == 'add') {
            $jenis = escape($_POST['jenis']);
            $merk = escape($_POST['merk']);
            $model = escape($_POST['model']);
            $plat_nomor = escape($_POST['plat_nomor']);
            $tahun = escape($_POST['tahun']);
            $warna = escape($_POST['warna']);
            $harga_sewa_per_hari = escape($_POST['harga_sewa_per_hari']);
            $deskripsi = escape($_POST['deskripsi']);
            
            // Upload gambar
            $gambar = '';
            if ($_FILES['gambar']['error'] == 0) {
                $target_dir = "uploads/";
                if (!file_exists($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }
                $gambar = time() . '_' . basename($_FILES['gambar']['name']);
                move_uploaded_file($_FILES['gambar']['tmp_name'], $target_dir . $gambar);
            }
            
            $sql = "INSERT INTO kendaraan (jenis, merk, model, plat_nomor, tahun, warna, harga_sewa_per_hari, deskripsi, gambar) 
                    VALUES ('$jenis', '$merk', '$model', '$plat_nomor', '$tahun', '$warna', '$harga_sewa_per_hari', '$deskripsi', '$gambar')";
            
            if (query($sql)) {
                $_SESSION['message'] = 'Kendaraan berhasil ditambahkan!';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = 'Gagal menambahkan kendaraan: ' . mysqli_error($GLOBALS['conn']);
                $_SESSION['message_type'] = 'danger';
            }
            
        } elseif ($action == 'edit') {
            $id = escape($_POST['id_kendaraan']);
            $jenis = escape($_POST['jenis']);
            $merk = escape($_POST['merk']);
            $model = escape($_POST['model']);
            $plat_nomor = escape($_POST['plat_nomor']);
            $tahun = escape($_POST['tahun']);
            $warna = escape($_POST['warna']);
            $harga_sewa_per_hari = escape($_POST['harga_sewa_per_hari']);
            $status = escape($_POST['status']);
            $deskripsi = escape($_POST['deskripsi']);
            
            // Upload gambar baru jika ada
            $gambar_query = '';
            if ($_FILES['gambar']['error'] == 0) {
                $target_dir = "uploads/";
                if (!file_exists($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }
                $gambar = time() . '_' . basename($_FILES['gambar']['name']);
                move_uploaded_file($_FILES['gambar']['tmp_name'], $target_dir . $gambar);
                $gambar_query = ", gambar = '$gambar'";
            }
            
            $sql = "UPDATE kendaraan SET 
                    jenis = '$jenis', 
                    merk = '$merk', 
                    model = '$model', 
                    plat_nomor = '$plat_nomor', 
                    tahun = '$tahun', 
                    warna = '$warna', 
                    harga_sewa_per_hari = '$harga_sewa_per_hari', 
                    status = '$status', 
                    deskripsi = '$deskripsi' 
                    $gambar_query 
                    WHERE id_kendaraan = '$id'";
            
            if (query($sql)) {
                $_SESSION['message'] = 'Kendaraan berhasil diupdate!';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = 'Gagal mengupdate kendaraan: ' . mysqli_error($GLOBALS['conn']);
                $_SESSION['message_type'] = 'danger';
            }
            
        } elseif ($action == 'delete') {
            $id = escape($_POST['id_kendaraan']);
            
            // Hapus gambar
            $data = fetch(query("SELECT gambar FROM kendaraan WHERE id_kendaraan = '$id'"));
            if ($data && $data['gambar']) {
                if (file_exists("uploads/" . $data['gambar'])) {
                    unlink("uploads/" . $data['gambar']);
                }
            }
            
            $sql = "DELETE FROM kendaraan WHERE id_kendaraan = '$id'";
            if (query($sql)) {
                $_SESSION['message'] = 'Kendaraan berhasil dihapus!';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = 'Gagal menghapus kendaraan: ' . mysqli_error($GLOBALS['conn']);
                $_SESSION['message_type'] = 'danger';
            }
        }
        
        header("Location: kendaraan.php");
        exit();
    }
}

include 'includes/header.php';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 8; // Menggunakan kelipatan 4 untuk layout grid produk
$offset = ($page - 1) * $limit;

// Filter
$filter = '';
if (isset($_GET['filter_jenis']) && $_GET['filter_jenis'] != '') {
    $filter .= " AND jenis = '" . escape($_GET['filter_jenis']) . "'";
}
if (isset($_GET['filter_status']) && $_GET['filter_status'] != '') {
    $filter .= " AND status = '" . escape($_GET['filter_status']) . "'";
}
if (isset($_GET['search']) && $_GET['search'] != '') {
    $search = escape($_GET['search']);
    $filter .= " AND (merk LIKE '%$search%' OR model LIKE '%$search%' OR plat_nomor LIKE '%$search%')";
}

// Cek total data
$total_query = "SELECT COUNT(*) as total FROM kendaraan WHERE 1=1 $filter";
$total_result = query($total_query);

// Cek apakah query berhasil
if ($total_result) {
    $total_data = fetch($total_result)['total'];
} else {
    $total_data = 0;
    echo "Error query total: " . mysqli_error($GLOBALS['conn']);
}

$total_pages = $total_data > 0 ? ceil($total_data / $limit) : 1;

// Ambil data kendaraan
$sql = "SELECT * FROM kendaraan WHERE 1=1 $filter ORDER BY id_kendaraan DESC LIMIT $limit OFFSET $offset";
$kendaraan = query($sql);

// Cek apakah query berhasil
if (!$kendaraan) {
    echo "Error query kendaraan: " . mysqli_error($GLOBALS['conn']);
    $kendaraan = null;
}
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-700"><i class="bi bi-car-front text-primary-custom"></i> Kelola Kendaraan</h2>
                <p class="text-muted">Kelola semua data kendaraan yang tersedia untuk disewa.</p>
            </div>
            <button class="btn btn-primary btn-modern" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="bi bi-plus-circle"></i> Tambah Kendaraan
            </button>
        </div>
        
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type']; ?> alert-dismissible fade show">
                <?php echo $_SESSION['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
        <?php endif; ?>
        
        <!-- Filter Box -->
        <div class="card-modern mb-4">
            <div class="card-body-modern">
                <form method="GET" action="" class="row g-3">
                    <div class="col-md-3">
                        <select name="filter_jenis" class="filter-select">
                            <option value="">Semua Jenis</option>
                            <option value="mobil" <?php echo (isset($_GET['filter_jenis']) && $_GET['filter_jenis'] == 'mobil') ? 'selected' : ''; ?>>Mobil</option>
                            <option value="motor" <?php echo (isset($_GET['filter_jenis']) && $_GET['filter_jenis'] == 'motor') ? 'selected' : ''; ?>>Motor</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="filter_status" class="filter-select">
                            <option value="">Semua Status</option>
                            <option value="tersedia" <?php echo (isset($_GET['filter_status']) && $_GET['filter_status'] == 'tersedia') ? 'selected' : ''; ?>>Tersedia</option>
                            <option value="disewa" <?php echo (isset($_GET['filter_status']) && $_GET['filter_status'] == 'disewa') ? 'selected' : ''; ?>>Disewa</option>
                            <option value="maintenance" <?php echo (isset($_GET['filter_status']) && $_GET['filter_status'] == 'maintenance') ? 'selected' : ''; ?>>Maintenance</option>
                        </select>
                    </div>
                    <div class="col-md-4">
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
        
        <!-- Grid Kendaraan E-Commerce / Online Shop Style -->
        <div class="vehicle-grid mb-4">
            <div class="row g-4">
                <?php if ($kendaraan && numRows($kendaraan) > 0): ?>
                    <?php while($row = fetch($kendaraan)): ?>
                        <div class="col-sm-6 col-md-6 col-lg-4 col-xl-3">
                            <div class="vehicle-card-shop">
                                <div class="card-img-wrap">
                                    <?php if ($row['gambar']): ?>
                                        <img src="uploads/<?php echo $row['gambar']; ?>" alt="<?php echo $row['merk'] . ' ' . $row['model']; ?>">
                                    <?php else: ?>
                                        <div class="no-img-placeholder">
                                            <i class="bi bi-car-front"></i>
                                        </div>
                                    <?php endif; ?>
                                    <span class="badge-status-floating <?php 
                                        echo $row['status'] == 'tersedia' ? 'success' : 
                                            ($row['status'] == 'disewa' ? 'warning' : 'danger'); 
                                    ?>">
                                        <?php echo strtoupper($row['status']); ?>
                                    </span>
                                </div>
                                <div class="card-info-wrap">
                                    <span class="v-type-badge"><?php echo strtoupper($row['jenis']); ?></span>
                                    <h4 class="v-title"><?php echo $row['merk'] . ' ' . $row['model']; ?></h4>
                                    
                                    <!-- Desain Plat Nomor -->
                                    <div class="v-plat-wrap">
                                        <span class="v-plat"><?php echo $row['plat_nomor']; ?></span>
                                    </div>

                                    <div class="v-price-wrap">
                                        <span class="v-price-label">Harga Sewa:</span>
                                        <span class="v-price"><?php echo formatRupiah($row['harga_sewa_per_hari']); ?><small>/hari</small></span>
                                    </div>
                                </div>
                                <div class="card-actions-wrap">
                                    <button class="btn btn-edit-shop" onclick="editKendaraan(<?php echo $row['id_kendaraan']; ?>)">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
                                    <button class="btn btn-delete-shop" onclick="deleteKendaraan(<?php echo $row['id_kendaraan']; ?>)">
                                        <i class="bi bi-trash-fill"></i> Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                        <p class="mt-3 text-muted">Tidak ada data kendaraan. Silakan tambahkan kendaraan baru.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <div class="pagination-modern">
                <div class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $page - 1; ?>&<?php echo http_build_query($_GET); ?>">«</a>
                </div>
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <div class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?>&<?php echo http_build_query($_GET); ?>"><?php echo $i; ?></a>
                    </div>
                <?php endfor; ?>
                <div class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $page + 1; ?>&<?php echo http_build_query($_GET); ?>">»</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle text-primary-custom"></i> Tambah Kendaraan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jenis" class="form-label">Jenis</label>
                                <select name="jenis" class="form-select" required>
                                    <option value="mobil">Mobil</option>
                                    <option value="motor">Motor</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="merk" class="form-label">Merk</label>
                                <input type="text" name="merk" class="form-control" placeholder="Contoh: Toyota" required>
                            </div>
                            <div class="mb-3">
                                <label for="model" class="form-label">Model</label>
                                <input type="text" name="model" class="form-control" placeholder="Contoh: Avanza" required>
                            </div>
                            <div class="mb-3">
                                <label for="plat_nomor" class="form-label">Plat Nomor</label>
                                <input type="text" name="plat_nomor" class="form-control" placeholder="Contoh: B 1234 ABC" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tahun" class="form-label">Tahun</label>
                                <input type="number" name="tahun" class="form-control" min="2000" max="<?php echo date('Y'); ?>" placeholder="Contoh: 2022" required>
                            </div>
                            <div class="mb-3">
                                <label for="warna" class="form-label">Warna</label>
                                <input type="text" name="warna" class="form-control" placeholder="Contoh: Hitam" required>
                            </div>
                            <div class="mb-3">
                                <label for="harga_sewa_per_hari" class="form-label">Harga Sewa/Hari</label>
                                <input type="number" name="harga_sewa_per_hari" class="form-control" placeholder="Contoh: 300000" required>
                            </div>
                            <div class="mb-3">
                                <label for="gambar" class="form-label">Gambar</label>
                                <input type="file" name="gambar" class="form-control" accept="image/*">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="2" placeholder="Masukkan deskripsi kendaraan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-modern" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-modern">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil text-primary-custom"></i> Edit Kendaraan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="editContent">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary-custom" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-modern" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-modern">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function editKendaraan(id) {
    $('#editModal').modal('show');
    $('#editContent').html('<div class="text-center py-4"><div class="spinner-border text-primary-custom" role="status"><span class="visually-hidden">Loading...</span></div></div>');
    $.get('ajax/kendaraan_edit.php?id=' + id, function(data) {
        $('#editContent').html(data);
    });
}

function deleteKendaraan(id) {
    if (confirm('Apakah Anda yakin ingin menghapus kendaraan ini?')) {
        $.post('kendaraan.php', { action: 'delete', id_kendaraan: id }, function() {
            location.reload();
        });
    }
}

function toggleSidebar() {
    const sidebar = document.getElementById('sidebarWrapper');
    const backdrop = document.getElementById('sidebarBackdrop');
    sidebar.classList.toggle('show');
    backdrop.classList.toggle('show');
}
</script>

<?php include 'includes/footer.php'; ?>