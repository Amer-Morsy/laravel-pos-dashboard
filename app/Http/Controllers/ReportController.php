<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\SalesReturn;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Sales Report
     */
    public function sales(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));

        $orders = Order::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->with('customer')
            ->latest()
            ->get();

        $totalSales = $orders->sum('total');
        $totalOrders = $orders->count();
        $averageOrder = $totalOrders > 0 ? $totalSales / $totalOrders : 0;

        return view('reports.sales', compact('orders', 'totalSales', 'totalOrders', 'averageOrder', 'startDate', 'endDate'));
    }

    /**
     * Inventory Report
     */
    public function inventory()
    {
        $products = Product::with('category')->get();
        
        $totalProducts = $products->count();
        $totalStock = $products->sum('quantity');
        $totalValue = $products->sum(function ($product) {
            return $product->quantity * ($product->price * 0.7);
        });
        $lowStockCount = $products->where('quantity', '<=', 10)->count();
        $outOfStockCount = $products->where('quantity', '<=', 0)->count();

        return view('reports.inventory', compact('products', 'totalProducts', 'totalStock', 'totalValue', 'lowStockCount', 'outOfStockCount'));
    }

    /**
     * Profit & Loss Report
     */
    public function profitLoss(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));

        // Get orders in date range
        $orders = Order::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])->get();
        
        $totalRevenue = $orders->sum('total');
        
        // Calculate cost of goods sold (COGS)
        $cogs = 0;
        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                if ($item->product) {
                    $cogs += $item->quantity * ($item->product->cost_price ?? 0);
                }
            }
        }

        // Get returns
        $returns = SalesReturn::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->where('status', 'completed')
            ->sum('total');

        $grossProfit = $totalRevenue - $cogs;
        $netProfit = $grossProfit - $returns;
        $profitMargin = $totalRevenue > 0 ? ($netProfit / $totalRevenue) * 100 : 0;

        return view('reports.profit-loss', compact(
            'totalRevenue', 'cogs', 'grossProfit', 'returns', 'netProfit', 'profitMargin', 'startDate', 'endDate'
        ));
    }
}
