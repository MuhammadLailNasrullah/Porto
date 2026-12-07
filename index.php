<?php
$site = [
    'bio'           => 'Portofolio',
    'short_name'    => 'Lail',
    'nama'          => 'Muhammad Lail Nasrullah',
    'role'          => 'Web Developer & IT Support',
    'location'      => 'Jakarta, Indonesia',
    'year'          => '2026',
    'email'         => 'lailnasrullah@gmail.com',
    'phone'         => '+62 821-1788-5400',
    'whatsapp'      => 'https://api.whatsapp.com/send/?phone=6282117885400&text&type=phone_number&app_absent=0',
    'file'          => 'https://drive.google.com/file/d/1cTwt_0xcu4w6QMuUR6_yyWunCjRBfRfx/view?usp=drive_link',
    'file_preview'  => 'https://drive.google.com/file/d/1cTwt_0xcu4w6QMuUR6_yyWunCjRBfRfx/preview',
    'file_download' => 'https://drive.google.com/uc?export=download&id=1cTwt_0xcu4w6QMuUR6_yyWunCjRBfRfx',
    'banner_video'  => 'assets/media/about-banner.mp4',
];

$education = [
    [
        'institusi' => 'Universitas Amik Sultan Agung Bekasi',
        'jenjang'   => 'D3 Manajemen Informatika',
        'tahun'     => '2021 - 2023',
        'deskripsi' => 'Fokus pada pengembangan web, basis data, dan manajemen sistem informasi.',
        'file_tag'  => 'Diploma_D3.Crf',
        'dokumen'   => 'https://drive.google.com/file/d/19RTbbefF9ELS8ATviAUxEK8GGuxkaiX3/view?usp=drive_link',
    ],
    [
        'institusi' => 'SMK Bina Putra Jakarta',
        'jenjang'   => 'Teknik Komputer & Jaringan',
        'tahun'     => '2016 - 2019',
        'deskripsi' => 'Fokus pada teknik komputer dan jaringan serta dasar-dasar fotografi dan videografi.',
        'file_tag'  => 'Ijazah_SMK.Crf',
        'dokumen'   => 'https://drive.google.com/file/d/19RTbbefF9ELS8ATviAUxEK8GGuxkaiX3/view?usp=drive_link',
    ],
];

$tools = [
    ['code' => 'PH', 'nama' => 'PHP & MySQL',   'accent' => 'tag-blue'],
    ['code' => 'JS', 'nama' => 'Node & JS',     'accent' => 'tag-dark'],
    ['code' => 'PY', 'nama' => 'Python FastAPI','accent' => 'tag-indigo'],
    ['code' => 'UI', 'nama' => 'HTML & CSS',    'accent' => 'tag-blue'],
    ['code' => 'IO', 'nama' => 'Arduino IoT',   'accent' => 'tag-dark'],
    ['code' => 'Ph', 'nama' => 'Fotografi',     'accent' => 'tag-indigo'],
    ['code' => 'Vd', 'nama' => 'Video & 2D',    'accent' => 'tag-blue'],
    ['code' => 'Ld', 'nama' => 'IT & Office',   'accent' => 'tag-dark'],
];

$experience = [
    [
        'perusahaan' => 'Maven Hotel',
        'posisi'     => 'Front Office',
        'tahun'      => '2021 - 2022',
        'deskripsi'  => 'Bertanggung jawab atas pelayanan tamu, reservasi, dan administrasi front desk.',
        'berkas'     => $site['file'],
    ],
    [
        'perusahaan' => 'Freelance',
        'posisi'     => 'IT Support',
        'tahun'      => '2022 - 2023',
        'deskripsi'  => 'Menangani troubleshooting jaringan, hardware, dan software secara profesional.',
        'berkas'     => 'assets/berkas/sertifikat2.pdf',
    ],
    [
        'perusahaan' => 'Freelance',
        'posisi'     => 'Fotografer & Videografer',
        'tahun'      => '2019 - Sekarang',
        'deskripsi'  => 'Menyediakan layanan fotografi dan videografi untuk berbagai acara dan proyek.',
        'berkas'     => 'assets/berkas/portfolio-freelance.pdf',
    ],
];

