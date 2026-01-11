@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-header bg-white text-center py-4 border-0">
                <h4 class="fw-bold text-dark mb-0">Edit Profil Anda 👤</h4>
                <p class="text-muted small mb-0">Perbarui informasi akun Anda di sini</p>
            </div>
            <div class="card-body p-4">
                
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PATCH')
                    
                    <div class="text-center mb-4">
                        <div class="position-relative d-inline-block">
                            <div class="rounded-circle overflow-hidden border border-3 border-white shadow" style="width: 120px; height: 120px;">
                                @if($user->avatar)
                                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="Profile" class="w-100 h-100 object-fit-cover">
                                @else
                                    <div class="w-100 h-100 bg-secondary d-flex align-items-center justify-content-center text-white fs-1 fw-bold">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                            <label for="avatar" class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle p-2 shadow-sm cursor-pointer" style="width: 35px; height: 35px; display: flex; align-items-center; justify-content: center;">
                                <i class="fas fa-camera small"></i>
                            </label>
                            <input type="file" name="avatar" id="avatar" class="d-none" accept="image/*">
                        </div>
                        <p class="text-muted small mt-2 mb-0">Klik ikon kamera untuk ganti foto</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control bg-light" value="{{ old('name', $user->name) }}" required>
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control bg-light" value="{{ old('email', $user->email) }}" required>
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <hr class="my-4">
                    <p class="text-muted small mb-3"><i class="fas fa-lock me-1"></i> Ganti Password (Opsional)</p>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password Baru</label>
                        <input type="password" name="password" class="form-control bg-light" placeholder="Kosongkan jika tidak ubah password">
                        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-control bg-light" placeholder="Ulangi password baru">
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary-custom py-2 rounded-pill fw-bold shadow-sm">
                            <i class="fas fa-save me-1"></i> SIMPAN PERUBAHAN
                        </button>
                        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary py-2 rounded-pill">
                            Batal
                        </a>
                        <hr class="my-2 opacity-10">
                        <a href="{{ route('logout') }}" class="btn btn-danger py-2 rounded-pill fw-bold shadow-sm">
                            <i class="fas fa-sign-out-alt me-1"></i> LOGOUT
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('avatar').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewContainer = document.querySelector('.rounded-circle');
                // Replace content with new image
                previewContainer.innerHTML = `<img src="${e.target.result}" alt="Preview" class="w-100 h-100 object-fit-cover">`;
            }
            reader.readAsDataURL(file);
        }
    });

    // Auto-hide alert
    setTimeout(function() {
        let alert = document.querySelector('.alert');
        if (alert) {
            let bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    }, 5000);
</script>
@endsection
