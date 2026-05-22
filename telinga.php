<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Telinga - THT Health</title>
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
        <h1>Kesehatan Telinga</h1>
        <div class="card" style="max-width:800px;margin:0 auto 30px;">
            <img src="assets/images/telingaL.png" style="width:100%;height:auto;max-height:400px;object-fit:cover;">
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
        Telinga merupakan organ penting dalam sistem pendengaran manusia yang berfungsi untuk menangkap suara dari lingkungan
        dan mengirimkannya ke otak melalui saraf pendengaran. Selain itu, telinga juga berperan dalam menjaga keseimbangan tubuh.
        Menjaga kesehatan telinga sangat penting agar tidak terjadi gangguan seperti penurunan pendengaran, infeksi,
        maupun gangguan keseimbangan.
    </p>

    <p style="font-size:1rem;line-height:1.8;color:#0f172a;margin:0;text-align:justify;">
        Banyak kebiasaan sehari-hari yang tanpa disadari dapat merusak kesehatan telinga, seperti mendengarkan suara terlalu keras,
        menggunakan cotton bud secara berlebihan, atau membiarkan telinga kemasukan air tanpa dibersihkan dengan benar.
        Oleh karena itu, penting untuk menjaga kebersihan dan melindungi telinga dari paparan yang berisiko.
    </p>

