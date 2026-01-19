<?php

namespace App\Http\Controllers;

use App\Models\StockAdjustment;
use App\Models\Product;
use Illuminate\Http\Request;

class StockAdjustmentController extends Controller
{
    /**
     * Display a listing of stock adjustments.
     */
    public function index()
    {
        $adjustments = StockAdjustment::with('product')
            ->latest()
            ->paginate(15);
        return view('stock-adjustment.index', compact('adjustments'));
    }

    /**
     * Show the form for creating a new stock adjustment.
     */
    public function create()
    {
        $products = Product::orderBy('name')->get();
        return view('stock-adjustment.create', compact('products'));
    }

    /**
     * Store a newly created stock adjustment in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'date' => 'required|date',
            'adjustment_type' => 'required|in:addition,subtraction',
            'quantity' => 'required|integer|min:1',
            'reason' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $validated['reference_number'] = StockAdjustment::generateReferenceNumber();

        // Update product stock
        $product = Product::findOrFail($validated['product_id']);
        if ($validated['adjustment_type'] === 'addition') {
            $product->increment('stock', $validated['quantity']);
        } else {
            $product->decrement('stock', $validated['quantity']);
            // Ensure stock doesn't go negative
            if ($product->stock < 0) {
                $product->stock = 0;
                $product->save();
            }
        }

        StockAdjustment::create($validated);

        return redirect()->route('stock-adjustment.index')
            ->with('success', 'Stock adjustment created successfully. Product stock updated.');
    }

    /**
     * Display the specified stock adjustment.
     */
    public function show(StockAdjustment $stockAdjustment)
    {
        $stockAdjustment->load('product');
        return view('stock-adjustment.show', compact('stockAdjustment'));
    }

    /**
     * Remove the specified stock adjustment from storage.
     */
    public function destroy(StockAdjustment $stockAdjustment)
    {
        // Reverse the adjustment
        $product = $stockAdjustment->product;
        if ($stockAdjustment->adjustment_type === 'addition') {
            $product->decrement('stock', $stockAdjustment->quantity);
            if ($product->stock < 0) {
                $product->stock = 0;
                $product->save();
            }
        } else {
            $product->increment('stock', $stockAdjustment->quantity);
        }

        $stockAdjustment->delete();

        return redirect()->route('stock-adjustment.index')
            ->with('success', 'Stock adjustment deleted and stock reversed.');
    }
}