$projects = [
    [
        'id'         => 'local-ai-router',
        'code'       => '1A.',
        'slug'       => 'LocalSafeRouter.py',
        'label'      => '//@AI Gateway & Router',
        'category'   => 'ai-backend',
        'cat_label'  => 'AI & Backend',
        'year'       => '2026',
        'role'       => 'Full-Stack Python Dev',
        'status'     => 'Featured · FastAPI',
        'title'      => 'LocalSafeRouter — AI Gateway & Smart Fallback Router',
        'summary'    => 'Gateway AI lokal berbasis Python & FastAPI yang kompatibel dengan endpoint OpenAI dan Anthropic, dilengkapi smart fallback berlapis, auto-cooldown, guardrail biaya SQLite, serta Web Dashboard & Playground lokal.',
        'objectives' => [
            'Menyediakan endpoint kompatibel OpenAI (/v1/chat/completions) & Anthropic (/v1/messages) dengan streaming SSE dan konversi tool calling.',
            'Menerapkan smart fallback combo (auto-free, coding, fast, private-local) agar perpindahan tier otomatis saat rate-limit (429/5xx).',
            'Membangun Web Dashboard lokal (127.0.0.1:8787) untuk kelola provider API key, uji koneksi 1-klik, playground, dan log token/biaya di SQLite.',
        ],
        'stack'      => ['Python', 'FastAPI', 'SQLite', 'OpenAI / Anthropic API', 'Ollama', 'Web Dashboard'],
        'result'     => 'Routing AI multi-provider tanpa putus sesi dan 100% aman memakai Official API Key & Local LLM.',
        'theme'      => 'dark',
        'featured'   => true,
        'mockup'     => 'router',
        'icon'       => 'bi-cpu',
    ],
    [
        'id'         => 'pangkalan-gunawan',
        'code'       => '1B.',
        'slug'       => 'PangkalanGunawan.app',
        'label'      => '//@Business Web System',
        'category'   => 'web-fullstack',
        'cat_label'  => 'Web & Fullstack',
        'year'       => '2026',
        'role'       => 'Full-Stack Developer',
        'status'     => 'Featured · Node & PHP',
        'title'      => 'Pangkalan Gunawan — Manajemen Gas LPG & Air Mineral',
        'summary'    => 'Sistem web terintegrasi (Landing Page publik + Admin Dashboard) untuk bisnis distribusi Gas LPG & Air Mineral Aqua dengan pemesanan real-time terhubung WhatsApp, manajemen stok, dan tracking peminjaman tabung/galon.',
        'objectives' => [
            'Menyediakan landing page interaktif dengan validasi pemesanan real-time dan integrasi WhatsApp otomatis setelah order.',
            'Membangun admin dashboard aman (bcrypt + session auth) untuk monitoring pesanan, pelanggan, produk, dan laporan penjualan.',
            'Mencatat tracking peminjaman tabung gas & galon secara terstruktur (tersedia versi Node.js/Express Sequelize & PHP MySQL).',
        ],
        'stack'      => ['Node.js', 'Express.js', 'MySQL', 'Sequelize', 'EJS', 'Tailwind CSS', 'PHP'],
        'result'     => 'Digitalisasi alur pemesanan pelanggan dan pencatatan stok serta peminjaman tabung secara terpusat.',
        'theme'      => 'light',
        'featured'   => true,
        'mockup'     => 'pangkalan',
        'icon'       => 'bi-shop-window',
    ],
    [
        'id'         => 'bukutamu-kemenperin',
        'code'       => '1C.',
        'slug'       => 'BukuTamu_Kemenperin.php',
        'label'      => '//@Gov Visitor System',
        'category'   => 'web-fullstack',
        'cat_label'  => 'Web & Fullstack',
        'year'       => '2026',
        'role'       => 'Web & DB Developer',
        'status'     => 'PHP · REST API',
        'title'      => 'Buku Tamu Digital — KEMENPERIN',
        'summary'    => 'Aplikasi manajemen kunjungan tamu instansi berbasis PHP & MySQL dengan autentikasi user, biodata pegawai, status kunjungan (Menunggu/Proses/Selesai), riwayat, REST API CRUD, dan halaman Statistik Pengunjung.',
        'objectives' => [
            'Merancang skema database relasional 3 tabel (users, pengunjung, biodata) lengkap dengan dokumentasi migrasi XAMPP.',
            'Menyediakan operasi CRUD berbasis REST API (api/api.php) serta halaman riwayat dan pembaruan biodata pegawai.',
            'Menampilkan ringkasan dan analitik kunjungan melalui modul Statistik_pengunjung.php.',
        ],
        'stack'      => ['PHP', 'MySQL', 'REST API', 'JavaScript', 'HTML5 / CSS3'],
        'result'     => 'Pencatatan tamu instansi lebih cepat, terpantau statusnya, dan siap dievaluasi lewat statistik.',
        'theme'      => 'light',
        'featured'   => false,
        'mockup'     => 'bukutamu',
        'icon'       => 'bi-journal-check',
    ],
    [
        'id'         => 'signaltrace',
        'code'       => '1D.',
        'slug'       => 'SignalTrace.js',
        'label'      => '//@Phone Intelligence UI',
        'category'   => 'frontend-iot',
        'cat_label'  => 'Frontend & IoT',
        'year'       => '2026',
        'role'       => 'Frontend UI Developer',
        'status'     => 'Interactive Web App',
        'title'      => 'SignalTrace — Global Phone Number Tracker',
        'summary'    => 'Aplikasi web pencarian informasi nomor telepon global secara instan untuk mengidentifikasi negara asal, operator, zona waktu, tipe jaringan, serta riwayat pelacakan dengan tampilan futuristik.',
        'objectives' => [
            'Membangun UI bertema intelligence tracker lengkap dengan animated particles, scanline overlay, dan validasi format nomor internasional.',
            'Menampilkan detail nomor telepon secara cepat meliputi negara, operator, zona waktu, dan jenis jaringan.',
            'Menyediakan fitur riwayat pencarian (History) agar pengguna mudah meninjau nomor yang pernah dicek.',
        ],
        'stack'      => ['HTML5', 'CSS3', 'JavaScript', 'Responsive UI', 'Local Storage'],
        'result'     => 'Antarmuka pelacakan nomor yang responsif, modern, dan interaktif tanpa reload halaman.',
        'theme'      => 'dark',
        'featured'   => false,
        'mockup'     => 'signal',
        'icon'       => 'bi-broadcast-pin',
    ],
    [
        'id'         => 'coffee-shop',
        'code'       => '1E.',
        'slug'       => 'CoffeeShop.php',
        'label'      => '//@E-Commerce App',
        'category'   => 'web-fullstack',
        'cat_label'  => 'Web & Fullstack',
        'year'       => '2026',
        'role'       => 'Full-Stack PHP Dev',
        'status'     => 'E-Commerce · PDO',
        'title'      => 'CoffeeShop — Web E-Commerce Pemesanan Kopi',
        'summary'    => 'Aplikasi toko online kopi berbasis PHP PDO & MySQL lengkap dengan katalog menu, keranjang belanja dinamis ber-notifikasi toast, halaman checkout, serta autentikasi login, register, dan profil pelanggan.',
        'objectives' => [
            'Menampilkan katalog produk kopi dari database MySQL menggunakan koneksi aman PHP PDO.',
            'Mengimplementasikan keranjang belanja dinamis (add_to_cart.php & cart.php) dengan penghitung badge dan toast notification.',
            'Menyediakan alur autentikasi pengguna (login, register, logout, profile) dan proses checkout terintegrasi.',
        ],
        'stack'      => ['PHP (PDO)', 'MySQL', 'JavaScript', 'Glass UI CSS', 'Session Auth'],
        'result'     => 'Alur pemesanan e-commerce lengkap dari katalog produk, keranjang, hingga checkout.',
        'theme'      => 'light',
        'featured'   => false,
        'mockup'     => 'coffee',
        'icon'       => 'bi-cup-hot',
    ],
    [
        'id'         => 'deteksi-longsor-arduino',
        'code'       => '1F.',
        'slug'       => 'DeteksiLongsor.ino',
        'label'      => '//@IoT Early Warning',
        'category'   => 'frontend-iot',
        'cat_label'  => 'Frontend & IoT',
        'year'       => '2026',
        'role'       => 'IoT & Embedded Dev',
        'status'     => 'Arduino Uno · C++',
        'title'      => 'Sistem Peringatan Dini Tanah Longsor (Arduino)',
        'summary'    => 'Prototipe IoT deteksi dini tanah longsor berbasis Arduino Uno R3 menggunakan sensor kelembaban tanah (YL-69), sensor getaran/kemiringan (SW-420), indikator 3-level LED + Buzzer, serta varian layar LCD 16x2 I2C.',
        'objectives' => [
            'Membaca kejenuhan air tanah secara real-time melalui sensor Soil Moisture YL-69 (Pin A0) untuk mendeteksi status Waspada.',
            'Mendeteksi pergeseran atau getaran lereng dengan sensor SW-420 / SW-520D untuk memicu alarm Bahaya (LED Merah + Sirine Buzzer).',
            'Menyediakan dua versi firmware (standar & LCD 16x2 I2C) lengkap dengan panduan wiring breadboard tanpa solder.',
        ],
        'stack'      => ['Arduino C++', 'Arduino Uno R3', 'Soil Moisture YL-69', 'SW-420 Sensor', 'LCD 16x2 I2C'],
        'result'     => 'Sistem peringatan 3-level (Aman, Siaga, Bahaya) yang ekonomis dan siap simulasi skala maket.',
        'theme'      => 'dark',
        'featured'   => false,
        'mockup'     => 'arduino',
        'icon'       => 'bi-activity',
    ],
];

$featuredProjects = array_values(array_filter($projects, fn($p) => !empty($p['featured'])));

$creativeDisciplines = [
    [
        'code'     => '2A.',
        'file'     => 'Photography.dsg',
        'title'    => 'Fotografi Acara & Dokumentasi',
        'desc'     => 'Pengambilan gambar dengan komposisi rapi, pencahayaan terkontrol, dan retouching natural untuk acara maupun profil.',
        'tags'     => ['Event', 'Portrait', 'Lighting'],
        'icon'     => 'bi-camera',
    ],
    [
        'code'     => '2B.',
        'file'     => 'Videography.dsg',
        'title'    => 'Videografi & Editing Video',
        'desc'     => 'Produksi video mulai dari pengambilan footage, pemotongan ritme visual, color grading, hingga audio yang sinkron.',
        'tags'     => ['Shooting', 'Cutting', 'Coloring'],
        'icon'     => 'bi-film',
    ],
    [
        'code'     => '2C.',
        'file'     => 'Motion2D.dsg',
        'title'    => 'Animasi 2D & Konten Visual',
        'desc'     => 'Pembuatan elemen gerak 2D dan visual pendukung yang komunikatif untuk kebutuhan presentasi maupun media digital.',
        'tags'     => ['2D Motion', 'Visual', 'Story'],
        'icon'     => 'bi-bezier2',
    ],
];

$documents = [
    [
        'file'     => 'Curriculum_Vitae.Crf',
        'title'    => 'Curriculum Vitae (CV)',
        'subtitle' => 'Muhammad Lail Nasrullah — Terbaru',
        'tag'      => 'Primary Document',
        'url'      => $site['file'],
        'modal'    => true,
    ],
    [
        'file'     => 'Diploma_D3.Crf',
        'title'    => 'D3 Manajemen Informatika',
        'subtitle' => 'Universitas Amik Sultan Agung Bekasi',
        'tag'      => '2021 - 2023',
        'url'      => $education[0]['dokumen'],
        'modal'    => false,
    ],
    [
        'file'     => 'Ijazah_SMK.Crf',
        'title'    => 'SMK Bina Putra Jakarta',
        'subtitle' => 'Teknik Komputer & Jaringan',
        'tag'      => '2016 - 2019',
        'url'      => $education[1]['dokumen'],
        'modal'    => false,
    ],
];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($site['bio']) ?> <?= htmlspecialchars($site['year']) ?> — <?= htmlspecialchars($site['nama']) ?></title>
    <meta name="description" content="Portofolio <?= htmlspecialchars($site['nama']) ?> — <?= htmlspecialchars($site['role']) ?> dari <?= htmlspecialchars($site['location']) ?>.">

    <!-- Google Fonts: Geometric Sans + Calligraphic Script + Pixel Ticker + Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Silkscreen:wght@400;700&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom Editorial Swiss-Bento Stylesheet -->
    <link rel="stylesheet" href="assets/style.css">