</div>

            <h2 id="anatomi">Anatomi Telinga</h2>
            <p>
                Telinga terdiri dari tiga bagian utama yang bekerja sama untuk menjalankan fungsi pendengaran dan keseimbangan:
            </p>
            <div class="info-box" style="background:#e0f2fe;padding:20px;border-radius:12px;margin:20px 0;border-left:4px solid #0284c7;">
                <ul style="text-align:left;line-height:2;margin:0;padding-left:20px;">
                    <li><strong>Telinga Luar:</strong> Daun telinga dan saluran telinga yang menangkap gelombang suara</li>
                    <li><strong>Telinga Tengah:</strong> Gendang telinga dan tulang pendengaran (malleus, incus, stapes)</li>
                    <li><strong>Telinga Dalam:</strong> Koklea untuk pendengaran dan kanalis semisirkularis untuk keseimbangan</li>
                </ul>
            </div>

            <h2 id="fungsi">Fungsi Utama Telinga</h2>
            <div class="table-responsive">
                <table class="custom-table">
                    <tr>
                        <th>Fungsi</th>
                        <th>Penjelasan</th>
                        <th>Pentingnya</th>
                    </tr>
                    <tr>
                        <td>Pendengaran</td>
                        <td>Menangkap dan mengolah gelombang suara</td>
                        <td>Komunikasi dan kesadaran lingkungan</td>
                    </tr>
                    <tr>
                        <td>Keseimbangan</td>
                        <td>Mendeteksi posisi dan gerakan kepala</td>
                        <td>Koordinasi tubuh dan mencegah jatuh</td>
                    </tr>
                    <tr>
                        <td>Proteksi</td>
                        <td>Serumen melindungi dari debu dan bakteri</td>
                        <td>Mencegah infeksi dan iritasi</td>
                    </tr>
                </table>
            </div>

            <h2 id="masalah">Masalah Umum pada Telinga</h2>
            <div class="table-responsive">
                <table class="custom-table">
                    <tr>
                        <th>Masalah</th>
                        <th>Penjelasan</th>
                        <th>Penyebab</th>
                        <th>Gejala</th>
                    </tr>
                    <tr>
                        <td>Infeksi Telinga (Otitis)</td>
                        <td>Peradangan pada bagian luar atau tengah telinga</td>
                        <td>Bakteri, virus, atau air yang terperangkap</td>
                        <td>Nyeri, demam, keluar cairan</td>
                    </tr>
                    <tr>
                        <td>Penumpukan Serumen</td>
                        <td>Kotoran telinga menumpuk dan mengeras</td>
                        <td>Sering membersihkan terlalu dalam</td>
                        <td>Pendengaran menurun, rasa penuh</td>
                    </tr>
                    <tr>
                        <td>Tinnitus</td>
                        <td>Suara berdenging di telinga</td>
                        <td>Paparan suara keras atau usia</td>
                        <td>Suara berdenging terus-menerus</td>
                    </tr>
                    <tr>
                        <td>Gangguan Pendengaran</td>
                        <td>Penurunan kemampuan mendengar</td>
                        <td>Usia, infeksi, atau suara keras</td>
                        <td>Sulit mendengar percakapan</td>
                    </tr>
                    <tr>
                        <td>Vertigo</td>
                        <td>Sensasi berputar dan kehilangan keseimbangan</td>
                        <td>Gangguan telinga dalam, BPPV</td>
                        <td>Pusing berputar, mual, muntah</td>
                    </tr>
                </table>
            </div>

            <h2 id="tips">Tips Menjaga Kesehatan Telinga</h2>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px;margin:30px 0;">
                
                <div class="tip-card" style="background:#fff;padding:24px;border-radius:16px;box-shadow:0 4px 12px rgba(0,0,0,0.08);border-left:4px solid #10b981;">
                    <div style="font-size:2.5rem;margin-bottom:12px;">🚫</div>
                    <h3 style="color:#10b981;margin-bottom:10px;font-size:1.1rem;">Jangan Gunakan Cotton Bud</h3>
                    <p style="font-size:0.9rem;color:#64748b;line-height:1.7;margin:0;">
                        Cotton bud dapat mendorong kotoran lebih dalam dan merusak gendang telinga. Biarkan telinga membersihkan diri secara alami.
                    </p>
                </div>

                <div class="tip-card" style="background:#fff;padding:24px;border-radius:16px;box-shadow:0 4px 12px rgba(0,0,0,0.08);border-left:4px solid #f59e0b;">
                    <div style="font-size:2.5rem;margin-bottom:12px;">🔊</div>
                    <h3 style="color:#f59e0b;margin-bottom:10px;font-size:1.1rem;">Hindari Suara Keras</h3>
                    <p style="font-size:0.9rem;color:#64748b;line-height:1.7;margin:0;">
                        Batasi volume headphone maksimal 60% dan hindari paparan suara >85 dB dalam waktu lama. Gunakan pelindung telinga di tempat bising.
                    </p>
                </div>

                <div class="tip-card" style="background:#fff;padding:24px;border-radius:16px;box-shadow:0 4px 12px rgba(0,0,0,0.08);border-left:4px solid #ef4444;">
                    <div style="font-size:2.5rem;margin-bottom:12px;">💧</div>
                    <h3 style="color:#ef4444;margin-bottom:10px;font-size:1.1rem;">Keringkan Setelah Berenang</h3>
                    <p style="font-size:0.9rem;color:#64748b;line-height:1.7;margin:0;">
                        Air yang terperangkap dapat menyebabkan infeksi. Miringkan kepala dan tepuk lembut untuk mengeluarkan air.
                    </p>
                </div>

                <div class="tip-card" style="background:#fff;padding:24px;border-radius:16px;box-shadow:0 4px 12px rgba(0,0,0,0.08);border-left:4px solid #8b5cf6;">
                    <div style="font-size:2.5rem;margin-bottom:12px;">✈️</div>
                    <h3 style="color:#8b5cf6;margin-bottom:10px;font-size:1.1rem;">Atasi Tekanan Udara</h3>
                    <p style="font-size:0.9rem;color:#64748b;line-height:1.7;margin:0;">
                        Saat naik pesawat, kunyah permen atau menguap untuk menyeimbangkan tekanan telinga dan mencegah nyeri.
                    </p>
                </div>

                <div class="tip-card" style="background:#fff;padding:24px;border-radius:16px;box-shadow:0 4px 12px rgba(0,0,0,0.08);border-left:4px solid #06b6d4;">
                    <div style="font-size:2.5rem;margin-bottom:12px;">🩺</div>
                    <h3 style="color:#06b6d4;margin-bottom:10px;font-size:1.1rem;">Cek Rutin</h3>
                    <p style="font-size:0.9rem;color:#64748b;line-height:1.7;margin:0;">
                        Lakukan pemeriksaan pendengaran secara berkala, terutama jika bekerja di lingkungan bising atau berusia >50 tahun.
                    </p>
                </div>

                <div class="tip-card" style="background:#fff;padding:24px;border-radius:16px;box-shadow:0 4px 12px rgba(0,0,0,0.08);border-left:4px solid #ec4899;">
                    <div style="font-size:2.5rem;margin-bottom:12px;">🧼</div>
                    <h3 style="color:#ec4899;margin-bottom:10px;font-size:1.1rem;">Jaga Kebersihan</h3>
                    <p style="font-size:0.9rem;color:#64748b;line-height:1.7;margin:0;">
                        Bersihkan bagian luar telinga dengan handuk lembut. Jangan memasukkan benda asing ke dalam telinga.
                    </p>
                </div>

            </div>

            <h2 id="cara">Cara Mengatasi Masalah pada Telinga</h2>

