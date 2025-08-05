<x-guest-layout>
    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="mb-3 text-center">Lupa Password</h4>
            <p class="text-muted small mb-4">
                Masukkan email Anda, kami akan mengirimkan link reset password.
            </p>
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" class="form-control @error('email') is-invalid @enderror"
                        type="email" name="email" value="{{ old('email') }}" required autofocus>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        Kirim Link Reset Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
