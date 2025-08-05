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
            .navbar-brand {
                font-weight: bold;
            }
            .card {
                box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
                border: 1px solid rgba(0, 0, 0, 0.125);
                border-radius: 8px;
            }
            .btn-group .btn {
                margin-right: 2px;
            }
            .table th {
                background-color: #f8f9fa;
                border-top: none;
            }
            .badge {
                font-size: 0.75em;
            }
            .stats-card {
                transition: transform 0.2s;
            }
            .stats-card:hover {
                transform: translateY(-2px);
            }
            .empty-state {
                padding: 3rem 1rem;
                text-align: center;
            }
            .empty-state i {
                font-size: 4rem;
                color: #6c757d;
                margin-bottom: 1rem;
            }
            .navbar {
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            }
            .nav-link {
                border-radius: 6px;
                margin: 0 2px;
                transition: all 0.3s ease;
            }
            .nav-link:hover {
                background-color: rgba(255,255,255,0.1);
            }
            .nav-link.active {
                background-color: rgba(255,255,255,0.2);
                font-weight: 600;
            }
            
            /* Improved Button Styling */
            .btn {
                border-radius: 6px;
                font-weight: 500;
                transition: all 0.3s ease;
                border: none;
                padding: 8px 16px;
            }
            .btn:hover {
                transform: translateY(-1px);
                box-shadow: 0 4px 8px rgba(0,0,0,0.15);
            }
            .btn:active {
                transform: translateY(0);
            }
            
            /* Primary Button */
            .btn-primary {
                background-color: #0d6efd;
                color: white;
            }
            .btn-primary:hover {
                background-color: #0b5ed7;
                color: white;
            }
            
            /* Secondary Button */
            .btn-secondary {
                background-color: #6c757d;
                color: white;
            }
            .btn-secondary:hover {
                background-color: #5a6268;
                color: white;
            }
            
            /* Success Button */
            .btn-success {
                background-color: #198754;
                color: white;
            }
            .btn-success:hover {
                background-color: #157347;
                color: white;
            }
            
            /* Danger Button */
            .btn-danger {
                background-color: #dc3545;
                color: white;
            }
            .btn-danger:hover {
                background-color: #c82333;
                color: white;
            }
            
            /* Warning Button */
            .btn-warning {
                background-color: #ffc107;
                color: #212529;
            }
            .btn-warning:hover {
                background-color: #e0a800;
                color: #212529;
            }
            
            /* Info Button */
            .btn-info {
                background-color: #0dcaf0;
                color: #212529;
            }
            .btn-info:hover {
                background-color: #31d2f2;
                color: #212529;
            }
            
            /* Outline Buttons */
            .btn-outline-primary {
                color: #0d6efd;
                border: 1px solid #0d6efd;
                background-color: transparent;
            }
            .btn-outline-primary:hover {
                background-color: #0d6efd;
                color: white;
            }
            
            .btn-outline-secondary {
                color: #6c757d;
                border: 1px solid #6c757d;
                background-color: transparent;
            }
            .btn-outline-secondary:hover {
                background-color: #6c757d;
                color: white;
            }
            
            .btn-outline-success {
                color: #198754;
                border: 1px solid #198754;
                background-color: transparent;
            }
            .btn-outline-success:hover {
                background-color: #198754;
                color: white;
            }
            
            .btn-outline-danger {
                color: #dc3545;
                border: 1px solid #dc3545;
                background-color: transparent;
            }
            .btn-outline-danger:hover {
                background-color: #dc3545;
                color: white;
            }
            
            .btn-outline-warning {
                color: #ffc107;
                border: 1px solid #ffc107;
                background-color: transparent;
            }
            .btn-outline-warning:hover {
                background-color: #ffc107;
                color: #212529;
            }
            
            .btn-outline-info {
                color: #0dcaf0;
                border: 1px solid #0dcaf0;
                background-color: transparent;
            }
            .btn-outline-info:hover {
                background-color: #0dcaf0;
                color: #212529;
            }
            
            /* Small Buttons */
            .btn-sm {
                padding: 4px 8px;
                font-size: 0.875rem;
            }
            
            /* Large Buttons */
            .btn-lg {
                padding: 12px 24px;
                font-size: 1.125rem;
            }
            
            .dropdown-menu {
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                border: 1px solid #e9ecef;
            }
            .dropdown-item {
                border-radius: 4px;
                margin: 2px 8px;
                padding: 8px 12px;
            }
            .dropdown-item:hover {
                background-color: #f8f9fa;
            }
            
            /* Form Controls */
            .form-control:focus {
                border-color: #0d6efd;
                box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
            }
            
            .form-select:focus {
                border-color: #0d6efd;
                box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
            }
            
            /* Card Hover Effects */
            .card {
                transition: all 0.3s ease;
            }
            .card:hover {
                box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            }
            
            /* Table Hover */
            .table-hover tbody tr:hover {
                background-color: rgba(13, 110, 253, 0.05);
            }
        </style>
    </head>
    <body>
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container">
                <a class="navbar-brand" href="{{ route('dashboard') }}">
                    <i class="fas fa-graduation-cap me-2"></i>
                    Laporan Magang
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                            </a>
                        </li>
                        
                        <!-- Laporan Menu - All roles can access -->
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}" href="{{ route('laporan.index') }}">
                                <i class="fas fa-file-alt me-1"></i> Laporan
                            </a>
                        </li>
                        
                        <!-- Dosen Menu - Only for admin and dosen -->
                        @if(auth()->user()->isAdmin() || auth()->user()->isDosen())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('laporan.fitur-dosen') ? 'active' : '' }}" href="{{ route('laporan.fitur-dosen') }}">
                                <i class="fas fa-chalkboard-teacher me-1"></i> Semua Laporan
                            </a>
                        </li>
                        @endif
                        
                        <!-- User Management - Only for admin -->
                        @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                                <i class="fas fa-user-cog me-1"></i> User Management
                            </a>
                        </li>
                        @endif
                    </ul>
                    
                    <ul class="navbar-nav">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-1"></i> {{ auth()->user()->name }}
                                <span class="badge bg-light text-dark ms-1">{{ auth()->user()->getRoleDisplayName() }}</span>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <i class="fas fa-user-edit me-2"></i> Profile
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            <div class="container">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Terjadi kesalahan:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{ $slot }}
            </div>
        </main>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <!-- jQuery -->
        <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
        <!-- Custom JS -->
        <script>
            // Form validation
            window.validateForm = function(formId) {
                const form = document.getElementById(formId);
                if (!form) return true;
                
                let isValid = true;
                const requiredFields = form.querySelectorAll('[required]');
                
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        field.classList.add('is-invalid');
                        isValid = false;
                    } else {
                        field.classList.remove('is-invalid');
                    }
                });
                
                return isValid;
            };

            // File upload validation
            window.validateFileUpload = function(input, maxSizeMB = 10) {
                const file = input.files[0];
                if (!file) return true;
                
                const maxSize = maxSizeMB * 1024 * 1024; // Convert to bytes
                const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
                
                if (file.size > maxSize) {
                    alert(`File terlalu besar. Maksimal ${maxSizeMB}MB.`);
                    input.value = '';
                    return false;
                }
                
                if (!allowedTypes.includes(file.type)) {
                    alert('Tipe file tidak didukung. Gunakan JPG, PNG, GIF, PDF, atau DOC/DOCX.');
                    input.value = '';
                    return false;
                }
                
                return true;
            };

            // Initialize tooltips
            document.addEventListener('DOMContentLoaded', function() {
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            });
        </script>

        @stack('scripts')
    </body>
</html>