<div class="info-box" style="background:#fef3c7;padding:24px;border-radius:12px;margin:20px 0;border-left:4px solid #f59e0b;">

    <h3 style="color:#f59e0b;margin-top:0;font-size:1.1rem;">
        🌟 Tips Praktis:
    </h3>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;">

        <div>
            <strong style="color:#f59e0b;">🧼 Bersihkan Telinga dengan Benar</strong>
            <p style="font-size:0.85rem;margin:5px 0 0 0;color:#78716c;">
                Bersihkan bagian luar telinga menggunakan kain lembut dan hindari mengorek terlalu dalam.
            </p>
        </div>

        <div>
            <strong style="color:#f59e0b;">🎧 Kurangi Volume Earphone</strong>
            <p style="font-size:0.85rem;margin:5px 0 0 0;color:#78716c;">
                Hindari mendengarkan musik dengan volume terlalu keras agar pendengaran tetap sehat.
            </p>
        </div>

        <div>
            <strong style="color:#f59e0b;">💧 Jaga Agar Telinga Tetap Kering</strong>
            <p style="font-size:0.85rem;margin:5px 0 0 0;color:#78716c;">
                Keringkan telinga setelah mandi atau berenang untuk mencegah infeksi jamur dan bakteri.
            </p>
        </div>

        <div>
            <strong style="color:#f59e0b;">🚫 Hindari Cotton Bud Berlebihan</strong>
            <p style="font-size:0.85rem;margin:5px 0 0 0;color:#78716c;">
                Penggunaan cotton bud terlalu dalam dapat mendorong kotoran masuk lebih jauh dan melukai telinga.
            </p>
        </div>

        <div>
            <strong style="color:#f59e0b;">😴 Istirahat yang Cukup</strong>
            <p style="font-size:0.85rem;margin:5px 0 0 0;color:#78716c;">
                Istirahat membantu tubuh melawan infeksi yang dapat menyebabkan nyeri atau gangguan telinga.
            </p>
        </div>

        <div>
            <strong style="color:#f59e0b;">👨‍⚕️ Periksa ke Dokter</strong>
            <p style="font-size:0.85rem;margin:5px 0 0 0;color:#78716c;">
                Segera konsultasi jika telinga terasa nyeri, berdenging, keluar cairan, atau pendengaran menurun.
            </p>
        </div>

    </div>

