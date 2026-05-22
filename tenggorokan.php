<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenggorokan - THT Health</title>
    <link rel="stylesheet" href="assets/style/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* ============================================================
           LAYOUT TIGA KOLOM — sidebar kiri, konten tengah, sidebar kanan
           ============================================================ */
        .page-layout {
            display: grid;
            grid-template-columns: 210px 1fr 190px;
            gap: 28px;
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 32px 60px;
            align-items: start;
        }

        /* ============================================================
           SIDEBAR KIRI — Table of Contents
           ============================================================ */
        .sidebar-left {
            position: sticky;
            top: 90px;
        }

        .toc-panel {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        }

        .toc-panel .toc-header {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: #94a3b8;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .toc-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 10px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 13px;
            color: #64748b;
            margin-bottom: 2px;
            text-decoration: none;
            transition: background .15s, color .15s;
            border-left: 3px solid transparent;
        }

        .toc-item:hover {
            background: #f1f5f9;
            color: #1e40af;
        }

        .toc-item.active {
            background: #eff6ff;
            color: #1d4ed8;
            font-weight: 600;
            border-left-color: #3b82f6;
        }

        .toc-item i {
            font-size: 14px;
            width: 16px;
            text-align: center;
            flex-shrink: 0;
        }

        .toc-divider {
            height: 1px;
            background: #e2e8f0;
            margin: 12px 0;
        }

        .reading-progress-wrap {
            margin-top: 14px;
        }

        .reading-progress-wrap span {
            font-size: 11px;
            color: #94a3b8;
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }

        .reading-bar-bg {
            height: 4px;
            background: #e2e8f0;
            border-radius: 99px;
            overflow: hidden;
        }

        .reading-bar-fill {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #3b82f6, #0ea5e9);
            border-radius: 99px;
            transition: width .3s ease;
        }

        /* ============================================================
           KONTEN UTAMA — tidak diubah, hanya dibungkus
           ============================================================ */
        .main-content {
            min-width: 0; /* penting agar grid tidak overflow */
        }

        /* ============================================================
           SIDEBAR KANAN — Fakta & Tips
           ============================================================ */
        .sidebar-right {
            position: sticky;
            top: 90px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .fact-panel,
        .tip-panel,
        .warning-mini-panel {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 18px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        }

        .panel-header {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: #94a3b8;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .fact-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 12px 8px;
            border-radius: 12px;
            background: #f8fafc;
            margin-bottom: 8px;
            border: 1px solid #e2e8f0;
            transition: transform .2s;
        }

        .fact-item:last-child {
            margin-bottom: 0;
        }

        .fact-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .fact-num {
            font-size: 26px;
            font-weight: 700;
            color: #0284c7;
            line-height: 1;
        }

        .fact-unit {
            font-size: 11px;
            font-weight: 600;
            color: #0284c7;
        }

        .fact-desc {
            font-size: 11px;
            color: #64748b;
            margin-top: 5px;
            line-height: 1.4;
        }

        /* tip panel */
        .tip-panel {
            background: linear-gradient(135deg, #eff6ff 0%, #e0f2fe 100%);
            border-color: #bae6fd;
        }

        .tip-panel .panel-header {
            color: #0369a1;
        }

        .tip-text {
            font-size: 12.5px;
            color: #0c4a6e;
            line-height: 1.7;
        }

        .tip-icon {
            font-size: 28px;
            text-align: center;
            margin-bottom: 8px;
        }

        /* warning mini panel */
        .warning-mini-panel {
            background: #fef2f2;
            border-color: #fecaca;
        }

        .warning-mini-panel .panel-header {
            color: #dc2626;
        }

        .warning-mini-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .warning-mini-list li {
            font-size: 11.5px;
            color: #7f1d1d;
            padding: 5px 0;
            border-bottom: 1px solid #fecaca;
            display: flex;
            align-items: flex-start;
            gap: 6px;
            line-height: 1.4;
        }

        .warning-mini-list li:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .warning-mini-list li i {
            color: #dc2626;
            font-size: 12px;
            margin-top: 2px;
            flex-shrink: 0;
        }

        /* ============================================================
           RESPONSIVE — sembunyikan sidebar di layar kecil
           ============================================================ */
        @media (max-width: 1024px) {
            .page-layout {
                grid-template-columns: 1fr;
                padding: 0 20px 60px;
            }

            .sidebar-left,
            .sidebar-right {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .page-layout {
                padding: 0 16px 60px;
            }
        }
    </style>
</head>
<body>

    <div class="bubbles">
        <span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span>
    </div>

    <nav>
        <div class="nav-logo">
        <img src="assets/images/logo THT.png" alt="Logo THT Health">
        <h2>THT Health</h2>
    </div>
        <ul>
            <li><a href="landing.php#home"><i class="fa-solid fa-home"></i> Beranda</a></li>
            <li><a href="landing.php#informasi">Informasi</a></li>
            <li><a href="landing.php#berita">Berita</a></li>
            <li><a href="landing.php#about">Tim Kami</a></li>
            <li><a href="landing.php#contact">Kontak</a></li>
        </ul>
    </nav>

    <section>
        <h1>Kesehatan Tenggorokan</h1>
        <div class="card" style="max-width:800px;margin:0 auto 30px;">
            <img src="assets/images/tenggorokanL.png" style="width:100%;height:auto;max-height:400px;object-fit:cover;">
        </div>

        <!-- ======= LAYOUT TIGA KOLOM MULAI DI SINI ======= -->
        <div class="page-layout">

            <!-- ===== SIDEBAR KIRI ===== -->
            <aside class="sidebar-left" aria-label="Navigasi halaman">
                <div class="toc-panel">
                    <div class="toc-header">
                        <i class="fa-solid fa-list"></i> Informasi
                    </div>

                    <a href="#deskripsi" class="toc-item active">
                        <i class="fa-solid fa-circle-info"></i> Deskripsi
                    </a>
                    <a href="#anatomi" class="toc-item">
                        <i class="fa-solid fa-microscope"></i> Anatomi
                    </a>
                    <a href="#fungsi" class="toc-item">
                        <i class="fa-solid fa-gears"></i> Fungsi Utama
                    </a>
                    <a href="#masalah" class="toc-item">
                        <i class="fa-solid fa-triangle-exclamation"></i> Masalah Umum
                    </a>
                    <a href="#tips" class="toc-item">
                        <i class="fa-solid fa-leaf"></i> Tips Sehat
                    </a>
                    <a href="#makanan" class="toc-item">
                        <i class="fa-solid fa-apple-whole"></i> Makanan Baik
                    </a>
                    <a href="#dokter" class="toc-item">
                        <i class="fa-solid fa-stethoscope"></i> Kapan ke Dokter
                    </a>
                    <a href="#fakta" class="toc-item">
                        <i class="fa-solid fa-star"></i> Fakta Menarik
                    </a>

                    <div class="toc-divider"></div>

                    <div class="reading-progress-wrap">
                        <span>
                            <span>Kemajuan membaca</span>
                            <span id="progress-pct">0%</span>
                        </span>
                        <div class="reading-bar-bg">
                            <div class="reading-bar-fill" id="reading-bar"></div>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- ===== KONTEN UTAMA ===== -->
            <div class="main-content content-wrapper">

                <h2 id="deskripsi" class="judul-table">Deskripsi</h2>
                <div style="background:#e0f2fe;padding:24px;border-radius:16px;margin:25px 0;box-shadow:0 4px 12px rgba(0,0,0,0.08);">

    <h3 style="color:#0284c7;margin-top:0;font-size:1.2rem;">
    </h3>

    <p style="font-size:1rem;line-height:1.8;color:#0f172a;margin-bottom:16px;text-align:justify;">
        Tenggorokan merupakan bagian penting dari sistem pernapasan dan pencernaan yang berfungsi sebagai jalur udara,
        suara, serta makanan menuju ke organ yang lebih dalam. Kesehatan tenggorokan sangat penting untuk menjaga
        kemampuan berbicara, menelan, dan bernapas dengan normal.
    </p>

    <p style="font-size:1rem;line-height:1.8;color:#0f172a;margin:0;text-align:justify;">
        Gangguan pada tenggorokan sering disebabkan oleh infeksi, kebiasaan buruk seperti merokok, serta paparan
        udara kotor yang dapat menyebabkan peradangan atau iritasi. Tenggorokan yang sehat memungkinkan kita untuk
        berkomunikasi dengan lancar, menikmati makanan, dan bernapas dengan nyaman.
    </p>

</div>

                <h2 id="anatomi">Anatomi Tenggorokan</h2>
                <p>
                    Tenggorokan terdiri dari beberapa bagian penting yang bekerja sama untuk menjalankan fungsinya:
                </p>
                <div class="info-box" style="background:#e0f2fe;padding:20px;border-radius:12px;margin:20px 0;border-left:4px solid #0284c7;">
                    <ul style="text-align:left;line-height:2;margin:0;padding-left:20px;">
                        <li><strong>Faring (Pharynx):</strong> Saluran yang menghubungkan hidung dan mulut ke laring dan esofagus</li>
                        <li><strong>Laring (Larynx):</strong> Kotak suara yang mengandung pita suara untuk berbicara</li>
                        <li><strong>Tonsil (Amandel):</strong> Jaringan limfoid yang berfungsi sebagai pertahanan tubuh</li>
                        <li><strong>Epiglotis:</strong> Katup yang mencegah makanan masuk ke saluran pernapasan</li>
                        <li><strong>Pita Suara:</strong> Menghasilkan suara saat udara melewatinya</li>
                    </ul>
                </div>

                <h2 id="fungsi">Fungsi Utama Tenggorokan</h2>
                <div class="table-responsive">
                    <table class="custom-table">
                        <tr>
                            <th>Fungsi</th>
                            <th>Penjelasan</th>
                            <th>Pentingnya</th>
                        </tr>
                        <tr>
                            <td>Jalur Pernapasan</td>
                            <td>Mengalirkan udara dari hidung/mulut ke paru-paru</td>
                            <td>Vital untuk kehidupan dan oksigenasi tubuh</td>
                        </tr>
                        <tr>
                            <td>Jalur Pencernaan</td>
                            <td>Menyalurkan makanan dan minuman ke esofagus</td>
                            <td>Memungkinkan nutrisi masuk ke tubuh</td>
                        </tr>
                        <tr>
                            <td>Produksi Suara</td>
                            <td>Pita suara menghasilkan suara untuk berbicara</td>
                            <td>Komunikasi verbal dan ekspresi diri</td>
                        </tr>
                        <tr>
                            <td>Sistem Pertahanan</td>
                            <td>Tonsil melawan bakteri dan virus</td>
                            <td>Mencegah infeksi masuk ke tubuh</td>
                        </tr>
                    </table>
                </div>

                <h2 id="masalah">Masalah Umum pada Tenggorokan</h2>
                <div class="table-responsive">
                    <table class="custom-table">
                        <tr>
                            <th>Masalah</th>
                            <th>Penjelasan</th>
                            <th>Penyebab</th>
                            <th>Gejala</th>
                        </tr>
                        <tr>
                            <td>Radang Tenggorokan (Faringitis)</td>
                            <td>Peradangan pada bagian tenggorokan</td>
                            <td>Virus atau bakteri, udara kering</td>
                            <td>Sakit saat menelan, tenggorokan kering</td>
                        </tr>
                        <tr>
                            <td>Tonsilitis</td>
                            <td>Peradangan pada amandel</td>
                            <td>Infeksi berulang, bakteri streptococcus</td>
                            <td>Demam, sakit tenggorokan, sulit menelan</td>
                        </tr>
                        <tr>
                            <td>Laringitis</td>
                            <td>Peradangan pada laring/pita suara</td>
                            <td>Penggunaan suara berlebihan, infeksi</td>
                            <td>Suara serak, kehilangan suara</td>
                        </tr>
                        <tr>
                            <td>Batuk Kronis</td>
                            <td>Batuk dalam jangka panjang</td>
                            <td>Iritasi, infeksi, alergi, GERD</td>
                            <td>Batuk terus-menerus, tenggorokan gatal</td>
                        </tr>
                        <tr>
                            <td>GERD (Asam Lambung)</td>
                            <td>Asam lambung naik ke tenggorokan</td>
                            <td>Katup lambung lemah, pola makan buruk</td>
                            <td>Sensasi terbakar, suara serak pagi hari</td>
                        </tr>
                        <tr>
                            <td>Sleep Apnea</td>
                            <td>Henti napas saat tidur</td>
                            <td>Penyempitan saluran napas, obesitas</td>
                            <td>Mendengkur keras, sering terbangun</td>
                        </tr>
                    </table>
                </div>

                <h2 id="tips">Tips Menjaga Kesehatan Tenggorokan</h2>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px;margin:30px 0;">
                    
                    <div class="tip-card" style="background:#fff;padding:24px;border-radius:16px;box-shadow:0 4px 12px rgba(0,0,0,0.08);border-left:4px solid #10b981;">
                        <div style="font-size:2.5rem;margin-bottom:12px;">💧</div>
                        <h3 style="color:#10b981;margin-bottom:10px;font-size:1.1rem;">Minum Air Putih Cukup</h3>
                        <p style="font-size:0.9rem;color:#64748b;line-height:1.7;margin:0;">
                            Konsumsi minimal 8 gelas air per hari untuk menjaga tenggorokan tetap lembap dan mencegah iritasi.
                        </p>
                    </div>

                    <div class="tip-card" style="background:#fff;padding:24px;border-radius:16px;box-shadow:0 4px 12px rgba(0,0,0,0.08);border-left:4px solid #f59e0b;">
                        <div style="font-size:2.5rem;margin-bottom:12px;">🚭</div>
                        <h3 style="color:#f59e0b;margin-bottom:10px;font-size:1.1rem;">Hindari Merokok</h3>
                        <p style="font-size:0.9rem;color:#64748b;line-height:1.7;margin:0;">
                            Rokok merusak pita suara dan meningkatkan risiko kanker tenggorokan. Hindari juga asap rokok pasif.
                        </p>
                    </div>

                    <div class="tip-card" style="background:#fff;padding:24px;border-radius:16px;box-shadow:0 4px 12px rgba(0,0,0,0.08);border-left:4px solid #ef4444;">
                        <div style="font-size:2.5rem;margin-bottom:12px;">🌶️</div>
                        <h3 style="color:#ef4444;margin-bottom:10px;font-size:1.1rem;">Batasi Makanan Pedas</h3>
                        <p style="font-size:0.9rem;color:#64748b;line-height:1.7;margin:0;">
                            Makanan pedas dan asam dapat mengiritasi tenggorokan. Konsumsi secukupnya dan jangan sebelum tidur.
                        </p>
                    </div>

                    <div class="tip-card" style="background:#fff;padding:24px;border-radius:16px;box-shadow:0 4px 12px rgba(0,0,0,0.08);border-left:4px solid #8b5cf6;">
                        <div style="font-size:2.5rem;margin-bottom:12px;">🎤</div>
                        <h3 style="color:#8b5cf6;margin-bottom:10px;font-size:1.1rem;">Jaga Pita Suara</h3>
                        <p style="font-size:0.9rem;color:#64748b;line-height:1.7;margin:0;">
                            Hindari berteriak atau berbicara terlalu keras. Istirahatkan suara saat merasa lelah atau serak.
                        </p>
                    </div>

                    <div class="tip-card" style="background:#fff;padding:24px;border-radius:16px;box-shadow:0 4px 12px rgba(0,0,0,0.08);border-left:4px solid #06b6d4;">
                        <div style="font-size:2.5rem;margin-bottom:12px;">🍯</div>
                        <h3 style="color:#06b6d4;margin-bottom:10px;font-size:1.1rem;">Konsumsi Madu</h3>
                        <p style="font-size:0.9rem;color:#64748b;line-height:1.7;margin:0;">
                            Madu memiliki sifat antibakteri alami yang dapat meredakan tenggorokan dan mempercepat penyembuhan.
                        </p>
                    </div>

                    <div class="tip-card" style="background:#fff;padding:24px;border-radius:16px;box-shadow:0 4px 12px rgba(0,0,0,0.08);border-left:4px solid #ec4899;">
                        <div style="font-size:2.5rem;margin-bottom:12px;">🧘</div>
                        <h3 style="color:#ec4899;margin-bottom:10px;font-size:1.1rem;">Kelola Stres</h3>
                        <p style="font-size:0.9rem;color:#64748b;line-height:1.7;margin:0;">
                            Stres dapat mempengaruhi sistem imun. Lakukan relaksasi dan istirahat yang cukup untuk kesehatan optimal.
                        </p>
                    </div>

                </div>

                <h2 id="makanan">Makanan yang Baik untuk Tenggorokan</h2>
                <div class="info-box" style="background:#fef3c7;padding:24px;border-radius:12px;margin:20px 0;border-left:4px solid #f59e0b;">
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;">
                        <div>
                            <strong style="color:#f59e0b;">🍋 Jeruk &amp; Lemon</strong>
                            <p style="font-size:0.85rem;margin:5px 0 0 0;color:#78716c;">Kaya vitamin C untuk meningkatkan imunitas</p>
                        </div>
                        <div>
                            <strong style="color:#f59e0b;">🥣 Sup Hangat</strong>
                            <p style="font-size:0.85rem;margin:5px 0 0 0;color:#78716c;">Menenangkan tenggorokan dan mudah ditelan</p>
                        </div>
                        <div>
                            <strong style="color:#f59e0b;">🫚 Jahe</strong>
                            <p style="font-size:0.85rem;margin:5px 0 0 0;color:#78716c;">Anti-inflamasi alami yang efektif</p>
                        </div>
                        <div>
                            <strong style="color:#f59e0b;">🥛 Yogurt</strong>
                            <p style="font-size:0.85rem;margin:5px 0 0 0;color:#78716c;">Probiotik untuk kesehatan pencernaan</p>
                        </div>
                        <div>
                            <strong style="color:#f59e0b;">🍌 Pisang</strong>
                            <p style="font-size:0.85rem;margin:5px 0 0 0;color:#78716c;">Lembut dan tidak mengiritasi tenggorokan</p>
                        </div>
                        <div>
                            <strong style="color:#f59e0b;">🧄 Bawang Putih</strong>
                            <p style="font-size:0.85rem;margin:5px 0 0 0;color:#78716c;">Antibakteri dan antivirus alami</p>
                        </div>
                    </div>
                </div>

                <h2 id="dokter">Kapan Harus ke Dokter?</h2>
                <div class="warning-box" style="background:#fee2e2;padding:24px;border-radius:12px;margin:20px 0;border-left:4px solid #ef4444;">
                    <h3 style="color:#ef4444;margin-top:0;font-size:1.1rem;">⚠️ Segera Konsultasi Jika:</h3>
                    <ul style="text-align:left;line-height:2;margin:0;padding-left:20px;color:#7f1d1d;">
                        <li>Sakit tenggorokan berlangsung lebih dari 1 minggu</li>
                        <li>Kesulitan bernapas atau menelan</li>
                        <li>Demam tinggi (&gt;38.5°C) yang tidak turun</li>
                        <li>Suara serak lebih dari 2 minggu</li>
                        <li>Batuk darah atau dahak berdarah</li>
                        <li>Benjolan di leher atau tenggorokan</li>
                        <li>Penurunan berat badan tanpa sebab jelas</li>
                        <li>Nyeri telinga yang menyertai sakit tenggorokan</li>
                    </ul>
                </div>

                <h2 id="fakta">Fakta Menarik tentang Tenggorokan</h2>
                <div style="background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);padding:30px;border-radius:16px;color:white;margin:30px 0;">
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:20px;">
                        <div style="text-align:center;">
                            <div style="font-size:3rem;margin-bottom:10px;">🎵</div>
                            <h4 style="margin:10px 0;font-size:1.1rem;">Pita Suara Unik</h4>
                            <p style="font-size:0.9rem;opacity:0.9;margin:0;">Setiap orang memiliki pita suara yang unik seperti sidik jari, itulah mengapa suara kita berbeda-beda</p>
                        </div>
                        <div style="text-align:center;">
                            <div style="font-size:3rem;margin-bottom:10px;">⚡</div>
                            <h4 style="margin:10px 0;font-size:1.1rem;">Refleks Cepat</h4>
                            <p style="font-size:0.9rem;opacity:0.9;margin:0;">Epiglotis menutup dalam 0.1 detik untuk mencegah makanan masuk ke saluran napas</p>
                        </div>
                        <div style="text-align:center;">
                            <div style="font-size:3rem;margin-bottom:10px;">💪</div>
                            <h4 style="margin:10px 0;font-size:1.1rem;">Otot Kuat</h4>
                            <p style="font-size:0.9rem;opacity:0.9;margin:0;">Tenggorokan memiliki lebih dari 50 otot yang bekerja saat menelan makanan</p>
                        </div>
                    </div>
                </div>

                <div style="background:#e0f2fe;padding:24px;border-radius:12px;margin:30px 0;text-align:center;">
                    <h3 style="color:#0284c7;margin-top:0;">💡 Ingat!</h3>
                    <p style="font-size:1rem;line-height:1.8;margin:0;color:#0c4a6e;">
                        Tenggorokan yang sehat adalah kunci komunikasi yang baik dan kualitas hidup yang optimal. 
                        Jaga kesehatan tenggorokan Anda dengan pola hidup sehat, hidrasi yang cukup, dan hindari kebiasaan buruk. 
                        Jika mengalami keluhan yang berkepanjangan, jangan ragu untuk berkonsultasi dengan dokter THT.
                    </p>
                </div>

            </div><!-- end .main-content -->

            <!-- ===== SIDEBAR KANAN ===== -->
            <aside class="sidebar-right" aria-label="Informasi tambahan">

                <!-- Fakta Singkat -->
                <div class="fact-panel">
                    <div class="panel-header">
                        <i class="fa-solid fa-bolt"></i> Fakta Singkat
                    </div>
                    <div class="fact-item">
                        <span class="fact-num">50+</span>
                        <span class="fact-desc">otot bekerja saat menelan</span>
                    </div>
                    <div class="fact-item">
                        <span class="fact-num">0.1<span class="fact-unit">dtk</span></span>
                        <span class="fact-desc">kecepatan epiglotis menutup saluran napas</span>
                    </div>
                    <div class="fact-item">
                        <span class="fact-num">8<span class="fact-unit">gls</span></span>
                        <span class="fact-desc">air putih per hari untuk tenggorokan sehat</span>
                    </div>
                    <div class="fact-item">
                        <span class="fact-num">2<span class="fact-unit">mgg</span></span>
                        <span class="fact-desc">batas normal suara serak, lebih dari itu ke dokter</span>
                    </div>
                </div>

                <!-- Tip Harian -->
                <div class="tip-panel">
                    <div class="panel-header">
                        <i class="fa-solid fa-lightbulb"></i> Tip Harian
                    </div>
                    <div class="tip-icon">🍯</div>
                    <p class="tip-text">
                        Minum teh hangat + 1 sdt madu + perasan lemon setiap pagi. Kombinasi ini membantu melindungi selaput tenggorokan dan meningkatkan daya tahan tubuh.
                    </p>
                </div>

                <!-- Tanda Bahaya Mini -->
                <div class="warning-mini-panel">
                    <div class="panel-header">
                        <i class="fa-solid fa-triangle-exclamation"></i> Segera ke Dokter
                    </div>
                    <ul class="warning-mini-list">
                        <li><i class="fa-solid fa-circle-dot"></i> Sakit tenggorokan &gt;1 minggu</li>
                        <li><i class="fa-solid fa-circle-dot"></i> Sulit bernapas atau menelan</li>
                        <li><i class="fa-solid fa-circle-dot"></i> Demam tinggi tidak turun</li>
                        <li><i class="fa-solid fa-circle-dot"></i> Batuk darah</li>
                        <li><i class="fa-solid fa-circle-dot"></i> Benjolan di leher</li>
                    </ul>
                </div>

            </aside>

        </div><!-- end .page-layout -->
    </section>

    <footer>
        <div class="footer-bottom">
            <img src="assets/images/remove.png" class="footer-logo" alt="Logo THT Health">
            <div class="footer-text">
                <h3>THT Health</h3>
                <p>© 2026 THT Health — Platform Informasi Kesehatan Telinga, Hidung, dan Tenggorokan.<br>
                Dibuat oleh Mahasiswa Promosi Kesehatan, Politeknik Negeri Jember.</p>
            </div>
        </div>
    </footer>

    <script>
        // ============================================================
        // 1. READING PROGRESS BAR
        // ============================================================
        const readingBar  = document.getElementById('reading-bar');
        const progressPct = document.getElementById('progress-pct');

        function updateReadingProgress() {
            const scrollTop    = window.scrollY;
            const docHeight    = document.documentElement.scrollHeight - window.innerHeight;
            const pct          = docHeight > 0 ? Math.round((scrollTop / docHeight) * 100) : 0;
            const clamped      = Math.min(pct, 100);
            if (readingBar)  readingBar.style.width  = clamped + '%';
            if (progressPct) progressPct.textContent = clamped + '%';
        }

        window.addEventListener('scroll', updateReadingProgress, { passive: true });

        // ============================================================
        // 2. ACTIVE TOC ITEM saat scroll
        // ============================================================
        const sections  = document.querySelectorAll('h2[id]');
        const tocItems  = document.querySelectorAll('.toc-item');

        const observerOptions = {
            rootMargin: '-80px 0px -60% 0px',
            threshold: 0
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const id = entry.target.getAttribute('id');
                    tocItems.forEach(item => {
                        item.classList.toggle(
                            'active',
                            item.getAttribute('href') === '#' + id
                        );
                    });
                }
            });
        }, observerOptions);

        sections.forEach(sec => observer.observe(sec));

        // ============================================================
        // 3. SMOOTH SCROLL untuk TOC links
        // ============================================================
        tocItems.forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href').slice(1);
                const target   = document.getElementById(targetId);
                if (target) {
                    const navHeight = document.querySelector('nav')?.offsetHeight || 80;
                    const top       = target.getBoundingClientRect().top + window.scrollY - navHeight - 20;
                    window.scrollTo({ top, behavior: 'smooth' });
                }
            });
        });
    </script>

</body>
</html>