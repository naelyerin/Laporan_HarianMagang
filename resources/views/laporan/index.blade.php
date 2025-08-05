<x-app-layout>
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1">
                        <i class="fas fa-file-alt text-primary me-2"></i>
                        Laporan Harian
                    </h2>
                    <p class="text-muted mb-0">Kelola laporan harian magang Anda</p>
                </div>
                <div class="btn-group" role="group">
                    <a href="{{ route('laporan.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i> Tambah Laporan
                    </a>
                    <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="fas fa-download me-1"></i> Export
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('laporan.export-pdf') }}">
                            <i class="fas fa-file-pdf me-2"></i> Export PDF
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('laporan.export-excel') }}">
                            <i class="fas fa-file-excel me-2"></i> Export Excel
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter Form -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('laporan.index') }}" method="GET" id="searchForm">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="search" class="form-label">Cari Laporan</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" name="search" id="search" value="{{ request('search') }}" 
                                   placeholder="Cari berdasarkan kegiatan atau keterangan..." 
                                   class="form-control">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="date_from" class="form-label">Dari Tanggal</label>
                        <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}" 
                               class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label for="date_to" class="form-label">Sampai Tanggal</label>
                        <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}" 
                               class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="fas fa-search me-1"></i> Cari
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card stats-card bg-primary text-white">
                <div class="card-body text-center">
                    <i class="fas fa-file-alt fa-2x mb-2"></i>
                    <h3 class="card-title mb-1">{{ $laporans->total() }}</h3>
                    <p class="card-text mb-0">Total Laporan</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card bg-success text-white">
                <div class="card-body text-center">
                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                    <h3 class="card-title mb-1">{{ $laporans->where('status', 'approved')->count() }}</h3>
                    <p class="card-text mb-0">Approved</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card bg-warning text-white">
                <div class="card-body text-center">
                    <i class="fas fa-clock fa-2x mb-2"></i>
                    <h3 class="card-title mb-1">{{ $laporans->where('status', 'pending')->count() }}</h3>
                    <p class="card-text mb-0">Pending</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card bg-danger text-white">
                <div class="card-body text-center">
                    <i class="fas fa-times-circle fa-2x mb-2"></i>
                    <h3 class="card-title mb-1">{{ $laporans->where('status', 'rejected')->count() }}</h3>
                    <p class="card-text mb-0">Rejected</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Laporan List -->
    @if($laporans->count() > 0)
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-list me-2"></i>
                    Daftar Laporan ({{ $laporans->total() }} item)
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="width: 50px;">No</th>
                                @if(auth()->user()->role !== 'mahasiswa')
                                    <th style="width: 150px;">Mahasiswa</th>
                                @endif
                                <th style="width: 120px;">Tanggal</th>
                                <th>Kegiatan</th>
                                <th style="width: 150px;">File</th>
                                <th style="width: 100px;">Status</th>
                                <th style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($laporans as $index => $laporan)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    @if(auth()->user()->role !== 'mahasiswa')
                                        <td>
                                            <div class="fw-bold">{{ $laporan->user->name ?? 'N/A' }}</div>
                                            <small class="text-muted">{{ $laporan->user->email ?? 'N/A' }}</small>
                                        </td>
                                    @endif
                                    <td>
                                        <div class="fw-bold">{{ \Carbon\Carbon::parse($laporan->tanggal)->format('d/m/Y') }}</div>
                                        <small class="text-muted">{{ \Carbon\Carbon::parse($laporan->tanggal)->format('l') }}</small>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-primary">{{ Str::limit($laporan->kegiatan, 60) }}</div>
                                        @if($laporan->keterangan)
                                            <div class="text-muted small">{{ Str::limit($laporan->keterangan, 80) }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($laporan->file_path)
                                            <a href="{{ route('laporan.download', $laporan->id) }}" 
                                               class="btn btn-sm btn-outline-primary" 
                                               data-bs-toggle="tooltip" 
                                               title="Download {{ $laporan->file_name }}">
                                                <i class="fas fa-download me-1"></i> Download
                                            </a>
                                            <div class="small text-muted mt-1">{{ Str::limit($laporan->file_name, 20) }}</div>
                                        @else
                                            <span class="text-muted small">
                                                <i class="fas fa-times me-1"></i> Tidak ada file
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $statusClass = match($laporan->status) {
                                                'approved' => 'success',
                                                'rejected' => 'danger',
                                                default => 'warning'
                                            };
                                            $statusIcon = match($laporan->status) {
                                                'approved' => 'check-circle',
                                                'rejected' => 'times-circle',
                                                default => 'clock'
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $statusClass }}">
                                            <i class="fas fa-{{ $statusIcon }} me-1"></i>
                                            {{ ucfirst($laporan->status ?? 'pending') }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('laporan.show', $laporan->id) }}" 
                                               class="btn btn-info" 
                                               data-bs-toggle="tooltip" 
                                               title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <form action="{{ route('laporan.destroy', $laporan->id) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        onclick="return confirm('Yakin ingin menghapus laporan ini?')"
                                                        class="btn btn-danger" 
                                                        data-bs-toggle="tooltip" 
                                                        title="Hapus Laporan">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $laporans->links() }}
        </div>
    @else
        <div class="card">
            <div class="card-body">
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h4 class="text-muted mb-3">Belum ada laporan</h4>
                    <p class="text-muted mb-4">Mulai dengan menambahkan laporan harian pertama Anda untuk melacak kegiatan magang.</p>
                    <a href="{{ route('laporan.create') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus me-2"></i> Tambah Laporan Pertama
                    </a>
                </div>
            </div>
        </div>
    @endif

    @push('scripts')
    <script>
        // Auto-submit form when filters change
        document.getElementById('status').addEventListener('change', function() {
            document.getElementById('searchForm').submit();
        });

        // Clear filters
        function clearFilters() {
            document.getElementById('search').value = '';
            document.getElementById('status').value = '';
            document.getElementById('date_from').value = '';
            document.getElementById('date_to').value = '';
            document.getElementById('searchForm').submit();
        }

        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
    @endpush
</x-app-layout> 