@extends('layouts.app')

@section('title', 'Kelola Menu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Daftar Menu Makanan</h2>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary-custom rounded-pill">
        <i class="fas fa-plus"></i> Tambah Menu
    </a>
</div>

@if(session('success'))
<div class="alert alert-success rounded-3">{{ session('success') }}</div>
@endif

<div class="mb-4">
    <a href="{{ route('admin.products.index') }}" class="btn {{ !request('category') || request('category') == 'Semua' ? 'btn-dark' : 'btn-outline-dark' }} rounded-pill me-2 fw-bold">
        Semua
    </a>
    @foreach($categories as $category)
        <a href="{{ route('admin.products.index', ['category' => $category]) }}" class="btn {{ request('category') == $category ? 'btn-dark' : 'btn-outline-dark' }} rounded-pill me-2 fw-bold">
            {{ $category }}
        </a>
    @endforeach
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="p-3">Gambar</th>
                    <th class="p-3">Nama Menu</th>
                    <th class="p-3">Kategori</th>
                    <th class="p-3">Harga</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td class="p-3">
                        <img src="{{ asset($product->image) }}" width="60" class="rounded-3" alt="">
                    </td>
                    <td class="p-3 align-middle fw-bold">{{ $product->name }}</td>
                    <td class="p-3 align-middle"><span class="badge bg-secondary">{{ $product->category }}</span></td>
                    <td class="p-3 align-middle">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="p-3 align-middle text-center">
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-warning rounded-circle text-white me-1"><i class="fas fa-edit"></i></a>

                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus menu ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger rounded-circle"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">Belum ada data menu. Silakan tambah menu baru.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection