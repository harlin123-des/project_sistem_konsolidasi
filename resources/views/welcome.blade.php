<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Konsolidasi - Dashboard Akuntansi</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            font-family: 'Figtree', sans-serif;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 50%, #06b6d4 100%);
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .float-animation {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .pulse-glow {
            animation: pulse-glow 2s ease-in-out infinite;
        }
        
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 20px rgba(59, 130, 246, 0.5); }
            50% { box-shadow: 0 0 40px rgba(59, 130, 246, 0.8); }
        }
        
        .hero-pattern {
            background-color: #1e3a8a;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%233b82f6' fill-opacity='0.1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="min-h-screen bg-gray-50">
    
    <!-- Navigation -->
    <nav class="fixed w-full z-50 bg-white/90 backdrop-blur-md shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0 flex items-center gap-2">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-cyan-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-calculator text-white text-lg"></i>
                        </div>
                        <span class="ml-2 text-xl font-bold text-gray-800">Sistem Konsolidasi</span>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#features" class="text-gray-600 hover:text-blue-600 transition">Fitur</a>
                    <a href="#about" class="text-gray-600 hover:text-blue-600 transition">Tentang</a>
                    <a href="#contact" class="text-gray-600 hover:text-blue-600 transition">Kontak</a>
                    <a href="/akuntansi" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition shadow-lg hover:shadow-xl">
                        <i class="fas fa-sign-in-alt mr-2"></i>Masuk
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative gradient-bg min-h-screen flex items-center justify-center hero-pattern overflow-hidden">
        <!-- Decorative Elements -->
        <div class="absolute top-20 left-10 w-72 h-72 bg-white/10 rounded-full blur-3xl float-animation"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-cyan-400/20 rounded-full blur-3xl float-animation" style="animation-delay: -3s;"></div>
        
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full mb-8">
                <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                <span class="text-white/90 text-sm font-medium">Sistem Akuntansi Terintegrasi</span>
            </div>
            
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold text-white mb-6 leading-tight">
                Kelola Keuangan Bisnis<br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-300 to-white">Dengan Lebih Cerdas</span>
            </h1>
            
            <p class="text-lg md:text-xl text-white/80 mb-10 max-w-3xl mx-auto">
                Platform akuntansi modern untuk mengkonsolidasi data keuangan dari multiple entitas. 
                Simplifikasi laporan keuangan dengan teknologi terkini.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="/akuntansi" class="group bg-white text-blue-600 px-8 py-4 rounded-xl font-semibold text-lg hover:bg-blue-50 transition-all duration-300 shadow-2xl hover:shadow-white/20 pulse-glow">
                    <i class="fas fa-rocket mr-2 group-hover:animate-bounce"></i>
                    Mulai Sekarang
                </a>
                <a href="#features" class="bg-white/10 backdrop-blur-sm text-white px-8 py-4 rounded-xl font-semibold text-lg hover:bg-white/20 transition-all duration-300 border border-white/20">
                    <i class="fas fa-play mr-2"></i>
                    Pelajari Lebih Lanjut
                </a>
            </div>
            
            <!-- Stats -->
            <div class="mt-20 grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="glass-effect rounded-2xl p-6">
                    <div class="text-3xl font-bold text-white">500+</div>
                    <div class="text-white/70 text-sm">Perusahaan</div>
                </div>
                <div class="glass-effect rounded-2xl p-6">
                    <div class="text-3xl font-bold text-white">10K+</div>
                    <div class="text-white/70 text-sm">User Aktif</div>
                </div>
                <div class="glass-effect rounded-2xl p-6">
                    <div class="text-3xl font-bold text-white">1M+</div>
                    <div class="text-white/70 text-sm">Transaksi</div>
                </div>
                <div class="glass-effect rounded-2xl p-6">
                    <div class="text-3xl font-bold text-white">99.9%</div>
                    <div class="text-white/70 text-sm">Uptime</div>
                </div>
            </div>
        </div>
        
        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
            <a href="#features" class="text-white/60 hover:text-white transition">
                <i class="fas fa-chevron-down text-2xl"></i>
            </a>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-block px-4 py-1 bg-blue-100 text-blue-600 rounded-full text-sm font-medium mb-4">Fitur Unggulan</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Semua yang Anda butuhkan</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">Fitur komprehensif untuk mengelola keuangan bisnis dengan efisien dan akurat</p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="group p-8 rounded-2xl border border-gray-100 hover:border-blue-200 hover:shadow-2xl hover:shadow-blue-100/50 transition-all duration-300 bg-gradient-to-b from-white to-blue-50/30">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas fa-building-columns text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Multi Entitas</h3>
                    <p class="text-gray-600">Kelola beberapa perusahaan atau cabang dalam satu sistem dengan mudah dan terorganisir.</p>
                </div>
                
                <!-- Feature 2 -->
                <div class="group p-8 rounded-2xl border border-gray-100 hover:border-blue-200 hover:shadow-2xl hover:shadow-blue-100/50 transition-all duration-300 bg-gradient-to-b from-white to-blue-50/30">
                    <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas fa-chart-line text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Laporan Real-time</h3>
                    <p class="text-gray-600">Pantau kondisi keuangan perusahaan secara real-time dengan dashboard interaktif.</p>
                </div>
                
                <!-- Feature 3 -->
                <div class="group p-8 rounded-2xl border border-gray-100 hover:border-blue-200 hover:shadow-2xl hover:shadow-blue-100/50 transition-all duration-300 bg-gradient-to-b from-white to-blue-50/30">
                    <div class="w-14 h-14 bg-gradient-to-br from-amber-500 to-orange-500 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas fa-file-invoice-dollar text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Otomatisasi Jurnal</h3>
                    <p class="text-gray-600">Proses pencatatan jurnal otomatis untuk meningkatkan akurasi dan efisiensi.</p>
                </div>
                
                <!-- Feature 4 -->
                <div class="group p-8 rounded-2xl border border-gray-100 hover:border-blue-200 hover:shadow-2xl hover:shadow-blue-100/50 transition-all duration-300 bg-gradient-to-b from-white to-blue-50/30">
                    <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-emerald-500 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas fa-shield-halved text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Keamanan Terjamin</h3>
                    <p class="text-gray-600">Sistem keamanan berlapis dengan role-based access control untuk melindungi data sensitif.</p>
                </div>
                
                <!-- Feature 5 -->
                <div class="group p-8 rounded-2xl border border-gray-100 hover:border-blue-200 hover:shadow-2xl hover:shadow-blue-100/50 transition-all duration-300 bg-gradient-to-b from-white to-blue-50/30">
                    <div class="w-14 h-14 bg-gradient-to-br from-rose-500 to-red-500 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas fa-cloud-arrow-up text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Cloud Sync</h3>
                    <p class="text-gray-600">Akses data kapan saja dan dari mana saja dengan sinkronisasi cloud otomatis.</p>
                </div>
                
                <!-- Feature 6 -->
                <div class="group p-8 rounded-2xl border border-gray-100 hover:border-blue-200 hover:shadow-2xl hover:shadow-blue-100/50 transition-all duration-300 bg-gradient-to-b from-white to-blue-50/30">
                    <div class="w-14 h-14 bg-gradient-to-br from-indigo-500 to-violet-500 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas fa-users-gear text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Konsolidasi Data</h3>
                    <p class="text-gray-600">Gabungkan laporan keuangan dari berbagai departemen secara otomatis.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <span class="inline-block px-4 py-1 bg-cyan-100 text-cyan-600 rounded-full text-sm font-medium mb-4">Tentang Kami</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">Solusi Akuntansi Modern untuk Bisnis Anda</h2>
                    <p class="text-lg text-gray-600 mb-6">
                        Sistem Konsolidasi adalah platform akuntansi terintegrasi yang dirancang untuk membantu perusahaan mengelola keuangan dengan lebih efisien. Dengan teknologi terbaru, kami membantu bisnis Anda berkembang.
                    </p>
                    <ul class="space-y-4">
                        <li class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-green-600 text-sm"></i>
                            </div>
                            <span class="text-gray-700">Mudah digunakan dengan interface modern</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-green-600 text-sm"></i>
                            </div>
                            <span class="text-gray-700">Mendukung standar akuntansi Indonesia</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-green-600 text-sm"></i>
                            </div>
                            <span class="text-gray-700">Tim support profesional 24/7</span>
                        </li>
                    </ul>
                </div>
                <div class="relative">
                    <div class="absolute -inset-4 bg-gradient-to-r from-blue-600 to-cyan-500 rounded-3xl blur-2xl opacity-20"></div>
                    <div class="relative bg-white rounded-2xl shadow-2xl p-8">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-blue-50 rounded-xl p-6 text-center">
                                <i class="fas fa-wallet text-3xl text-blue-600 mb-3"></i>
                                <div class="text-2xl font-bold text-gray-900">Rp 500M+</div>
                                <div class="text-sm text-gray-600">Total Transaksi</div>
                            </div>
                            <div class="bg-cyan-50 rounded-xl p-6 text-center">
                                <i class="fas fa-hand-holding-dollar text-3xl text-cyan-600 mb-3"></i>
                                <div class="text-2xl font-bold text-gray-900">99%</div>
                                <div class="text-sm text-gray-600">Akurasi Laporan</div>
                            </div>
                            <div class="bg-purple-50 rounded-xl p-6 text-center">
                                <i class="fas fa-clock text-3xl text-purple-600 mb-3"></i>
                                <div class="text-2xl font-bold text-gray-900">50%</div>
                                <div class="text-sm text-gray-600">Hemat Waktu</div>
                            </div>
                            <div class="bg-green-50 rounded-xl p-6 text-center">
                                <i class="fas fa-percent text-3xl text-green-600 mb-3"></i>
                                <div class="text-2xl font-bold text-gray-900">100%</div>
                                <div class="text-sm text-gray-600">Data Aman</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 gradient-bg hero-pattern">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Siap Mengoptimalkan Bisnis Anda?</h2>
            <p class="text-lg text-white/80 mb-8">Bergabunglah dengan ratusan perusahaan yang telah merasakan manfaat Sistem Konsolidasi</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/akuntansi" class="bg-white text-blue-600 px-8 py-4 rounded-xl font-semibold text-lg hover:bg-blue-50 transition shadow-xl">
                    <i class="fas fa-user-plus mr-2"></i>
                    Daftar Gratis
                </a>
                <a href="#contact" class="bg-white/10 backdrop-blur-sm text-white px-8 py-4 rounded-xl font-semibold text-lg hover:bg-white/20 transition border border-white/20">
                    <i class="fas fa-phone mr-2"></i>
                    Hubungi Kami
                </a>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="inline-block px-4 py-1 bg-blue-100 text-blue-600 rounded-full text-sm font-medium mb-4">Hubungi Kami</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Ada Pertanyaan?</h2>
                <p class="text-lg text-gray-600">Tim kami siap membantu Anda</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center p-8 rounded-2xl bg-gray-50 hover:bg-blue-50 transition">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-phone text-blue-600 text-xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Telepon</h3>
                    <p class="text-gray-600">+62 123 4567 890</p>
                </div>
                
                <div class="text-center p-8 rounded-2xl bg-gray-50 hover:bg-blue-50 transition">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-envelope text-blue-600 text-xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Email</h3>
                    <p class="text-gray-600">info@sistemkonsolidasi.com</p>
                </div>
                
                <div class="text-center p-8 rounded-2xl bg-gray-50 hover:bg-blue-50 transition">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-location-dot text-blue-600 text-xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Alamat</h3>
                    <p class="text-gray-600">Jakarta, Indonesia</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-cyan-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-calculator text-white text-lg"></i>
                        </div>
                        <span class="text-xl font-bold">Sistem Konsolidasi</span>
                    </div>
                    <p class="text-gray-400 text-sm">Platform akuntansi modern untuk bisnis Indonesia</p>
                </div>
                
                <div>
                    <h4 class="font-bold mb-4">Produk</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="#" class="hover:text-white transition">Fitur</a></li>
                        <li><a href="#" class="hover:text-white transition">Harga</a></li>
                        <li><a href="#" class="hover:text-white transition">Demo</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-bold mb-4">Perusahaan</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="#" class="hover:text-white transition">Tentang</a></li>
                        <li><a href="#" class="hover:text-white transition">Karir</a></li>
                        <li><a href="#" class="hover:text-white transition">Blog</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-bold mb-4">Legal</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="#" class="hover:text-white transition">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-white transition">Terms of Service</a></li>
