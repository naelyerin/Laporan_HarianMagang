<x-app-layout>
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1">
                        <i class="fas fa-plus-circle text-primary me-2"></i>
                        Tambah Laporan Harian
                    </h2>
                    <p class="text-muted mb-0">Buat laporan harian baru untuk kegiatan magang Anda</p>
                </div>
                <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-edit me-2"></i>
                        Form Laporan Harian
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data" id="laporanForm" class="needs-validation" novalidate>
                        @csrf
                        
                        <div class="row">
                            <!-- Tanggal -->
                            <div class="col-md-6 mb-3">
                                <label for="tanggal" class="form-label">
                                    <i class="fas fa-calendar me-1"></i>
                                    Tanggal Kegiatan <span class="text-danger">*</span>
                                </label>
                                <input type="date" 
                                       name="tanggal" 
                                       id="tanggal" 
                                       value="{{ old('tanggal', date('Y-m-d')) }}"
                                       class="form-control @error('tanggal') is-invalid @enderror"
                                       required>
                                @error('tanggal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- File Upload -->
                            <div class="col-md-6 mb-3">
                                <label for="file_path" class="form-label">
                                    <i class="fas fa-paperclip me-1"></i>
                                    Lampiran (Opsional)
                                </label>
                                <input type="file" 
                                       name="file_path" 
                                       id="file_path" 
                                       class="form-control @error('file_path') is-invalid @enderror"
                                       accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.gif"
                                       onchange="validateFileUpload(this)">
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Maksimal 10MB. Format: PDF, DOC, DOCX, JPG, PNG, GIF
                                </div>
                                @error('file_path')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Kegiatan -->
                        <div class="mb-3">
                            <label for="kegiatan" class="form-label">
                                <i class="fas fa-tasks me-1"></i>
                                Deskripsi Kegiatan <span class="text-danger">*</span>
                            </label>
                            <textarea name="kegiatan" 
                                      id="kegiatan" 
                                      rows="6"
                                      placeholder="Jelaskan kegiatan yang Anda lakukan hari ini secara detail..."
                                      class="form-control @error('kegiatan') is-invalid @enderror"
                                      required>{{ old('kegiatan') }}</textarea>
                            <div class="form-text">
                                <i class="fas fa-chart-bar me-1"></i>
                                Maksimal 1000 karakter. <span id="charCount" class="fw-bold">0</span>/1000
                            </div>
                            @error('kegiatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Keterangan -->
                        <div class="mb-4">
                            <label for="keterangan" class="form-label">
                                <i class="fas fa-sticky-note me-1"></i>
                                Keterangan Tambahan (Opsional)
                            </label>
                            <textarea name="keterangan" 
                                      id="keterangan" 
                                      rows="3"
                                      placeholder="Tambahan informasi, catatan khusus, atau hal yang perlu diperhatikan..."
                                      class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan') }}</textarea>
                            <div class="form-text">
                                <i class="fas fa-chart-bar me-1"></i>
                                Maksimal 500 karakter. <span id="keteranganCount" class="fw-bold">0</span>/500
                            </div>
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary" onclick="return validateForm('laporanForm')">
                                <i class="fas fa-save me-1"></i> Simpan Laporan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Character counter for kegiatan
        document.getElementById('kegiatan').addEventListener('input', function() {
            const maxLength = 1000;
            const currentLength = this.value.length;
            const remaining = maxLength - currentLength;
            
            const charCountElement = document.getElementById('charCount');
            charCountElement.textContent = currentLength;
            
            if (currentLength > maxLength) {
                this.value = this.value.substring(0, maxLength);
                charCountElement.textContent = maxLength;
            }
            
            // Change color based on remaining characters
            if (remaining < 100) {
                charCountElement.className = 'fw-bold text-warning';
            } else if (remaining < 200) {
                charCountElement.className = 'fw-bold text-info';
            } else {
                charCountElement.className = 'fw-bold text-success';
            }
        });

        // Character counter for keterangan
        document.getElementById('keterangan').addEventListener('input', function() {
            const maxLength = 500;
            const currentLength = this.value.length;
            
            const keteranganCountElement = document.getElementById('keteranganCount');
            keteranganCountElement.textContent = currentLength;
            
            if (currentLength > maxLength) {
                this.value = this.value.substring(0, maxLength);
                keteranganCountElement.textContent = maxLength;
            }
            
            // Change color based on remaining characters
            const remaining = maxLength - currentLength;
            if (remaining < 50) {
                keteranganCountElement.className = 'fw-bold text-warning';
            } else if (remaining < 100) {
                keteranganCountElement.className = 'fw-bold text-info';
            } else {
                keteranganCountElement.className = 'fw-bold text-success';
            }
        });

        // File upload validation
        function validateFileUpload(input) {
            return window.validateFileUpload(input, 10); // 10MB max
        }

        // Form validation
        function validateForm(formId) {
            return window.validateForm(formId);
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