</head>

<body id="top">
    <!-- Subtle Paper Grain Overlay -->
    <div class="grain-overlay" aria-hidden="true"></div>

    <!-- Scroll Progress Bar -->
    <div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>

    <!-- Minimal Sticky Swiss Header -->
    <header class="site-header" id="siteHeader">
        <div class="container header-inner">
            <a href="#top" class="brand" data-smooth-scroll>
                <span class="arrow-square arrow-sm" aria-hidden="true"><i class="bi bi-arrow-down-right"></i></span>
                <span class="brand-wordmark">Porto<span class="script-word">folio</span></span>
                <span class="mono-tag">[<?= htmlspecialchars($site['year']) ?>]</span>
            </a>

            <nav class="nav-links" id="navMenu" aria-label="Navigasi utama">
                <a href="#about" class="nav-link" data-smooth-scroll>About</a>
                <a href="#resume" class="nav-link" data-smooth-scroll>Resume</a>
                <a href="#guide" class="nav-link" data-smooth-scroll>Guide</a>
                <a href="#works" class="nav-link" data-smooth-scroll>Projects</a>
                <a href="#creative" class="nav-link" data-smooth-scroll>Creative</a>
                <a href="#certification" class="nav-link" data-smooth-scroll>Docs</a>
                <a href="#contact" class="nav-link" data-smooth-scroll>Contact</a>
                <button type="button" class="btn-cobalt btn-nav" data-open-modal="cvModal">
                    <span>CV.pdf</span>
                    <i class="bi bi-arrow-down-right"></i>
                </button>
            </nav>

            <button type="button" class="menu-toggle" id="menuToggle" aria-label="Buka menu navigasi" aria-expanded="false">
                <i class="bi bi-list"></i>
            </button>
        </div>
    </header>

    <main>
        <!-- =================================================================
             SLIDE 0: EDITORIAL COVER / HERO
             ================================================================= -->
        <section class="hero-slide">
            <div class="container hero-frame">
                <div class="meta-bar meta-top">
                    <span class="meta-item"><?= htmlspecialchars($site['role']) ?></span>
                    <span class="meta-item mono">[<?= htmlspecialchars($site['year']) ?>]</span>
                    <span class="meta-item"><?= count($projects) ?> Selected Projects</span>
                </div>

                <div class="hero-main">
                    <div class="hero-left">
                        <div class="hero-kicker mono">//[Selected Works] — <?= htmlspecialchars($site['location']) ?></div>

                        <h1 class="cover-title">
                            Porto<span class="script-accent">folio</span>
                        </h1>

                        <!-- Vector Selection Box with 4 Anchor Handles -->
                        <div class="vector-box">
                            <span class="v-handle h-tl" aria-hidden="true"></span>
                            <span class="v-handle h-tr" aria-hidden="true"></span>
                            <span class="v-handle h-bl" aria-hidden="true"></span>
                            <span class="v-handle h-br" aria-hidden="true"></span>
                            <span class="vector-dim mono" aria-hidden="true">312 × 48 px</span>
                            <span class="vector-name"><?= htmlspecialchars($site['nama']) ?></span>
                            <span class="vector-cursor" aria-hidden="true"><i class="bi bi-cursor-fill"></i></span>
                        </div>

                        <p class="hero-lead">
                            Lulusan D3 Manajemen Informatika yang membangun aplikasi web full-stack, AI gateway lokal, sistem IoT Arduino, dukungan teknis IT, serta karya fotografi &amp; videografi.
                        </p>

                        <div class="hero-cta-row">
                            <a href="#works" class="btn-cobalt" data-smooth-scroll>
                                <span>Lihat <?= count($projects) ?> Project</span>
                                <span class="btn-arrow"><i class="bi bi-arrow-down-right"></i></span>
                            </a>
                            <button type="button" class="btn-outline-cobalt" data-open-modal="cvModal">
                                <span>Download CV</span>
                                <i class="bi bi-file-earmark-pdf"></i>
                            </button>
                        </div>

                        <div class="hero-metrics">
                            <div class="metric-item">
                                <span class="metric-num pixel-font" data-count="<?= count($projects) ?>" data-suffix="+">0<?= count($projects) ?>+</span>
                                <span class="metric-label">Built Projects</span>
                            </div>
                            <div class="metric-divider" aria-hidden="true"></div>
                            <div class="metric-item">
                                <span class="metric-num pixel-font" data-count="3" data-suffix="+">03+</span>
                                <span class="metric-label">Years Experience</span>
                            </div>
                            <div class="metric-divider" aria-hidden="true"></div>
                            <div class="metric-item">
                                <span class="metric-num pixel-font" data-count="4" data-suffix="">04</span>
                                <span class="metric-label">Tech &amp; Visual Domains</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Visual: Layered Project Cards + Frosted macOS/iOS Glass Window -->
                    <div class="hero-right">
                        <div class="hero-visual-stage">
                            <div class="preview-card card-back-1">
                                <span class="mono-mini">1A. LocalSafeRouter.py</span>
                                <div class="mini-code-lines">
                                    <span></span><span></span><span></span>
                                </div>
                            </div>
                            <div class="preview-card card-back-2">
                                <span class="mono-mini">1B. PangkalanGunawan.app</span>
                                <div class="mini-bars">
                                    <span></span><span></span><span></span><span></span>
                                </div>
                            </div>

                            <div class="macos-glass-window">
                                <div class="macos-topbar">
                                    <div class="traffic-lights" aria-hidden="true">
                                        <span class="dot-red"></span>
                                        <span class="dot-yellow"></span>
                                        <span class="dot-green"></span>
                                    </div>
                                    <span class="macos-title mono">portofolio_2026.workspace</span>
                                    <span class="macos-status"><span class="live-dot" aria-hidden="true"></span><?= count($projects) ?> Apps</span>
                                </div>

                                <div class="macos-body">
                                    <div class="macos-profile-row">
                                        <img src="assets/img/saya.jpg" alt="Thumbnail <?= htmlspecialchars($site['nama']) ?>" class="macos-avatar" width="56" height="56">
                                        <div>
                                            <div class="macos-name"><?= htmlspecialchars($site['nama']) ?></div>
                                            <div class="macos-sub"><?= htmlspecialchars($site['role']) ?></div>
                                        </div>
                                        <span class="arrow-square arrow-xs"><i class="bi bi-arrow-down-right"></i></span>
                                    </div>

                                    <div class="ios-action-list">
                                        <a href="#works" class="ios-action-item" data-smooth-scroll>
                                            <span><i class="bi bi-grid-1x2"></i> Selected Projects (<?= count($projects) ?>)</span>
                                            <span class="mono-dim">01.</span>
                                        </a>
                                        <a href="#creative" class="ios-action-item" data-smooth-scroll>
                                            <span><i class="bi bi-camera-reels"></i> Fotografi &amp; Videografi</span>
                                            <span class="mono-dim">02.</span>
                                        </a>
                                        <button type="button" class="ios-action-item" data-open-modal="cvModal">
                                            <span><i class="bi bi-file-earmark-pdf"></i> Lihat Curriculum Vitae</span>
                                            <span class="mono-dim">.Crf</span>
                                        </button>
                                    </div>
                                </div>

                                <div class="macos-dock" aria-hidden="true">
                                    <span class="dock-icon dock-blue"><i class="bi bi-folder-fill"></i></span>
                                    <span class="dock-icon dock-dark"><i class="bi bi-cpu-fill"></i></span>
                                    <span class="dock-icon dock-cobalt"><i class="bi bi-code-square"></i></span>
                                    <span class="dock-icon dock-indigo"><i class="bi bi-camera-fill"></i></span>
                                    <span class="dock-icon dock-green"><i class="bi bi-whatsapp"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="meta-bar meta-bottom">
                    <span class="meta-item mono">[Selected Works]</span>
                    <span class="meta-item">Web · AI Router · E-Commerce · IoT · Visual Media</span>
                    <span class="meta-item"><?= htmlspecialchars($site['short_name']) ?></span>
                </div>
            </div>
        </section>

        <!-- Dual-Band Seamless Running Marquee (Behance 2026 Style) -->
        <div class="marquee-strip marquee-dark" data-marquee data-speed="1" aria-hidden="true">
            <div class="marquee-viewport">
                <div class="marquee-track">
                    <div class="marquee-group">
                        <span>PORTOFOLIO <?= htmlspecialchars($site['year']) ?></span>
                        <span class="m-sep">↘</span>
                        <span>LOCALSAFEROUTER</span>
                        <span class="m-sep">↘</span>
                        <span>PANGKALAN GUNAWAN</span>
                        <span class="m-sep">↘</span>
                        <span>BUKU TAMU KEMENPERIN</span>
                        <span class="m-sep">↘</span>
                        <span>SIGNALTRACE</span>
                        <span class="m-sep">↘</span>
                        <span>COFFEESHOP</span>
                        <span class="m-sep">↘</span>
                        <span>DETEKSI LONGSOR ARDUINO</span>
                        <span class="m-sep">↘</span>
                    </div>
                    <div class="marquee-group" aria-hidden="true">
                        <span>PORTOFOLIO <?= htmlspecialchars($site['year']) ?></span>
                        <span class="m-sep">↘</span>
                        <span>LOCALSAFEROUTER</span>
                        <span class="m-sep">↘</span>
                        <span>PANGKALAN GUNAWAN</span>
                        <span class="m-sep">↘</span>
                        <span>BUKU TAMU KEMENPERIN</span>
                        <span class="m-sep">↘</span>
                        <span>SIGNALTRACE</span>
                        <span class="m-sep">↘</span>
                        <span>COFFEESHOP</span>
                        <span class="m-sep">↘</span>
                        <span>DETEKSI LONGSOR ARDUINO</span>
                        <span class="m-sep">↘</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="marquee-strip marquee-cobalt marquee-reverse marquee-slim" data-marquee data-speed="0.85" aria-hidden="true">
            <div class="marquee-viewport">
                <div class="marquee-track">
                    <div class="marquee-group">
                        <span class="pixel-font">01.</span><span>WEB DEVELOPMENT</span>
                        <span class="m-sep">✦</span>
                        <span class="pixel-font">02.</span><span>AI GATEWAY &amp; BACKEND</span>
                        <span class="m-sep">✦</span>
                        <span class="pixel-font">03.</span><span>IT SUPPORT &amp; IOT</span>
                        <span class="m-sep">✦</span>
                        <span class="pixel-font">04.</span><span>PHOTOGRAPHY &amp; VIDEOGRAPHY</span>
                        <span class="m-sep">✦</span>
                    </div>
                    <div class="marquee-group" aria-hidden="true">
                        <span class="pixel-font">01.</span><span>WEB DEVELOPMENT</span>
                        <span class="m-sep">✦</span>
                        <span class="pixel-font">02.</span><span>AI GATEWAY &amp; BACKEND</span>
                        <span class="m-sep">✦</span>
                        <span class="pixel-font">03.</span><span>IT SUPPORT &amp; IOT</span>
                        <span class="m-sep">✦</span>
                        <span class="pixel-font">04.</span><span>PHOTOGRAPHY &amp; VIDEOGRAPHY</span>
                        <span class="m-sep">✦</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- =================================================================
             SLIDE 1: ABOUT ME (50/50 SPLIT-SCREEN)
             ================================================================= -->
        <section id="about" class="about-split">
            <div class="about-left reveal">
                <div class="split-meta-top mono">
                    <span>[About Me]</span>
                    <span>[<?= htmlspecialchars($site['year']) ?>]</span>
                </div>

                <div class="about-left-body">
                    <p class="about-greeting">Hi There, I'm <?= htmlspecialchars($site['short_name']) ?>.</p>
                    <h2 class="about-headline">
                        Creating <span class="script-white">Creative</span> &amp; Reliable Digital <span class="script-white">Works</span>.
                    </h2>
                    <p class="about-paragraph">
                        Saya lulusan <strong>D3 Manajemen Informatika</strong> berbasis di <?= htmlspecialchars($site['location']) ?>. Berpengalaman membangun sistem web full-stack (<strong>PHP, Node.js, MySQL</strong>), gateway AI lokal (<strong>Python FastAPI</strong>), prototipe <strong>Arduino IoT</strong>, dukungan <strong>IT Support</strong>, serta produksi <strong>fotografi &amp; videografi</strong>.
                    </p>
                </div>

                <div class="about-left-footer">
                    <a href="#works" class="btn-white-pill" data-smooth-scroll>
                        <span>Explore Projects</span>
                        <i class="bi bi-arrow-down-right"></i>
                    </a>
                    <span class="mono-light"><?= count($projects) ?> Real Projects Built</span>
                </div>
            </div>

            <div class="about-right reveal">
                <div class="portrait-frame">
                    <span class="portrait-tag mono">[<?= htmlspecialchars($site['year']) ?>]</span>
                    <div class="banner-controls">
                        <button type="button" class="banner-ctrl-btn mono" id="videoMuteToggle" title="Nyalakan / matikan suara" aria-label="Toggle suara video">
                            <i class="bi bi-volume-mute-fill"></i>
                            <span>Muted</span>
                        </button>
                        <button type="button" class="banner-ctrl-btn mono" id="videoPlayToggle" title="Jeda / putar video" aria-label="Toggle putar video">
                            <i class="bi bi-pause-fill"></i>
                        </button>
                    </div>
                    <video class="editorial-banner-video"
                        id="aboutBannerVideo"
                        autoplay
                        loop
                        muted
                        playsinline
                        preload="auto">
                        <source src="<?= htmlspecialchars($site['banner_video']) ?>" type="video/mp4">
                    </video>
                    <div class="banner-vignette" aria-hidden="true"></div>
                    <div class="portrait-caption-bar">
                        <span class="portrait-exp-text">3+ Years Experience · <?= count($projects) ?> Built Projects across Web, AI &amp; IoT</span>
                        <span class="arrow-square"><i class="bi bi-arrow-down-right"></i></span>
                    </div>
                </div>
            </div>
        </section>

        <!-- =================================================================
             SLIDE 2: INTRODUCTION / RESUME BENTO GRID
             ================================================================= -->
        <section id="resume" class="section-editorial">
            <div class="container">
                <div class="transition-strip reveal">
                    <span>Portofolio <?= htmlspecialchars($site['short_name']) ?></span>
                    <span class="mono">[Resume &amp; Profile]</span>
                    <a href="#guide" class="strip-right" data-smooth-scroll>
                        <span>Content Guide</span>
                        <span class="arrow-square arrow-xs"><i class="bi bi-arrow-down-right"></i></span>
                    </a>
                </div>

                <div class="bento-grid">
                    <div class="bento-card bento-intro reveal">
                        <div class="bento-head">
                            <span class="bento-label mono">[00. Intro]</span>
                            <span class="arrow-square arrow-white arrow-xs"><i class="bi bi-arrow-down-right"></i></span>
                        </div>
                        <h2 class="bento-title-lg">Introduction</h2>
                        <p class="bento-text-light">
                            <strong><?= htmlspecialchars($site['nama']) ?></strong> — <?= htmlspecialchars($site['role']) ?> yang berfokus pada pengembangan website, backend API, sistem manajemen bisnis, IoT Arduino, serta visual media.
                        </p>
                        <div class="bento-chips">
                            <span>Full-Stack Web</span>
                            <span>AI &amp; IoT</span>
                            <span>IT Support</span>
                            <span>Photo &amp; Video</span>
                        </div>
                    </div>

                    <div class="bento-card bento-experience reveal">
                        <div class="bento-head">
                            <h3 class="bento-heading">Work Experience</h3>
                            <span class="mono-blue">[2019 — <?= htmlspecialchars($site['year']) ?>]</span>
                        </div>

                        <div class="exp-columns">
                            <?php foreach ($experience as $exp): ?>
                                <?php
                                $hasBerkas = !empty($exp['berkas']) && (
                                    preg_match('#^https?://#i', $exp['berkas']) ||
                                    file_exists(__DIR__ . '/' . $exp['berkas'])
                                );
                                ?>
                                <div class="exp-col">
                                    <span class="exp-year mono"><?= htmlspecialchars($exp['tahun']) ?></span>
                                    <h4 class="exp-role"><?= htmlspecialchars($exp['posisi']) ?></h4>
                                    <p class="exp-company"><?= htmlspecialchars($exp['perusahaan']) ?></p>
                                    <p class="exp-desc"><?= htmlspecialchars($exp['deskripsi']) ?></p>
                                    <?php if ($hasBerkas): ?>
                                        <a href="<?= htmlspecialchars($exp['berkas']) ?>" target="_blank" rel="noopener noreferrer" class="exp-doc-link">
                                            <span>Lihat Berkas</span>
                                            <i class="bi bi-arrow-up-right"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="bento-card bento-contact reveal">
                        <div class="bento-head">
                            <h3 class="bento-heading">Get In Touch</h3>
                            <span class="mono-blue">[Direct]</span>
                        </div>

                        <div class="touch-list">
                            <div class="touch-row">
                                <div class="touch-info">
                                    <span class="touch-key mono">Email</span>
                                    <a href="mailto:<?= htmlspecialchars($site['email']) ?>" class="touch-val"><?= htmlspecialchars($site['email']) ?></a>
                                </div>
                                <button type="button" class="copy-mini" data-copy="<?= htmlspecialchars($site['email']) ?>" aria-label="Salin email" title="Salin email">
                                    <i class="bi bi-copy"></i>
                                </button>
                            </div>

                            <div class="touch-row">
                                <div class="touch-info">
                                    <span class="touch-key mono">WhatsApp / Phone</span>
                                    <a href="<?= htmlspecialchars($site['whatsapp']) ?>" target="_blank" rel="noopener noreferrer" class="touch-val"><?= htmlspecialchars($site['phone']) ?></a>
                                </div>
                                <button type="button" class="copy-mini" data-copy="<?= htmlspecialchars($site['phone']) ?>" aria-label="Salin nomor" title="Salin nomor">
                                    <i class="bi bi-copy"></i>
                                </button>
                            </div>

                            <div class="touch-row">
                                <div class="touch-info">
                                    <span class="touch-key mono">Location</span>
                                    <span class="touch-val"><?= htmlspecialchars($site['location']) ?></span>
                                </div>
                                <span class="touch-pin"><i class="bi bi-geo-alt-fill"></i></span>
                            </div>
                        </div>
                    </div>

                    <div class="bento-card bento-education reveal">
                        <div class="bento-head">
                            <h3 class="bento-heading">Education</h3>
                            <span class="mono-blue">[Academic]</span>
                        </div>

                        <div class="edu-list">
                            <?php foreach ($education as $edu): ?>
                                <div class="edu-item">
                                    <div class="edu-top">
                                        <span class="edu-degree"><?= htmlspecialchars($edu['jenjang']) ?></span>
                                        <span class="edu-year mono"><?= htmlspecialchars($edu['tahun']) ?></span>
                                    </div>
                                    <p class="edu-school"><?= htmlspecialchars($edu['institusi']) ?></p>
                                    <p class="edu-note"><?= htmlspecialchars($edu['deskripsi']) ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="bento-card bento-tools reveal">
                        <div class="bento-head">
                            <h3 class="bento-heading">Skills &amp; Tools</h3>
                            <span class="mono-blue">[Core Stack]</span>
                        </div>

                        <div class="tools-grid">
                            <?php foreach ($tools as $tool): ?>
                                <div class="tool-badge <?= htmlspecialchars($tool['accent']) ?>" title="<?= htmlspecialchars($tool['nama']) ?>">
                                    <span class="tool-code"><?= htmlspecialchars($tool['code']) ?></span>
                                    <span class="tool-name"><?= htmlspecialchars($tool['nama']) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- =================================================================
             SLIDE 3: CONTENT GUIDE (macOS FINDER FOLDERS)
             ================================================================= -->
        <section id="guide" class="section-guide">
            <div class="container">
                <div class="guide-header reveal">
                    <span class="mono-blue">[Table of Contents]</span>
                    <h2 class="guide-title">
                        Content <span class="script-accent">Guide</span>
                    </h2>
                    <p class="guide-sub">Pilih folder di bawah untuk langsung menuju proyek, layanan kreatif, atau berkas resmi.</p>
                </div>

                <div class="folder-grid">
                    <a href="#works" class="finder-folder reveal" data-smooth-scroll>
                        <div class="mac-folder" aria-hidden="true">
                            <div class="folder-tab"></div>
                            <div class="folder-sheet"><span></span><span></span></div>
                            <div class="folder-body">
                                <span class="folder-num pixel-font">01.</span>
                            </div>
                        </div>
                        <div class="folder-label">
                            <span class="finder-dot dot-green"></span>
                            <span>Selected Projects</span>
                        </div>
                        <span class="folder-meta mono"><?= count($projects) ?> Built Projects</span>
                    </a>

                    <a href="#creative" class="finder-folder reveal" data-smooth-scroll>
                        <div class="mac-folder" aria-hidden="true">
                            <div class="folder-tab"></div>
                            <div class="folder-sheet"><span></span><span></span></div>
                            <div class="folder-body">
                                <span class="folder-num pixel-font">02.</span>
                            </div>
                        </div>
                        <div class="folder-label">
                            <span class="finder-dot dot-red"></span>
                            <span>Visual &amp; Media</span>
                        </div>
                        <span class="folder-meta mono">Creative.dsg</span>
                    </a>

                    <a href="#resume" class="finder-folder reveal" data-smooth-scroll>
                        <div class="mac-folder" aria-hidden="true">
                            <div class="folder-tab"></div>
                            <div class="folder-sheet"><span></span><span></span></div>
                            <div class="folder-body">
                                <span class="folder-num pixel-font">03.</span>
                            </div>
                        </div>
                        <div class="folder-label">
                            <span class="finder-dot dot-orange"></span>
                            <span>Resume &amp; Stack</span>
                        </div>
                        <span class="folder-meta mono">Profile.bento</span>
                    </a>

                    <a href="#certification" class="finder-folder reveal" data-smooth-scroll>
                        <div class="mac-folder" aria-hidden="true">
                            <div class="folder-tab"></div>
                            <div class="folder-sheet"><span></span><span></span></div>
                            <div class="folder-body">
                                <span class="folder-num pixel-font">04.</span>
                            </div>
                        </div>
                        <div class="folder-label">
                            <span class="finder-dot dot-purple"></span>
                            <span>Certification &amp; CV</span>
                        </div>
                        <span class="folder-meta mono">Document.Crf</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- =================================================================
             SECTION 01: SELECTED PROJECTS (6 REAL PROJECTS)
             ================================================================= -->
        <section id="works" class="section-chapter">
            <div class="chapter-cover cover-cobalt">
                <div class="container chapter-cover-inner reveal">
                    <div class="chapter-meta mono">
                        <span>Portofolio <?= htmlspecialchars($site['short_name']) ?></span>
                        <span>[Section 01 · <?= count($projects) ?> Projects]</span>
                    </div>
                    <div class="chapter-title-row">
                        <span class="chapter-num pixel-font">01.</span>
                        <h2 class="chapter-title">Selected Projects</h2>
                        <span class="arrow-square arrow-white"><i class="bi bi-arrow-down-right"></i></span>
                    </div>
                </div>
            </div>

            <!-- Pixel-Numbered Seamless Ticker of All 6 Real Projects -->
            <div class="marquee-strip marquee-dark marquee-pixel" data-marquee data-speed="1.05" aria-hidden="true">
                <div class="marquee-viewport">
                    <div class="marquee-track">
                        <?php for ($loop = 0; $loop < 2; $loop++): ?>
                            <div class="marquee-group"<?= $loop === 1 ? ' aria-hidden="true"' : '' ?>>
                                <?php foreach ($projects as $proj): ?>
                                    <span class="pixel-font"><?= htmlspecialchars($proj['code']) ?></span>
                                    <span><?= htmlspecialchars($proj['slug']) ?></span>
                                    <span class="m-sep">✦</span>
                                <?php endforeach; ?>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>

            <div class="container chapter-content">
                <!-- Featured Case Studies (2 Flagship Projects) -->
                <div class="transition-strip reveal">
                    <span class="mono">[Featured Case Studies]</span>
                    <span>Highlight Proyek Utama</span>
                    <span class="mono-blue">01A — 01B</span>
                </div>

                <div class="case-stack">
                    <?php foreach ($featuredProjects as $proj): ?>
                        <article class="case-card <?= $proj['theme'] === 'dark' ? 'case-dark' : 'case-light' ?> reveal">
                            <div class="case-main">
                                <div class="case-top-row">
                                    <span class="mono case-slash"><?= htmlspecialchars($proj['label']) ?></span>
                                    <div class="case-pills">
                                        <span class="pill-role"><?= htmlspecialchars($proj['role']) ?></span>
                                        <span class="pill-status"><?= htmlspecialchars($proj['status']) ?></span>
                                    </div>
                                </div>

                                <h3 class="case-title"><?= htmlspecialchars($proj['title']) ?></h3>

                                <div class="case-objective">
                                    <span class="mono objective-tag">#Objective</span>
                                    <ul>
                                        <?php foreach ($proj['objectives'] as $obj): ?>
                                            <li><?= htmlspecialchars($obj) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>

                                <div class="case-footer-meta">
                                    <div>
                                        <span class="mono meta-caption">[Used Stack]</span>
                                        <div class="stack-row">
                                            <?php foreach ($proj['stack'] as $tech): ?>
                                                <span class="stack-pill"><?= htmlspecialchars($tech) ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    <div class="result-box">
                                        <span class="mono meta-caption">Result's</span>
                                        <p><?= htmlspecialchars($proj['result']) ?></p>
                                    </div>
                                </div>
                            </div>

                            <div class="case-visual">
                                <div class="ribbon-tag mono"><?= htmlspecialchars($proj['slug']) ?> ↘</div>
                                <div class="device-mockup">
                                    <div class="device-bar">
                                        <span></span><span></span><span></span>
                                    </div>
                                    <div class="device-screen">
                                        <?php if ($proj['mockup'] === 'router'): ?>
                                            <span class="pixel-font screen-num">API</span>
                                            <span class="screen-label">127.0.0.1:8787 · Smart Fallback</span>
                                            <div class="mock-tier-list">
                                                <div class="mock-tier tier-ok"><span>Tier 1 · Gemini</span><span>200 OK</span></div>
                                                <div class="mock-tier tier-wait"><span>Tier 2 · Groq</span><span>Fallback</span></div>
                                                <div class="mock-tier tier-local"><span>Tier 3 · Ollama</span><span>Local</span></div>
                                            </div>
                                        <?php else: ?>
                                            <span class="pixel-font screen-num">LPG</span>
                                            <span class="screen-label">Order · Stok · WhatsApp Sync</span>
                                            <div class="mock-tier-list">
                                                <div class="mock-tier tier-ok"><span>Gas LPG 3kg</span><span>Ready</span></div>
                                                <div class="mock-tier tier-wait"><span>Air Aqua Galon</span><span>Tracking</span></div>
                                                <div class="mock-tier tier-local"><span>Admin Panel</span><span>Express</span></div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <button type="button" class="btn-detail-pill" data-project-id="<?= htmlspecialchars($proj['id']) ?>">
                                    <span>Lihat Detail Proyek</span>
                                    <i class="bi bi-arrow-up-right"></i>
                                </button>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <!-- Complete All-Projects Directory with Category Filter -->
                <div class="all-projects-block">
                    <div class="projects-toolbar reveal">
                        <div>
                            <span class="mono-blue">[All Project Archive · <?= count($projects) ?> Works]</span>
                            <h3 class="archive-heading">Semua Project yang Pernah Dibuat</h3>
                        </div>

                        <div class="filter-bar" role="tablist" aria-label="Filter kategori proyek">
                            <button type="button" class="filter-btn active" data-filter="all" role="tab" aria-selected="true">
                                All <span class="mono">(<?= count($projects) ?>)</span>
                            </button>
                            <button type="button" class="filter-btn" data-filter="web-fullstack" role="tab" aria-selected="false">
                                Web &amp; Fullstack
                            </button>
                            <button type="button" class="filter-btn" data-filter="ai-backend" role="tab" aria-selected="false">
                                AI &amp; Backend
                            </button>
                            <button type="button" class="filter-btn" data-filter="frontend-iot" role="tab" aria-selected="false">
                                Frontend &amp; IoT
                            </button>
                        </div>
                    </div>

                    <div class="project-archive-grid" id="projectGrid">
                        <?php foreach ($projects as $proj): ?>
                            <article class="project-card reveal" data-category="<?= htmlspecialchars($proj['category']) ?>">
                                <div class="project-card-head">
                                    <span class="pixel-font proj-code"><?= htmlspecialchars($proj['code']) ?></span>
                                    <span class="mono proj-slug"><?= htmlspecialchars($proj['slug']) ?></span>
                                </div>

                                <div class="project-visual-thumb thumb-<?= htmlspecialchars($proj['mockup']) ?>">
                                    <div class="thumb-badge mono"><?= htmlspecialchars($proj['cat_label']) ?></div>
                                    <div class="thumb-center">
                                        <div class="thumb-icon-wrap">
                                            <i class="bi <?= htmlspecialchars($proj['icon']) ?>"></i>
                                        </div>
                                        <?php if ($proj['mockup'] === 'arduino'): ?>
                                            <div class="iot-leds" aria-hidden="true">
                                                <span class="led-g" title="Aman"></span>
                                                <span class="led-y" title="Waspada"></span>
                                                <span class="led-r" title="Bahaya"></span>
                                            </div>
                                        <?php elseif ($proj['mockup'] === 'signal'): ?>
                                            <div class="signal-waves mono" aria-hidden="true">+62 · ACTIVE TRACE</div>
                                        <?php elseif ($proj['mockup'] === 'bukutamu'): ?>
                                            <div class="signal-waves mono" aria-hidden="true">CRUD · STATISTIK</div>
                                        <?php elseif ($proj['mockup'] === 'coffee'): ?>
                                            <div class="signal-waves mono" aria-hidden="true">MENU · CART · CHECKOUT</div>
                                        <?php elseif ($proj['mockup'] === 'router'): ?>
                                            <div class="signal-waves mono" aria-hidden="true">OPENAI · ANTHROPIC · OLLAMA</div>
                                        <?php else: ?>
                                            <div class="signal-waves mono" aria-hidden="true">NODE.JS · MYSQL · WA ORDER</div>
                                        <?php endif; ?>
                                    </div>
                                    <span class="thumb-year mono">[<?= htmlspecialchars($proj['year']) ?>]</span>
                                </div>

                                <div class="project-card-body">
                                    <span class="mono proj-status-tag"><?= htmlspecialchars($proj['status']) ?></span>
                                    <h4 class="proj-title"><?= htmlspecialchars($proj['title']) ?></h4>
                                    <p class="proj-summary"><?= htmlspecialchars($proj['summary']) ?></p>

                                    <div class="proj-stack-mini">
                                        <?php foreach (array_slice($proj['stack'], 0, 4) as $tech): ?>
                                            <span><?= htmlspecialchars($tech) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>

                                <div class="project-card-footer">
                                    <span class="mono-dim"><?= htmlspecialchars($proj['role']) ?></span>
                                    <button type="button" class="proj-open-btn" data-project-id="<?= htmlspecialchars($proj['id']) ?>">
                                        <span>Detail</span>
                                        <span class="arrow-square arrow-xs"><i class="bi bi-arrow-down-right"></i></span>
                                    </button>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- =================================================================
             SECTION 02: VISUAL & MEDIA (MATTE BLACK COVER + .dsg CARDS)
             ================================================================= -->
        <section id="creative" class="section-chapter">
            <div class="chapter-cover cover-dark">
                <div class="container chapter-cover-inner reveal">
                    <div class="chapter-meta mono">
                        <span>More Discipline</span>
                        <span>[Section 02]</span>
                    </div>
                    <div class="chapter-title-row">
                        <span class="chapter-num pixel-font">02.</span>
                        <h2 class="chapter-title">Visual &amp; Media</h2>
                        <span class="arrow-square"><i class="bi bi-arrow-down-right"></i></span>
                    </div>
                </div>
            </div>

            <div class="marquee-strip marquee-cobalt marquee-pixel marquee-reverse" data-marquee data-speed="0.95" aria-hidden="true">
                <div class="marquee-viewport">
                    <div class="marquee-track">
                        <div class="marquee-group">
                            <span class="pixel-font">2A.</span><span>Photography.dsg</span>
                            <span class="m-sep">✦</span>
                            <span class="pixel-font">2B.</span><span>Videography.dsg</span>
                            <span class="m-sep">✦</span>
                            <span class="pixel-font">2C.</span><span>Motion2D.dsg</span>
                            <span class="m-sep">✦</span>
                            <span class="pixel-font">2A.</span><span>Photography.dsg</span>
                            <span class="m-sep">✦</span>
                            <span class="pixel-font">2B.</span><span>Videography.dsg</span>
                            <span class="m-sep">✦</span>
                            <span class="pixel-font">2C.</span><span>Motion2D.dsg</span>
                            <span class="m-sep">✦</span>
                        </div>
                        <div class="marquee-group" aria-hidden="true">
                            <span class="pixel-font">2A.</span><span>Photography.dsg</span>
                            <span class="m-sep">✦</span>
                            <span class="pixel-font">2B.</span><span>Videography.dsg</span>
                            <span class="m-sep">✦</span>
                            <span class="pixel-font">2C.</span><span>Motion2D.dsg</span>
                            <span class="m-sep">✦</span>
                            <span class="pixel-font">2A.</span><span>Photography.dsg</span>
                            <span class="m-sep">✦</span>
                            <span class="pixel-font">2B.</span><span>Videography.dsg</span>
                            <span class="m-sep">✦</span>
                            <span class="pixel-font">2C.</span><span>Motion2D.dsg</span>
                            <span class="m-sep">✦</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container chapter-content">
                <div class="creative-bar reveal">
                    <div class="search-pill">
                        <i class="bi bi-search"></i>
                        <span>Freelance Creative Services · 2019 — Sekarang</span>
                    </div>
                    <a href="<?= htmlspecialchars($site['whatsapp']) ?>" target="_blank" rel="noopener noreferrer" class="follow-pill">
                        <i class="bi bi-whatsapp"></i>
                        <span>Diskusi Proyek</span>
                    </a>
                </div>

                <div class="creative-grid">
                    <?php foreach ($creativeDisciplines as $item): ?>
                        <article class="dsg-card reveal">
                            <div class="dsg-head">
                                <span class="pixel-font dsg-code"><?= htmlspecialchars($item['code']) ?></span>
                                <span class="mono dsg-file"><?= htmlspecialchars($item['file']) ?></span>
                            </div>

                            <div class="dsg-preview">
                                <div class="dsg-preview-icon">
                                    <i class="bi <?= htmlspecialchars($item['icon']) ?>"></i>
                                </div>
                                <span class="dsg-preview-tag mono">[Selected Discipline]</span>
                            </div>

                            <h3 class="dsg-title"><?= htmlspecialchars($item['title']) ?></h3>
                            <p class="dsg-desc"><?= htmlspecialchars($item['desc']) ?></p>

                            <div class="dsg-tags">
                                <?php foreach ($item['tags'] as $tag): ?>
                                    <span class="mono">#<?= htmlspecialchars($tag) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- =================================================================
             SECTION 03: CERTIFICATION & DOCUMENTS (.Crf GRID)
             ================================================================= -->
        <section id="certification" class="section-chapter">
            <div class="chapter-cover cover-cobalt">
                <div class="container chapter-cover-inner reveal">
                    <div class="chapter-meta mono">
                        <span>[Certification Document]</span>
                        <span>[Section 03]</span>
                    </div>
                    <div class="chapter-title-row">
                        <span class="chapter-num pixel-font">03.</span>
                        <h2 class="chapter-title">Certification &amp; Docs</h2>
                        <span class="arrow-square arrow-white"><i class="bi bi-arrow-down-right"></i></span>
                    </div>
                </div>
            </div>

            <div class="container chapter-content">
                <div class="transition-strip reveal">
                    <span class="mono">[Certification Document]</span>
                    <span>Verified PDF &amp; Academic Files</span>
                    <span class="mono-blue"><?= count($documents) ?> Files Ready</span>
                </div>

                <div class="crf-grid">
                    <?php foreach ($documents as $doc): ?>
                        <article class="crf-card reveal">
                            <div class="crf-top">
                                <span class="crf-filename mono">
                                    <span class="crf-dot"></span>
                                    <?= htmlspecialchars($doc['file']) ?>
                                </span>
                                <span class="crf-tag mono"><?= htmlspecialchars($doc['tag']) ?></span>
                            </div>

                            <div class="crf-body">
                                <div class="crf-doc-icon">
                                    <i class="bi bi-file-earmark-text"></i>
                                </div>
                                <h3 class="crf-title"><?= htmlspecialchars($doc['title']) ?></h3>
                                <p class="crf-sub"><?= htmlspecialchars($doc['subtitle']) ?></p>
                            </div>

                            <div class="crf-footer">
                                <?php if ($doc['modal']): ?>
                                    <button type="button" class="crf-action" data-open-modal="cvModal">
                                        <span>Preview &amp; Download</span>
                                        <i class="bi bi-arrow-up-right"></i>
                                    </button>
                                <?php else: ?>
                                    <a href="<?= htmlspecialchars($doc['url']) ?>" target="_blank" rel="noopener noreferrer" class="crf-action">
                                        <span>Buka Dokumen PDF</span>
                                        <i class="bi bi-arrow-up-right"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>

                    <article class="crf-card crf-card-detail reveal">
                        <div class="crf-top">
                            <span class="crf-filename mono">
                                <span class="crf-dot dot-white"></span>
                                DETAIL.Crf
                            </span>
                            <span class="arrow-square arrow-white arrow-xs"><i class="bi bi-arrow-down-right"></i></span>
                        </div>
                        <div class="crf-body">
                            <h3 class="crf-title">Butuh Berkas Lengkap?</h3>
                            <p class="crf-sub">Unduh CV terbaru atau hubungi langsung via WhatsApp untuk demo langsung proyek maupun sertifikat tambahan.</p>
                        </div>
                        <div class="crf-footer crf-footer-dual">
                            <a href="<?= htmlspecialchars($site['file_download']) ?>" target="_blank" rel="noopener noreferrer" class="btn-white-sm">
                                <i class="bi bi-download"></i> Download CV
                            </a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Crossing Kinetic Ribbons (Behance 3D Ribbon Motif) -->
        <div class="kinetic-ribbons" aria-hidden="true">
            <div class="ribbon-band ribbon-back">
                <div class="marquee-track">
                    <div class="marquee-group">
                        <span>PORTOFOLIO <?= htmlspecialchars($site['year']) ?></span>
                        <span class="m-sep">↘</span>
                        <span>WEB &amp; AI DEVELOPER</span>
                        <span class="m-sep">↘</span>
                        <span>IT SUPPORT &amp; VISUAL MEDIA</span>
                        <span class="m-sep">↘</span>
                        <span><?= strtoupper(htmlspecialchars($site['nama'])) ?></span>
                        <span class="m-sep">↘</span>
                    </div>
                    <div class="marquee-group" aria-hidden="true">
                        <span>PORTOFOLIO <?= htmlspecialchars($site['year']) ?></span>
                        <span class="m-sep">↘</span>
                        <span>WEB &amp; AI DEVELOPER</span>
                        <span class="m-sep">↘</span>
                        <span>IT SUPPORT &amp; VISUAL MEDIA</span>
                        <span class="m-sep">↘</span>
                        <span><?= strtoupper(htmlspecialchars($site['nama'])) ?></span>
                        <span class="m-sep">↘</span>
                    </div>
                </div>
            </div>
            <div class="ribbon-band ribbon-front marquee-reverse">
                <div class="marquee-track">
                    <div class="marquee-group">
                        <span>LET'S WORK TOGETHER</span>
                        <span class="m-sep">✦</span>
                        <span>SELECTED WORKS [<?= htmlspecialchars($site['year']) ?>]</span>
                        <span class="m-sep">✦</span>
                        <span>AVAILABLE FOR PROJECTS</span>
                        <span class="m-sep">✦</span>
                        <span>JAKARTA, INDONESIA</span>
                        <span class="m-sep">✦</span>
                    </div>
                    <div class="marquee-group" aria-hidden="true">
                        <span>LET'S WORK TOGETHER</span>
                        <span class="m-sep">✦</span>
                        <span>SELECTED WORKS [<?= htmlspecialchars($site['year']) ?>]</span>
                        <span class="m-sep">✦</span>
                        <span>AVAILABLE FOR PROJECTS</span>
                        <span class="m-sep">✦</span>
                        <span>JAKARTA, INDONESIA</span>
                        <span class="m-sep">✦</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- =================================================================
             CLOSING SLIDE: MATTE-BLACK THANK YOU & CONTACT
             ================================================================= -->
        <section id="contact" class="closing-slide">
            <div class="container closing-inner">
                <div class="meta-bar meta-dark-bar">
                    <span class="mono">[<?= htmlspecialchars($site['year']) ?>]</span>
                    <span class="mono">[Selected Works]</span>
                    <span><?= htmlspecialchars($site['location']) ?></span>
                </div>

                <div class="closing-center reveal">
                    <div class="thankyou-row">
                        <span class="arrow-square arrow-lg"><i class="bi bi-arrow-down-right"></i></span>
                        <h2 class="thankyou-title">Thank you</h2>
                    </div>

                    <p class="closing-script-line">
                        Let's <span class="script-blue">Work</span> together.
                    </p>

                    <p class="closing-desc">
                        Terbuka untuk kerja sama pengembangan website, sistem aplikasi, dukungan IT Support, serta proyek fotografi &amp; videografi.
                    </p>

                    <div class="closing-actions">
                        <a href="<?= htmlspecialchars($site['whatsapp']) ?>" target="_blank" rel="noopener noreferrer" class="btn-cobalt">
                            <i class="bi bi-whatsapp"></i>
                            <span>Chat via WhatsApp</span>
                        </a>
                        <button type="button" class="btn-outline-white" data-open-modal="cvModal">
                            <i class="bi bi-file-earmark-pdf"></i>
                            <span>Download CV</span>
                        </button>
                        <button type="button" class="btn-outline-white" data-copy="<?= htmlspecialchars($site['email']) ?>">
                            <i class="bi bi-copy"></i>
                            <span>Copy Email</span>
                        </button>
                    </div>
                </div>

                <footer class="closing-footer">
                    <div class="closing-contact-strip">
                        <span>Contact me :</span>
                        <a href="mailto:<?= htmlspecialchars($site['email']) ?>"><?= htmlspecialchars($site['email']) ?></a>
                        <span class="strip-sep">/</span>
                        <a href="<?= htmlspecialchars($site['whatsapp']) ?>" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars($site['phone']) ?></a>
                    </div>
                    <div class="closing-copy">
                        <span>&copy; <?= date('Y') ?> <?= htmlspecialchars($site['nama']) ?></span>
                        <a href="#top" class="top-link" data-smooth-scroll>
                            <span>Back to Top</span>
                            <i class="bi bi-arrow-up"></i>
                        </a>
                    </div>
                </footer>
            </div>
        </section>
    </main>

    <!-- Floating Back-to-Top Button -->
    <a href="#top" class="back-to-top" id="backToTop" data-smooth-scroll aria-label="Kembali ke atas">
        <i class="bi bi-arrow-up"></i>
    </a>

    <!-- Mobile Floating Bottom Dock (iOS/macOS Style) -->
    <nav class="mobile-dock" aria-label="Navigasi cepat mobile">
        <a href="#top" class="mobile-dock-item active" data-smooth-scroll data-dock-target="top">
            <i class="bi bi-house-door-fill"></i>
            <span>Home</span>
        </a>
        <a href="#resume" class="mobile-dock-item" data-smooth-scroll data-dock-target="resume">
            <i class="bi bi-person-badge-fill"></i>
            <span>Resume</span>
        </a>
        <a href="#works" class="mobile-dock-item" data-smooth-scroll data-dock-target="works">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Projects</span>
        </a>
        <button type="button" class="mobile-dock-item dock-accent" data-open-modal="cvModal">
            <i class="bi bi-file-earmark-pdf-fill"></i>
            <span>CV</span>
        </button>
        <a href="#contact" class="mobile-dock-item" data-smooth-scroll data-dock-target="contact">
            <i class="bi bi-chat-dots-fill"></i>
            <span>Contact</span>
        </a>
    </nav>

    <!-- Copy Toast -->
    <div class="copy-toast mono" id="copyToast" role="status" aria-live="polite">Tersalin ke clipboard</div>

    <!-- Modal Download CV -->
    <div class="modal-backdrop" id="cvModal" role="dialog" aria-modal="true" aria-labelledby="cvModalLabel" hidden>
        <div class="modal-box">
            <div class="modal-header">
                <div class="modal-title-wrap">
                    <span class="arrow-square arrow-white arrow-xs"><i class="bi bi-arrow-down-right"></i></span>
                    <h3 id="cvModalLabel">Curriculum_Vitae.Crf</h3>
                </div>
                <button type="button" class="modal-close" data-close-modal aria-label="Tutup modal">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="modal-body">
                <p class="modal-desc">
                    Pratinjau langsung dari Google Drive. Gunakan tombol di bawah untuk mengunduh atau membuka di tab baru.
                </p>

                <iframe id="cvPreview" data-src="<?= htmlspecialchars($site['file_preview']) ?>" title="Preview CV" class="cv-iframe" allow="autoplay"></iframe>

                <div class="modal-actions">
                    <a href="<?= htmlspecialchars($site['file_download']) ?>" target="_blank" rel="noopener noreferrer" class="btn-cobalt">
                        <i class="bi bi-download"></i>
                        <span>Download PDF</span>
                    </a>
                    <a href="<?= htmlspecialchars($site['file']) ?>" target="_blank" rel="noopener noreferrer" class="btn-outline-cobalt">
                        <i class="bi bi-box-arrow-up-right"></i>
                        <span>Buka di Google Drive</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detail Project -->
    <div class="modal-backdrop" id="projectModal" role="dialog" aria-modal="true" aria-labelledby="projModalTitle" hidden>
        <div class="modal-box modal-box-wide">
            <div class="modal-header">
                <div class="modal-title-wrap">
                    <span class="pixel-font" id="projModalCode">1A.</span>
                    <h3 id="projModalSlug">Project.dsg</h3>
                </div>
                <button type="button" class="modal-close" data-close-modal aria-label="Tutup detail proyek">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="modal-body proj-modal-body">
                <div class="proj-modal-meta">
                    <span class="pill-role" id="projModalRole">Role</span>
                    <span class="pill-status" id="projModalStatus">Status</span>
                    <span class="mono-blue" id="projModalCat">[Category]</span>
                </div>

                <h3 class="proj-modal-title" id="projModalTitle">Judul Proyek</h3>
                <p class="proj-modal-summary" id="projModalSummary"></p>

                <div class="proj-modal-section">
                    <span class="mono objective-tag">#Objective &amp; Fitur Utama</span>
                    <ul class="proj-modal-list" id="projModalObjectives"></ul>
                </div>

                <div class="proj-modal-grid">
                    <div>
                        <span class="mono meta-caption">[Tech Stack]</span>
                        <div class="stack-row" id="projModalStack"></div>
                    </div>
                    <div class="proj-modal-result">
                        <span class="mono meta-caption">Result's</span>
                        <p id="projModalResult"></p>
                    </div>
                </div>

                <div class="modal-actions proj-modal-actions">
                    <a href="<?= htmlspecialchars($site['whatsapp']) ?>" target="_blank" rel="noopener noreferrer" class="btn-cobalt">
                        <i class="bi bi-whatsapp"></i>
                        <span>Diskusikan Proyek Ini</span>
                    </a>
                    <button type="button" class="btn-outline-cobalt" data-close-modal>
                        <span>Tutup</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Project Data for Interactive Detail Modal -->
    <script>
        window.PORTOFOLIO_PROJECTS = <?= json_encode($projects, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
    </script>

    <!-- Smooth Scroll & Interactions -->
    <script src="assets/index.js"></script>
</body>

</html>
