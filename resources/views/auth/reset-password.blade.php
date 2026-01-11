@extends('layouts.app')

@section('title', 'Reset Password')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 50vh;">
    <div class="col-md-5">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-header bg-white text-center py-4 border-0">
                <h4 class="fw-bold text-dark mb-0">Buat Password Baru 🔑</h4>
                <p class="text-muted small mb-0">Silakan masukkan password baru Anda</p>
            </div>
            <div class="card-body p-4">

                @if($errors->any())
                <div class="alert alert-danger rounded-3 mb-4">
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('password.update') }}" method="POST">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Alamat Email</label>
                        <input type="email" name="email" class="form-control bg-light" value="{{ request()->email }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password Baru</label>
                        <input type="password" name="password" class="form-control bg-light" placeholder="Minimal 8 karakter" required>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold">Ulangi Password</label>
                        <input type="password" name="password_confirmation" class="form-control bg-light" placeholder="Konfirmasi password baru" required>
                    </div>

                    <button type="submit" class="btn btn-primary-custom w-100 py-2 rounded-pill fw-bold shadow-sm">SIMPAN PASSWORD</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection