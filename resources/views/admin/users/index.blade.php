@extends('layouts.app')

@section('title', 'Kelola User')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="font-playfair fw-bold text-dark"><i class="fas fa-users me-2 text-primary"></i>Kelola User</h2>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary-custom rounded-pill shadow-sm">
        <i class="fas fa-plus me-1"></i> Tambah User Terserah
    </a>
</div>

<div class="mb-4">
    <a href="{{ route('admin.users.index') }}" class="btn {{ !request('role') || request('role') == 'Semua' ? 'btn-dark' : 'btn-outline-dark' }} rounded-pill me-2 fw-bold shadow-sm">
        Semua
    </a>
    <a href="{{ route('admin.users.index', ['role' => 'admin']) }}" class="btn {{ request('role') == 'admin' ? 'btn-danger' : 'btn-outline-danger' }} rounded-pill me-2 fw-bold shadow-sm">
        Admin
    </a>
    <a href="{{ route('admin.users.index', ['role' => 'barista']) }}" class="btn {{ request('role') == 'barista' ? 'btn-warning text-dark' : 'btn-outline-warning text-dark' }} rounded-pill me-2 fw-bold shadow-sm">
        Barista
    </a>
    <a href="{{ route('admin.users.index', ['role' => 'customer']) }}" class="btn {{ request('role') == 'customer' ? 'btn-info text-white' : 'btn-outline-info text-dark' }} rounded-pill me-2 fw-bold shadow-sm">
        Customer
    </a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm" role="alert">
    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm" role="alert">
    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card border-0 shadow-lg rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="py-3 px-4 border-bottom-0">Nama</th>
                        <th class="py-3 px-4 border-bottom-0">Email</th>
                        <th class="py-3 px-4 border-bottom-0">Role</th>
                        <th class="py-3 px-4 border-bottom-0">Bergabung</th>
                        <th class="py-3 px-4 border-bottom-0 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td class="px-4 py-3 fw-semibold">
                            <div class="d-flex align-items-center">
                                @if($user->avatar)
                                    <div class="me-2" style="width: 35px; height: 35px;">
                                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="w-100 h-100 rounded-circle object-fit-cover">
                                    </div>
                                @else
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                @endif
                                {{ $user->name }}
                            </div>
                        </td>
                        <td class="px-4 py-3 text-muted">{{ $user->email }}</td>
                        <td class="px-4 py-3">
                            <span class="badge rounded-pill px-3 py-2 
                                {{ $user->role == 'admin' ? 'bg-danger' : ($user->role == 'barista' ? 'bg-warning text-dark' : 'bg-info') }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-muted small">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">Belum ada user.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