</div>

            <h2 id="dokter">Kapan Harus ke Dokter?</h2>
            <div class="warning-box" style="background:#fee2e2;padding:24px;border-radius:12px;margin:20px 0;border-left:4px solid #ef4444;">
                <h3 style="color:#ef4444;margin-top:0;font-size:1.1rem;">⚠️ Segera Konsultasi Jika:</h3>
                <ul style="text-align:left;line-height:2;margin:0;padding-left:20px;color:#7f1d1d;">
                    <li>Nyeri telinga yang parah atau berkepanjangan</li>
                    <li>Keluar cairan, darah, atau nanah dari telinga</li>
                    <li>Penurunan pendengaran mendadak</li>
                    <li>Telinga berdenging terus-menerus (tinnitus)</li>
                    <li>Pusing berputar (vertigo) yang mengganggu aktivitas</li>
                    <li>Demam tinggi disertai nyeri telinga</li>
                    <li>Rasa penuh di telinga yang tidak hilang</li>
                </ul>
            </div>

            <h2 id="fakta">Fakta Menarik tentang Telinga</h2>
            <div style="background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);padding:30px;border-radius:16px;color:white;margin:30px 0;">
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:20px;">
                    <div style="text-align:center;">
                        <div style="font-size:3rem;margin-bottom:10px;">🦴</div>
                        <h4 style="margin:10px 0;font-size:1.1rem;">Tulang Terkecil</h4>
                        <p style="font-size:0.9rem;opacity:0.9;margin:0;">Stapes di telinga tengah adalah tulang terkecil di tubuh manusia, hanya 2-3 mm!</p>
                    </div>
                    <div style="text-align:center;">
                        <div style="font-size:3rem;margin-bottom:10px;">🧹</div>
                        <h4 style="margin:10px 0;font-size:1.1rem;">Pembersih Otomatis</h4>
                        <p style="font-size:0.9rem;opacity:0.9;margin:0;">Telinga membersihkan diri sendiri! Serumen bergerak keluar secara alami saat kita mengunyah</p>
                    </div>
                    <div style="text-align:center;">
                        <div style="font-size:3rem;margin-bottom:10px;">📈</div>
                        <h4 style="margin:10px 0;font-size:1.1rem;">Terus Tumbuh</h4>
                        <p style="font-size:0.9rem;opacity:0.9;margin:0;">Daun telinga terus tumbuh seiring usia, sekitar 0.22 mm per tahun</p>
                    </div>
                </div>
            </div>

            <div style="background:#e0f2fe;padding:24px;border-radius:12px;margin:30px 0;text-align:center;">
                <h3 style="color:#0284c7;margin-top:0;">💡 Ingat!</h3>
                <p style="font-size:1rem;line-height:1.8;margin:0;color:#0c4a6e;">
                    Telinga adalah organ yang sangat sensitif dan penting untuk kualitas hidup kita. 
                    Lindungi pendengaran Anda dengan menghindari suara keras, tidak membersihkan telinga terlalu dalam, 
                    dan segera konsultasi ke dokter THT jika mengalami keluhan. Pencegahan lebih baik daripada pengobatan!
                </p>
            </div>

        </div><!-- end .page-layout -->
<!-- ===== SIDEBAR KANAN ===== -->
<aside class="sidebar-right" aria-label="Informasi tambahan">

    <!-- Fakta Singkat -->
    <div class="fact-panel">
        <div class="panel-header">
            <i class="fa-solid fa-bolt"></i> Fakta Singkat
        </div>

        <div class="fact-item">
            <span class="fact-num">20K<span class="fact-unit">Hz</span></span>
            <span class="fact-desc">batas frekuensi suara tertinggi yang dapat didengar manusia normal</span>
        </div>

        <div class="fact-item">
            <span class="fact-num">85<span class="fact-unit">dB</span></span>
            <span class="fact-desc">paparan suara di atas ini terlalu lama dapat merusak pendengaran</span>
        </div>

        <div class="fact-item">
            <span class="fact-num">3</span>
            <span class="fact-desc">bagian utama telinga: luar, tengah, dan dalam</span>
        </div>

        <div class="fact-item">
            <span class="fact-num">24<span class="fact-unit">jam</span></span>
            <span class="fact-desc">telinga bekerja terus menerus bahkan saat tidur</span>
        </div>
    </div>

    <!-- Tip Harian -->
    <div class="tip-panel">
        <div class="panel-header">
            <i class="fa-solid fa-lightbulb"></i> Tip Harian
        </div>

        <div class="tip-icon">🎧</div>

        <p class="tip-text">
            Gunakan aturan 60/60 saat memakai earphone:
            maksimal 60% volume selama tidak lebih dari 60 menit untuk membantu menjaga kesehatan pendengaran.
        </p>
    </div>

    <!-- Tanda Bahaya Mini -->
    <div class="warning-mini-panel">
        <div class="panel-header">
            <i class="fa-solid fa-triangle-exclamation"></i> Segera ke Dokter
        </div>

        <ul class="warning-mini-list">
            <li><i class="fa-solid fa-circle-dot"></i> Nyeri telinga hebat atau bengkak</li>
            <li><i class="fa-solid fa-circle-dot"></i> Keluar cairan atau darah dari telinga</li>
            <li><i class="fa-solid fa-circle-dot"></i> Pendengaran menurun mendadak</li>
            <li><i class="fa-solid fa-circle-dot"></i> Telinga berdenging terus-menerus</li>
            <li><i class="fa-solid fa-circle-dot"></i> Demam disertai sakit telinga</li>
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
