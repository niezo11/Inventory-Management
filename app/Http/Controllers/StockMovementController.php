<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\Product;
use App\Http\Requests\StoreStockMovementRequest;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    public function index()
    {
        $movements = StockMovement::with('product', 'user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('stock-movements.index', compact('movements'));
    }

    public function create()
    {
        $products = Product::all();
        return view('stock-movements.create', compact('products'));
    }

    public function store(StoreStockMovementRequest $request)
    {
        try {
            $validated = $request->validated();
            $validated['created_by'] = auth()->id();

            StockMovement::create($validated);

            return redirect()->route('stock-movements.index')
                ->with('success', 'Stock movement recorded successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function show(StockMovement $stockMovement)
    {
        $stockMovement->load('product', 'user');
        return view('stock-movements.show', compact('stockMovement'));
    }

    public function destroy(StockMovement $stockMovement)
    {
        $stockMovement->delete();
        return redirect()->route('stock-movements.index')
            ->with('success', 'Stock movement deleted successfully.');
    }
}
