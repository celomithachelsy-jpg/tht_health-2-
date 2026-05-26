<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="THT Health — Sumber informasi terpercaya seputar kesehatan Telinga, Hidung, dan Tenggorokan.">
    <title>THT Health — Informasi Kesehatan Telinga, Hidung & Tenggorokan</title>
    <link rel="stylesheet" href="assets/style/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <!-- BUBBLES -->
    <div class="bubbles">
        <span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span>
    </div>

    <!-- NAVBAR -->
    <nav>
    <div class="nav-logo">
        <img src="assets/images/logo THT.png" alt="Logo THT Health">
        <h2>THT Health</h2>
    </div>
    <ul>
        <li><a href="#home">Beranda</a></li>
        <li><a href="#informasi">Informasi</a></li>
        <li><a href="#berita">Artikel</a></li>
        <li><a href="#about">Tim Kami</a></li>
        <li><a href="#contact">Kontak</a></li>
    </ul>

    <!-- USER ICON -->
    <div class="nav-user">
        <?php if (isset($_SESSION['user_id'])): ?>
            <div class="nav-user-btn" id="userDropdownToggle">
                <div class="nav-user-avatar">
                    <i class="fa-solid fa-user"></i>
                </div>
                <span class="nav-user-name"><?= htmlspecialchars($_SESSION['username']) ?></span>
                <i class="fa-solid fa-chevron-down nav-chevron"></i>
            </div>
            <div class="nav-user-dropdown" id="userDropdown">
                <div class="nav-dropdown-header">
                    <div class="nav-dropdown-avatar">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div>
                        <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>
                        <span class="nav-dropdown-role"><?= ucfirst($_SESSION['role']) ?></span>
                    </div>
                </div>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="dashboard.php" class="nav-dropdown-item">
                    <i class="fa-solid fa-gauge"></i> Dashboard
                </a>
                <?php endif; ?>
                <a href="logout.php" class="nav-dropdown-item nav-dropdown-logout">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>
        <?php else: ?>
            <a href="login.php" class="nav-login-btn">
                <i class="fa-solid fa-user"></i> Login
            </a>
        <?php endif; ?>
    </div>
