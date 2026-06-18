<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with('category')
            ->when($request->search, function ($query, $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('nama_sepatu', 'like', "%{$search}%")
                        ->orWhere('merk', 'like', "%{$search}%")
                        ->orWhere('warna', 'like', "%{$search}%");
                });
            })
            ->when($request->category, fn ($query, $categoryId) => $query->where('category_id', $categoryId))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('customer.products.index', [
            'products' => $products,
            'categories' => Category::orderBy('nama_kategori')->get(),
        ]);
    }

    public function show(Product $product): View
    {
        return view('customer.products.show', [
            'product' => $product->load('category'),
            'related' => Product::where('category_id', $product->category_id)
                ->whereKeyNot($product->id)
                ->take(4)
                ->get(),
        ]);
    }
}
