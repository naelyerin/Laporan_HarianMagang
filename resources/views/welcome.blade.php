<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laporan Magang') }}</title>

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <!-- Custom CSS -->
        <style>
            .hero-section {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
            }
            .hero-content {
                color: white;
            }
            .feature-card {
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                border: none;
                border-radius: 15px;
            }
            .feature-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            }
            .feature-icon {
                width: 80px;
                height: 80px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 20px;
                color: white;
                font-size: 2rem;
            }
            .navbar-brand {
                font-weight: bold;
                font-size: 1.5rem;
            }
            .btn-custom {
                border-radius: 25px;
                padding: 12px 30px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 1px;
            }
            .stats-section {
                background-color: #f8f9fa;
                padding: 80px 0;
            }
            .stat-card {
                text-align: center;
                padding: 30px 20px;
            }
            .stat-number {
                font-size: 3rem;
                font-weight: bold;
                color: #667eea;
            }
            .footer {
                background-color: #343a40;
                color: white;
                padding: 40px 0 20px;
            }
        </style>
    </head>
    <body>
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
            <div class="container">
                <a class="navbar-brand" href="#">
                    <i class="fas fa-graduation-cap me-2"></i>
                    Laporan Magang
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        @auth
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/dashboard') }}">
                                    <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                                </a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">
                                    <i class="fas fa-sign-in-alt me-1"></i> Login
                                </a>
                            </li>
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">
                                        <i class="fas fa-user-plus me-1"></i> Register
                                    </a>
                                </li>
                            @endif
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="hero-section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 hero-content">
                        <h1 class="display-4 fw-bold mb-4">
                            Sistem Laporan Magang
                        </h1>
                        <p class="lead mb-4">
                            Platform modern untuk mengelola dan melacak laporan harian magang mahasiswa dengan mudah dan efisien.
                        </p>
                        <div class="d-flex gap-3">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="btn btn-light btn-custom">
                                    <i class="fas fa-tachometer-alt me-2"></i> Masuk ke Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-light btn-custom">
                                    <i class="fas fa-sign-in-alt me-2"></i> Login
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="btn btn-outline-light btn-custom">
                                        <i class="fas fa-user-plus me-2"></i> Register
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>
                    <div class="col-lg-6 text-center">
                        <i class="fas fa-graduation-cap" style="font-size: 15rem; color: rgba(255,255,255,0.3);"></i>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="py-5">
            <div class="container">
                <div class="row text-center mb-5">
                    <div class="col-12">
                        <h2 class="display-5 fw-bold mb-3">Fitur Utama</h2>
                        <p class="lead text-muted">Platform yang dirancang untuk memudahkan pengelolaan laporan magang</p>
                    </div>
                </div>
                
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card feature-card h-100">
                            <div class="card-body text-center">
                                <div class="feature-icon">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                                <h5 class="card-title">Laporan Harian</h5>
                                <p class="card-text">Buat dan kelola laporan harian dengan mudah. Upload file pendukung dan catat kegiatan secara detail.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card feature-card h-100">
                            <div class="card-body text-center">
                                <div class="feature-icon">
                                    <i class="fas fa-chart-bar"></i>
                                </div>
                                <h5 class="card-title">Analytics & Statistik</h5>
                                <p class="card-text">Lihat statistik dan grafik perkembangan laporan. Monitor kemajuan magang secara real-time.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card feature-card h-100">
                            <div class="card-body text-center">
                                <div class="feature-icon">
                                    <i class="fas fa-download"></i>
                                </div>
                                <h5 class="card-title">Export Data</h5>
                                <p class="card-text">Export laporan ke format PDF atau Excel. Mudah untuk dokumentasi dan presentasi.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="stats-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-number">100+</div>
                            <p class="text-muted">Mahasiswa Aktif</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-number">500+</div>
                            <p class="text-muted">Laporan Dibuat</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-number">50+</div>
                            <p class="text-muted">Perusahaan Partner</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-number">95%</div>
                            <p class="text-muted">Kepuasan Pengguna</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="footer">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <h5><i class="fas fa-graduation-cap me-2"></i>Laporan Magang</h5>
                        <p class="text-muted">Platform modern untuk mengelola laporan magang mahasiswa dengan mudah dan efisien.</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h6>Fitur Utama</h6>
                        <ul class="list-unstyled text-muted">
                            <li><i class="fas fa-check me-2"></i>Laporan Harian</li>
                            <li><i class="fas fa-check me-2"></i>Upload File</li>
                            <li><i class="fas fa-check me-2"></i>Export PDF/Excel</li>
                            <li><i class="fas fa-check me-2"></i>Analytics Dashboard</li>
                        </ul>
                    </div>
                </div>
                <hr class="my-4">
                <div class="row">
                    <div class="col-12 text-center">
                        <p class="text-muted mb-0">
                            &copy; {{ date('Y') }} Laporan Magang. Dibuat dengan <i class="fas fa-heart text-danger"></i> menggunakan Laravel & Bootstrap.
                        </p>
                    </div>
                </div>
            </div>
        </footer>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
