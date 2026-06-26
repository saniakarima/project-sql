<?php
// config/database.php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'sewa_kendaraan';

// Buat koneksi
$conn = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8mb4");

// Fungsi untuk query
function query($sql) {
    global $conn;
    return mysqli_query($conn, $sql);
}

// Fungsi untuk mengambil data
function fetch($result) {
    return mysqli_fetch_assoc($result);
}

// Fungsi untuk mengambil semua data
function fetchAll($result) {
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Fungsi untuk menghitung jumlah row
function numRows($result) {
    return mysqli_num_rows($result);
}

// Fungsi untuk escape string
function escape($string) {
    global $conn;
    return mysqli_real_escape_string($conn, $string);
}

// Fungsi untuk redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Fungsi untuk cek login
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Fungsi untuk cek role admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}

// Fungsi untuk cek role customer
function isCustomer() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'customer';
}

// Fungsi untuk format rupiah
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Fungsi untuk generate kode unik
function generateCode($prefix) {
    return $prefix . '-' . date('Ymd') . '-' . rand(1000, 9999);
}
?>