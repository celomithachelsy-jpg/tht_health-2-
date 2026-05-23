<?php
session_start();
require_once 'config/config.php';

// Proteksi: hanya admin yang sudah login yang bisa masuk
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// =============================================
// AUTO-CREATE TABEL (pasien, dokter, janji_temu)
// =============================================
// $conn->query("CREATE TABLE IF NOT EXISTS pasien (
//     id         INT AUTO_INCREMENT PRIMARY KEY,
//     nama       VARCHAR(100) NOT NULL,
//     umur       INT NOT NULL,
//     jenis_kelamin ENUM('Laki-laki','Perempuan') NOT NULL,
//     keluhan    TEXT,
//     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
// )");

// $conn->query("CREATE TABLE IF NOT EXISTS dokter (
//     id         INT AUTO_INCREMENT PRIMARY KEY,
//     nama       VARCHAR(100) NOT NULL,
//     spesialis  VARCHAR(100) NOT NULL,
//     jadwal     VARCHAR(100) NOT NULL,
//     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
// )");

// $conn->query("CREATE TABLE IF NOT EXISTS janji_temu (
//     id         INT AUTO_INCREMENT PRIMARY KEY,
//     pasien_id  INT NOT NULL,
//     dokter_id  INT NOT NULL,
//     tanggal    DATE NOT NULL,
//     status     ENUM('Menunggu','Selesai') DEFAULT 'Menunggu',
//     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
//     FOREIGN KEY (pasien_id) REFERENCES pasien(id) ON DELETE CASCADE,
//     FOREIGN KEY (dokter_id) REFERENCES dokter(id) ON DELETE CASCADE
// )");

// Tabel artikel sudah dibuat & di-migrate di config/config.php

// Halaman aktif (menu navigasi)
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// =============================================
// CRUD — Pasien
// =============================================
// if ($page === 'pasien') {

//     // Tambah pasien
//     if (isset($_POST['aksi']) && $_POST['aksi'] === 'tambah_pasien') {
//         $nama  = $conn->real_escape_string($_POST['nama']);
//         $umur  = (int)$_POST['umur'];
//         $jk    = $conn->real_escape_string($_POST['jenis_kelamin']);
//         $kel   = $conn->real_escape_string($_POST['keluhan']);
//         $conn->query("INSERT INTO pasien (nama, umur, jenis_kelamin, keluhan) VALUES ('$nama',$umur,'$jk','$kel')");
//         header("Location: dashboard.php?page=pasien&msg=tambah");
//         exit;
//     }

//     // Hapus pasien
//     if (isset($_GET['hapus_pasien'])) {
//         $id = (int)$_GET['hapus_pasien'];
//         $conn->query("DELETE FROM pasien WHERE id = $id");
//         header("Location: dashboard.php?page=pasien&msg=hapus");
//         exit;
//     }
// }

// =============================================
// CRUD — Dokter
// =============================================
// if ($page === 'dokter') {

//     if (isset($_POST['aksi']) && $_POST['aksi'] === 'tambah_dokter') {
//         $nama     = $conn->real_escape_string($_POST['nama']);
//         $spesialis = $conn->real_escape_string($_POST['spesialis']);
//         $jadwal   = $conn->real_escape_string($_POST['jadwal']);
//         $conn->query("INSERT INTO dokter (nama, spesialis, jadwal) VALUES ('$nama','$spesialis','$jadwal')");
//         header("Location: dashboard.php?page=dokter&msg=tambah");
//         exit;
//     }

//     if (isset($_GET['hapus_dokter'])) {
//         $id = (int)$_GET['hapus_dokter'];
//         $conn->query("DELETE FROM dokter WHERE id = $id");
//         header("Location: dashboard.php?page=dokter&msg=hapus");
//         exit;
//     }
// }

