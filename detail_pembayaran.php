<?php
require_once '../config/database.php';

$id = $_GET['id'];
$sql = "SELECT p.*, s.id_sewa, s.tanggal_mulai, s.tanggal_selesai, s.total_hari, s.total_biaya,
        u.nama_lengkap, u.email, u.no_telepon, u.alamat,
        k.merk, k.model, k.plat_nomor, k.tahun, k.warna
        FROM pembayaran p 
        JOIN sewa s ON p.id_sewa = s.id_sewa 
        JOIN users u ON s.id_user = u.id_user 
        JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan 
        WHERE p.id_pembayaran = '$id'";
$result = query($sql);
$data = fetch($result);
?>
<div class="row">
    <div class="col-md-6">
        <h6><i class="bi bi-person"></i> Data Customer</h6>
        <table class="table table-sm">
            <tr><td><strong>Nama</strong></td><td>: <?php echo $data['nama_lengkap']; ?></td></tr>
            <tr><td><strong>Email</strong></td><td>: <?php echo $data['email']; ?></td></tr>
            <tr><td><strong>No. Telepon</strong></td><td>: <?php echo $data['no_telepon']; ?></td></tr>
            <tr><td><strong>Alamat</strong></td><td>: <?php echo $data['alamat']; ?></td></tr>
        </table>
    </div>
    <div class="col-md-6">
        <h6><i class="bi bi-car-front"></i> Data Kendaraan</h6>
        <table class="table table-sm">
            <tr><td><strong>Kendaraan</strong></td><td>: <?php echo $data['merk'] . ' ' . $data['model']; ?></td></tr>
            <tr><td><strong>Plat Nomor</strong></td><td>: <?php echo $data['plat_nomor']; ?></td></tr>
            <tr><td><strong>Tahun</strong></td><td>: <?php echo $data['tahun']; ?></td></tr>
            <tr><td><strong>Warna</strong></td><td>: <?php echo $data['warna']; ?></td></tr>
        </table>
    </div>
</div>

<hr>
<h6><i class="bi bi-credit-card"></i> Detail Pembayaran</h6>
<table class="table table-bordered">
    <tr><td><strong>Metode Pembayaran</strong></td><td><?php echo strtoupper($data['metode_pembayaran']); ?></td></tr>
    <tr><td><strong>Jumlah</strong></td><td><strong><?php echo formatRupiah($data['jumlah']); ?></strong></td></tr>
    <tr><td><strong>Status</strong></td>
        <td>
            <span class="badge bg-<?php 
                echo $data['status'] == 'lunas' ? 'success' : 
                    ($data['status'] == 'pending' ? 'warning' : 'danger'); 
            ?>">
                <?php echo strtoupper($data['status']); ?>
            </span>
        </td>
    </tr>
    <?php if ($data['bukti_pembayaran']): ?>
        <tr>
            <td><strong>Bukti Pembayaran</strong></td>
            <td>
                <a href="../uploads/bukti/<?php echo $data['bukti_pembayaran']; ?>" target="_blank" class="btn btn-sm btn-info">
                    <i class="bi bi-eye"></i> Lihat Bukti
                </a>
            </td>
        </tr>
    <?php endif; ?>
    <?php if ($data['tanggal_pembayaran']): ?>
        <tr><td><strong>Tanggal Konfirmasi</strong></td><td><?php echo date('d F Y H:i', strtotime($data['tanggal_pembayaran'])); ?></td></tr>
    <?php endif; ?>
</table>