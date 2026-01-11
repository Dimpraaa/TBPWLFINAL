<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Mengambil data ringkasan untuk dashboard
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status', 'completed')->sum('total_price'); // Gunakan status 'completed'
        $totalUsers = User::where('role', 'customer')->count();

        // Mengambil 5 pesanan terbaru untuk tabel
        $recentOrders = Order::with(['user', 'items'])
                            ->latest()
                            ->take(5)
                            ->get();

        return view('admin.dashboard', compact('totalProducts', 'totalOrders', 'totalRevenue', 'totalUsers', 'recentOrders'));
    }
}