</nav>

    <!-- HOME / HERO -->
    <section id="home">
        <div class="hero-content">

            <!-- Teks kiri -->
            <div class="hero-text">
                <span class="hero-badge">🩺 Platform Kesehatan THT</span>
                <h1>Selamat Datang di<br><span class="hero-highlight">THT Health</span></h1>
                <p>
                    <strong>THT Health</strong> adalah platform informasi kesehatan yang berfokus pada
                    organ <em>Telinga, Hidung, dan Tenggorokan</em>. Kami hadir untuk membantu
                    Anda memahami fungsi, risiko, dan cara menjaga kesehatan ketiga organ vital ini.
                </p>
                <div class="hero-tags">
                    <span class="hero-tag">🦻 Telinga</span>
                    <span class="hero-tag">👃 Hidung</span>
                    <span class="hero-tag">🗣️ Tenggorokan</span>
                </div>
            </div>

            
            </div>

        </div>
    </section>

    <div class="wave-divider">
        <svg viewBox="0 0 1440 320">
            <path fill="#dff6ff" fill-opacity="1" d="M0,192L60,186.7C120,181,240,171,360,181.3C480,192,600,224,720,224C840,224,960,192,1080,170.7C1200,149,1320,139,1380,133.3L1440,128L1440,320L0,320Z" />
        </svg>
    </div>

    <!-- INFORMASI -->
    <section id="informasi">
        <h2>Informasi Kesehatan</h2>
        <p class="section-subtitle">Pelajari lebih lanjut tentang kesehatan organ vital Anda</p>

        <div class="card-container">

            <div class="card">
                <div class="card-img-wrapper">
                    <img src="assets/images/telinga.png" alt="Telinga">
                </div>
                <div class="card-body">
                    <h3>Telinga</h3>
                    <p>Telinga adalah organ pendengaran sekaligus pusat keseimbangan tubuh. Organ ini sangat rentan terhadap infeksi, penumpukan kotoran, dan paparan suara keras.</p>
                    <a href="telinga.php" class="card-link">Pelajari Lebih Lanjut &rarr;</a>
                </div>
            </div>

            <div class="card">
                <div class="card-img-wrapper">
                    <img src="assets/images/hidung.png" alt="Hidung">
                </div>
                <div class="card-body">
                    <h3>Hidung</h3>
                    <p>Hidung berperan sebagai filter udara alami tubuh — menyaring debu, kuman, dan polutan sebelum masuk ke paru-paru. Gangguan seperti alergi dan sinusitis perlu diwaspadai.</p>
                    <a href="hidung.php" class="card-link">Pelajari Lebih Lanjut &rarr;</a>
                </div>
            </div>

            <div class="card">
                <div class="card-img-wrapper">
                    <img src="assets/images/tenggorokan.png" alt="Tenggorokan">
                </div>
                <div class="card-body">
                    <h3>Tenggorokan</h3>
                    <p>Tenggorokan menghubungkan rongga mulut ke saluran napas dan saluran cerna. Radang tenggorokan, amandel, dan infeksi saluran napas atas sering dijumpai.</p>
                    <a href="tenggorokan.php" class="card-link">Pelajari Lebih Lanjut &rarr;</a>
                </div>
            </div>

        </div>
    </section>

    <!-- BERITA -->
    <section id="berita">
        <h2>Artikel Kesehatan</h2>
        <p class="section-subtitle">Artikel & tips terkini seputar kesehatan THT</p>

        <?php
        require_once 'config/config.php';

        // Cek apakah tabel artikel sudah ada
        $table_check = $conn->query("SHOW TABLES LIKE 'artikel'");
        $artikel_count = 0;

        if ($table_check && $table_check->num_rows > 0) {
            $artikel_list = $conn->query("SELECT * FROM artikel ORDER BY tanggal DESC LIMIT 3");
            $artikel_count = $artikel_list ? $artikel_list->num_rows : 0;
        }

        if ($artikel_count > 0):
            $artikel_utama = $artikel_list->fetch_assoc();
        ?>

            <div class="news-layout">

                <div class="news-featured">
                    <div class="news-featured-img">
                        <img src="<?= htmlspecialchars($artikel_utama['gambar'] ?: 'assets/images/telinga.png') ?>" alt="<?= htmlspecialchars($artikel_utama['judul']) ?>">
                    </div>
                    <div class="news-featured-body">
                        <span class="news-meta">📅 <?= date('d F Y', strtotime($artikel_utama['tanggal'])) ?> &nbsp;•&nbsp; <?= htmlspecialchars($artikel_utama['kategori']) ?></span>
                        <h3><?= htmlspecialchars($artikel_utama['judul']) ?></h3>
                        <p><?= htmlspecialchars(substr($artikel_utama['konten'], 0, 200)) ?>...</p>
                        <a href="artikel.php?id=<?= $artikel_utama['id'] ?>" class="btn-primary">Baca Selengkapnya &rarr;</a>
                    </div>
                </div>

                <div class="news-side">

                    <?php while ($artikel = $artikel_list->fetch_assoc()): ?>
                        <div class="news-side-card">
                            <img src="<?= htmlspecialchars($artikel['gambar'] ?: 'assets/images/hidung.png') ?>" alt="<?= htmlspecialchars($artikel['judul']) ?>">
                            <div class="news-side-body">
                                <span class="news-meta">📅 <?= date('d F Y', strtotime($artikel['tanggal'])) ?></span>
                                <h4><?= htmlspecialchars($artikel['judul']) ?></h4>
                                <p><?= htmlspecialchars(substr($artikel['konten'], 0, 120)) ?>...</p>
                                <a href="artikel.php?id=<?= $artikel['id'] ?>" class="berita-link-text">Baca Selengkapnya &rarr;</a>
                            </div>
                        </div>
                    <?php endwhile; ?>

                </div>

            </div>

        <?php else: ?>
            <!-- Tampilan default jika belum ada artikel -->
            <div class="news-layout">

                <div class="news-featured">
                    <div class="news-featured-img">
                        <img src="assets/images/telinga.jpg" alt="Berita Telinga">
                    </div>
                    <div class="news-featured-body">
                        <span class="news-meta">📅 21 Mei 2026 &nbsp;•&nbsp; Kesehatan THT</span>
                        <h3>Tips Menjaga Kesehatan Telinga</h3>
                        <p>Kebiasaan sehari-hari seperti membersihkan telinga secara berlebihan justru bisa membahayakan. Simak panduan lengkap dari para ahli THT tentang cara merawat telinga yang benar.</p>
                        <a href="https://share.google/ryVVBRoZUVhG3eAaj" class="btn-primary" target="_blank" rel="noopener noreferrer">Baca Selengkapnya &rarr;</a>
                    </div>
                </div>

                <div class="news-side">

                    <div class="news-side-card">
                        <img src="assets/images/hidung.png" alt="Berita Hidung">
                        <div class="news-side-body">
                            <span class="news-meta">📅 20 Mei 2026</span>
                            <h4>Tips Menjaga Kesehatan Hidung</h4>
                            <p>Hidung tersumbat bukan sekadar gangguan ringan — bisa jadi tanda sinusitis kronis atau alergi yang membutuhkan penanganan tepat.</p>
                            <a href="https://share.google/iL184tXmzvdpJ6SbD" class="berita-link-text" target="_blank" rel="noopener noreferrer">Baca Selengkapnya &rarr;</a>
                        </div>
                    </div>

                    <div class="news-side-card">
                        <img src="assets/images/tenggorokan.png" alt="Berita Tenggorokan">
                        <div class="news-side-body">
                            <span class="news-meta">📅 19 Mei 2026</span>
                            <h4>Tips Menjaga Kesehatan Tenggorokan</h4>
                            <p>Sering merasakan tenggorokan gatal atau suara serak? Ini bisa menjadi sinyal bahwa tenggorokan Anda membutuhkan perhatian lebih.</p>
                            <a href="https://share.google/juDwLuete4J4EpxPl" class="berita-link-text" target="_blank" rel="noopener noreferrer">Baca Selengkapnya &rarr;</a>
                        </div>
                    </div>

                </div>

            </div>
        <?php endif; ?>
    </section>

    <!-- ABOUT / TIM -->
    <section id="about">
        <h2>Tim Kami</h2>

        <div class="member-container">

            <div class="member-card">
                <div class="member-img-ring"><img src="assets/images/celoo.png" alt="Chelsy"></div>
                <h4>Chelsy Celomitha</h4>
                <p class="nim">(G43252217)</p>
                <div class="social-links">
                    <a href="https://instagram.com/clchlsy" class="social-btn ig" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://wa.me/6285334687533" class="social-btn wa" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>

            <div class="member-card">
                <div class="member-img-ring"><img src="assets/images/ziffa.png" alt="Azza"></div>
                <h4>Azza Nayla N.R</h4>
                <p class="nim">(G43251965)</p>
                <div class="social-links">
                    <a href="https://instagram.com/azaanaylanr" class="social-btn ig" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://wa.me/628819602091" class="social-btn wa" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>

            <div class="member-card">
                <div class="member-img-ring"><img src="assets/images/inka.png" alt="Inka"></div>
                <h4>Inka Julieta P.</h4>
                <p class="nim">(G43251918)</p>
                <div class="social-links">
                    <a href="https://instagram.com/inkk_prxtwi" class="social-btn ig" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://wa.me/6285745438499" class="social-btn wa" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>

            <div class="member-card">
                <div class="member-img-ring"><img src="assets/images/rara.png" alt="Maharani"></div>
                <h4>Maharani A.A</h4>
                <p class="nim">(G43252053)</p>
                <div class="social-links">
                    <a href="https://instagram.com/raramhrnzh" class="social-btn ig" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://wa.me/6281358968399" class="social-btn wa" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>

        </div>
    </section>

    <!-- KONTAK -->
    <section id="contact">
        <h2>Hubungi Kami</h2>
        <p class="section-subtitle"><i class="fa-solid fa-clock"></i> Kami siap menjawab pertanyaan Anda</p>

        <div class="contact-container">
            <div class="contact-info-card">
                <div class="contact-header">
                    <div class="contact-icon-large">💬</div>
                    <h3>Mari Terhubung!</h3>
                    <p>THT Health hadir sebagai media edukasi dan informasi kesehatan Telinga, Hidung, dan Tenggorokan (THT).
                        Kami terbuka untuk pertanyaan, konsultasi informasi, serta kerja sama dalam kegiatan edukasi dan promosi kesehatan.</p>
                </div>

                <div class="contact-methods">
                    <a href="mailto:tim@ththealth.com" class="contact-method-card">
                        <div class="contact-method-icon" style="background:#fef3c7;">📧</div>
                        <div class="contact-method-info">
                            <strong>Email Kami</strong>
                            <span>tim@ththealth.com</span>
                        </div>
                    </a>

                    <a href="https://wa.me/6281234567890?text=Halo%20THT%20Health" target="_blank" rel="noopener noreferrer" class="contact-method-card">
                        <div class="contact-method-icon" style="background:#d1fae5;">📱</div>
                        <div class="contact-method-info">
                            <strong>WhatsApp</strong>
                            <span>+62 812-3456-7890</span>
                        </div>
                    </a>

                    <a href="https://maps.google.com/?q=Jember+Jawa+Timur+Indonesia" target="_blank" rel="noopener noreferrer" class="contact-method-card">
                        <div class="contact-method-icon" style="background:#fecaca;">📍</div>
                        <div class="contact-method-info">
                            <strong>Lokasi</strong>
                            <span>Jember, Jawa Timur</span>
                        </div>
                    </a>

                    <a href="https://polije.ac.id/promosi-kesehatan/" target="_blank" rel="noopener noreferrer" class="contact-method-card">
                        <div class="contact-method-icon" style="background:#e0e7ff;">🎓</div>
                        <div class="contact-method-info">
                            <strong>Program Studi</strong>
                            <span>Promosi Kesehatan — Kelas C</span>
                        </div>
                    </a>
                </div>

                <div class="contact-footer">
                    <p style="font-size:0.9rem;color:#64748b;margin:0;">
                         Bersama membangun edukasi kesehatan THT yang informatif dan bermanfaat
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
   <footer>
    <div class="footer-content">

        <!-- Baris atas: Logo Polije -->
        <!-- Baris atas: Logo Polije -->
