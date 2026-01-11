<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = OrderItem::with(['product', 'order.user'])
                    ->whereNotNull('rating');

        // Filter by Product
        if ($request->has('product_id') && $request->product_id != '') {
            $query->where('product_id', $request->product_id);
        }

        // Filter by Rating
        if ($request->has('rating') && $request->rating != '') {
             $query->where('rating', $request->rating);
        }

        $reviews = $query->latest('updated_at')->paginate(10);
        
        // Ambil list produk untuk filter dropdown
        $products = \App\Models\Product::orderBy('name')->get();

        return view('admin.reviews.index', compact('reviews', 'products'));
    }
}
