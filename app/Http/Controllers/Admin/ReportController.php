<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function sales(Request $request): View
    {
        $orders = Order::with('user')
            ->where('status', 'Selesai')
            ->when($request->from, fn ($query, $from) => $query->whereDate('created_at', '>=', $from))
            ->when($request->to, fn ($query, $to) => $query->whereDate('created_at', '<=', $to))
            ->latest()
            ->get();

        return view('admin.reports.sales', [
            'orders' => $orders,
            'total' => $orders->sum('total_harga'),
        ]);
    }
}
