<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'products'   => Product::count(),
            'orders'     => Order::count(),
            'customers'  => User::where('role', 'customer')->count(),
            'revenue'    => Order::where('status', '!=', 'cancelled')->sum('total_amount'),
            'pending'    => Order::where('status', 'pending')->count(),
            'low_stock'  => Product::where('stock', '<=', 5)->where('is_available', true)->count(),
        ];

        $recent_orders   = Order::with('items')->latest()->take(8)->get();
        $low_stock_items = Product::with('category')->where('stock', '<=', 5)->orderBy('stock')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_orders', 'low_stock_items'));
    }
}
