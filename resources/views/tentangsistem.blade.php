<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Sistem | UPTD LAB ESDM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Inter', sans-serif; margin: 0; padding: 0; }
        
        /* Navbar Header agar sama dengan Beranda */
        .navbar-main {
            background: #1e293b; /* Navy gelap sesuai landing page */
            padding: 15px 0;
            border-bottom: 3px solid #fd7e14; /* Garis oranye khas */
        }

        /* Hero Mini Section */
        .hero-mini {
            background: linear-gradient(rgba(30, 41, 59, 0.9), rgba(30, 41, 59, 0.9)), 
                        url('https://images.unsplash.com/photo-1554224155-6726b3ff858f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 80px 0;
            text-align: center;
        }

        /* Card Styling */
        .custom-card {
            border: none;
            border-radius: 15px;
            transition: all 0.3s ease;
            height: 100%;
            background: white;
        }

        .custom-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
        }

        .icon-box {
            width: 60px;
            height: 60px;
            background: #f1f5f9;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        /* Footer */
        .footer-custom {
            background: #1e293b;
            color: white;
            padding: 20px 0;
            margin-top: 100px;
        }
    </style>
</head>
<body>

    <nav class="navbar-main">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="{{ url('/') }}" class="text-decoration-none d-flex align-items-center">
                <img src="{{ asset('images/logo/logo esdm.png') }}"  height="45" class="me-3">
                <div class="text-white">
                    <div class="fw-bold h5 mb-0">UPTD LAB ESDM</div>
                    <small class="opacity-75">Energi dan Sumber Daya Mineral</small>
                </div>
            </a>
            <a href="{{ url('/') }}" class="btn btn-outline-light rounded-pill px-4">
                <i class="fa fa-home me-2"></i>Beranda
            </a>
        </div>
    </nav>

    <header class="hero-mini">
        <div class="container">
            <h1 class="fw-bold display-5">MENGENAL SISTEM KONSOLIDASI</h1>
            <p class="lead opacity-75">Integrasi cerdas untuk pelaporan keuangan yang akurat dan transparan</p>
            <div class="mx-auto mt-3" style="width: 80px; height: 4px; background: #fd7e14;"></div>
        </div>
    </header>

    <div class="container" style="margin-top: -50px;">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card custom-card shadow-sm p-4 text-center">
                    <div class="icon-box text-primary"><i class="fa fa-sync-alt fa-2x"></i></div>
                    <h5 class="fw-bold">INTEGRASI DATA</h5>
                    <p class="text-muted small">Otomatisasi sinkronisasi data laporan keuangan dari format BLUD ke format SIPD secara real-time.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card custom-card shadow-sm p-4 text-center">
                    <div class="icon-box text-success"><i class="fa fa-check-circle fa-2x"></i></div>
                    <h5 class="fw-bold">VALIDASI BERLAPIS</h5>
                    <p class="text-muted small">Setiap data diverifikasi oleh bagian Akuntansi untuk memastikan akurasi sebelum difinalisasi.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card custom-card shadow-sm p-4 text-center">
                    <div class="icon-box text-warning"><i class="fa fa-chart-line fa-2x"></i></div>
                    <h5 class="fw-bold">MONITORING REAL-TIME</h5>
                    <p class="text-muted small">Dashboard khusus bagi Kepala UPTD untuk memantau status laporan dengan mudah.</p>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="{{ url('/') }}" class="text-secondary text-decoration-none fw-bold">
                <i class="fa fa-arrow-left me-2"></i> Kembali ke Beranda
            </a>
        </div>
    </div>

    <footer class="footer-custom text-center">
        <div class="container">
            <small>&copy; 2026 UPTD LAB ESDM Jawa Barat | Sistem Konsolidasi Akuntansi</small>
        </div>
    </footer>

</body>
</html>