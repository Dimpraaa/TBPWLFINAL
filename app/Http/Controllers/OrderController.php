<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; // WAJIB ADA: Untuk menghitung waktu 10 detik

class OrderController extends Controller
{
    // Tambah ke Keranjang
    public function addToCart(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        // Ambil jumlah dari input user, default 1 jika tidak ada
        $quantity = (int) $request->input('quantity', 1);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $quantity; // Tambahkan sesuai input
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => $quantity, // Set sesuai input
                "price" => $product->price,
                "image" => $product->image,
                "note" => null
            ];
        }

        session()->put('cart', $cart);

        // Jika request datang dari AJAX (JavaScript), kirim respon JSON
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Berhasil menambahkan ' . $quantity . ' ' . $product->name,
                'cartCount' => count($cart) // Kirim jumlah item terbaru untuk update navbar
            ]);
        }

        // Fallback untuk non-AJAX
        return redirect()->back()->with('success', 'Produk masuk keranjang!');
    }

    // Halaman Keranjang
    public function showCart()
    {
        return view('cart');
    }

    // Halaman Checkout
    public function checkoutPage()
    {
        $cart = session()->get('cart');
        if (!$cart || count($cart) == 0) {
            return redirect()->route('cart.show')->with('error', 'Keranjang kosong!');
        }
        return view('checkout');
    }

    // --- BAGIAN PENTING 1: PROSES CHECKOUT ---
    public function checkoutProcess(Request $request)
    {
        $orderType = session('order_type', 'dine_in'); // Default Dine In

        $rules = [
            'phone' => 'required|string|max:15',
            'note' => 'nullable|string|max:500',
            'payment_method' => 'required|in:cod,transfer,qris',
        ];

        if ($orderType == 'delivery') {
            $rules['address'] = 'required|string|max:500';
        } else {
            $rules['table_number'] = 'required|string|max:10';
        }

        $request->validate($rules);

        $cart = session()->get('cart');

        if (!$cart) {
            return redirect()->route('menu')->with('error', 'Keranjang Anda kosong!');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        DB::transaction(function () use ($cart, $total, $request, $orderType) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'total_price' => $total,
                'status' => 'pending',
                'address' => $orderType == 'delivery' ? $request->address : null,
                'table_number' => $orderType == 'dine_in' ? $request->table_number : null,
                'order_type' => $orderType,
                'phone' => $request->phone,
                'note' => $request->note,
                'payment_method' => $request->payment_method
            ]);

            foreach ($cart as $id => $details) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $details['quantity'],
                    'price' => $details['price'],
                    'note' => $details['note'] ?? null
                ]);
            }
        });

        session()->forget('cart');

        // Ambil order terbaru user ini (karena $order di dalam transaction scope mungkin tidak bisa diakses langsung jika tidak di return use)
        // Revisi: Gunakan DB::transaction return value agar lebih aman
        $order = Order::where('user_id', Auth::id())->latest()->first();

        if ($request->payment_method == 'cod') {
            return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dibuat! Silakan bayar saat pesanan sampai.');
        }

        // Redirect ke halaman pembayaran untuk QRIS & Transfer
        return redirect()->route('orders.payment', $order->id);
    }

    // --- HALAMAN PEMBAYARAN (QRIS / TRANSFER) ---
    public function showPayment(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }
        
        // Jika status bukan pending, berarti sudah dibayar/selesai, redirect ke history
        if ($order->status != 'pending') {
             return redirect()->route('orders.index');
        }

        return view('payment', compact('order'));
    }

    // --- PROSES KONFIRMASI PEMBAYARAN ---
    public function confirmPayment(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        // Disini bisa tambahkan logika upload bukti bayar jika perlu
        // Untuk sekarang, kita anggap user sudah bayar dan update status (atau tetap pending menunggu cek Barista)
        
        // Note: Sebenarnya status 'pending' itu sendiri sudah berarti "Menunggu Konfirmasi Barista"
        // Jadi kita hanya perlu redirect dengan pesan sukses.
        
        return redirect()->route('orders.index')->with('success', 'Pembayaran dikonfirmasi! Mohon tunggu verifikasi Barista.');
    }

    // --- BAGIAN PENTING 2: LOGIKA OTOMATIS BERUBAH ---
    public function myOrders()
    {
        // 1. Ambil data order
        $orders = Order::where('user_id', Auth::id())->get();

        // 2. CEK WAKTU: Ubah status jika sudah > 10 detik
        // 2. [LOGIKA LAMA DIHAPUS] Status sekarang diatur oleh Barista
        // Tidak ada auto-update status setelah 10 detik lagi.

        // 3. Ambil data terbaru setelah diupdate agar tampilan sesuai
        $orders = Order::where('user_id', Auth::id())
            ->with('items.product')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('my_orders', compact('orders'));
    }

    // --- BAGIAN PENTING 3: SELESAIKAN PESANAN ---
    public function markAsReceived(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status == 'ready') {
            $order->update(['status' => 'completed']);

            // PERUBAHAN: Tambahkan parameter ['tab' => 'Selesai'] di sini
            return redirect()->route('orders.index', ['tab' => 'completed'])
                ->with('success', 'Terima kasih! Pesanan telah selesai.');
        }

        return redirect()->back()->with('error', 'Status pesanan tidak valid.');
    }

    public function show(Order $order)
    {
        // Pastikan hanya pemilik order yang bisa lihat (Keamanan)
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke invoice ini.');
        }

        return view('invoice', compact('order'));
    }

    public function updateCart(Request $request)
    {
        if ($request->id) {
            $cart = session()->get('cart');

            // Update Quantity (Jika ada)
            if (isset($request->quantity)) {
                if ($request->quantity < 1) {
                    $cart[$request->id]['quantity'] = 1;
                } else {
                    $cart[$request->id]['quantity'] = $request->quantity;
                }
            }

            // Update Note (Jika ada request note)
            if ($request->has('note')) {
                $cart[$request->id]['note'] = $request->note;
            }

            session()->put('cart', $cart);

            // Hitung ulang total
            $subtotal = $cart[$request->id]['price'] * $cart[$request->id]['quantity'];
            $grandTotal = 0;
            foreach ($cart as $item) {
                $grandTotal += $item['price'] * $item['quantity'];
            }

            return response()->json([
                'success' => true,
                'subtotal' => number_format($subtotal, 0, ',', '.'),
                'grandTotal' => number_format($grandTotal, 0, ',', '.')
            ]);
        }
    }

    // REMOVE FROM CART
    public function removeCart(Request $request)
    {
        if ($request->id) {
            $cart = session()->get('cart');
            if (isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            return redirect()->back()->with('success', 'Produk berhasil dihapus!');
        }
    }
    // --- SET ORDER TYPE (DINE-IN / DELIVERY) ---
    public function setOrderType(Request $request)
    {
        $request->validate([
            'type' => 'required|in:dine_in,delivery'
        ]);

        session()->put('order_type', $request->type);

        return response()->json(['success' => true]);
    }
}