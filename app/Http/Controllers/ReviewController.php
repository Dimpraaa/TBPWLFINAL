<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Order $order, OrderItem $item)
    {
        // Validasi: User harus pemilik order
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        // Validasi: Item harus bagian dari order ini
        if ($item->order_id !== $order->id) {
            abort(404);
        }

        // Validasi: Order harus 'completed'
        if ($order->status !== 'completed') {
            return back()->with('error', 'Hanya pesanan selesai yang bisa dinilai.');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:500',
        ]);

        $item->update([
            'rating' => $request->rating,
            'review' => $request->review,
        ]);

        return back()->with('success', 'Terima kasih atas ulasan Anda!');
    }
}
