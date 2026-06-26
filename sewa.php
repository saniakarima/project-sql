<?php
require_once 'config/database.php';
include 'includes/header.php';

if (!isAdmin()) {
    header("Location: dashboard.php");
    exit();
}

// Proses sew
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action == 'add') {
        $id_user = escape($_POST['id_user']);
        $id_kendaraan = escape($_POST['id_kendaraan']);
        $tanggal_mulai = escape($_POST['tanggal_mulai']);
        $tanggal_selesai = escape($_POST['tanggal_selesai']);
        $total_hari = escape($_POST['total_hari']);
        $total_biaya = escape($_POST['total_biaya']);
        
        $sql = "INSERT INTO sewa (id_user, id_kendaraan, tanggal_mulai, tanggal_selesai, total_hari, total_biaya) 
                VALUES ('$id_user', '$id_kendaraan', '$tanggal_mulai', '$tanggal_selesai', '$total_hari', '$total_biaya')";
        
        if (query($sql)) {
            // Update status kendaraan
            query("UPDATE kendaraan SET status = 'disewa' WHERE id_kendaraan = '$id_kendaraan'");
            $_SESSION['message'] = 'Sewa berhasil ditambahkan!';
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = 'Gagal menambahkan sewa!';
            $_SESSION['message_type'] = 'danger';
        }
        
    } elseif ($action == 'update_status') {
        $id_sewa = escape($_POST['id_sewa']);
        $status = escape($_POST['status']);
        
        $sql = "UPDATE sewa SET status = '$status' WHERE id_sewa = '$id_sewa'";
        if (query($sql)) {
            if ($status == 'selesai' || $status == 'batal') {
                // Update status kendaraan jadi tersedia
                $sewa_data = fetch(query("SELECT id_kendaraan FROM sewa WHERE id_sewa = '$id_sewa'"));
                query("UPDATE kendaraan SET status = 'tersedia' WHERE id_kendaraan = '{$sewa_data['id_kendaraan']}'");
            }
            $_SESSION['message'] = 'Status sewa berhasil diupdate!';
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = 'Gagal mengupdate status!';
            $_SESSION['message_type'] = 'danger';
        }
    }
    
    header("Location: sewa.php");
    exit();
}

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Filter
$filter = '';
if (isset($_GET['filter_status']) && $_GET['filter_status'] != '') {
    $filter .= " AND s.status = '" . escape($_GET['filter_status']) . "'";
}
if (isset($_GET['search']) && $_GET['search'] != '') {
    $search = escape($_GET['search']);
    $filter .= " AND (u.nama_lengkap LIKE '%$search%' OR k.merk LIKE '%$search%' OR k.model LIKE '%$search%')";
}

