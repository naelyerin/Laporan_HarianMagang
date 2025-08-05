<x-app-layout>
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1">
                        <i class="fas fa-chart-bar text-primary me-2"></i>
                        Dashboard Analytics
                    </h2>
                    <p class="text-muted mb-0">Statistik dan analisis laporan magang</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card stats-card bg-primary text-white h-100">
                <div class="card-body text-center d-flex flex-column justify-content-center">
                    <i class="fas fa-file-alt fa-2x mb-2"></i>
                    <h3 class="card-title mb-1">{{ $totalLaporan }}</h3>
                    <p class="card-text mb-0">Total Laporan</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stats-card bg-warning text-white h-100">
                <div class="card-body text-center d-flex flex-column justify-content-center">
                    <i class="fas fa-calendar fa-2x mb-2"></i>
                    <h3 class="card-title mb-1">{{ $laporanBulanIni }}</h3>
                    <p class="card-text mb-0">Bulan Ini</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stats-card bg-success text-white h-100">
                <div class="card-body text-center d-flex flex-column justify-content-center">
                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                    <h3 class="card-title mb-1">{{ $laporanDisetujui }}</h3>
                    <p class="card-text mb-0">Disetujui</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-line me-2"></i>
                        Laporan per Bulan
                    </h5>
                </div>
                <div class="card-body">
                    <div style="height: 300px;">
                        <canvas id="laporanPerBulanChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-pie me-2"></i>
                        Status Laporan
                    </h5>
                </div>
                <div class="card-body">
                    <div style="height: 300px;">
                        <canvas id="statusLaporanChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Laporan per Bulan Chart
        const laporanPerBulanCtx = document.getElementById('laporanPerBulanChart').getContext('2d');
        new Chart(laporanPerBulanCtx, {
            type: 'line',
            data: {
                labels: @json($chartData['labels']),
                datasets: [{
                    label: 'Jumlah Laporan',
                    data: @json($chartData['data']),
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Status Laporan Chart
        const statusLaporanCtx = document.getElementById('statusLaporanChart').getContext('2d');
        new Chart(statusLaporanCtx, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Disetujui', 'Ditolak'],
                datasets: [{
                    data: [@json($statusData['pending']), @json($statusData['approved']), @json($statusData['rejected'])],
                    backgroundColor: [
                        'rgb(251, 191, 36)',
                        'rgb(34, 197, 94)',
                        'rgb(239, 68, 68)'
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });
    </script>
    @endpush

    <style>
        .stats-card {
            min-height: 120px;
        }
        .card-body canvas {
            max-height: 300px;
        }
    </style>
</x-app-layout> 