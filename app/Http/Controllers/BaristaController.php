<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class BaristaController extends Controller
{
    public function index()
    {
        // Ambil data berdasarkan status masing-masing
        $pendingOrders = Order::where('status', 'pending')->oldest()->get(); // Yang lama dulu biar antre
        $processingOrders = Order::where('status', 'processing')->oldest()->get();
        $readyOrders = Order::where('status', 'ready')->latest()->get(); // Yang baru selesai di atas

        return view('barista.index', compact('pendingOrders', 'processingOrders', 'readyOrders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:processing,ready,completed,cancelled'
        ]);

        $order->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status pesanan diperbarui!');
    }
}
