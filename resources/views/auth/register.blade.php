@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 60vh;">
    <div class="col-md-6">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-header bg-white text-center py-4 border-0">
                <h4 class="fw-bold text-dark mb-0">Buat Akun Baru 🚀</h4>
                <p class="text-muted small mb-0">Nikmati kuliner nusantara dengan mudah</p>
            </div>
            <div class="card-body p-4 p-md-5">

                {{-- TAMBAHAN: Menampilkan Pesan Error Validasi --}}
                @if($errors->any())
                <div class="alert alert-danger rounded-3 mb-4">
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                {{-- Perbaikan: Gunakan route() agar URL lebih aman --}}
                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-user"></i></span>
                            {{-- Tambahkan value="{{ old('name') }}" agar input tidak hilang saat error --}}
                            <input type="text" name="name" class="form-control bg-light border-start-0" placeholder="Contoh: Budi Santoso" value="{{ old('name') }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-envelope"></i></span>
                            <input type="email" name="email" class="form-control bg-light border-start-0" placeholder="nama@email.com" value="{{ old('email') }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control bg-light" placeholder="Minimal 8 karakter" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="password_confirmation" class="form-label fw-semibold">Ulangi Password</label>
                            <input type="password" name="password_confirmation" class="form-control bg-light" placeholder="Ketik ulang password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary-custom w-100 py-2 rounded-pill fw-bold shadow-sm">DAFTAR SEKARANG</button>
                </form>
            </div>
            <div class="card-footer bg-light text-center py-3 border-0">
                <p class="mb-0 small">Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none fw-bold text-warning">Login disini</a></p>
            </div>
        </div>
    </div>
</div>
@endsection