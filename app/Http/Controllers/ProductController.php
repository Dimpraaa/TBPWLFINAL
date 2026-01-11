<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // TAMPILAN PUBLIC (Customer)
    public function index(Request $request)
    {
        // 1. Mulai Query Produk
        $query = Product::query();

        // 2. Logika Search (Berdasarkan Nama)
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // 3. Logika Filter Kategori
        if ($request->filled('category') && $request->category != 'Semua') {
            $query->where('category', $request->category);
        }

        // 4. Logika Sorting (Harga/Terbaru)
        if ($request->filled('sort')) {
            if ($request->sort == 'termurah') {
                $query->orderBy('price', 'asc');
            } elseif ($request->sort == 'termahal') {
                $query->orderBy('price', 'desc');
            } else {
                $query->latest(); // Default: Terbaru
            }
        } else {
            $query->latest();
        }

        // Ambil data hasil filter
        $products = $query->get();

        // Ambil daftar kategori unik untuk tombol filter (Biar dinamis)
        $categories = Product::select('category')->distinct()->pluck('category');

        // Kirim data ke View
        return view('menu', compact('products', 'categories'));
    }

    // --- BAGIAN ADMIN ---

    // 1. Tampilkan Daftar Produk (Admin)
    public function adminIndex(Request $request)
    {
        $query = Product::query();

        // Logika Filter Kategori
        if ($request->filled('category') && $request->category != 'Semua') {
            $query->where('category', $request->category);
        }

        $products = $query->latest()->get();
        $categories = Product::select('category')->distinct()->pluck('category');

        return view('admin.products.index', compact('products', 'categories'));
    }

    // 2. Tampilkan Form Tambah
    public function create()
    {
        return view('admin.products.create');
    }

    // 3. Simpan Produk Baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'category' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        // Upload Gambar
        if ($request->file('image')) {
            // Upload langsung ke public/product-images
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('product-images'), $filename);

            // Simpan path-nya di database
            $data['image'] = 'product-images/' . $filename;
        }

        Product::create($data);
        return redirect()->route('admin.products.index')->with('success', 'Menu berhasil ditambahkan!');
    }

    // 4. Tampilkan Form Edit
    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    // 5. Update Produk
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'category' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Cek jika ada gambar baru
        // GANTI BAGIAN INI:
        if ($request->file('image')) {
            // Hapus gambar lama jika ada (cek file di folder public)
            if ($product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image));
            }

            // Upload gambar baru
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('product-images'), $filename);

            $data['image'] = 'product-images/' . $filename;
        }

        $product->update($data);
        return redirect()->route('admin.products.index')->with('success', 'Menu berhasil diperbarui!');
    }

    // 6. Hapus Produk
    public function destroy(Product $product)
    {
        if ($product->image && file_exists(public_path($product->image))) {
            unlink(public_path($product->image));
        }
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Menu berhasil dihapus!');
    }
}