$total_data = fetch(query("SELECT COUNT(*) as total FROM sewa s 
                          JOIN users u ON s.id_user = u.id_user 
                          JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan 
                          WHERE 1=1 $filter"))['total'];
$total_pages = ceil($total_data / $limit);

$sql = "SELECT s.*, u.nama_lengkap, u.no_telepon, k.merk, k.model, k.plat_nomor 
        FROM sewa s 
        JOIN users u ON s.id_user = u.id_user 
        JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan 
        WHERE 1=1 $filter 
        ORDER BY s.created_at DESC 
        LIMIT $limit OFFSET $offset";
$sewa_list = query($sql);

// Ambil data untuk dropdown
$users = query("SELECT id_user, nama_lengkap FROM users WHERE role = 'customer' ORDER BY nama_lengkap");
$kendaraan = query("SELECT id_kendaraan, merk, model, plat_nomor, harga_sewa_per_hari FROM kendaraan WHERE status = 'tersedia' ORDER BY merk");
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2><i class="bi bi-clipboard"></i> Manajemen Sewa</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="bi bi-plus-circle"></i> Tambah Sewa
            </button>
        </div>
        
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type']; ?> alert-dismissible fade show">
                <?php echo $_SESSION['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
        <?php endif; ?>
        
        <!-- Filter -->
        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" action="" class="row g-3">
                    <div class="col-md-4">
                        <select name="filter_status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="pending" <?php echo (isset($_GET['filter_status']) && $_GET['filter_status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="disetujui" <?php echo (isset($_GET['filter_status']) && $_GET['filter_status'] == 'disetujui') ? 'selected' : ''; ?>>Disetujui</option>
                            <option value="selesai" <?php echo (isset($_GET['filter_status']) && $_GET['filter_status'] == 'selesai') ? 'selected' : ''; ?>>Selesai</option>
                            <option value="batal" <?php echo (isset($_GET['filter_status']) && $_GET['filter_status'] == 'batal') ? 'selected' : ''; ?>>Batal</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <input type="text" class="form-control" name="search" placeholder="Cari nama customer atau kendaraan..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Tabel Sewa -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Customer</th>
                                <th>Kendaraan</th>
                                <th>Plat</th>
                                <th>Tanggal Sewa</th>
                                <th>Total Hari</th>
                                <th>Total Biaya</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (numRows($sewa_list) > 0): ?>
                                <?php $no = $offset + 1; while($row = fetch($sewa_list)): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo $row['nama_lengkap']; ?></td>
                                        <td><?php echo $row['merk'] . ' ' . $row['model']; ?></td>
                                        <td><strong><?php echo $row['plat_nomor']; ?></strong></td>
                                        <td>
                                            <?php echo date('d/m/Y', strtotime($row['tanggal_mulai'])); ?>
                                            - <?php echo date('d/m/Y', strtotime($row['tanggal_selesai'])); ?>
                                        </td>
                                        <td><?php echo $row['total_hari']; ?> hari</td>
                                        <td><?php echo formatRupiah($row['total_biaya']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                echo $row['status'] == 'selesai' ? 'success' : 
                                                    ($row['status'] == 'pending' ? 'warning' : 
                                                    ($row['status'] == 'batal' ? 'danger' : 'info')); 
                                            ?>">
                                                <?php echo $row['status']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($row['status'] == 'pending'): ?>
                                                <button class="btn btn-sm btn-success" onclick="updateStatus(<?php echo $row['id_sewa']; ?>, 'disetujui')">
                                                    <i class="bi bi-check-circle"></i>
                                                </button>
                                                <button class="btn btn-sm btn-danger" onclick="updateStatus(<?php echo $row['id_sewa']; ?>, 'batal')">
                                                    <i class="bi bi-x-circle"></i>
                                                </button>
                                            <?php elseif ($row['status'] == 'disetujui'): ?>
                                                <button class="btn btn-sm btn-warning" onclick="updateStatus(<?php echo $row['id_sewa']; ?>, 'selesai')">
                                                    <i class="bi bi-check2-square"></i>
                                                </button>
                                                <button class="btn btn-sm btn-danger" onclick="updateStatus(<?php echo $row['id_sewa']; ?>, 'batal')">
                                                    <i class="bi bi-x-circle"></i>
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center">Tidak ada data sewa</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <nav>
                        <ul class="pagination justify-content-center">
                            <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $page - 1; ?>&<?php echo http_build_query($_GET); ?>">Previous</a>
                            </li>
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>&<?php echo http_build_query($_GET); ?>"><?php echo $i; ?></a>
                                </li>
                            <?php endfor; ?>
                            <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $page + 1; ?>&<?php echo http_build_query($_GET); ?>">Next</a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Sewa -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Tambah Sewa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="mb-3">
                        <label for="id_user" class="form-label">Customer</label>
                        <select name="id_user" class="form-select" required>
                            <option value="">Pilih Customer</option>
                            <?php while($user = fetch($users)): ?>
                                <option value="<?php echo $user['id_user']; ?>"><?php echo $user['nama_lengkap']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="id_kendaraan" class="form-label">Kendaraan</label>
                        <select name="id_kendaraan" class="form-select" id="id_kendaraan" required onchange="updateHarga()">
                            <option value="">Pilih Kendaraan</option>
                            <?php while($k = fetch($kendaraan)): ?>
                                <option value="<?php echo $k['id_kendaraan']; ?>" data-harga="<?php echo $k['harga_sewa_per_hari']; ?>">
                                    <?php echo $k['merk'] . ' ' . $k['model'] . ' - ' . $k['plat_nomor']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" class="form-control" id="tanggal_mulai" required onchange="hitungTotal()">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" class="form-control" id="tanggal_selesai" required onchange="hitungTotal()">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="total_hari" class="form-label">Total Hari</label>
                            <input type="number" name="total_hari" class="form-control" id="total_hari" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="total_biaya" class="form-label">Total Biaya</label>
                            <input type="number" name="total_biaya" class="form-control" id="total_biaya" readonly>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function updateHarga() {
    const select = document.getElementById('id_kendaraan');
    const selected = select.options[select.selectedIndex];
    if (selected && selected.dataset.harga) {
        window.hargaPerHari = parseFloat(selected.dataset.harga);
        hitungTotal();
    }
}

function hitungTotal() {
    const mulai = document.getElementById('tanggal_mulai').value;
    const selesai = document.getElementById('tanggal_selesai').value;
    
    if (mulai && selesai && window.hargaPerHari) {
        const start = new Date(mulai);
        const end = new Date(selesai);
        const diffTime = Math.abs(end - start);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
        
        if (diffDays > 0) {
            document.getElementById('total_hari').value = diffDays;
            document.getElementById('total_biaya').value = diffDays * window.hargaPerHari;
        }
    }
}

function updateStatus(id, status) {
    if (confirm('Apakah Anda yakin ingin mengubah status sewa ini?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="update_status">
            <input type="hidden" name="id_sewa" value="${id}">
            <input type="hidden" name="status" value="${status}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php include 'includes/footer.php'; ?>