// =============================================
// CRUD — Artikel
// =============================================
if ($page === 'artikel') {

    if (isset($_POST['aksi']) && $_POST['aksi'] === 'tambah_artikel') {
        $judul    = $conn->real_escape_string($_POST['judul']);
        $konten   = $conn->real_escape_string($_POST['konten']);
        $kategori = $conn->real_escape_string($_POST['kategori']);
        $gambar   = $conn->real_escape_string($_POST['gambar']);
        $link_url = $conn->real_escape_string($_POST['link_url'] ?? '');
        $tanggal  = $conn->real_escape_string($_POST['tanggal']);
        $conn->query("INSERT INTO artikel (judul, konten, kategori, gambar, link_url, tanggal) VALUES ('$judul','$konten','$kategori','$gambar','$link_url','$tanggal')");
        header("Location: dashboard.php?page=artikel&msg=tambah");
        exit;
    }

    if (isset($_POST['aksi']) && $_POST['aksi'] === 'edit_artikel') {
        $id       = (int)$_POST['id'];
        $judul    = $conn->real_escape_string($_POST['judul']);
        $konten   = $conn->real_escape_string($_POST['konten']);
        $kategori = $conn->real_escape_string($_POST['kategori']);
        $gambar   = $conn->real_escape_string($_POST['gambar']);
        $link_url = $conn->real_escape_string($_POST['link_url'] ?? '');
        $tanggal  = $conn->real_escape_string($_POST['tanggal']);
        $conn->query("UPDATE artikel SET judul='$judul', konten='$konten', kategori='$kategori', gambar='$gambar', link_url='$link_url', tanggal='$tanggal' WHERE id=$id");
        header("Location: dashboard.php?page=artikel&msg=edit");
        exit;
    }

    if (isset($_GET['hapus_artikel'])) {
        $id = (int)$_GET['hapus_artikel'];
        $conn->query("DELETE FROM artikel WHERE id = $id");
        header("Location: dashboard.php?page=artikel&msg=hapus");
        exit;
    }
}

// =============================================
// CRUD — Janji Temu
// =============================================
// if ($page === 'janji') {

//     if (isset($_POST['aksi']) && $_POST['aksi'] === 'tambah_janji') {
//         $p_id   = (int)$_POST['pasien_id'];
//         $d_id   = (int)$_POST['dokter_id'];
//         $tgl    = $conn->real_escape_string($_POST['tanggal']);
//         $conn->query("INSERT INTO janji_temu (pasien_id, dokter_id, tanggal) VALUES ($p_id,$d_id,'$tgl')");
//         header("Location: dashboard.php?page=janji&msg=tambah");
//         exit;
//     }

//     if (isset($_GET['selesai_janji'])) {
//         $id = (int)$_GET['selesai_janji'];
//         $conn->query("UPDATE janji_temu SET status='Selesai' WHERE id=$id");
//         header("Location: dashboard.php?page=janji");
//         exit;
//     }

//     if (isset($_GET['hapus_janji'])) {
//         $id = (int)$_GET['hapus_janji'];
//         $conn->query("DELETE FROM janji_temu WHERE id=$id");
//         header("Location: dashboard.php?page=janji");
//         exit;
//     }
// }

