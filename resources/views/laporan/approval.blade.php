<x-app-layout>
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1">
                        <i class="fas fa-check-circle text-primary me-2"></i>
                        Approval Laporan
                    </h2>
                    <p class="text-muted mb-0">Review dan approve laporan mahasiswa</p>
                </div>
                <div>
                    <a href="{{ route('laporan.fitur-dosen') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-file-alt me-2"></i>Detail Laporan
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Informasi Laporan -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="fw-bold mb-3">
                                <i class="fas fa-info-circle me-2"></i>Informasi Laporan
                            </h6>
                            <div class="mb-2">
                                <strong>Mahasiswa:</strong> {{ $laporan->user->name }}
                            </div>
                            <div class="mb-2">
                                <strong>Email:</strong> {{ $laporan->user->email }}
                            </div>
                            <div class="mb-2">
                                <strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($laporan->tanggal)->format('d F Y') }}
                            </div>
                            <div class="mb-2">
                                <strong>Status:</strong> 
                                <span class="badge bg-{{ $laporan->status === 'approved' ? 'success' : ($laporan->status === 'rejected' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($laporan->status ?? 'pending') }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold mb-3">
                                <i class="fas fa-tasks me-2"></i>Kegiatan
                            </h6>
                            <div class="bg-light p-3 rounded border">
                                {!! nl2br(e($laporan->kegiatan)) !!}
                            </div>
                        </div>
                    </div>

                    @if($laporan->file_path)
                        <div class="mb-4">
                            <h6 class="fw-bold mb-2">
                                <i class="fas fa-paperclip me-2"></i>Lampiran
                            </h6>
                            <a href="{{ Storage::url($laporan->file_path) }}" 
                               target="_blank" 
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-download me-1"></i>
                                {{ basename($laporan->file_path) }}
                            </a>
                        </div>
                    @endif

                    @if($laporan->feedback)
                        <div class="mb-4">
                            <h6 class="fw-bold mb-2">
                                <i class="fas fa-comment me-2"></i>Feedback Sebelumnya
                            </h6>
                            <div class="alert alert-warning">
                                {!! nl2br(e($laporan->feedback)) !!}
                                @if($laporan->approvedBy)
                                    <hr>
                                    <small class="text-muted">
                                        <i class="fas fa-user me-1"></i>
                                        Oleh: {{ $laporan->approvedBy->name }} 
                                        ({{ \Carbon\Carbon::parse($laporan->approved_at)->format('d M Y H:i') }})
                                    </small>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Approval Actions -->
                    <div class="border-top pt-4">
                        <h6 class="fw-bold mb-3">
                            <i class="fas fa-check-circle me-2"></i>Tindakan Approval
                        </h6>
                        
                        <!-- Approve Form -->
                        <div class="card mb-3 border-success">
                            <div class="card-header bg-success text-white">
                                <h6 class="card-title mb-0">
                                    <i class="fas fa-check me-2"></i>Setujui Laporan
                                </h6>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('approval.approve', $laporan->id) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="approve_feedback" class="form-label">Feedback (Opsional)</label>
                                        <textarea name="feedback" 
                                                  id="approve_feedback" 
                                                  rows="3" 
                                                  class="form-control"
                                                  placeholder="Berikan feedback positif atau saran perbaikan..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-check me-2"></i>Setujui Laporan
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Reject Form -->
                        <div class="card mb-3 border-danger">
                            <div class="card-header bg-danger text-white">
                                <h6 class="card-title mb-0">
                                    <i class="fas fa-times me-2"></i>Tolak Laporan
                                </h6>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('approval.reject', $laporan->id) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="reject_feedback" class="form-label">
                                            Alasan Penolakan <span class="text-danger">*</span>
                                        </label>
                                        <textarea name="feedback" 
                                                  id="reject_feedback" 
                                                  rows="3" 
                                                  class="form-control"
                                                  placeholder="Jelaskan alasan penolakan laporan ini..."
                                                  required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-times me-2"></i>Tolak Laporan
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Reset Form -->
                        <div class="card border-warning">
                            <div class="card-header bg-warning text-dark">
                                <h6 class="card-title mb-0">
                                    <i class="fas fa-undo me-2"></i>Reset Status
                                </h6>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('approval.reset', $laporan->id) }}" method="POST">
                                    @csrf
                                    <p class="text-muted mb-3">
                                        Reset status laporan ke pending dan hapus feedback sebelumnya.
                                    </p>
                                    <button type="submit" 
                                            class="btn btn-warning"
                                            onclick="return confirm('Yakin ingin mereset status laporan ini?')">
                                        <i class="fas fa-undo me-2"></i>Reset Status
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 