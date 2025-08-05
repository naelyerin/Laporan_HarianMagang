<x-app-layout>
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1">
                        <i class="fas fa-tachometer-alt text-primary me-2"></i>
                        Dashboard
                    </h2>
                    <p class="text-muted mb-0">Selamat datang di sistem laporan magang</p>
                </div>
                <div class="text-end">
                    <h5 class="mb-1">Selamat datang, {{ Auth::user()->name }}</h5>
                    <small class="text-muted">{{ Auth::user()->getRoleDisplayName() }}</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card stats-card bg-primary text-white">
                <div class="card-body text-center">
                    <i class="fas fa-file-alt fa-2x mb-2"></i>
                    <h3 class="card-title mb-1">{{ $totalLaporan ?? 0 }}</h3>
                    <p class="card-text mb-0">Total Laporan</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card bg-success text-white">
                <div class="card-body text-center">
                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                    <h3 class="card-title mb-1">{{ $approvedLaporan ?? 0 }}</h3>
                    <p class="card-text mb-0">Approved</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card bg-warning text-white">
                <div class="card-body text-center">
                    <i class="fas fa-clock fa-2x mb-2"></i>
                    <h3 class="card-title mb-1">{{ $pendingLaporan ?? 0 }}</h3>
                    <p class="card-text mb-0">Pending</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card bg-info text-white">
                <div class="card-body text-center">
                    <i class="fas fa-users fa-2x mb-2"></i>
                    <h3 class="card-title mb-1">{{ $totalMahasiswa ?? 0 }}</h3>
                    <p class="card-text mb-0">Mahasiswa</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-bolt me-2"></i>
                        Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <!-- Menu Laporan Harian - All roles -->
                        <div class="col-md-6 col-lg-3">
                            <a href="{{ route('laporan.index') }}" class="card text-decoration-none h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-file-alt fa-3x text-success mb-3"></i>
                                    <h6 class="card-title">
                                        @if(auth()->user()->isMahasiswa())
                                            Buat Laporan
                                        @else
                                            Kelola Laporan
                                        @endif
                                    </h6>
                                    <p class="card-text small text-muted">
                                        @if(auth()->user()->isMahasiswa())
                                            Buat laporan harian magang Anda
                                        @else
                                            Lihat dan kelola semua laporan
                                        @endif
                                    </p>
                                </div>
                            </a>
                        </div>

                        @if(auth()->user()->isAdmin() || auth()->user()->isDosen())
                        <!-- Menu Dashboard Dosen - Only for Admin and Dosen -->
                        <div class="col-md-6 col-lg-3">
                            <a href="{{ route('laporan.fitur-dosen') }}" class="card text-decoration-none h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-chalkboard-teacher fa-3x text-warning mb-3"></i>
                                    <h6 class="card-title">Review Laporan</h6>
                                    <p class="card-text small text-muted">Review dan approve laporan mahasiswa</p>
                                </div>
                            </a>
                        </div>
                        @endif

                        @if(auth()->user()->isAdmin())
                        <!-- Menu User Management - Only for Admin -->
                        <div class="col-md-6 col-lg-3">
                            <a href="{{ route('users.index') }}" class="card text-decoration-none h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-user-cog fa-3x text-info mb-3"></i>
                                    <h6 class="card-title">User Management</h6>
                                    <p class="card-text small text-muted">Kelola user dan role</p>
                                </div>
                            </a>
                        </div>
                        @endif

                        @if(auth()->user()->isAdmin())
                        <!-- Menu Analytics - Only for Admin -->
                        <div class="col-md-6 col-lg-3">
                            <a href="{{ route('analytics.index') }}" class="card text-decoration-none h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-chart-bar fa-3x text-danger mb-3"></i>
                                    <h6 class="card-title">Analytics</h6>
                                    <p class="card-text small text-muted">Lihat statistik dan grafik laporan</p>
                                </div>
                            </a>
                        </div>
                        @endif

                        @if(auth()->user()->isMahasiswa())
                        <!-- Menu Profile - For Mahasiswa -->
                        <div class="col-md-6 col-lg-3">
                            <a href="{{ route('profile.edit') }}" class="card text-decoration-none h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-user-edit fa-3x text-info mb-3"></i>
                                    <h6 class="card-title">Edit Profile</h6>
                                    <p class="card-text small text-muted">Update informasi profile Anda</p>
                                </div>
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-history me-2"></i>
                        @if(auth()->user()->isMahasiswa())
                            Laporan Saya
                        @else
                            Laporan Terbaru
                        @endif
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if(isset($recentLaporan) && $recentLaporan->count() > 0)
                        <div class="list-group list-group-flush" style="max-height: 300px; overflow-y: auto;">
                            @foreach($recentLaporan->take(5) as $laporan)
                                <div class="list-group-item d-flex justify-content-between align-items-start">
                                    <div class="ms-2 me-auto">
                                        <div class="fw-bold">{{ Str::limit($laporan->kegiatan, 50) }}</div>
                                        <small class="text-muted">{{ \Carbon\Carbon::parse($laporan->tanggal)->format('d/m/Y') }}</small>
                                    </div>
                                    <span class="badge bg-{{ $laporan->status === 'approved' ? 'success' : ($laporan->status === 'rejected' ? 'danger' : 'warning') }} rounded-pill">
                                        {{ ucfirst($laporan->status ?? 'pending') }}
                                    </span>
                                </div>
                            @endforeach
                            @if($recentLaporan->count() > 5)
                                <div class="list-group-item text-center">
                                    <a href="{{ route('laporan.index') }}" class="text-decoration-none">
                                        <small class="text-muted">Lihat semua laporan ({{ $recentLaporan->count() }})</small>
                                    </a>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                            <p class="text-muted mb-0">
                                @if(auth()->user()->isMahasiswa())
                                    Belum ada laporan yang dibuat
                                @else
                                    Belum ada laporan terbaru
                                @endif
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-tasks me-2"></i>
                        Quick Stats
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border-end">
                                <h4 class="text-primary mb-1">{{ $thisWeekLaporan ?? 0 }}</h4>
                                <small class="text-muted">Laporan Minggu Ini</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <h4 class="text-success mb-1">{{ $thisMonthLaporan ?? 0 }}</h4>
                            <small class="text-muted">Laporan Bulan Ini</small>
                        </div>
                    </div>
                    <hr>
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border-end">
                                <h4 class="text-warning mb-1">{{ $avgLaporanPerWeek ?? 0 }}</h4>
                                <small class="text-muted">Rata-rata/Minggu</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <h4 class="text-info mb-1">{{ $completionRate ?? 0 }}%</h4>
                            <small class="text-muted">Completion Rate</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
    @endpush

    <style>
        /* Custom scrollbar styling */
        .list-group::-webkit-scrollbar {
            width: 6px;
        }
        .list-group::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }
        .list-group::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }
        .list-group::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
    </style>
</x-app-layout>
