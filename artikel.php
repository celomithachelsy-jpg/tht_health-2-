<?php
session_start();
require_once 'config/config.php';

// Ambil ID artikel dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Query artikel
$query = $conn->query("SELECT * FROM artikel WHERE id = $id");
if ($query->num_rows == 0) {
    header("Location: landing.php");
    exit;
}
$artikel = $query->fetch_assoc();

// Jika artikel punya link sumber, redirect langsung ke sana
if (!empty($artikel['link_url'])) {
    header("Location: " . $artikel['link_url']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($artikel['judul']) ?> - THT Health</title>
    <link rel="stylesheet" href="assets/style/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

    <div class="bubbles">
        <span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span>
    </div>

    <nav>
        <h2>THT Health</h2>
        <ul>
            <li><a href="landing.php#home"><i class="fa-solid fa-home"></i> Beranda</a></li>
            <li><a href="landing.php#informasi">Informasi</a></li>
            <li><a href="landing.php#berita">Berita</a></li>
            <li><a href="landing.php#about">Tim Kami</a></li>
            <li><a href="landing.php#contact">Kontak</a></li>
        </ul>
    </nav>

    <section>
        <div class="content-wrapper" style="max-width:900px;margin:0 auto;">
            <div style="margin-bottom:20px;">
                <span class="news-meta" style="font-size:0.9rem;">
                    📅 <?= date('d F Y', strtotime($artikel['tanggal'])) ?> &nbsp;•&nbsp; 
                    <i class="fa-solid fa-tag"></i> <?= htmlspecialchars($artikel['kategori']) ?>
                </span>
            </div>
            
            <h1 style="margin-bottom:20px;color:#0284c7;"><?= htmlspecialchars($artikel['judul']) ?></h1>
            
            <?php if (!empty($artikel['gambar'])): ?>
            <div class="card" style="margin-bottom:30px;">
                <img src="<?= htmlspecialchars($artikel['gambar']) ?>" 
                     style="width:100%;height:auto;max-height:500px;object-fit:cover;"
                     alt="<?= htmlspecialchars($artikel['judul']) ?>">
            </div>
            <?php endif; ?>

            <div style="line-height:1.8;font-size:1.05rem;color:#334155;">
                <?= nl2br(htmlspecialchars($artikel['konten'])) ?>
            </div>

            <div style="margin-top:40px;padding-top:20px;border-top:2px solid #e2e8f0;">
                <a href="landing.php#berita" class="btn-primary">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Berita
                </a>
            </div>
        </div>
    </section>

    <footer>
        <div class="footer-content">
            <img src="assets/images/logo THT.png" class="footer-logo" alt="Logo THT Health">
            <div class="footer-text">
                <h3>THT Health</h3>
                <p>© 2026 THT Health — Platform Informasi Kesehatan Telinga, Hidung, dan Tenggorokan.<br>
                Dibuat oleh Mahasiswa Promosi Kesehatan, Politeknik Negeri Jember.</p>
            </div>
        </div>
    </footer>

</body>
</html>