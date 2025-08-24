<?php
// app/Http/Controllers/StockMovementController.php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Carbon\Carbon;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $query = StockMovement::with(['product', 'supplier', 'user']);

        if ($request->has('product') && $request->product != '') {
            $query->where('product_id', $request->product);
        }

        if ($request->has('type') && $request->type != '') {
            $query->where('type', $request->type);
        }

        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('movement_date', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('movement_date', '<=', $request->date_to);
        }

        $movements = $query->latest('movement_date')->paginate(20);
        $products = Product::active()->get();

        return view('stock-movements.index', compact('movements', 'products'));
    }

    public function create()
    {
        $products = Product::active()->get();
        $suppliers = Supplier::active()->get();
        return view('stock-movements.create', compact('products', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'nullable|numeric|min:0',
            'supplier_id' => 'required_if:type,in|exists:suppliers,id',
            'movement_date' => 'required|date',
            'notes' => 'nullable|string',
            'reference' => 'nullable|string|max:255',
        ]);

        $data = $request->all();
        $data['user_id'] = auth()->id();

        if (empty($data['movement_date'])) {
            $data['movement_date'] = Carbon::now();
        }

        // Check stock availability for out movements
        if ($request->type == 'out') {
            $product = Product::find($request->product_id);
            if ($product->stock_quantity < $request->quantity) {
                return back()->withErrors(['quantity' => 'Insufficient stock. Available: ' . $product->stock_quantity]);
            }
        }

        StockMovement::create($data);

        return redirect()->route('stock-movements.index')
            ->with('success', 'Stock movement recorded successfully.');
    }

    public function show(StockMovement $stockMovement)
    {
        $stockMovement->load(['product', 'supplier', 'user']);
        return view('stock-movements.show', compact('stockMovement'));
    }

    public function edit(StockMovement $stockMovement)
    {
        $products = Product::active()->get();
        $suppliers = Supplier::active()->get();
        return view('stock-movements.edit', compact('stockMovement', 'products', 'suppliers'));
    }

    public function update(Request $request, StockMovement $stockMovement)
    {
        $request->validate([
            'notes' => 'nullable|string',
            'reference' => 'nullable|string|max:255',
        ]);

        // Only allow updating notes and reference for safety
        $stockMovement->update($request->only(['notes', 'reference']));

        return redirect()->route('stock-movements.index')
            ->with('success', 'Stock movement updated successfully.');
    }

    public function destroy(StockMovement $stockMovement)
    {
        // Reverse the stock movement
        $product = $stockMovement->product;
        if ($stockMovement->type == 'in') {
            $product->stock_quantity -= $stockMovement->quantity;
        } else {
            $product->stock_quantity += $stockMovement->quantity;
        }
        $product->save();

        $stockMovement->delete();

        return redirect()->route('stock-movements.index')
            ->with('success', 'Stock movement deleted successfully.');
    }
}
