<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function stockSummary()
    {
        $products = Product::with('category')
            ->paginate(10);
        return view('reports.stock-summary', compact('products'));
    }

    public function movementHistory()
    {
        $movements = StockMovement::with('product', 'user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('reports.movement-history', compact('movements'));
    }

    public function filterMovements(Request $request)
    {
        $query = StockMovement::with('product', 'user');

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $movements = $query->orderBy('created_at', 'desc')->paginate(10);
        return view('reports.movement-history', compact('movements'));
    }

    public function exportCsv()
    {
        $filename = 'inventory_' . date('Y-m-d_H-i-s') . '.csv';

        $response = new StreamedResponse(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Product ID', 'SKU', 'Product Name', 'Category', 'Quantity', 'Unit Price', 'Minimum Stock', 'Status']);

            $products = Product::with('category')->get();
            foreach ($products as $product) {
                $status = $product->isOutOfStock() ? 'Out of Stock' : ($product->isLowStock() ? 'Low Stock' : 'In Stock');
                fputcsv($handle, [
                    $product->id,
                    $product->sku,
                    $product->name,
                    $product->category->name,
                    $product->quantity,
                    $product->unit_price,
                    $product->minimum_stock,
                    $status,
                ]);
            }
            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $filename . '"');
        return $response;
    }
}
