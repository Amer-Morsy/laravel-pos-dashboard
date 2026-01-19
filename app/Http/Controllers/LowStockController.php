<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class LowStockController extends Controller
{
    /**
     * Display a listing of products with low stock.
     */
    public function index()
    {
        // Products where quantity is below the alert quantity (default 10)
        $lowStockProducts = Product::where('quantity', '<=', 10)
            ->with('category')
            ->orderBy('quantity', 'asc')
            ->paginate(20);

        return view('low-stocks.index', compact('lowStockProducts'));
    }
}
