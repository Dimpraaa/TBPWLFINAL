@extends('layouts.app')

@section('title', 'Lupa Password')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 50vh;">
    <div class="col-md-5">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-header bg-white text-center py-4 border-0">
                <h4 class="fw-bold text-dark mb-0">Lupa Password? 🔒</h4>
                <p class="text-muted small mb-0">Masukkan email Anda untuk mereset password</p>
            </div>
            <div class="card-body p-4">

                {{-- ALERT SUKSES --}}
                @if(session('success'))
                <div class="alert alert-success rounded-3 mb-4 text-center">
                    <i class="fas fa-check-circle fa-2x mb-2"></i><br>
                    {{ session('success') }}
                    {{-- Loading Spinner (Opsional) --}}
                    <div class="mt-2">
                        <div class="spinner-border spinner-border-sm text-success" role="status"></div>
                        <span class="small text-muted ms-1">Mohon tunggu...</span>
                    </div>
                </div>

                {{-- SCRIPT REDIRECT OTOMATIS --}}
                @if(session('simulated_token'))
                <script>
                    setTimeout(function() {
                        // Redirect ke halaman Reset Password dengan membawa token dan email
                        window.location.href = "{{ route('password.reset', session('simulated_token')) }}?email={{ session('email') }}";
                    }, 5000); // 5000 milidetik = 5 detik
                </script>
                @endif
                @endif

                @if($errors->any())
                <div class="alert alert-danger rounded-3 mb-4">
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('password.email') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="email" class="form-label fw-semibold">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-envelope"></i></span>
                            <input type="email" name="email" class="form-control bg-light border-start-0 py-2" placeholder="nama@email.com" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary-custom w-100 py-2 rounded-pill fw-bold shadow-sm">KIRIM LINK RESET</button>

                    <div class="text-center mt-3">
                        <a href="{{ route('login') }}" class="text-decoration-none text-muted small"><i class="fas fa-arrow-left"></i> Kembali ke Login</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection