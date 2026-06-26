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

// Proses update status pembayaran
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if ($action == 'update_status') {
        $id_pembayaran = escape($_POST['id_pembayaran']);
        $status = escape($_POST['status']);
        
        // Ambil data pembayaran
        $pembayaran_data = fetch(query("SELECT id_sewa FROM pembayaran WHERE id_pembayaran = '$id_pembayaran'"));
        
        $sql = "UPDATE pembayaran SET status = '$status', tanggal_pembayaran = NOW() WHERE id_pembayaran = '$id_pembayaran'";
        if (query($sql)) {
            if ($status == 'lunas') {
                // Update status sewa menjadi disetujui (jika belum)
                $sewa = fetch(query("SELECT status FROM sewa WHERE id_sewa = '{$pembayaran_data['id_sewa']}'"));
                if ($sewa['status'] == 'pending') {
                    query("UPDATE sewa SET status = 'disetujui' WHERE id_sewa = '{$pembayaran_data['id_sewa']}'");
                }
                
                // Update status kendaraan menjadi disewa
                $sewa_kendaraan = fetch(query("SELECT id_kendaraan FROM sewa WHERE id_sewa = '{$pembayaran_data['id_sewa']}'"));
                query("UPDATE kendaraan SET status = 'disewa' WHERE id_kendaraan = '{$sewa_kendaraan['id_kendaraan']}'");
            }
            
            $_SESSION['message'] = 'Status pembayaran berhasil diupdate!';
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = 'Gagal mengupdate status!';
            $_SESSION['message_type'] = 'danger';
        }
        
        ob_end_clean();
        header("Location: pembayaran_admin.php");
        exit();
    }
}

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Filter
$filter = '';
if (isset($_GET['filter_status']) && $_GET['filter_status'] != '') {
    $filter .= " AND p.status = '" . escape($_GET['filter_status']) . "'";
}
if (isset($_GET['search']) && $_GET['search'] != '') {
    $search = escape($_GET['search']);
    $filter .= " AND (u.nama_lengkap LIKE '%$search%' OR k.merk LIKE '%$search%' OR k.model LIKE '%$search%')";
}

$total_data = fetch(query("SELECT COUNT(*) as total FROM pembayaran p 
                          JOIN sewa s ON p.id_sewa = s.id_sewa 
                          JOIN users u ON s.id_user = u.id_user 
                          JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan 
                          WHERE 1=1 $filter"))['total'];
$total_pages = ceil($total_data / $limit);

$sql = "SELECT p.*, s.id_sewa, u.nama_lengkap, u.email, u.no_telepon, 
        k.merk, k.model, k.plat_nomor 
        FROM pembayaran p 
        JOIN sewa s ON p.id_sewa = s.id_sewa 
        JOIN users u ON s.id_user = u.id_user 
        JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan 
        WHERE 1=1 $filter 
        ORDER BY 
            CASE 
                WHEN p.status = 'pending' THEN 1
                WHEN p.status = 'lunas' THEN 2
                WHEN p.status = 'gagal' THEN 3
            END,
            p.created_at DESC 
        LIMIT $limit OFFSET $offset";
$pembayaran_list = query($sql);
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-700"><i class="bi bi-credit-card text-primary-custom"></i> Kelola Pembayaran</h2>
                <p class="text-muted">Kelola semua transaksi pembayaran sewa kendaraan.</p>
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
        
        <!-- Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="" class="row g-3">
                    <div class="col-md-3">
                        <select name="filter_status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="pending" <?php echo (isset($_GET['filter_status']) && $_GET['filter_status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="lunas" <?php echo (isset($_GET['filter_status']) && $_GET['filter_status'] == 'lunas') ? 'selected' : ''; ?>>Lunas</option>
                            <option value="gagal" <?php echo (isset($_GET['filter_status']) && $_GET['filter_status'] == 'gagal') ? 'selected' : ''; ?>>Gagal</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <input type="text" class="form-control" name="search" placeholder="Cari nama customer atau kendaraan..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Tabel Pembayaran -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Customer</th>
                                <th>Kendaraan</th>
                                <th>Metode</th>
                                <th>Jumlah</th>
                                <th>Bukti</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (numRows($pembayaran_list) > 0): ?>
                                <?php $no = $offset + 1; while($row = fetch($pembayaran_list)): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td>
                                            <strong><?php echo $row['nama_lengkap']; ?></strong><br>
                                            <small class="text-muted"><?php echo $row['email']; ?></small>
                                        </td>
                                        <td><?php echo $row['merk'] . ' ' . $row['model']; ?></td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                echo $row['metode_pembayaran'] == 'tunai' ? 'success' : 
                                                    ($row['metode_pembayaran'] == 'transfer' ? 'info' : 'warning'); 
                                            ?>">
                                                <?php echo strtoupper($row['metode_pembayaran']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo formatRupiah($row['jumlah']); ?></td>
                                        <td>
                                            <?php if ($row['bukti_pembayaran']): ?>
                                                <a href="uploads/bukti/<?php echo $row['bukti_pembayaran']; ?>" target="_blank" class="btn btn-sm btn-info">
                                                    <i class="bi bi-eye"></i> Lihat
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">Tidak ada</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                echo $row['status'] == 'lunas' ? 'success' : 
                                                    ($row['status'] == 'pending' ? 'warning' : 'danger'); 
                                            ?>">
                                                <?php echo strtoupper($row['status']); ?>
                                            </span>
                                            <?php if ($row['status'] == 'pending'): ?>
                                                <br><small class="text-warning">Menunggu konfirmasi</small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($row['status'] == 'pending'): ?>
                                                <button class="btn btn-sm btn-success mb-1" onclick="updateStatus(<?php echo $row['id_pembayaran']; ?>, 'lunas')" title="Konfirmasi Lunas">
                                                    <i class="bi bi-check-circle"></i> Lunas
                                                </button>
                                                <button class="btn btn-sm btn-danger mb-1" onclick="updateStatus(<?php echo $row['id_pembayaran']; ?>, 'gagal')" title="Tolak">
                                                    <i class="bi bi-x-circle"></i> Tolak
                                                </button>
                                            <?php endif; ?>
                                            <button class="btn btn-sm btn-info mb-1" onclick="detailPembayaran(<?php echo $row['id_pembayaran']; ?>)" title="Detail">
                                                <i class="bi bi-eye"></i> Detail
                                            </button>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                        <p class="mt-2">Tidak ada data pembayaran</p>
                                    </td>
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

<!-- Modal Detail Pembayaran -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-info-circle text-primary-custom"></i> Detail Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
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
function updateStatus(id, status) {
    let pesan = '';
    if (status == 'lunas') {
        pesan = 'Apakah Anda yakin ingin mengkonfirmasi pembayaran ini sebagai LUNAS?';
    } else if (status == 'gagal') {
        pesan = 'Apakah Anda yakin ingin menolak pembayaran ini?';
    }
    
    if (confirm(pesan)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="update_status">
            <input type="hidden" name="id_pembayaran" value="${id}">
            <input type="hidden" name="status" value="${status}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

function detailPembayaran(id) {
    $('#detailModal').modal('show');
    $('#detailContent').html('<div class="text-center py-4"><div class="spinner-border text-primary-custom" role="status"><span class="visually-hidden">Loading...</span></div></div>');
    
    $.get('ajax/detail_pembayaran.php?id=' + id, function(data) {
        $('#detailContent').html(data);
    });
}
</script>

<?php 
include 'includes/footer.php';
if (ob_get_level()) {
    ob_end_flush();
}
?>