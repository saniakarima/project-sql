<?php
require_once '../config/database.php';

$id = $_GET['id'];
$sql = "SELECT * FROM kendaraan WHERE id_kendaraan = '$id'";
$result = query($sql);
$data = fetch($result);
?>
<input type="hidden" name="action" value="edit">
<input type="hidden" name="id_kendaraan" value="<?php echo $data['id_kendaraan']; ?>">
<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label for="jenis" class="form-label">Jenis</label>
            <select name="jenis" class="form-select" required>
                <option value="mobil" <?php echo $data['jenis'] == 'mobil' ? 'selected' : ''; ?>>Mobil</option>
                <option value="motor" <?php echo $data['jenis'] == 'motor' ? 'selected' : ''; ?>>Motor</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="merk" class="form-label">Merk</label>
            <input type="text" name="merk" class="form-control" value="<?php echo $data['merk']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="model" class="form-label">Model</label>
            <input type="text" name="model" class="form-control" value="<?php echo $data['model']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="plat_nomor" class="form-label">Plat Nomor</label>
            <input type="text" name="plat_nomor" class="form-control" value="<?php echo $data['plat_nomor']; ?>" required>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="tahun" class="form-label">Tahun</label>
            <input type="number" name="tahun" class="form-control" min="2000" max="<?php echo date('Y'); ?>" value="<?php echo $data['tahun']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="warna" class="form-label">Warna</label>
            <input type="text" name="warna" class="form-control" value="<?php echo $data['warna']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="harga_sewa_per_hari" class="form-label">Harga Sewa/Hari</label>
            <input type="number" name="harga_sewa_per_hari" class="form-control" value="<?php echo $data['harga_sewa_per_hari']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" class="form-select" required>
                <option value="tersedia" <?php echo $data['status'] == 'tersedia' ? 'selected' : ''; ?>>Tersedia</option>
                <option value="disewa" <?php echo $data['status'] == 'disewa' ? 'selected' : ''; ?>>Disewa</option>
                <option value="maintenance" <?php echo $data['status'] == 'maintenance' ? 'selected' : ''; ?>>Maintenance</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="gambar" class="form-label">Gambar</label>
            <input type="file" name="gambar" class="form-control" accept="image/*">
            <?php if ($data['gambar']): ?>
                <small class="text-muted">Gambar saat ini: <?php echo $data['gambar']; ?></small>
            <?php endif; ?>
        </div>
    </div>
</div>
<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea name="deskripsi" class="form-control" rows="2"><?php echo $data['deskripsi']; ?></textarea>
</div>