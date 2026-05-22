<?php
$host   = "localhost";
$user   = "root";       // Default XAMPP/Laragon
$pass   = "";           // Default kosong
$dbname = "tht_health";

$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Auto-create database & tabel
$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
$conn->select_db($dbname);

// Tabel users — tambah kolom role
$conn->query("CREATE TABLE IF NOT EXISTS users (
    id         INT(11) AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(50)  NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    role       ENUM('admin','user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Jika kolom role belum ada (upgrade dari versi lama), tambahkan
$check_col = $conn->query("SHOW COLUMNS FROM users LIKE 'role'");
if ($check_col->num_rows === 0) {
    $conn->query("ALTER TABLE users ADD COLUMN role ENUM('admin','user') NOT NULL DEFAULT 'user'");
}

// ─── SEEDER: buat akun admin default jika belum ada ───
$cek = $conn->prepare("SELECT id FROM users WHERE username = 'admin'");
$cek->execute();
$cek->store_result();
if ($cek->num_rows === 0) {
    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO users (username, password, role) VALUES ('admin', '$hash', 'admin')");
}
$cek->close();
?>
