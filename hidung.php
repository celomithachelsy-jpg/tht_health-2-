<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hidung - THT Health</title>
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
        <h1>Kesehatan Hidung</h1>
        <div class="card" style="max-width:800px;margin:0 auto 30px;">
            <img src="assets/images/hidungL.png" style="width:100%;height:auto;max-height:400px;object-fit:cover;">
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
                    <a href="#cara" class="toc-item">
                        <i class="fa-solid fa-apple-whole"></i> Cara Mengatasi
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

        <div class="content-wrapper">
            <h2 id="deskripsi" class="judul-table">Deskripsi</h2>
            <div style="background:#e0f2fe;padding:24px;border-radius:16px;margin:25px 0;box-shadow:0 4px 12px rgba(0,0,0,0.08);">

    <h3 style="color:#0284c7;margin-top:0;font-size:1.2rem;">
    </h3>

    <p style="font-size:1rem;line-height:1.8;color:#0f172a;margin-bottom:16px;text-align:justify;">
        Hidung adalah organ penting dalam sistem pernapasan manusia yang memiliki fungsi utama sebagai jalur masuk udara,
        penyaring partikel berbahaya, serta alat penciuman. Kesehatan hidung sangat berpengaruh terhadap kualitas pernapasan
        dan kenyamanan sehari-hari.
    </p>

    <p style="font-size:1rem;line-height:1.8;color:#0f172a;margin:0;text-align:justify;">
        Gangguan pada hidung dapat menyebabkan kesulitan bernapas, penurunan kemampuan penciuman, hingga infeksi yang
        menyebar ke bagian tubuh lain jika tidak ditangani dengan baik. Hidung yang sehat memastikan udara yang kita hirup
        bersih, lembap, dan hangat sebelum masuk ke paru-paru.
    </p>

