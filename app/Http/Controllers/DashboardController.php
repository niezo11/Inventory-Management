<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalValue = Product::sum('quantity') * Product::average('unit_price');
        $lowStockProducts = Product::whereRaw('quantity <= minimum_stock')->count();
        $outOfStockProducts = Product::where('quantity', 0)->count();

        $recentMovements = StockMovement::with('product', 'user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $lowStockItems = Product::with('category')
            ->whereRaw('quantity <= minimum_stock')
            ->paginate(10);

        return view('dashboard', compact(
            'totalProducts',
            'totalValue',
            'lowStockProducts',
            'outOfStockProducts',
            'recentMovements',
            'lowStockItems'
        ));
    }
}

