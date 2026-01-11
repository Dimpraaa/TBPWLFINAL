@extends('layouts.app')

@section('title', 'Edit Menu')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-header bg-white py-4 border-0">
                <h4 class="mb-0 fw-bold text-center">Edit Menu: {{ $product->name }}</h4>
            </div>
            <div class="card-body p-5">
                <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') <div class="mb-4">
                        <label class="form-label fw-semibold">Nama Menu</label>
                        <input type="text" name="name" class="form-control bg-light border-0 py-2" value="{{ $product->name }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold">Kategori</label>
                            <select name="category" class="form-select bg-light border-0 py-2">
                                <option value="Makanan" {{ $product->category == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                                <option value="Minuman" {{ $product->category == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                                <option value="Snack" {{ $product->category == 'Snack' ? 'selected' : '' }}>Camilan</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold">Harga (Rp)</label>
                            <input type="number" name="price" class="form-control bg-light border-0 py-2" value="{{ $product->price }}" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Deskripsi Singkat</label>
                        <textarea name="description" class="form-control bg-light border-0" rows="3" required>{{ $product->description }}</textarea>
                    </div>

                    <div class="mb-5">
                        <label class="form-label fw-semibold">Foto Menu (Biarkan kosong jika tidak diganti)</label>
                        <div class="d-flex align-items-center gap-3">
                            <img src="{{ asset('storage/' . $product->image) }}" width="80" class="rounded-3 shadow-sm">
                            <input type="file" name="image" class="form-control">
                        </div>
                        <div class="form-text mt-2">Format: JPG, PNG, JPEG. Maks: 2MB.</div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.products.index') }}" class="btn btn-light rounded-pill px-4 fw-bold">Batal</a>
                        <button type="submit" class="btn btn-warning text-white rounded-pill px-5 fw-bold shadow">Update Menu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection