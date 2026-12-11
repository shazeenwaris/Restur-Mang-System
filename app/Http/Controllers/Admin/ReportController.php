<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $restaurantId = auth()->user()->restaurant_id;

        // Sales trend - last 7 days
        $salesTrend = Order::where('restaurant_id', $restaurantId)
            ->where('status', '!=', 'cancelled')
            ->whereDate('created_at', '>=', now()->subDays(6))
            ->selectRaw('DATE(created_at) as date, SUM(total) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Best-selling items
        $bestSellers = OrderItem::whereHas('order', function ($q) use ($restaurantId) {
            $q->where('restaurant_id', $restaurantId)->where('status', '!=', 'cancelled');
        })
            ->with('menuItem')
            ->select('menu_item_id', DB::raw('SUM(quantity) as total_qty'))
            ->groupBy('menu_item_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        // Profit margin per item (selling_price - cost_price)
        $profitMargins = OrderItem::whereHas('order', function ($q) use ($restaurantId) {
            $q->where('restaurant_id', $restaurantId)->where('status', '!=', 'cancelled');
        })
            ->with('menuItem')
            ->select('menu_item_id', DB::raw('SUM(subtotal) as revenue'), DB::raw('SUM(quantity) as qty'))
            ->groupBy('menu_item_id')
            ->get()
            ->map(function ($row) {
                $costTotal = $row->menuItem->cost_price * $row->qty;
                $row->profit = $row->revenue - $costTotal;
                return $row;
            });

        $totalRevenue = Order::where('restaurant_id', $restaurantId)
            ->where('status', '!=', 'cancelled')
            ->sum('total');

        return view('admin.reports.index', compact('salesTrend', 'bestSellers', 'profitMargins', 'totalRevenue'));
    }
}