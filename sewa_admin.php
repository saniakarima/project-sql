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

// Proses update status sewa
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if ($action == 'update_status') {
        $id_sewa = escape($_POST['id_sewa']);
        $status = escape($_POST['status']);
        
        // Ambil data sewa
        $sewa_data = fetch(query("SELECT id_kendaraan FROM sewa WHERE id_sewa = '$id_sewa'"));
        
        $sql = "UPDATE sewa SET status = '$status' WHERE id_sewa = '$id_sewa'";
        if (query($sql)) {
            // Update status kendaraan
            if ($status == 'disetujui') {
                // Saat admin menyetujui, status kendaraan jadi 'disewa'
                query("UPDATE kendaraan SET status = 'disewa' WHERE id_kendaraan = '{$sewa_data['id_kendaraan']}'");
            } elseif ($status == 'batal') {
                // Jika batal, status kendaraan kembali 'tersedia'
                query("UPDATE kendaraan SET status = 'tersedia' WHERE id_kendaraan = '{$sewa_data['id_kendaraan']}'");
            }
            
            $_SESSION['message'] = 'Status sewa berhasil diupdate!';
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = 'Gagal mengupdate status!';
            $_SESSION['message_type'] = 'danger';
        }
        
        ob_end_clean();
        header("Location: sewa_admin.php");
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
    $filter .= " AND s.status = '" . escape($_GET['filter_status']) . "'";
}
if (isset($_GET['search']) && $_GET['search'] != '') {
    $search = escape($_GET['search']);
    $filter .= " AND (u.nama_lengkap LIKE '%$search%' OR k.merk LIKE '%$search%' OR k.model LIKE '%$search%' OR k.plat_nomor LIKE '%$search%')";
}

$total_data = fetch(query("SELECT COUNT(*) as total FROM sewa s 
                          JOIN users u ON s.id_user = u.id_user 
                          JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan 
                          WHERE 1=1 $filter"))['total'];
$total_pages = ceil($total_data / $limit);

$sql = "SELECT s.*, u.nama_lengkap, u.no_telepon, u.email, 
        k.merk, k.model, k.plat_nomor, k.gambar,
        (SELECT status FROM pembayaran WHERE id_sewa = s.id_sewa ORDER BY id_pembayaran DESC LIMIT 1) as status_pembayaran
        FROM sewa s 
        JOIN users u ON s.id_user = u.id_user 
        JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan 
        WHERE 1=1 $filter 
        ORDER BY 
            CASE 
                WHEN s.status = 'pending' THEN 1
                WHEN s.status = 'disetujui' THEN 2
                WHEN s.status = 'pengembalian' THEN 3
                WHEN s.status = 'selesai' THEN 4
                WHEN s.status = 'batal' THEN 5
            END,
            s.created_at DESC 
        LIMIT $limit OFFSET $offset";
$sewa_list = query($sql);
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-700"><i class="bi bi-clipboard text-primary-custom"></i> Kelola Sewa</h2>
                <p class="text-muted">Kelola semua transaksi sewa kendaraan.</p>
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
                            <option value="disetujui" <?php echo (isset($_GET['filter_status']) && $_GET['filter_status'] == 'disetujui') ? 'selected' : ''; ?>>Disetujui</option>
                            <option value="pengembalian" <?php echo (isset($_GET['filter_status']) && $_GET['filter_status'] == 'pengembalian') ? 'selected' : ''; ?>>Pengembalian</option>
                            <option value="selesai" <?php echo (isset($_GET['filter_status']) && $_GET['filter_status'] == 'selesai') ? 'selected' : ''; ?>>Selesai</option>
                            <option value="batal" <?php echo (isset($_GET['filter_status']) && $_GET['filter_status'] == 'batal') ? 'selected' : ''; ?>>Batal</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <input type="text" class="form-control" name="search" placeholder="Cari nama customer, kendaraan, atau plat nomor..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                    </div>
                    <div class="col-md-3">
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
                                <th>Total</th>
                                <th>Status Sewa</th>
                                <th>Status Bayar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (numRows($sewa_list) > 0): ?>
                                <?php $no = $offset + 1; while($row = fetch($sewa_list)): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td>
                                            <strong><?php echo $row['nama_lengkap']; ?></strong><br>
                                            <small class="text-muted"><?php echo $row['email']; ?></small>
                                        </td>
                                        <td><?php echo $row['merk'] . ' ' . $row['model']; ?></td>
                                        <td><strong><?php echo $row['plat_nomor']; ?></strong></td>
                                        <td>
                                            <?php echo date('d/m/Y', strtotime($row['tanggal_mulai'])); ?>
                                            <br>
                                            <small class="text-muted">s/d</small>
                                            <br>
                                            <?php echo date('d/m/Y', strtotime($row['tanggal_selesai'])); ?>
                                            <br>
                                            <span class="badge bg-secondary"><?php echo $row['total_hari']; ?> hari</span>
                                        </td>
                                        <td><?php echo formatRupiah($row['total_biaya']); ?></td>
                                        <td>
                                            <?php
                                            $status_class = '';
                                            $status_text = '';
                                            switch($row['status']) {
                                                case 'pending':
                                                    $status_class = 'warning';
                                                    $status_text = 'PENDING';
                                                    break;
                                                case 'disetujui':
                                                    $status_class = 'info';
                                                    $status_text = 'DISETUJUI';
                                                    break;
                                                case 'pengembalian':
                                                    $status_class = 'warning';
                                                    $status_text = 'PENGEMBALIAN';
                                                    break;
                                                case 'selesai':
                                                    $status_class = 'success';
                                                    $status_text = 'SELESAI';
                                                    break;
                                                case 'batal':
                                                    $status_class = 'danger';
                                                    $status_text = 'BATAL';
                                                    break;
                                            }
                                            ?>
                                            <span class="badge bg-<?php echo $status_class; ?>">
                                                <?php echo $status_text; ?>
                                            </span>
                                            <?php if ($row['status'] == 'pending'): ?>
                                                <br><small class="text-warning">Menunggu konfirmasi</small>
                                            <?php elseif ($row['status'] == 'pengembalian'): ?>
                                                <br><small class="text-warning">Menunggu verifikasi</small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($row['status_pembayaran']): ?>
                                                <span class="badge bg-<?php 
                                                    echo $row['status_pembayaran'] == 'lunas' ? 'success' : 
                                                        ($row['status_pembayaran'] == 'pending' ? 'warning' : 'danger'); 
                                                ?>">
                                                    <?php echo strtoupper($row['status_pembayaran']); ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Belum Bayar</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($row['status'] == 'pending'): ?>
                                                <button class="btn btn-sm btn-success mb-1" onclick="updateStatus(<?php echo $row['id_sewa']; ?>, 'disetujui')" title="Setujui Sewa">
                                                    <i class="bi bi-check-circle"></i> Setujui
                                                </button>
                                                <button class="btn btn-sm btn-danger mb-1" onclick="updateStatus(<?php echo $row['id_sewa']; ?>, 'batal')" title="Batalkan">
                                                    <i class="bi bi-x-circle"></i>
                                                </button>
                                            <?php elseif ($row['status'] == 'disetujui'): ?>
                                                <span class="text-muted">Menunggu pembayaran</span>
                                            <?php elseif ($row['status'] == 'pengembalian'): ?>
                                                <span class="text-warning">Menunggu verifikasi</span>
                                            <?php elseif ($row['status'] == 'selesai'): ?>
                                                <span class="text-success">Selesai</span>
                                            <?php elseif ($row['status'] == 'batal'): ?>
                                                <span class="text-danger">Dibatalkan</span>
                                            <?php endif; ?>
                                            <button class="btn btn-sm btn-info mb-1" onclick="detailSewa(<?php echo $row['id_sewa']; ?>)" title="Detail">
                                                <i class="bi bi-eye"></i> Detail
                                            </button>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center py-4 text-muted">
                                        <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                        <p class="mt-2">Tidak ada data sewa</p>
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

<!-- Modal Detail Sewa -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-info-circle text-primary-custom"></i> Detail Sewa</h5>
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
    if (status == 'disetujui') {
        pesan = 'Apakah Anda yakin ingin menyetujui sewa ini?';
    } else if (status == 'batal') {
        pesan = 'Apakah Anda yakin ingin membatalkan sewa ini?';
    }
    
    if (confirm(pesan)) {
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

function detailSewa(id) {
    $('#detailModal').modal('show');
    $('#detailContent').html('<div class="text-center py-4"><div class="spinner-border text-primary-custom" role="status"><span class="visually-hidden">Loading...</span></div></div>');
    
    $.get('ajax/detail_sewa.php?id=' + id, function(data) {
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