<?php
require_once 'config/database.php';

// Password yang akan digunakan
$admin_password = 'admin123';
$customer_password = 'customer123';

// Hash password
$admin_hash = password_hash($admin_password, PASSWORD_DEFAULT);
$customer_hash = password_hash($customer_password, PASSWORD_DEFAULT);

// Cek apakah admin sudah ada
$check_admin = query("SELECT * FROM users WHERE username = 'admin'");
if (numRows($check_admin) == 0) {
    // Buat admin baru
    $sql_admin = "INSERT INTO users (username, password, nama_lengkap, email, no_telepon, alamat, role) VALUES 
                  ('admin', '$admin_hash', 'Administrator', 'admin@sewa.com', '081234567890', 'Jl. Admin No. 1', 'admin')";
    if (query($sql_admin)) {
        echo "✅ Akun Admin berhasil dibuat!<br>";
    } else {
        echo "❌ Gagal membuat akun Admin: " . mysqli_error($conn) . "<br>";
    }
} else {
    // Update password admin
    $sql_update_admin = "UPDATE users SET password = '$admin_hash' WHERE username = 'admin'";
    if (query($sql_update_admin)) {
        echo "✅ Password Admin berhasil diupdate!<br>";
    } else {
        echo "❌ Gagal update password Admin: " . mysqli_error($conn) . "<br>";
    }
}

// Cek apakah customer sudah ada
$check_customer = query("SELECT * FROM users WHERE username = 'customer'");
if (numRows($check_customer) == 0) {
    // Buat customer baru
    $sql_customer = "INSERT INTO users (username, password, nama_lengkap, email, no_telepon, alamat, role) VALUES 
                     ('customer', '$customer_hash', 'Customer User', 'customer@email.com', '081298765432', 'Jl. Customer No. 2', 'customer')";
    if (query($sql_customer)) {
        echo "✅ Akun Customer berhasil dibuat!<br>";
    } else {
        echo "❌ Gagal membuat akun Customer: " . mysqli_error($conn) . "<br>";
    }
} else {
    // Update password customer
    $sql_update_customer = "UPDATE users SET password = '$customer_hash' WHERE username = 'customer'";
    if (query($sql_update_customer)) {
        echo "✅ Password Customer berhasil diupdate!<br>";
    } else {
        echo "❌ Gagal update password Customer: " . mysqli_error($conn) . "<br>";
    }
}

echo "<br>";
echo "📝 Informasi Login:<br>";
echo "Admin - Username: admin, Password: admin123<br>";
echo "Customer - Username: customer, Password: customer123<br>";
echo "<br>";
echo "<a href='login.php'>Klik disini untuk Login</a>";
?>