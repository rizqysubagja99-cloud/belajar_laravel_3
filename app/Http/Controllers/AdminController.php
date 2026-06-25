<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->input('period', '30');
        $startDate = null;
        $endDate = null;

        if ($period === 'custom') {
            $startDate = now()->parse($request->input('start_date'))->startOfDay();
            $endDate   = now()->parse($request->input('end_date'))->endOfDay();
        } else {
            $startDate = now()->subDays((int) $period)->startOfDay();
            $endDate   = now()->endOfDay();
        }

        $categoryFilter = $request->input('category_id');
        $statusFilter   = $request->input('status');

        // Summary
        $summaryQuery = DB::table('orders')
            ->whereBetween('created_at', [$startDate, $endDate]);
        if ($statusFilter) {
            $summaryQuery->where('status', $statusFilter);
        }

        $summary = [
            'total_revenue'  => (clone $summaryQuery)->sum('total'),
            'total_orders'   => (clone $summaryQuery)->count(),
            'total_products' => DB::table('products')->where('status', 'active')->count(),
            'total_users'    => DB::table('users')->count(),
        ];

        // Top 10 produk terlaris
        $topProducts = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->when($statusFilter, fn($q) => $q->where('orders.status', $statusFilter))
            ->when($categoryFilter, fn($q) => $q->where('products.category_id', $categoryFilter))
            ->select(
                'products.id',
                'products.name',
                'categories.name as category_name',
                DB::raw('SUM(order_items.quantity) as total_qty'),
                DB::raw('SUM(order_items.subtotal) as total_revenue'),
            )
            ->groupBy('products.id', 'products.name', 'categories.name')
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get();

        // Revenue per kategori
        $revenueByCategory = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->when($statusFilter, fn($q) => $q->where('orders.status', $statusFilter))
            ->select(
                'categories.name',
                DB::raw('SUM(order_items.subtotal) as total_revenue'),
                DB::raw('COUNT(DISTINCT orders.id) as total_orders'),
                DB::raw('COUNT(order_items.id) as total_items'),
            )
            ->groupBy('categories.name')
            ->orderByDesc('total_revenue')
            ->get();

        // CHALLENGE 3 - Analisis Sentimen Rating
        $sentimentRaw = DB::table('reviews')
            ->select(DB::raw("
                CASE
                    WHEN rating >= 4 THEN 'Positif'
                    WHEN rating = 3  THEN 'Netral'
                    ELSE 'Negatif'
                END as sentiment
            "), DB::raw('COUNT(*) as total'))
            ->groupBy('sentiment')
            ->get();

        $sentimentSummary = ['Positif' => 0, 'Netral' => 0, 'Negatif' => 0];
        foreach ($sentimentRaw as $row) {
            $sentimentSummary[$row->sentiment] = $row->total;
        }

        // CHALLENGE 3 - Info Kupon
        $couponStats = [
            'active'    => DB::table('coupons')
                ->where(fn($q) => $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now()))
                ->count(),
            'expired'   => DB::table('coupons')
                ->whereNotNull('expires_at')
                ->where('expires_at', '<=', now())
                ->count(),
            'total_used' => DB::table('coupons')->sum('used_count'),
        ];

        $categories = DB::table('categories')->orderBy('name')->get(['id', 'name']);
        $statuses   = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];

        return view('admin.dashboard', compact(
            'period', 'startDate', 'endDate',
            'summary', 'categories', 'statuses',
            'categoryFilter', 'statusFilter',
            'topProducts', 'revenueByCategory',
            'sentimentSummary', 'couponStats',
        ));
    }
}
