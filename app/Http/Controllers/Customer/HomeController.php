<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('customer.home', [
            'latestProducts' => Product::with('category')->latest()->take(8)->get(),
            'bestProducts' => Product::with('category')
                ->withSum('orderDetails as sold_qty', 'qty')
                ->orderByDesc('sold_qty')
                ->take(4)
                ->get(),
            'categories' => Category::withCount('products')->take(6)->get(),
        ]);
    }
}