// =============================================
// AMBIL DATA UNTUK TAMPILAN
// =============================================
// $total_pasien  = $conn->query("SELECT COUNT(*) as n FROM pasien")->fetch_assoc()['n'];
// $total_dokter  = $conn->query("SELECT COUNT(*) as n FROM dokter")->fetch_assoc()['n'];
// $total_janji   = $conn->query("SELECT COUNT(*) as n FROM janji_temu WHERE status='Menunggu'")->fetch_assoc()['n'];
$total_artikel = $conn->query("SELECT COUNT(*) as n FROM artikel")->fetch_assoc()['n'];
// $list_pasien   = $conn->query("SELECT * FROM pasien ORDER BY created_at DESC");
// $list_dokter   = $conn->query("SELECT * FROM dokter ORDER BY created_at DESC");
// $list_janji    = $conn->query("SELECT j.*, p.nama AS nama_pasien, d.nama AS nama_dokter
//                                 FROM janji_temu j
//                                 JOIN pasien p ON j.pasien_id = p.id
//                                 JOIN dokter  d ON j.dokter_id  = d.id
//                                 ORDER BY j.tanggal ASC");
$list_artikel  = $conn->query("SELECT * FROM artikel ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - THT Health</title>
    <link rel="stylesheet" href="assets/style/style.css">
    <link rel="stylesheet" href="assets/style/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="dashboard-container">

    <!-- ========== SIDEBAR ========== -->
    <aside class="sidebar">
        <h2><i class="fa-solid fa-stethoscope"></i> THT Admin</h2>
        <ul>
            <p class="menu-label">Menu Utama</p>
            <li><a href="dashboard.php?page=dashboard" class="<?= $page === 'dashboard' ? 'active' : '' ?>">
                <i class="fa-solid fa-gauge"></i> Dashboard
            </a></li>

            <p class="menu-label">Manajemen</p>
            <!-- <li><a href="dashboard.php?page=pasien" class="<?= $page === 'pasien' ? 'active' : '' ?>">
                <i class="fa-solid fa-users"></i> Data Pasien
            </a></li>
            <li><a href="dashboard.php?page=dokter" class="<?= $page === 'dokter' ? 'active' : '' ?>">
                <i class="fa-solid fa-user-doctor"></i> Data Dokter
            </a></li>
            <li><a href="dashboard.php?page=janji" class="<?= $page === 'janji' ? 'active' : '' ?>">
                <i class="fa-solid fa-calendar-check"></i> Janji Temu
            </a></li> -->
            <li><a href="dashboard.php?page=artikel" class="<?= $page === 'artikel' ? 'active' : '' ?>">
                <i class="fa-solid fa-newspaper"></i> Kelola Artikel
            </a></li>

            <p class="menu-label">Lainnya</p>
            <li><a href="landing.php">
                <i class="fa-solid fa-house"></i> Lihat Website
            </a></li>
            <li><a href="logout.php" class="logout">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a></li>
        </ul>
    </aside>

    <!-- ========== MAIN CONTENT ========== -->
    <main class="main-content">

        <?php if ($page === 'dashboard'): ?>
        <!-- ====== HALAMAN: DASHBOARD ====== -->
        <h1>Dashboard</h1>

        <div class="welcome-card">
            <h2>Halo, <?= htmlspecialchars($_SESSION['username']) ?>! 👋</h2>
            <p>Selamat datang di Panel Admin THT Health. Kelola data klinik Anda dengan mudah.</p>
        </div>

        <!-- <div class="stat-container">
            <div class="stat-card stat-blue">
                <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
                <div class="stat-info">
                    <h3>Total Pasien</h3>
                    <p><?= $total_pasien ?></p>
                </div>
            </div>
            <div class="stat-card stat-green">
                <div class="stat-icon"><i class="fa-solid fa-user-doctor"></i></div>
                <div class="stat-info">
                    <h3>Total Dokter</h3>
                    <p><?= $total_dokter ?></p>
                </div>
            </div>
            <div class="stat-card stat-orange">
                <div class="stat-icon"><i class="fa-solid fa-calendar-check"></i></div>
                <div class="stat-info">
                    <h3>Janji Menunggu</h3>
                    <p><?= $total_janji ?></p>
                </div>
            </div> -->
            <div class="stat-card stat-purple" style="background:linear-gradient(135deg,#a855f7,#7c3aed);">
                <div class="stat-icon"><i class="fa-solid fa-newspaper"></i></div>
                <div class="stat-info">
                    <h3>Total Artikel</h3>
                    <p><?= $total_artikel ?></p>
                </div>
            </div>
        </div>

        <?php elseif ($page === 'pasien'): ?>
        <!-- ====== HALAMAN: PASIEN ====== -->
        <h1>Data Pasien</h1>

        <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success" style="margin-bottom:20px;padding:12px;background:#d1fae5;color:#10b981;border-radius:10px;border:1px solid #a7f3d0;">
                <i class="fa-solid fa-circle-check"></i>
                <?= $_GET['msg'] === 'tambah' ? 'Pasien berhasil ditambahkan.' : 'Pasien berhasil dihapus.' ?>
            </div>
        <?php endif; ?>

        <div class="dashboard-card">
            <div class="dashboard-card-header">
                <h3><i class="fa-solid fa-user-plus"></i> Tambah Pasien Baru</h3>
            </div>
            <form method="POST" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
                <input type="hidden" name="aksi" value="tambah_pasien">
                <div>
                    <label style="display:block;font-size:.85rem;color:#64748b;margin-bottom:4px;">Nama Lengkap</label>
                    <input type="text" name="nama" placeholder="Nama pasien" required
                        style="padding:10px 14px;border:2px solid #e2e8f0;border-radius:10px;font-family:Poppins,sans-serif;font-size:.9rem;width:200px;">
                </div>
                <div>
                    <label style="display:block;font-size:.85rem;color:#64748b;margin-bottom:4px;">Umur</label>
                    <input type="number" name="umur" placeholder="Umur" required min="1" max="120"
                        style="padding:10px 14px;border:2px solid #e2e8f0;border-radius:10px;font-family:Poppins,sans-serif;font-size:.9rem;width:90px;">
                </div>
                <div>
                    <label style="display:block;font-size:.85rem;color:#64748b;margin-bottom:4px;">Jenis Kelamin</label>
                    <select name="jenis_kelamin" required
                        style="padding:10px 14px;border:2px solid #e2e8f0;border-radius:10px;font-family:Poppins,sans-serif;font-size:.9rem;">
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
                <div>
                    <label style="display:block;font-size:.85rem;color:#64748b;margin-bottom:4px;">Keluhan</label>
                    <input type="text" name="keluhan" placeholder="Keluhan utama"
                        style="padding:10px 14px;border:2px solid #e2e8f0;border-radius:10px;font-family:Poppins,sans-serif;font-size:.9rem;width:200px;">
                </div>
                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-plus"></i> Simpan
                </button>
            </form>
        </div>

        <div class="dashboard-card">
            <div class="dashboard-card-header">
                <h3><i class="fa-solid fa-list"></i> Daftar Pasien</h3>
            </div>
            <div style="overflow-x:auto;">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Umur</th>
                            <th>Jenis Kelamin</th>
                            <th>Keluhan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 1;
                    while ($row = $list_pasien->fetch_assoc()):
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= $row['umur'] ?> thn</td>
                            <td><?= $row['jenis_kelamin'] ?></td>
                            <td><?= htmlspecialchars($row['keluhan'] ?: '-') ?></td>
                            <td>
                                <a href="dashboard.php?page=pasien&hapus_pasien=<?= $row['id'] ?>"
                                   class="btn-icon btn-delete"
                                   onclick="return confirm('Hapus pasien ini?')">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    <?php if ($total_pasien == 0): ?>
                        <tr><td colspan="6" style="text-align:center;color:#94a3b8;padding:30px;">Belum ada data pasien.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php elseif ($page === 'dokter'): ?>
        <!-- ====== HALAMAN: DOKTER ====== -->
        <h1>Data Dokter</h1>

        <?php if (isset($_GET['msg'])): ?>
            <div class="alert" style="margin-bottom:20px;padding:12px;background:#d1fae5;color:#10b981;border-radius:10px;border:1px solid #a7f3d0;">
                <i class="fa-solid fa-circle-check"></i>
                <?= $_GET['msg'] === 'tambah' ? 'Dokter berhasil ditambahkan.' : 'Dokter berhasil dihapus.' ?>
            </div>
        <?php endif; ?>

        <div class="dashboard-card">
            <div class="dashboard-card-header">
                <h3><i class="fa-solid fa-user-plus"></i> Tambah Dokter Baru</h3>
            </div>
            <form method="POST" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
                <input type="hidden" name="aksi" value="tambah_dokter">
                <div>
                    <label style="display:block;font-size:.85rem;color:#64748b;margin-bottom:4px;">Nama Dokter</label>
                    <input type="text" name="nama" placeholder="dr. Nama Lengkap" required
                        style="padding:10px 14px;border:2px solid #e2e8f0;border-radius:10px;font-family:Poppins,sans-serif;font-size:.9rem;width:200px;">
                </div>
                <div>
                    <label style="display:block;font-size:.85rem;color:#64748b;margin-bottom:4px;">Spesialis</label>
                    <input type="text" name="spesialis" placeholder="Sp.THT, Sp.A, dsb" required
                        style="padding:10px 14px;border:2px solid #e2e8f0;border-radius:10px;font-family:Poppins,sans-serif;font-size:.9rem;width:160px;">
                </div>
                <div>
                    <label style="display:block;font-size:.85rem;color:#64748b;margin-bottom:4px;">Jadwal Praktik</label>
                    <input type="text" name="jadwal" placeholder="Senin–Jumat, 08.00–14.00" required
                        style="padding:10px 14px;border:2px solid #e2e8f0;border-radius:10px;font-family:Poppins,sans-serif;font-size:.9rem;width:220px;">
                </div>
                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-plus"></i> Simpan
                </button>
            </form>
        </div>

        <div class="dashboard-card">
            <div class="dashboard-card-header">
                <h3><i class="fa-solid fa-list"></i> Daftar Dokter</h3>
            </div>
            <div style="overflow-x:auto;">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Dokter</th>
                            <th>Spesialis</th>
                            <th>Jadwal Praktik</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 1;
                    while ($row = $list_dokter->fetch_assoc()):
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['spesialis']) ?></td>
                            <td><?= htmlspecialchars($row['jadwal']) ?></td>
                            <td>
                                <a href="dashboard.php?page=dokter&hapus_dokter=<?= $row['id'] ?>"
                                   class="btn-icon btn-delete"
                                   onclick="return confirm('Hapus dokter ini?')">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    <?php if ($total_dokter == 0): ?>
                        <tr><td colspan="5" style="text-align:center;color:#94a3b8;padding:30px;">Belum ada data dokter.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php elseif ($page === 'janji'): ?>
        <!-- ====== HALAMAN: JANJI TEMU ====== -->
        <h1>Janji Temu</h1>

        <div class="dashboard-card">
            <div class="dashboard-card-header">
                <h3><i class="fa-solid fa-calendar-plus"></i> Buat Janji Temu Baru</h3>
            </div>
            <form method="POST" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
                <input type="hidden" name="aksi" value="tambah_janji">
                <div>
                    <label style="display:block;font-size:.85rem;color:#64748b;margin-bottom:4px;">Pasien</label>
                    <select name="pasien_id" required
                        style="padding:10px 14px;border:2px solid #e2e8f0;border-radius:10px;font-family:Poppins,sans-serif;font-size:.9rem;min-width:180px;">
                        <option value="">-- Pilih Pasien --</option>
                        <?php
                        $p = $conn->query("SELECT id, nama FROM pasien ORDER BY nama");
                        while ($r = $p->fetch_assoc()):
                        ?>
                            <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['nama']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div>
                    <label style="display:block;font-size:.85rem;color:#64748b;margin-bottom:4px;">Dokter</label>
                    <select name="dokter_id" required
                        style="padding:10px 14px;border:2px solid #e2e8f0;border-radius:10px;font-family:Poppins,sans-serif;font-size:.9rem;min-width:180px;">
                        <option value="">-- Pilih Dokter --</option>
                        <?php
                        $d = $conn->query("SELECT id, nama, spesialis FROM dokter ORDER BY nama");
                        while ($r = $d->fetch_assoc()):
                        ?>
                            <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['nama']) ?> (<?= $r['spesialis'] ?>)</option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div>
                    <label style="display:block;font-size:.85rem;color:#64748b;margin-bottom:4px;">Tanggal</label>
                    <input type="date" name="tanggal" required
                        style="padding:10px 14px;border:2px solid #e2e8f0;border-radius:10px;font-family:Poppins,sans-serif;font-size:.9rem;">
                </div>
                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-plus"></i> Simpan
                </button>
            </form>
        </div>

        <div class="dashboard-card">
            <div class="dashboard-card-header">
                <h3><i class="fa-solid fa-list"></i> Daftar Janji Temu</h3>
            </div>
            <div style="overflow-x:auto;">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Pasien</th>
                            <th>Dokter</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 1;
                    while ($row = $list_janji->fetch_assoc()):
                        $badge_color = $row['status'] === 'Selesai'
                            ? 'background:#d1fae5;color:#10b981;'
                            : 'background:#fef3c7;color:#d97706;';
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama_pasien']) ?></td>
                            <td><?= htmlspecialchars($row['nama_dokter']) ?></td>
                            <td><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                            <td>
                                <span style="padding:4px 12px;border-radius:20px;font-size:.8rem;font-weight:600;<?= $badge_color ?>">
                                    <?= $row['status'] ?>
                                </span>
                            </td>
                            <td style="display:flex;gap:6px;">
                                <?php if ($row['status'] === 'Menunggu'): ?>
                                <a href="dashboard.php?page=janji&selesai_janji=<?= $row['id'] ?>"
                                   class="btn-icon btn-view"
                                   title="Tandai Selesai">
                                    <i class="fa-solid fa-check"></i>
                                </a>
                                <?php endif; ?>
                                <a href="dashboard.php?page=janji&hapus_janji=<?= $row['id'] ?>"
                                   class="btn-icon btn-delete"
                                   onclick="return confirm('Hapus janji ini?')"
                                   title="Hapus">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php elseif ($page === 'artikel'): ?>
        <!-- ====== HALAMAN: ARTIKEL ====== -->
        <h1>Kelola Artikel</h1>

        <?php if (isset($_GET['msg'])): ?>
            <div class="alert" style="margin-bottom:20px;padding:12px;background:#d1fae5;color:#10b981;border-radius:10px;border:1px solid #a7f3d0;">
                <i class="fa-solid fa-circle-check"></i>
                <?php
                    $msgs = ['tambah' => 'Artikel berhasil ditambahkan.', 'hapus' => 'Artikel berhasil dihapus.', 'edit' => 'Artikel berhasil diperbarui.'];
                    echo $msgs[$_GET['msg']] ?? '';
                ?>
            </div>
        <?php endif; ?>

        <div class="dashboard-card">
            <div class="dashboard-card-header">
                <h3><i class="fa-solid fa-plus"></i> Tambah Artikel Baru</h3>
            </div>
            <form method="POST" style="display:flex;flex-direction:column;gap:15px;">
                <input type="hidden" name="aksi" value="tambah_artikel">
                <div>
                    <label style="display:block;font-size:.85rem;color:#64748b;margin-bottom:4px;">Judul Artikel</label>
                    <input type="text" name="judul" placeholder="Judul artikel" required
                        style="width:100%;padding:10px 14px;border:2px solid #e2e8f0;border-radius:10px;font-family:Poppins,sans-serif;font-size:.9rem;">
                </div>
                <div>
                    <label style="display:block;font-size:.85rem;color:#64748b;margin-bottom:4px;">Kategori</label>
                    <select name="kategori" required
                        style="width:100%;padding:10px 14px;border:2px solid #e2e8f0;border-radius:10px;font-family:Poppins,sans-serif;font-size:.9rem;">
                        <option value="Kesehatan THT">Kesehatan THT</option>
                        <option value="Tips Kesehatan">Tips Kesehatan</option>
                        <option value="Informasi Umum">Informasi Umum</option>
                        <option value="Berita Terkini">Berita Terkini</option>
                    </select>
                </div>
                <div>
                    <label style="display:block;font-size:.85rem;color:#64748b;margin-bottom:4px;">URL Gambar</label>
                    <input type="text" name="gambar" placeholder="assets/images/artikel.png"
                        style="width:100%;padding:10px 14px;border:2px solid #e2e8f0;border-radius:10px;font-family:Poppins,sans-serif;font-size:.9rem;">
                    <small style="color:#94a3b8;font-size:.8rem;">Contoh: assets/images/telinga.png atau URL lengkap</small>
                </div>
                <div>
                    <label style="display:block;font-size:.85rem;color:#64748b;margin-bottom:4px;">
                        <i class="fa-solid fa-link"></i> Link Artikel Sumber <span style="color:#94a3b8;">(opsional)</span>
                    </label>
                    <input type="url" name="link_url" placeholder="https://contoh.com/artikel-lengkap"
                        style="width:100%;padding:10px 14px;border:2px solid #e2e8f0;border-radius:10px;font-family:Poppins,sans-serif;font-size:.9rem;">
                    <small style="color:#94a3b8;font-size:.8rem;">Jika diisi, pembaca akan diarahkan ke link ini ketika membuka artikel.</small>
                </div>
                <div>
                    <label style="display:block;font-size:.85rem;color:#64748b;margin-bottom:4px;">Tanggal Publikasi</label>
                    <input type="date" name="tanggal" required value="<?= date('Y-m-d') ?>"
                        style="padding:10px 14px;border:2px solid #e2e8f0;border-radius:10px;font-family:Poppins,sans-serif;font-size:.9rem;">
                </div>
                <div>
                    <label style="display:block;font-size:.85rem;color:#64748b;margin-bottom:4px;">Konten Artikel</label>
                    <textarea name="konten" rows="8" placeholder="Tulis konten artikel di sini..." required
                        style="width:100%;padding:10px 14px;border:2px solid #e2e8f0;border-radius:10px;font-family:Poppins,sans-serif;font-size:.9rem;resize:vertical;"></textarea>
                </div>
                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-save"></i> Simpan Artikel
                </button>
            </form>
        </div>

        <div class="dashboard-card">
            <div class="dashboard-card-header">
                <h3><i class="fa-solid fa-list"></i> Daftar Artikel</h3>
            </div>
            <div style="overflow-x:auto;">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>Link Sumber</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 1;
                    while ($row = $list_artikel->fetch_assoc()):
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['judul']) ?></td>
                            <td><span style="padding:4px 10px;background:#e0f2fe;color:#0284c7;border-radius:15px;font-size:.8rem;"><?= htmlspecialchars($row['kategori']) ?></span></td>
                            <td><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                            <td>
                                <?php if (!empty($row['link_url'])): ?>
                                    <a href="<?= htmlspecialchars($row['link_url']) ?>" target="_blank"
                                       style="color:#0284c7;font-size:.82rem;word-break:break-all;">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                        <?= htmlspecialchars(parse_url($row['link_url'], PHP_URL_HOST) ?: $row['link_url']) ?>
                                    </a>
                                <?php else: ?>
                                    <span style="color:#cbd5e1;font-size:.82rem;">—</span>
                                <?php endif; ?>
                            </td>
                            <td style="display:flex;gap:6px;">
                                <a href="artikel.php?id=<?= $row['id'] ?>" target="_blank"
                                   class="btn-icon btn-view"
                                   title="Lihat Artikel">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <button type="button"
                                   class="btn-icon"
                                   title="Edit Artikel"
                                   onclick="bukaModalEdit(<?= htmlspecialchars(json_encode($row)) ?>)"
                                   style="background:#f0fdf4;color:#16a34a;border:none;cursor:pointer;padding:6px 10px;border-radius:8px;font-size:.85rem;">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <a href="dashboard.php?page=artikel&hapus_artikel=<?= $row['id'] ?>"
                                   class="btn-icon btn-delete"
                                   onclick="return confirm('Hapus artikel ini?')"
                                   title="Hapus">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    <?php if ($total_artikel == 0): ?>
                        <tr><td colspan="6" style="text-align:center;color:#94a3b8;padding:30px;">Belum ada artikel.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php endif; ?>

    </main><!-- /main-content -->
