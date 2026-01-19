<?php

namespace App\Http\Controllers;

use App\Models\SalesReturn;
use App\Models\Order;
use App\Models\Customer;
use Illuminate\Http\Request;

class SalesReturnController extends Controller
{
    /**
     * Display a listing of sales returns.
     */
    public function index()
    {
        $returns = SalesReturn::with(['customer', 'order'])
            ->latest()
            ->paginate(15);
        return view('sales-returns.index', compact('returns'));
    }

    /**
     * Show the form for creating a new sales return.
     */
    public function create()
    {
        $orders = Order::latest()->take(50)->get();
        $customers = Customer::where('status', 'active')->get();
        return view('sales-returns.create', compact('orders', 'customers'));
    }

    /**
     * Store a newly created sales return in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'nullable|exists:orders,id',
            'customer_id' => 'nullable|exists:customers,id',
            'date' => 'required|date',
            'reason' => 'nullable|string|max:255',
            'total' => 'required|numeric|min:0',
            'status' => 'required|in:pending,approved,rejected,completed',
            'notes' => 'nullable|string',
        ]);

        $validated['return_number'] = SalesReturn::generateReturnNumber();

        SalesReturn::create($validated);

        return redirect()->route('sales-returns.index')
            ->with('success', 'Sales return created successfully.');
    }

    /**
     * Display the specified sales return.
     */
    public function show(SalesReturn $salesReturn)
    {
        $salesReturn->load(['customer', 'order']);
        return view('sales-returns.show', compact('salesReturn'));
    }

    /**
     * Show the form for editing the specified sales return.
     */
    public function edit(SalesReturn $salesReturn)
    {
        $orders = Order::latest()->take(50)->get();
        $customers = Customer::where('status', 'active')->get();
        return view('sales-returns.edit', compact('salesReturn', 'orders', 'customers'));
    }

    /**
     * Update the specified sales return in storage.
     */
    public function update(Request $request, SalesReturn $salesReturn)
    {
        $validated = $request->validate([
            'order_id' => 'nullable|exists:orders,id',
            'customer_id' => 'nullable|exists:customers,id',
            'date' => 'required|date',
            'reason' => 'nullable|string|max:255',
            'total' => 'required|numeric|min:0',
            'status' => 'required|in:pending,approved,rejected,completed',
            'notes' => 'nullable|string',
        ]);

        $salesReturn->update($validated);

        return redirect()->route('sales-returns.index')
            ->with('success', 'Sales return updated successfully.');
    }

    /**
     * Remove the specified sales return from storage.
     */
    public function destroy(SalesReturn $salesReturn)
    {
        $salesReturn->delete();

        return redirect()->route('sales-returns.index')
            ->with('success', 'Sales return deleted successfully.');
    }
}
