<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'total_suppliers' => Supplier::count(),
            'low_stock_products' => Product::lowStock()->count(),
            'total_stock_value' => Product::selectRaw('SUM(stock_quantity * purchase_price) as total')->first()->total ?? 0,
        ];

        // Recent stock movements
        $recentMovements = StockMovement::with(['product', 'user'])
            ->latest()
            ->take(10)
            ->get();

        // Low stock products
        $lowStockProducts = Product::with('category')
            ->lowStock()
            ->take(10)
            ->get();

        // Stock movement chart data (last 7 days)
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $stockIn = StockMovement::whereDate('movement_date', $date)
                ->where('type', 'in')
                ->sum('quantity');
            $stockOut = StockMovement::whereDate('movement_date', $date)
                ->where('type', 'out')
                ->sum('quantity');

            $chartData[] = [
                'date' => $date->format('M d'),
                'stock_in' => $stockIn,
                'stock_out' => $stockOut,
            ];
        }

        return view('dashboard', compact('stats', 'recentMovements', 'lowStockProducts', 'chartData'));
    }
}
