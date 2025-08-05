<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laporan Magang') }} - Login</title>

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <!-- Custom CSS -->
        <style>
            body {
                background-color: #f8f9fa;
                min-height: 100vh;
                display: flex;
                align-items: center;
            }
            .login-card {
                background: #ffffff;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
                border: 1px solid #e9ecef;
            }
            .form-control:focus {
                border-color: #0d6efd;
                box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
            }
            .btn-primary {
                background-color: #0d6efd;
                border-color: #0d6efd;
                border-radius: 8px;
                padding: 12px 30px;
                font-weight: 600;
                transition: all 0.3s ease;
            }
            .btn-primary:hover {
                background-color: #0b5ed7;
                border-color: #0b5ed7;
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
            }
            .logo-section {
                text-align: center;
                margin-bottom: 2rem;
            }
            .logo-section i {
                font-size: 4rem;
                color: #0d6efd;
                margin-bottom: 1rem;
            }
            .text-primary {
                color: #0d6efd !important;
            }
            .form-label {
                font-weight: 600;
                color: #495057;
            }
            .form-control {
                border-radius: 8px;
                border: 1px solid #ced4da;
                padding: 12px 15px;
            }
            .form-select {
                border-radius: 8px;
                border: 1px solid #ced4da;
                padding: 12px 15px;
            }
            .alert {
                border-radius: 8px;
                border: none;
            }
            .btn-close {
                opacity: 0.7;
            }
            .btn-close:hover {
                opacity: 1;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4">
                    <div class="card login-card">
                        <div class="card-body p-5">
                            <!-- Logo Section -->
                            <div class="logo-section">
                                <i class="fas fa-graduation-cap"></i>
                                <h3 class="fw-bold text-primary">Laporan Magang</h3>
                                <p class="text-muted">Silakan login untuk melanjutkan</p>
                            </div>

                            <!-- Session Status -->
                            @if (session('status'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="fas fa-check-circle me-2"></i>
                                    {{ session('status') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('login') }}" id="loginForm">
                                @csrf

                                <!-- Email Address -->
                                <div class="mb-3">
                                    <label for="email" class="form-label">
                                        <i class="fas fa-envelope me-1"></i>
                                        Email Address
                                    </label>
                                    <input type="email" 
                                           id="email" 
                                           name="email" 
                                           class="form-control @error('email') is-invalid @enderror" 
                                           value="{{ old('email') }}" 
                                           placeholder="Masukkan email Anda"
                                           required 
                                           autofocus 
                                           autocomplete="username">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Password -->
                                <div class="mb-3">
                                    <label for="password" class="form-label">
                                        <i class="fas fa-lock me-1"></i>
                                        Password
                                    </label>
                                    <input type="password" 
                                           id="password" 
                                           name="password" 
                                           class="form-control @error('password') is-invalid @enderror" 
                                           placeholder="Masukkan password Anda"
                                           required 
                                           autocomplete="current-password">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Remember Me -->
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input type="checkbox" 
                                               id="remember_me" 
                                               name="remember" 
                                               class="form-check-input">
                                        <label class="form-check-label" for="remember_me">
                                            <i class="fas fa-clock me-1"></i>
                                            Ingat saya
                                        </label>
                                    </div>
                                </div>

                                <!-- Forgot Password -->
                                @if (Route::has('password.request'))
                                    <div class="mb-3 text-end">
                                        <a href="{{ route('password.request') }}" class="text-decoration-none">
                                            <i class="fas fa-key me-1"></i>
                                            Lupa password?
                                        </a>
                                    </div>
                                @endif

                                <!-- Submit Button -->
                                <div class="d-grid mb-3">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-sign-in-alt me-2"></i>
                                        Login
                                    </button>
                                </div>

                                <!-- Register Link -->
                                <div class="text-center">
                                    <span class="text-muted">Belum punya akun?</span>
                                    <a href="{{ route('register') }}" class="text-decoration-none ms-1">
                                        <i class="fas fa-user-plus me-1"></i>
                                        Daftar di sini
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>