</div>

            <h2 id="anatomi">Anatomi Tenggorokan</h2>
            <p>
                Hidung memiliki struktur kompleks yang dirancang untuk melindungi sistem pernapasan:
            </p>
            <div class="info-box" style="background:#e0f2fe;padding:20px;border-radius:12px;margin:20px 0;border-left:4px solid #0284c7;">
                <ul style="text-align:left;line-height:2;margin:0;padding-left:20px;">
                    <li><strong>Lubang Hidung (Nares):</strong> Pintu masuk udara ke sistem pernapasan</li>
                    <li><strong>Rongga Hidung:</strong> Ruang yang dilapisi selaput lendir untuk menghangatkan dan melembapkan udara</li>
                    <li><strong>Sinus:</strong> Rongga udara di sekitar hidung yang membantu resonansi suara</li>
                    <li><strong>Konka (Turbinates):</strong> Struktur tulang yang meningkatkan luas permukaan untuk penyaringan</li>
                    <li><strong>Septum:</strong> Dinding pemisah antara lubang hidung kanan dan kiri</li>
                </ul>
            </div>

            <h2 id="fungsi">Fungsi Utama Hidung</h2>
            <div class="table-responsive">
                <table class="custom-table">
                    <tr>
                        <th>Fungsi</th>
                        <th>Penjelasan</th>
                        <th>Pentingnya</th>
                    </tr>
                    <tr>
                        <td>Penyaring Udara</td>
                        <td>Menyaring debu, bakteri, dan partikel berbahaya</td>
                        <td>Melindungi paru-paru dari kontaminan</td>
                    </tr>
                    <tr>
                        <td>Menghangatkan Udara</td>
                        <td>Memanaskan udara dingin sebelum masuk paru-paru</td>
                        <td>Mencegah iritasi saluran napas</td>
                    </tr>
                    <tr>
                        <td>Melembapkan Udara</td>
                        <td>Menambah kelembapan pada udara kering</td>
                        <td>Menjaga kesehatan selaput lendir</td>
                    </tr>
                    <tr>
                        <td>Penciuman</td>
                        <td>Mendeteksi bau dan aroma</td>
                        <td>Keamanan dan kenikmatan makanan</td>
                    </tr>
                    <tr>
                        <td>Resonansi Suara</td>
                        <td>Membantu kualitas dan karakter suara</td>
                        <td>Komunikasi yang jelas</td>
                    </tr>
                </table>
            </div>

            <h2 id="masalah">Masalah Umum pada Hidung</h2>
            <div class="table-responsive">
                <table class="custom-table">
                    <tr>
                        <th>Masalah</th>
                        <th>Penjelasan</th>
                        <th>Penyebab</th>
                        <th>Gejala</th>
                    </tr>
                    <tr>
                        <td>Sinusitis</td>
                        <td>Peradangan pada rongga sinus</td>
                        <td>Infeksi virus/bakteri, alergi</td>
                        <td>Hidung tersumbat, sakit kepala, nyeri wajah</td>
                    </tr>
                    <tr>
                        <td>Rhinitis Alergi</td>
                        <td>Iritasi pada hidung akibat alergi</td>
                        <td>Debu, asap, serbuk bunga, bulu hewan</td>
                        <td>Bersin, hidung meler, gatal</td>
                    </tr>
                    <tr>
                        <td>Mimisan (Epistaksis)</td>
                        <td>Keluar darah dari hidung</td>
                        <td>Udara kering, trauma, tekanan darah tinggi</td>
                        <td>Darah keluar dari hidung</td>
                    </tr>
                    <tr>
                        <td>Polip Hidung</td>
                        <td>Pertumbuhan jaringan lunak di hidung</td>
                        <td>Peradangan kronis, alergi</td>
                        <td>Sulit bernapas, hilang penciuman</td>
                    </tr>
                    <tr>
                        <td>Deviasi Septum</td>
                        <td>Septum hidung bengkok atau miring</td>
                        <td>Bawaan lahir atau trauma</td>
                        <td>Hidung tersumbat sebelah, mendengkur</td>
                    </tr>
                    <tr>
                        <td>Pilek (Common Cold)</td>
                        <td>Infeksi virus pada saluran napas atas</td>
                        <td>Virus rhinovirus</td>
                        <td>Hidung meler, bersin, demam ringan</td>
                    </tr>
                </table>
            </div>

            <h2 id="tips">Tips Menjaga Kesehatan Hidung</h2>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px;margin:30px 0;">
                
                <div class="tip-card" style="background:#fff;padding:24px;border-radius:16px;box-shadow:0 4px 12px rgba(0,0,0,0.08);border-left:4px solid #10b981;">
                    <div style="font-size:2.5rem;margin-bottom:12px;">💧</div>
                    <h3 style="color:#10b981;margin-bottom:10px;font-size:1.1rem;">Jaga Kelembapan</h3>
                    <p style="font-size:0.9rem;color:#64748b;line-height:1.7;margin:0;">
                        Gunakan humidifier di ruangan ber-AC atau udara kering. Semprotkan saline spray untuk menjaga kelembapan hidung.
                    </p>
                </div>

                <div class="tip-card" style="background:#fff;padding:24px;border-radius:16px;box-shadow:0 4px 12px rgba(0,0,0,0.08);border-left:4px solid #f59e0b;">
                    <div style="font-size:2.5rem;margin-bottom:12px;">🧼</div>
                    <h3 style="color:#f59e0b;margin-bottom:10px;font-size:1.1rem;">Cuci Tangan Rutin</h3>
                    <p style="font-size:0.9rem;color:#64748b;line-height:1.7;margin:0;">
                        Hindari menyentuh hidung dengan tangan kotor. Cuci tangan dengan sabun minimal 20 detik untuk mencegah infeksi.
                    </p>
                </div>

                <div class="tip-card" style="background:#fff;padding:24px;border-radius:16px;box-shadow:0 4px 12px rgba(0,0,0,0.08);border-left:4px solid #ef4444;">
                    <div style="font-size:2.5rem;margin-bottom:12px;">🚭</div>
                    <h3 style="color:#ef4444;margin-bottom:10px;font-size:1.1rem;">Hindari Asap Rokok</h3>
                    <p style="font-size:0.9rem;color:#64748b;line-height:1.7;margin:0;">
                        Asap rokok merusak silia (rambut halus) di hidung yang berfungsi menyaring kotoran. Hindari juga polusi udara.
                    </p>
                </div>

                <div class="tip-card" style="background:#fff;padding:24px;border-radius:16px;box-shadow:0 4px 12px rgba(0,0,0,0.08);border-left:4px solid #8b5cf6;">
                    <div style="font-size:2.5rem;margin-bottom:12px;">🌊</div>
                    <h3 style="color:#8b5cf6;margin-bottom:10px;font-size:1.1rem;">Nasal Irrigation</h3>
                    <p style="font-size:0.9rem;color:#64748b;line-height:1.7;margin:0;">
                        Bilas hidung dengan larutan garam (neti pot) untuk membersihkan lendir dan alergen. Lakukan 1-2x sehari.
                    </p>
                </div>

                <div class="tip-card" style="background:#fff;padding:24px;border-radius:16px;box-shadow:0 4px 12px rgba(0,0,0,0.08);border-left:4px solid #06b6d4;">
                    <div style="font-size:2.5rem;margin-bottom:12px;">😷</div>
                    <h3 style="color:#06b6d4;margin-bottom:10px;font-size:1.1rem;">Gunakan Masker</h3>
                    <p style="font-size:0.9rem;color:#64748b;line-height:1.7;margin:0;">
                        Pakai masker saat di tempat berdebu, polusi tinggi, atau saat ada wabah penyakit pernapasan.
                    </p>
                </div>

                <div class="tip-card" style="background:#fff;padding:24px;border-radius:16px;box-shadow:0 4px 12px rgba(0,0,0,0.08);border-left:4px solid #ec4899;">
                    <div style="font-size:2.5rem;margin-bottom:12px;">🥗</div>
                    <h3 style="color:#ec4899;margin-bottom:10px;font-size:1.1rem;">Konsumsi Vitamin C</h3>
                    <p style="font-size:0.9rem;color:#64748b;line-height:1.7;margin:0;">
                        Perbanyak buah dan sayur kaya vitamin C untuk meningkatkan imunitas dan mencegah infeksi saluran napas.
                    </p>
                </div>

            </div>

            <h2 id="cara">Cara Mengatasi Hidung Tersumbat</h2>
            <div class="info-box" style="background:#fef3c7;padding:24px;border-radius:12px;margin:20px 0;border-left:4px solid #f59e0b;">
                <h3 style="color:#f59e0b;margin-top:0;font-size:1.1rem;">🌟 Tips Praktis:</h3>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;">
                    <div>
                        <strong style="color:#f59e0b;">☕ Hirup Uap Hangat</strong>
                        <p style="font-size:0.85rem;margin:5px 0 0 0;color:#78716c;">Uap air panas membantu mengencerkan lendir</p>
                    </div>
                    <div>
                        <strong style="color:#f59e0b;">🛁 Mandi Air Hangat</strong>
                        <p style="font-size:0.85rem;margin:5px 0 0 0;color:#78716c;">Uap dari shower membantu membuka saluran hidung</p>
                    </div>
                    <div>
                        <strong style="color:#f59e0b;">🧘 Posisi Tidur Tinggi</strong>
                        <p style="font-size:0.85rem;margin:5px 0 0 0;color:#78716c;">Gunakan bantal ekstra untuk memudahkan pernapasan</p>
                    </div>
                    <div>
                        <strong style="color:#f59e0b;">🫖 Minum Hangat</strong>
                        <p style="font-size:0.85rem;margin:5px 0 0 0;color:#78716c;">Teh herbal atau sup hangat melegakan hidung</p>
                    </div>
                </div>
            </div>

            <h2 id="dokter">Kapan Harus ke Dokter?</h2>
            <div class="warning-box" style="background:#fee2e2;padding:24px;border-radius:12px;margin:20px 0;border-left:4px solid #ef4444;">
                <h3 style="color:#ef4444;margin-top:0;font-size:1.1rem;">⚠️ Segera Konsultasi Jika:</h3>
                <ul style="text-align:left;line-height:2;margin:0;padding-left:20px;color:#7f1d1d;">
                    <li>Hidung tersumbat lebih dari 10 hari tanpa perbaikan</li>
                    <li>Demam tinggi (>38.5°C) disertai nyeri wajah</li>
                    <li>Mimisan yang sering atau sulit berhenti</li>
                    <li>Hilang kemampuan penciuman secara tiba-tiba</li>
                    <li>Keluar cairan kuning/hijau kental dari hidung</li>
                    <li>Nyeri atau bengkak di sekitar mata dan dahi</li>
                    <li>Kesulitan bernapas yang mengganggu tidur</li>
                    <li>Sakit kepala parah yang tidak membaik</li>
                </ul>
            </div>

             <h2 id="fakta">Fakta Menarik tentang Hidung</h2>
            <div style="background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);padding:30px;border-radius:16px;color:white;margin:30px 0;">
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:20px;">
                    <div style="text-align:center;">
                        <div style="font-size:3rem;margin-bottom:10px;">👃</div>
                        <h4 style="margin:10px 0;font-size:1.1rem;">1 Triliun Aroma</h4>
                        <p style="font-size:0.9rem;opacity:0.9;margin:0;">Hidung manusia dapat membedakan lebih dari 1 triliun aroma yang berbeda!</p>
                    </div>
                    <div style="text-align:center;">
                        <div style="font-size:3rem;margin-bottom:10px;">🔄</div>
                        <h4 style="margin:10px 0;font-size:1.1rem;">Bergantian Bernapas</h4>
                        <p style="font-size:0.9rem;opacity:0.9;margin:0;">Lubang hidung bergantian dominan setiap 2-3 jam untuk istirahat dan regenerasi</p>
                    </div>
                    <div style="text-align:center;">
                        <div style="font-size:3rem;margin-bottom:10px;">💨</div>
                        <h4 style="margin:10px 0;font-size:1.1rem;">Kecepatan Bersin</h4>
                        <p style="font-size:0.9rem;opacity:0.9;margin:0;">Bersin dapat meluncurkan droplet dengan kecepatan hingga 160 km/jam!</p>
                    </div>
                </div>
            </div>

            <div style="background:#e0f2fe;padding:24px;border-radius:12px;margin:30px 0;text-align:center;">
                <h3 style="color:#0284c7;margin-top:0;">💡 Ingat!</h3>
                <p style="font-size:1rem;line-height:1.8;margin:0;color:#0c4a6e;">
                    Hidung adalah filter alami tubuh yang bekerja 24/7 untuk melindungi paru-paru kita. 
                    Jaga kesehatannya dengan menjaga kelembapan, menghindari polusi, dan tidak sembarangan menggunakan obat semprot hidung. 
                    Hidung yang sehat adalah kunci pernapasan yang optimal dan kualitas hidup yang lebih baik!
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
            <span class="fact-num">1T+</span>
            <span class="fact-desc">hidung manusia mampu membedakan lebih dari 1 triliun aroma</span>
        </div>

        <div class="fact-item">
            <span class="fact-num">160<span class="fact-unit">km/j</span></span>
            <span class="fact-desc">kecepatan udara saat seseorang bersin</span>
        </div>

        <div class="fact-item">
            <span class="fact-num">2-3<span class="fact-unit">jam</span></span>
            <span class="fact-desc">lubang hidung bergantian dominan saat bernapas</span>
        </div>

        <div class="fact-item">
            <span class="fact-num">20K<span class="fact-unit">x</span></span>
            <span class="fact-desc">perkiraan jumlah tarikan napas manusia setiap hari</span>
        </div>
    </div>

    <!-- Tip Harian -->
    <div class="tip-panel">
        <div class="panel-header">
            <i class="fa-solid fa-lightbulb"></i> Tip Harian
        </div>

        <div class="tip-icon">😷</div>

        <p class="tip-text">
            Gunakan masker saat berada di tempat berdebu atau berpolusi tinggi
            untuk membantu melindungi hidung dari iritasi dan partikel berbahaya.
        </p>
    </div>

    <!-- Tanda Bahaya Mini -->
    <div class="warning-mini-panel">
        <div class="panel-header">
            <i class="fa-solid fa-triangle-exclamation"></i> Segera ke Dokter
        </div>

        <ul class="warning-mini-list">
            <li><i class="fa-solid fa-circle-dot"></i> Mimisan sering atau sulit berhenti</li>
            <li><i class="fa-solid fa-circle-dot"></i> Hidung tersumbat lebih dari 10 hari</li>
            <li><i class="fa-solid fa-circle-dot"></i> Nyeri wajah disertai demam tinggi</li>
            <li><i class="fa-solid fa-circle-dot"></i> Hilang penciuman mendadak</li>
            <li><i class="fa-solid fa-circle-dot"></i> Keluar cairan kuning atau hijau pekat</li>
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