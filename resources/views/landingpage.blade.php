<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UPTD LAB ESDM | Sistem Konsolidasi Akuntansi BLUD & SIPD</title>
    <meta name="description" content="Sistem Konsolidasi Akuntansi BLUD dan SIPD - Integrasi & Validasi Laporan Keuangan Daerah UPTD LAB ESDM Jawa Barat">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        /* ===== NAVBAR ===== */
        .navbar-custom {
            background: linear-gradient(90deg, #2D3A75 0%, #1A1F3C 60%, #0D1226 100%);
            padding: 10px 0;
            box-shadow: 0 2px 15px rgba(0,0,0,0.35);
            position: relative;
            z-index: 100;
        }

        .navbar-brand-wrapper {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .navbar-logo-placeholder {
            width: 52px;
            height: 52px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .navbar-logo-placeholder svg { width: 36px; height: 36px; }

        .brand-text-top {
            font-weight: 800;
            font-size: 18px;
            color: white;
            letter-spacing: 0.5px;
            line-height: 1.2;
        }

        .brand-text-sub {
            font-size: 11px;
            color: rgba(255,255,255,0.85);
            font-weight: 400;
            letter-spacing: 0.3px;
        }

        .navbar-nav .nav-link {
            color: rgba(255,255,255,0.9) !important;
            font-weight: 500;
            font-size: 14px;
            padding: 8px 16px !important;
            transition: color 0.2s;
        }

        .navbar-nav .nav-link:hover { color: white !important; }
        .navbar-nav .nav-item.active .nav-link { color: white !important; font-weight: 600; }

        .btn-login-nav {
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.4);
            color: white !important;
            border-radius: 6px;
            padding: 6px 18px !important;
            font-weight: 600 !important;
            font-size: 14px !important;
            transition: all 0.2s;
        }

        .btn-login-nav:hover {
            background: rgba(255,255,255,0.28);
            border-color: white;
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 8px 24px rgba(0,0,0,0.18);
            border-radius: 8px;
            overflow: hidden;
            min-width: 170px;
        }

        .dropdown-item {
            padding: 10px 18px;
            font-size: 14px;
            font-weight: 500;
            color: #333;
            transition: background 0.15s;
        }

        .dropdown-item:hover { background: #cc0000; color: white; }

        /* ===== HERO SECTION ===== */
        .hero {
            min-height: calc(100vh - 72px);
            background:
                linear-gradient(135deg, rgba(0,0,0,0.60) 0%, rgba(20,0,0,0.45) 50%, rgba(0,0,0,0.30) 100%),
                url('/images/bg-konsolidasi.jpg') center center / cover no-repeat;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .hero-bg-fallback {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, #1a0000 0%, #2d0505 20%, #1a2a1a 50%, #0d1f0d 70%, #1a3a2a 100%);
            z-index: 0;
        }

        .hero-sky {
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse at 65% 30%, rgba(135,180,200,0.4) 0%, transparent 55%),
                radial-gradient(ellipse at 80% 10%, rgba(200,220,240,0.3) 0%, transparent 40%);
            z-index: 1;
        }

        .hero-content-wrapper {
            position: relative;
            z-index: 10;
            padding: 70px 0 40px;
        }

        .hero-tagline {
            font-size: 13px;
            letter-spacing: 2px;
            color: rgba(255,255,255,0.75);
            text-transform: uppercase;
            margin-bottom: 12px;
            font-weight: 500;
        }

        .hero h1 {
            font-size: clamp(36px, 5vw, 58px);
            font-weight: 900;
            color: white;
            line-height: 1.1;
            text-shadow: 0 2px 12px rgba(0,0,0,0.4);
            margin-bottom: 6px;
        }

        .hero h1 .highlight { color: #f5a623; }

        .hero-subtitle {
            color: rgba(255,255,255,0.85);
            font-size: 15px;
            font-weight: 400;
            margin-top: 10px;
            margin-bottom: 35px;
        }

        /* ===== LOGIN CARDS ===== */
        .login-cards-row {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }

        .login-card {
            border-radius: 14px;
            padding: 28px 20px 20px;
            text-align: center;
            min-width: 160px;
            flex: 1;
            max-width: 200px;
            transition: transform 0.25s, box-shadow 0.25s;
            cursor: default;
        }

        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 40px rgba(0,0,0,0.35) !important;
        }

        .card-sipd {
            background: rgba(52, 120, 140, 0.88);
            backdrop-filter: blur(6px);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .card-blud {
            background: rgba(22, 100, 90, 0.88);
            backdrop-filter: blur(6px);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .card-akuntansi {
            background: rgba(110, 20, 20, 0.88);
            backdrop-filter: blur(6px);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .login-card .card-icon {
            font-size: 40px;
            color: white;
            margin-bottom: 12px;
        }

        .login-card .card-title {
            color: white;
            font-weight: 700;
            font-size: 14px;
            letter-spacing: 0.5px;
            margin-bottom: 16px;
        }

        .btn-login-card {
            background: white;
            color: #333;
            border: none;
            border-radius: 6px;
            padding: 8px 32px;
            font-size: 13px;
            font-weight: 600;
            width: 100%;
            transition: all 0.2s;
        }

        .btn-login-card:hover {
            background: #f0f0f0;
            color: #111;
            text-decoration: none;
        }

        /* ===== TENTANG SISTEM BUTTON ===== */
        .btn-tentang {
            background: #2D3A75;
            color: white;
            border: none;
            padding: 12px 36px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1.5px;
            border-radius: 4px;
            margin-top: 28px;
            text-transform: uppercase;
            transition: background 0.2s, transform 0.2s;
            display: inline-block;
            text-decoration: none;
        }

        .btn-tentang:hover {
            background: #aa0000;
            color: white;
            transform: translateY(-2px);
        }

        /* ===== LOGO JABAR (kanan) ===== */
        .logo-jabar-wrapper {
            position: absolute;
            right: 30px;
            bottom: 120px;
            z-index: 10;
            width: 110px;
            opacity: 0.92;
        }

        /* ===== FOOTER BAR ===== */
        .footer-bar {
            background: linear-gradient(90deg, #2D3A75 0%, #1A1F3C 60%, #0D1226 100%);
            color: rgba(255,255,255,0.92);
            padding: 14px 0 10px;
            position: relative;
            z-index: 10;
        }

        .footer-bar .footer-main {
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .footer-bar .footer-detail {
            font-size: 11.5px;
            color: rgba(255,255,255,0.75);
        }

        /* ===== BUILDING SVG (dekoratif) ===== */
        .building-svg {
            position: absolute;
            right: 40px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 3;
            opacity: 0.18;
            width: 380px;
        }

        @media (max-width: 768px) {
            .hero h1 { font-size: 32px; }
            .login-cards-row { justify-content: center; }
            .login-card { max-width: 140px; min-width: 130px; }
            .logo-jabar-wrapper { display: none; }
            .building-svg { display: none; }
            .hero-content-wrapper { padding: 40px 0 30px; }
        }

        /* Animasi masuk halaman */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .animate-in  { animation: fadeInUp 0.7s ease forwards; }
        .animate-in-2 { animation-delay: 0.15s; animation-fill-mode: both; animation-name: fadeInUp; animation-duration: 0.7s; animation-timing-function: ease; opacity: 0; }
        .animate-in-3 { animation-delay: 0.30s; animation-fill-mode: both; animation-name: fadeInUp; animation-duration: 0.7s; animation-timing-function: ease; opacity: 0; }
        .animate-in-4 { animation-delay: 0.45s; animation-fill-mode: both; animation-name: fadeInUp; animation-duration: 0.7s; animation-timing-function: ease; opacity: 0; }
    </style>
</head>
<body>

<!-- ===================== NAVBAR ===================== -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container">
        <a class="navbar-brand text-decoration-none" href="{{ url('/') }}">
            <div class="navbar-brand-wrapper">
                <!-- Logo UPTD -->
                <div class="navbar-logo-placeholder">
                <img src="{{ asset('images/logo/logo esdm.png') }}" 
                    alt="Logo UPTD LAB ESDM" 
                    style="width: 100%; height: 100%; object-fit: contain; padding: 5px;">
                </div>
                <div>
                    <div class="brand-text-top">UPTD LAB ESDM</div>
                    <div class="brand-text-sub">Energi dan Sumber Daya Mineral</div>
                </div>
            </div>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center gap-1">
                <li class="nav-item active">
                    <a class="nav-link" href="{{ url('/') }}">Beranda</a>
                </li>
                <!-- Login Dropdown -->
                <li class="nav-item dropdown ms-2">
                    <a class="nav-link btn-login-nav dropdown-toggle d-flex align-items-center gap-2"
                       href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" id="loginDropdown">
                        <i class="fa fa-sign-in-alt fa-sm"></i> Login
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="loginDropdown">
                        <li>
                            <a class="dropdown-item" href="{{ url('/akuntansi/login') }}">
                                <i class="fa fa-building fa-sm me-2 text-success"></i> Kepala UPTD
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <a class="dropdown-item" href="{{ url('/akuntansi') }}">
                                <i class="fa fa-calculator fa-sm me-2 text-danger"></i> Akuntansi
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- ===================== HERO ===================== -->
<section class="hero" id="beranda">
    <!-- Background fallback jika gambar tidak ada -->
    <div class="hero-bg-fallback"></div>
    <div class="hero-sky"></div>

    <!-- Dekorasi gedung SVG (background) -->
    <svg class="building-svg" viewBox="0 0 400 320" xmlns="http://www.w3.org/2000/svg">
        <!-- Gedung utama -->
        <rect x="120" y="60" width="160" height="240" fill="white"/>
        <rect x="130" y="70" width="20" height="25" fill="#ccc"/>
        <rect x="160" y="70" width="20" height="25" fill="#ccc"/>
        <rect x="190" y="70" width="20" height="25" fill="#ccc"/>
        <rect x="220" y="70" width="20" height="25" fill="#ccc"/>
        <rect x="130" y="105" width="20" height="25" fill="#ccc"/>
        <rect x="160" y="105" width="20" height="25" fill="#ccc"/>
        <rect x="190" y="105" width="20" height="25" fill="#ccc"/>
        <rect x="220" y="105" width="20" height="25" fill="#ccc"/>
        <rect x="130" y="140" width="20" height="25" fill="#ccc"/>
        <rect x="160" y="140" width="20" height="25" fill="#ccc"/>
        <rect x="190" y="140" width="20" height="25" fill="#ccc"/>
        <rect x="220" y="140" width="20" height="25" fill="#ccc"/>
        <rect x="130" y="175" width="20" height="25" fill="#ccc"/>
        <rect x="160" y="175" width="20" height="25" fill="#ccc"/>
        <rect x="190" y="175" width="20" height="25" fill="#ccc"/>
        <rect x="220" y="175" width="20" height="25" fill="#ccc"/>
        <!-- Tiang bendera -->
        <rect x="195" y="10" width="3" height="55" fill="white"/>
        <rect x="198" y="10" width="30" height="20" fill="red"/>
        <rect x="198" y="30" width="30" height="18" fill="white"/>
        <!-- Gedung kecil kiri -->
        <rect x="50" y="140" width="70" height="160" fill="white"/>
        <rect x="60" y="150" width="15" height="20" fill="#ccc"/>
        <rect x="85" y="150" width="15" height="20" fill="#ccc"/>
        <rect x="60" y="180" width="15" height="20" fill="#ccc"/>
        <rect x="85" y="180" width="15" height="20" fill="#ccc"/>
        <!-- Teks UPTD ESDM -->
        <text x="200" y="52" text-anchor="middle" font-size="11" fill="#8b0000" font-weight="bold" font-family="Arial">UPTD ESDM</text>
        <text x="200" y="65" text-anchor="middle" font-size="9" fill="#333" font-family="Arial">JAWA BARAT</text>
        <!-- Jalan -->
        <rect x="0" y="295" width="400" height="25" fill="#444"/>
        <rect x="0" y="300" width="400" height="3" fill="#888"/>
        <!-- Pohon -->
        <rect x="30" y="250" width="6" height="45" fill="#5a3a1a"/>
        <ellipse cx="33" cy="245" rx="18" ry="20" fill="#2d6a2d"/>
        <rect x="340" y="245" width="6" height="50" fill="#5a3a1a"/>
        <ellipse cx="343" cy="240" rx="20" ry="22" fill="#2d6a2d"/>
    </svg>

    <!-- Konten utama hero -->
    <div class="container hero-content-wrapper">
        <div class="row">
            <div class="col-lg-7">
                <p class="hero-tagline animate-in">
                    <i class="fa fa-map-marker-alt me-1"></i> UPTD LAB ESDM — Jawa Barat
                </p>
                <h1 class="animate-in-2">
                    SISTEM KONSOLIDASI<br>
                    AKUNTANSI <span class="highlight">BLUD & SIPD</span>
                </h1>
                <p class="hero-subtitle animate-in-3">
                    Integrasi &amp; Validasi Laporan Keuangan Daerah   
                </p>
                <p class="hero-subtitle animate-in-6">
                Mendukung transparansi, akuntabilitas, dan sinkronisasi data
                antara sistem BLUD dan SIPD secara real-time.
                </p>

                <!-- Tombol Tentang Sistem -->
                <a href="#tentang" class="btn-tentang animate-in-4">...</a>

            <a href="{{ url('/tentang-sistem') }}" class="btn-tentang animate-in-4">
                <i class="fa fa-info-circle me-2"></i>TENTANG SISTEM
                </a>
            </div>
        </div>
    </div>

    <!-- Logo Jabar (pojok kanan bawah hero) -->
    <div class="logo-jabar-wrapper">
    <img src="{{ asset('images/logo/lab.png') }}" 
         alt="Logo Provinsi Jawa Barat" 
         style="width: 100%; height: auto; display: block; filter: drop-shadow(0 8px 12px rgba(0,0,0,0.3));">
</div>

    <!-- Footer Bar -->
    <div class="footer-bar" id="kontak">
        <div class="container">
            <div class="text-center">
                <div class="footer-main">
                    &copy; {{ date('Y') }} UPTD LAB ESDM Jawa Barat | Sistem Konsolidasi Akuntansi Pemerintah Daerah
                </div>
                <div class="footer-detail">
                    <i class="fa fa-map-marker-alt me-1"></i> Jl. Soekarno-Hatta No.576, Batununggal, Kota Bandung &nbsp;|&nbsp;
                    <i class="fa fa-phone me-1"></i> Telp: (022) 6030487 &nbsp;|&nbsp;
                    <i class="fa fa-envelope me-1"></i> Email: uptdesdm@jabarprov.go.id
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
</script>

<a href="{{ url('/akuntansi/login') }}"
   class="mt-6 inline-block bg-white text-red-900 px-6 py-3 rounded-lg font-semibold">
   Login
</a>

</body>
</html>