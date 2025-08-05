<x-app-layout>
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1">
                        <i class="fas fa-chalkboard-teacher text-primary me-2"></i>
                        Semua Laporan Mahasiswa
                    </h2>
                    <p class="text-muted mb-0">Review dan approve laporan mahasiswa</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('laporan.export-excel') }}" class="btn btn-success">
                        <i class="fas fa-file-excel me-2"></i>Export Excel
                    </a>
                    <a href="{{ route('laporan.export-pdf') }}" class="btn btn-danger">
                        <i class="fas fa-file-pdf me-2"></i>Export PDF
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="fas fa-filter me-2"></i>Filter Laporan
            </h5>
        </div>
        <div class="card-body">
            <form action="{{ route('laporan.fitur-dosen') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="search" class="form-label">Cari Mahasiswa</label>
                    <input type="text" 
                           id="search" 
                           name="search" 
                           value="{{ request('search') }}" 
                           class="form-control" 
                           placeholder="Nama mahasiswa...">
                </div>
                <div class="col-md-3">
                    <label for="date_from" class="form-label">Tanggal Dari</label>
                    <input type="date" 
                           id="date_from" 
                           name="date_from" 
                           value="{{ request('date_from') }}" 
                           class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="date_to" class="form-label">Tanggal Sampai</label>
                    <input type="date" 
                           id="date_to" 
                           name="date_to" 
                           value="{{ request('date_to') }}" 
                           class="form-control">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-2"></i>Filter
                    </button>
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
                    <h3 class="card-title mb-1">{{ $laporans->count() }}</h3>
                    <p class="card-text mb-0">Total Laporan</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card bg-success text-white">
                <div class="card-body text-center">
                    <i class="fas fa-users fa-2x mb-2"></i>
                    <h3 class="card-title mb-1">{{ $laporans->unique('user_id')->count() }}</h3>
                    <p class="card-text mb-0">Mahasiswa Aktif</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card bg-warning text-white">
                <div class="card-body text-center">
                    <i class="fas fa-calendar fa-2x mb-2"></i>
                    <h3 class="card-title mb-1">{{ $laporans->where('tanggal', '>=', now()->startOfMonth())->count() }}</h3>
                    <p class="card-text mb-0">Bulan Ini</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card bg-info text-white">
                <div class="card-body text-center">
                    <i class="fas fa-paperclip fa-2x mb-2"></i>
                    <h3 class="card-title mb-1">{{ $laporans->whereNotNull('file_path')->count() }}</h3>
                    <p class="card-text mb-0">Dengan Lampiran</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Laporan List -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="fas fa-list me-2"></i>Daftar Laporan
            </h5>
        </div>
        <div class="card-body">
            @if($laporans->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Mahasiswa</th>
                                <th>Kegiatan</th>
                                <th>Status</th>
                                <th>Lampiran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($laporans as $laporan)
                                <tr>
                                    <td>
                                        <span class="badge bg-light text-dark">
                                            {{ \Carbon\Carbon::parse($laporan->tanggal)->format('d/m/Y') }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $laporan->user->name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $laporan->user->email }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 300px;" title="{{ $laporan->kegiatan }}">
                                            {{ Str::limit($laporan->kegiatan, 100) }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $laporan->status === 'approved' ? 'success' : ($laporan->status === 'rejected' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($laporan->status ?? 'pending') }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($laporan->file_path)
                                            <a href="{{ Storage::url($laporan->file_path) }}" 
                                               target="_blank" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-download me-1"></i>Download
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('laporan.show', $laporan->id) }}" 
                                               class="btn btn-outline-primary" 
                                               title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('approval.show', $laporan->id) }}" 
                                               class="btn btn-outline-success" 
                                               title="Approval">
                                                <i class="fas fa-check"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $laporans->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada laporan</h5>
                    <p class="text-muted">Mahasiswa belum mengirimkan laporan harian.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout> 