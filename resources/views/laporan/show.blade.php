<x-app-layout>
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1">
                        <i class="fas fa-eye text-primary me-2"></i>
                        Detail Laporan
                    </h2>
                    <p class="text-muted mb-0">Lihat detail lengkap laporan harian</p>
                </div>
                <div class="btn-group" role="group">
                    <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-file-alt me-2"></i>
                            Detail Laporan Harian
                        </h5>
                        <span class="badge bg-{{ $laporan->status === 'approved' ? 'success' : ($laporan->status === 'rejected' ? 'danger' : 'warning') }}">
                            <i class="fas fa-{{ $laporan->status === 'approved' ? 'check-circle' : ($laporan->status === 'rejected' ? 'times-circle' : 'clock') }} me-1"></i>
                            {{ ucfirst($laporan->status ?? 'pending') }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Header Info -->
                    <div class="alert alert-info">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="alert-heading mb-2">
                                    <i class="fas fa-user me-1"></i>
                                    Dibuat oleh: {{ $laporan->user->name }}
                                </h6>
                                <p class="mb-0 small">
                                    <i class="fas fa-calendar me-1"></i>
                                    Tanggal: {{ \Carbon\Carbon::parse($laporan->tanggal)->format('l, d F Y') }}
                                </p>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    Dibuat: {{ \Carbon\Carbon::parse($laporan->created_at)->format('d M Y H:i') }}
                                </small>
                                @if($laporan->updated_at != $laporan->created_at)
                                    <br><small class="text-muted">
                                        <i class="fas fa-edit me-1"></i>
                                        Diperbarui: {{ \Carbon\Carbon::parse($laporan->updated_at)->format('d M Y H:i') }}
                                    </small>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Kegiatan -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="fas fa-tasks me-1"></i>
                            Deskripsi Kegiatan
                        </label>
                        <div class="card bg-light">
                            <div class="card-body">
                                <div class="text-break">
                                    {!! nl2br(e($laporan->kegiatan)) !!}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Keterangan -->
                    @if($laporan->keterangan)
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="fas fa-sticky-note me-1"></i>
                                Keterangan Tambahan
                            </label>
                            <div class="card bg-light">
                                <div class="card-body">
                                    <div class="text-break">
                                        {!! nl2br(e($laporan->keterangan)) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- File Attachment -->
                    @if($laporan->file_path)
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="fas fa-paperclip me-1"></i>
                                Lampiran
                            </label>
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <i class="fas fa-file fa-2x text-primary"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ $laporan->file_name ?? basename($laporan->file_path) }}</h6>
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i>
                                                {{ \Carbon\Carbon::parse($laporan->updated_at)->format('d M Y H:i') }}
                                            </small>
                                        </div>
                                        <div>
                                            <a href="{{ route('laporan.download', $laporan->id) }}" 
                                               class="btn btn-primary btn-sm"
                                               data-bs-toggle="tooltip"
                                               title="Download {{ $laporan->file_name }}">
                                                <i class="fas fa-download me-1"></i> Download
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Timeline -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="fas fa-history me-1"></i>
                            Timeline
                        </label>
                        <div class="timeline">
                            <div class="timeline-item">
                                <div class="timeline-marker bg-success"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-1">Laporan dibuat</h6>
                                    <small class="text-muted">
                                        {{ \Carbon\Carbon::parse($laporan->created_at)->format('d M Y H:i') }}
                                    </small>
                                </div>
                            </div>
                            @if($laporan->updated_at != $laporan->created_at)
                                <div class="timeline-item">
                                    <div class="timeline-marker bg-info"></div>
                                    <div class="timeline-content">
                                        <h6 class="mb-1">Laporan diperbarui</h6>
                                        <small class="text-muted">
                                            {{ \Carbon\Carbon::parse($laporan->updated_at)->format('d M Y H:i') }}
                                        </small>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="card mt-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <form action="{{ route('laporan.destroy', $laporan->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        onclick="return confirm('Yakin ingin menghapus laporan ini?')"
                                        class="btn btn-danger"
                                        data-bs-toggle="tooltip"
                                        title="Hapus laporan ini">
                                    <i class="fas fa-trash me-1"></i> Hapus Laporan
                                </button>
                            </form>
                        </div>
                        <div class="btn-group" role="group">
                            <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-list me-1"></i> Kembali ke Daftar
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .timeline {
            position: relative;
            padding-left: 30px;
        }
        .timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #dee2e6;
        }
        .timeline-item {
            position: relative;
            margin-bottom: 20px;
        }
        .timeline-marker {
            position: absolute;
            left: -22px;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            border: 2px solid #fff;
            box-shadow: 0 0 0 2px #dee2e6;
        }
        .timeline-content {
            padding-left: 10px;
        }
    </style>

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
</x-app-layout> 