</div><!-- /dashboard-container -->

<!-- ====== MODAL EDIT ARTIKEL ====== -->
<div id="modalEdit" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,.45);align-items:center;justify-content:center;">
    <div style="background:#fff;border-radius:18px;padding:32px;width:90%;max-width:680px;max-height:90vh;overflow-y:auto;box-shadow:0 20px 60px rgba(0,0,0,.25);position:relative;">
        <button onclick="tutupModalEdit()" style="position:absolute;top:16px;right:20px;background:none;border:none;font-size:1.4rem;color:#94a3b8;cursor:pointer;">&times;</button>
        <h3 style="margin-bottom:20px;color:#0284c7;"><i class="fa-solid fa-pen"></i> Edit Artikel</h3>
        <form method="POST" style="display:flex;flex-direction:column;gap:14px;">
            <input type="hidden" name="aksi" value="edit_artikel">
            <input type="hidden" name="id" id="edit_id">
            <div>
                <label style="display:block;font-size:.85rem;color:#64748b;margin-bottom:4px;">Judul Artikel</label>
                <input type="text" name="judul" id="edit_judul" required
                    style="width:100%;padding:10px 14px;border:2px solid #e2e8f0;border-radius:10px;font-family:Poppins,sans-serif;font-size:.9rem;box-sizing:border-box;">
            </div>
            <div>
                <label style="display:block;font-size:.85rem;color:#64748b;margin-bottom:4px;">Kategori</label>
                <select name="kategori" id="edit_kategori" required
                    style="width:100%;padding:10px 14px;border:2px solid #e2e8f0;border-radius:10px;font-family:Poppins,sans-serif;font-size:.9rem;">
                    <option value="Kesehatan THT">Kesehatan THT</option>
                    <option value="Tips Kesehatan">Tips Kesehatan</option>
                    <option value="Informasi Umum">Informasi Umum</option>
                    <option value="Berita Terkini">Berita Terkini</option>
                </select>
            </div>
            <div>
                <label style="display:block;font-size:.85rem;color:#64748b;margin-bottom:4px;">URL Gambar</label>
                <input type="text" name="gambar" id="edit_gambar"
                    style="width:100%;padding:10px 14px;border:2px solid #e2e8f0;border-radius:10px;font-family:Poppins,sans-serif;font-size:.9rem;box-sizing:border-box;">
            </div>
            <div>
                <label style="display:block;font-size:.85rem;color:#64748b;margin-bottom:4px;">
                    <i class="fa-solid fa-link"></i> Link Artikel Sumber <span style="color:#94a3b8;">(opsional)</span>
                </label>
                <input type="url" name="link_url" id="edit_link_url" placeholder="https://contoh.com/artikel-lengkap"
                    style="width:100%;padding:10px 14px;border:2px solid #e2e8f0;border-radius:10px;font-family:Poppins,sans-serif;font-size:.9rem;box-sizing:border-box;">
            </div>
            <div>
                <label style="display:block;font-size:.85rem;color:#64748b;margin-bottom:4px;">Tanggal Publikasi</label>
                <input type="date" name="tanggal" id="edit_tanggal" required
                    style="padding:10px 14px;border:2px solid #e2e8f0;border-radius:10px;font-family:Poppins,sans-serif;font-size:.9rem;">
            </div>
            <div>
                <label style="display:block;font-size:.85rem;color:#64748b;margin-bottom:4px;">Konten Artikel</label>
                <textarea name="konten" id="edit_konten" rows="7" required
                    style="width:100%;padding:10px 14px;border:2px solid #e2e8f0;border-radius:10px;font-family:Poppins,sans-serif;font-size:.9rem;resize:vertical;box-sizing:border-box;"></textarea>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:4px;">
                <button type="button" onclick="tutupModalEdit()"
                    style="padding:10px 22px;border:2px solid #e2e8f0;border-radius:10px;background:#fff;color:#64748b;font-family:Poppins,sans-serif;cursor:pointer;">
                    Batal
                </button>
                <button type="submit"
                    style="padding:10px 22px;border:none;border-radius:10px;background:#0284c7;color:#fff;font-family:Poppins,sans-serif;font-weight:600;cursor:pointer;">
                    <i class="fa-solid fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function bukaModalEdit(data) {
    document.getElementById('edit_id').value       = data.id;
    document.getElementById('edit_judul').value    = data.judul;
    document.getElementById('edit_konten').value   = data.konten;
    document.getElementById('edit_gambar').value   = data.gambar   || '';
    document.getElementById('edit_link_url').value = data.link_url || '';
    document.getElementById('edit_tanggal').value  = data.tanggal;

    const sel = document.getElementById('edit_kategori');
    for (let opt of sel.options) {
        opt.selected = (opt.value === data.kategori);
    }

    const modal = document.getElementById('modalEdit');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function tutupModalEdit() {
    document.getElementById('modalEdit').style.display = 'none';
    document.body.style.overflow = '';
}

// Klik area gelap di luar modal → tutup
document.getElementById('modalEdit').addEventListener('click', function(e) {
    if (e.target === this) tutupModalEdit();
});
</script>

</body>
</html>