<div class="footer-top">
    <!-- <img src="https://ibb.co.com/ZRwwMKG9" alt="Logo Politeknik Negeri Jember"> -->
</div>

        <!-- Baris bawah: Logo THT + Teks -->
        <div class="footer-bottom">
            <img src="assets/images/remove.png" class="footer-logo" alt="Logo THT Health">
        <div class="footer-text">
                <h3>THT Health</h3>
                <p>
                    <a href="admin.php" title="Admin">©</a>
                    2026 THT Health — Platform Informasi Kesehatan Telinga, Hidung, dan Tenggorokan.<br>
                    Dibuat oleh Mahasiswa Promosi Kesehatan, Politeknik Negeri Jember.
                </p>
            </div>
        </div>

    </div>
</footer>

<script>
    const toggle = document.getElementById('userDropdownToggle');
    const dropdown = document.getElementById('userDropdown');
    const chevron = document.querySelector('.nav-chevron');

    if (toggle) {
        toggle.addEventListener('click', function (e) {
            e.stopPropagation();
            const isOpen = dropdown.classList.contains('open');
            dropdown.classList.toggle('open');
            chevron.classList.toggle('open');
        });

        document.addEventListener('click', function () {
            dropdown.classList.remove('open');
            chevron.classList.remove('open');
        });

        dropdown.addEventListener('click', function (e) {
            e.stopPropagation();
        });
    }
</script>

</body>

</html>