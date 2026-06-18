<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalProduk' => Product::count(),
            'totalKategori' => Category::count(),
            'totalPesanan' => Order::count(),
            'totalPelanggan' => User::where('role', 'customer')->count(),
            'totalPendapatan' => Order::where('status', 'Selesai')->sum('total_harga'),
            'orders' => Order::with('user')->latest()->take(5)->get(),
        ]);
    }
}
