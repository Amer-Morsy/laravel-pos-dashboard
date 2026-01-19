<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Invoice;
use App\Models\SalesReturn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Core Stats
        $stats = [
            'total_sales' => Order::where('status', 'completed')->sum('total'),
            'total_orders' => Order::count(),
            'total_products' => Product::count(),
            'total_customers' => Customer::count(),
        ];

        // Today's Stats
        $todayStats = [
            'orders' => Order::whereDate('created_at', today())->count(),
            'sales' => Order::whereDate('created_at', today())->sum('total'),
            'new_customers' => Customer::whereDate('created_at', today())->count(),
            'invoices' => Invoice::whereDate('created_at', today())->count(),
        ];

        // Inventory Stats (using quantity column)
        $inventoryStats = [
            'low_stock' => Product::where('quantity', '<=', 10)->where('quantity', '>', 0)->count(),
            'out_of_stock' => Product::where('quantity', '<=', 0)->count(),
            'total_stock_value' => Product::selectRaw('SUM(quantity * price * 0.7) as value')->value('value') ?? 0,
        ];

        // Recent Orders
        $recentOrders = Order::with('customer', 'items')
            ->latest()
            ->take(5)
            ->get();

        // Top Products (by order count)
        $topProducts = Product::withCount(['orderItems as total_sold' => function($query) {
                $query->select(DB::raw('COALESCE(SUM(quantity), 0)'));
            }])
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        // Low Stock Products (using quantity column)
        $lowStockProducts = Product::where('quantity', '<=', 10)
            ->orderBy('quantity', 'asc')
            ->take(5)
            ->get();

        // Sales Chart Data (last 7 days)
        $salesChartLabels = [];
        $salesChartData = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $salesChartLabels[] = $date->format('D');
            $salesChartData[] = Order::whereDate('created_at', $date->toDateString())
                ->where('status', 'completed')
                ->sum('total');
        }

        return view('dashboard', compact(
            'stats',
            'todayStats',
            'inventoryStats',
            'recentOrders', 
            'topProducts',
            'lowStockProducts',
            'salesChartLabels',
            'salesChartData'
        ));
    }
}
