<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class POSController extends Controller
{
    /**
     * Display the POS interface.
     */
    public function index()
    {
        $categories = Category::where('status', 'active')->get();
        $products = Product::with('category')->where('status', 'active')->get();
        
        return view('pos.index', compact('categories', 'products'));
    }
}
