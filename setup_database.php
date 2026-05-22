<?php
/**
 * File Setup Database THT Health
 * Jalankan file ini sekali untuk membuat semua tabel yang diperlukan
 * Akses: http://localhost/tht_health(2)/setup_database.php
 */

require_once 'config/config.php';

echo "<!DOCTYPE html>
<html lang='id'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Setup Database - THT Health</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px;
            margin: 0;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        h1 {
            color: #0284c7;
            margin-bottom: 10px;
        }
        .subtitle {
            color: #64748b;
            margin-bottom: 30px;
        }
        .success {
            background: #d1fae5;
            color: #10b981;
            padding: 15px 20px;
            border-radius: 10px;
            margin: 10px 0;
            border-left: 4px solid #10b981;
        }
        .error {
            background: #fee2e2;
            color: #dc2626;
            padding: 15px 20px;
            border-radius: 10px;
            margin: 10px 0;
            border-left: 4px solid #dc2626;
        }
        .info {
            background: #dbeafe;
            color: #0284c7;
            padding: 15px 20px;
            border-radius: 10px;
            margin: 20px 0;
            border-left: 4px solid #0284c7;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #0284c7;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            margin-top: 20px;
            transition: all 0.3s;
        }
        .btn:hover {
            background: #0369a1;
            transform: translateY(-2px);
        }
        .table-list {
            list-style: none;
            padding: 0;
        }
        .table-list li {
            padding: 10px;
            margin: 5px 0;
            background: #f8fafc;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🏥 Setup Database THT Health</h1>
        <p class='subtitle'>Membuat tabel-tabel yang diperlukan untuk sistem</p>";

$errors = [];
$success = [];

// Tabel 1: users
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql_users)) {
    $success[] = "✓ Tabel 'users' berhasil dibuat/sudah ada";
} else {
    $errors[] = "✗ Error membuat tabel 'users': " . $conn->error;
}

// Tabel 2: pasien
$sql_pasien = "CREATE TABLE IF NOT EXISTS pasien (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    umur INT NOT NULL,
    jenis_kelamin ENUM('Laki-laki','Perempuan') NOT NULL,
    keluhan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql_pasien)) {
    $success[] = "✓ Tabel 'pasien' berhasil dibuat/sudah ada";
} else {
    $errors[] = "✗ Error membuat tabel 'pasien': " . $conn->error;
}

// Tabel 3: dokter
$sql_dokter = "CREATE TABLE IF NOT EXISTS dokter (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    spesialis VARCHAR(100) NOT NULL,
    jadwal VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql_dokter)) {
    $success[] = "✓ Tabel 'dokter' berhasil dibuat/sudah ada";
} else {
    $errors[] = "✗ Error membuat tabel 'dokter': " . $conn->error;
}

// Tabel 4: janji_temu
$sql_janji = "CREATE TABLE IF NOT EXISTS janji_temu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pasien_id INT NOT NULL,
    dokter_id INT NOT NULL,
    tanggal DATE NOT NULL,
    status ENUM('Menunggu','Selesai') DEFAULT 'Menunggu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pasien_id) REFERENCES pasien(id) ON DELETE CASCADE,
    FOREIGN KEY (dokter_id) REFERENCES dokter(id) ON DELETE CASCADE
)";

if ($conn->query($sql_janji)) {
    $success[] = "✓ Tabel 'janji_temu' berhasil dibuat/sudah ada";
} else {
    $errors[] = "✗ Error membuat tabel 'janji_temu': " . $conn->error;
}

// Tabel 5: artikel (BARU)
$sql_artikel = "CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    konten TEXT NOT NULL,
    kategori VARCHAR(100) NOT NULL,
    gambar VARCHAR(255),
    tanggal DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql_artikel)) {
    $success[] = "✓ Tabel 'artikel' berhasil dibuat/sudah ada";
} else {
    $errors[] = "✗ Error membuat tabel 'artikel': " . $conn->error;
}

// Tampilkan hasil
if (!empty($success)) {
    echo "<div class='success'>";
    echo "<strong>✅ Berhasil!</strong><br>";
    foreach ($success as $msg) {
        echo $msg . "<br>";
    }
    echo "</div>";
}

if (!empty($errors)) {
    echo "<div class='error'>";
    echo "<strong>❌ Error!</strong><br>";
    foreach ($errors as $msg) {
        echo $msg . "<br>";
    }
    echo "</div>";
}

// Info tambahan
echo "<div class='info'>
    <strong>📋 Tabel yang Tersedia:</strong>
    <ul class='table-list'>
        <li><strong>users</strong> - Data pengguna dan admin</li>
        <li><strong>pasien</strong> - Data pasien klinik</li>
        <li><strong>dokter</strong> - Data dokter</li>
        <li><strong>janji_temu</strong> - Data janji temu pasien</li>
        <li><strong>artikel</strong> - Data artikel kesehatan</li>
    </ul>
</div>";

echo "<div style='text-align: center;'>
    <a href='landing.php' class='btn'>🏠 Kembali ke Beranda</a>
    <a href='login.php' class='btn' style='background: #10b981;'>🔐 Login Admin</a>
</div>";

echo "</div></body></html>";

$conn->close();
?>
