<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller; // PENTING: Import base controller
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Filter Tanggal
        $startDate = $request->input('start_date', date('Y-m-01')); // Default: Awal bulan ini
        $endDate = $request->input('end_date', date('Y-m-d')); // Default: Hari ini

        // Query Dasar untuk Order Selesai
        $query = Order::where('status', 'completed')
                    ->whereDate('created_at', '>=', $startDate)
                    ->whereDate('created_at', '<=', $endDate);

        // 1. Total Pendapatan (Berdasarkan filter)
        $totalRevenue = $query->sum('total_price');

        // 2. Total Order Selesai (Berdasarkan filter)
        $totalOrders = $query->count();

        // 3. Pendapatan Hari Ini (Real-time, tidak terpengaruh filter tanggal laporan)
        $revenueToday = Order::where('status', 'completed')
                            ->whereDate('created_at', date('Y-m-d'))
                            ->sum('total_price');

        // 4. Produk Terlaris (Berdasarkan filter)
        $topProducts = OrderItem::select('product_id', DB::raw('SUM(quantity) as total_sold'))
            ->whereHas('order', function ($q) use ($startDate, $endDate) {
                $q->where('status', 'completed')
                  ->whereDate('created_at', '>=', $startDate)
                  ->whereDate('created_at', '<=', $endDate);
            })
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        // 5. Grafik Penjualan (Harian dalam range filter)
        // Kita ubah jadi per hari agar lebih detail sesuai range tanggal
        $salesChart = Order::select(
            DB::raw('DATE(created_at) as date'), 
            DB::raw('SUM(total_price) as total')
        )
        ->where('status', 'completed')
        ->whereDate('created_at', '>=', $startDate)
        ->whereDate('created_at', '<=', $endDate)
        ->groupBy('date')
        ->orderBy('date')
        ->get();

        return view('admin.reports.index', compact(
            'totalRevenue', 'totalOrders', 'topProducts', 'salesChart', 'revenueToday', 'startDate', 'endDate'
        ));
    }
}
