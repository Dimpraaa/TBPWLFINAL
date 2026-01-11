@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 60vh;">
    <div class="col-md-5">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-header bg-white text-center py-4 border-0">
                <h4 class="fw-bold text-dark mb-0">Selamat Datang Kembali! 👋</h4>
                <p class="text-muted small mb-0">Silakan login untuk memesan makanan</p>
            </div>
            <div class="card-body p-4 p-md-5">
                @if($errors->any())
                <div class="alert alert-danger rounded-3 mb-4">
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @if(session('success'))
                <div class="alert alert-success rounded-3 mb-4">
                    {{ session('success') }}
                </div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="email" class="form-label fw-semibold">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-envelope"></i></span>
                            <input type="email" name="email" class="form-control bg-light border-start-0 py-2" id="email" placeholder="nama@email.com" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <a href="{{ route('password.request') }}" class="small text-decoration-none text-warning fw-bold">Lupa Password?</a>
                        </div>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-lock"></i></span>
                            <input type="password" name="password" class="form-control bg-light border-start-0 py-2" id="password" placeholder="******" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary-custom w-100 py-3 rounded-pill fw-bold shadow-sm">MASUK KE KOPIQ</button>
                </form>
            </div>
            <div class="card-footer bg-light text-center py-3 border-0">
                <p class="mb-0 small">Belum punya akun? <a href="{{ route('register') }}" class="text-decoration-none fw-bold text-warning">Daftar disini</a></p>
            </div>
        </div>
    </div>
</div>
@endsection