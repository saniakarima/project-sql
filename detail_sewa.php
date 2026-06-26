<?php
require_once '../config/database.php';

$id = $_GET['id'];
$sql = "SELECT s.*, u.nama_lengkap, u.email, u.no_telepon, u.alamat, 
        k.merk, k.model, k.plat_nomor, k.tahun, k.warna, k.harga_sewa_per_hari 
        FROM sewa s 
        JOIN users u ON s.id_user = u.id_user 
        JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan 
        WHERE s.id_sewa = '$id'";
$result = query($sql);
$data = fetch($result);

// Cek pembayaran
$pembayaran = fetch(query("SELECT * FROM pembayaran WHERE id_sewa = '$id'"));
?>
<div class="row">
    <div class="col-md-6">
        <h6><i class="bi bi-person"></i> Data Customer</h6>
        <table class="table table-sm">
            <tr>
                <td><strong>Nama</strong></td>
                <td>: <?php echo $data['nama_lengkap']; ?></td>
            </tr>
            <tr>
                <td><strong>Email</strong></td>
                <td>: <?php echo $data['email']; ?></td>
            </tr>
            <tr>
                <td><strong>No. Telepon</strong></td>
                <td>: <?php echo $data['no_telepon']; ?></td>
            </tr>
            <tr>
                <td><strong>Alamat</strong></td>
                <td>: <?php echo $data['alamat']; ?></td>
            </tr>
        </table>
    </div>
    <div class="col-md-6">
        <h6><i class="bi bi-car-front"></i> Data Kendaraan</h6>
        <table class="table table-sm">
            <tr>
                <td><strong>Kendaraan</strong></td>
                <td>: <?php echo $data['merk'] . ' ' . $data['model']; ?></td>
            </tr>
            <tr>
                <td><strong>Plat Nomor</strong></td>
                <td>: <?php echo $data['plat_nomor']; ?></td>
            </tr>
            <tr>
                <td><strong>Tahun</strong></td>
                <td>: <?php echo $data['tahun']; ?></td>
            </tr>
            <tr>
                <td><strong>Warna</strong></td>
                <td>: <?php echo $data['warna']; ?></td>
            </tr>
            <tr>
                <td><strong>Harga/Hari</strong></td>
                <td>: <?php echo formatRupiah($data['harga_sewa_per_hari']); ?></td>
            </tr>
        </table>
    </div>
</div>

<hr>
<h6><i class="bi bi-clipboard"></i> Detail Sewa</h6>
<table class="table table-bordered">
    <tr>
        <td><strong>Tanggal Mulai</strong></td>
        <td><?php echo date('d F Y', strtotime($data['tanggal_mulai'])); ?></td>
    </tr>
    <tr>
        <td><strong>Tanggal Selesai</strong></td>
        <td><?php echo date('d F Y', strtotime($data['tanggal_selesai'])); ?></td>
    </tr>
    <tr>
        <td><strong>Total Hari</strong></td>
        <td><?php echo $data['total_hari']; ?> hari</td>
    </tr>
    <tr>
        <td><strong>Total Biaya</strong></td>
        <td><strong><?php echo formatRupiah($data['total_biaya']); ?></strong></td>
    </tr>
    <tr>
        <td><strong>Status Sewa</strong></td>
        <td>
            <span class="badge bg-<?php 
                echo $data['status'] == 'selesai' ? 'success' : 
                    ($data['status'] == 'pending' ? 'warning' : 
                    ($data['status'] == 'batal' ? 'danger' : 'info')); 
            ?>">
                <?php echo strtoupper($data['status']); ?>
            </span>
        </td>
    </tr>
    <tr>
        <td><strong>Tanggal Sewa</strong></td>
        <td><?php echo date('d F Y H:i', strtotime($data['created_at'])); ?></td>
    </tr>
</table>

<?php if ($pembayaran): ?>
    <hr>
    <h6><i class="bi bi-credit-card"></i> Data Pembayaran</h6>
    <table class="table table-bordered">
        <tr>
            <td><strong>Metode Pembayaran</strong></td>
            <td><?php echo strtoupper($pembayaran['metode_pembayaran']); ?></td>
        </tr>
        <tr>
            <td><strong>Jumlah</strong></td>
            <td><?php echo formatRupiah($pembayaran['jumlah']); ?></td>
        </tr>
        <tr>
            <td><strong>Status Pembayaran</strong></td>
            <td>
                <span class="badge bg-<?php 
                    echo $pembayaran['status'] == 'lunas' ? 'success' : 
                        ($pembayaran['status'] == 'pending' ? 'warning' : 'danger'); 
                ?>">
                    <?php echo strtoupper($pembayaran['status']); ?>
                </span>
            </td>
        </tr>
        <?php if ($pembayaran['bukti_pembayaran']): ?>
            <tr>
                <td><strong>Bukti Pembayaran</strong></td>
                <td>
                    <a href="../uploads/bukti/<?php echo $pembayaran['bukti_pembayaran']; ?>" target="_blank" class="btn btn-sm btn-info">
                        <i class="bi bi-eye"></i> Lihat Bukti
                    </a>
                </td>
            </tr>
        <?php endif; ?>
    </table>
<?php endif; ?>