@extends('layouts.master')

@section('title', 'Admin Dashboard')

@section('content')
{{-- Today's Stats Row --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="bg-gradient-to-r from-primary to-primary-hover rounded-lg p-4 text-white">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div>
                    <h4 class="font-bold text-lg mb-1">Welcome back, Admin!</h4>
                    <p class="text-white/80 text-sm">Here's what's happening today</p>
                </div>
                <div class="flex gap-6">
                    <div class="text-center">
                        <p class="text-2xl font-bold">{{ $todayStats['orders'] ?? 0 }}</p>
                        <p class="text-xs text-white/80">Orders Today</p>
                    </div>
                    <div class="text-center">
                        <p class="text-2xl font-bold">${{ number_format($todayStats['sales'] ?? 0, 0) }}</p>
                        <p class="text-xs text-white/80">Sales Today</p>
                    </div>
                    <div class="text-center">
                        <p class="text-2xl font-bold">{{ $todayStats['new_customers'] ?? 0 }}</p>
                        <p class="text-xs text-white/80">New Customers</p>
                    </div>
                </div>
                <a href="{{ route('pos.index') }}" class="btn bg-white text-primary btn-md hover:bg-gray-100">
                    <i class="ti ti-device-laptop me-1"></i>Open POS
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    {{-- Stats Cards --}}
    <div class="col-lg-3 col-sm-6 col-12">
        <div class="dash-widget dash1">
            <div class="dash-widgetimg">
                <span><img src="{{ asset('assets/img/icons/dash1.svg') }}" alt="img"></span>
            </div>
            <div class="dash-widgetcontent">
                <h5>$<span class="counters" data-count="{{ $stats['total_sales'] ?? '0.00' }}">{{ number_format($stats['total_sales'] ?? 0, 2) }}</span></h5>
                <h6>Total Sales</h6>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 col-12">
        <div class="dash-widget dash2">
            <div class="dash-widgetimg">
                <span><img src="{{ asset('assets/img/icons/dash2.svg') }}" alt="img"></span>
            </div>
            <div class="dash-widgetcontent">
                <h5><span class="counters" data-count="{{ $stats['total_orders'] ?? 0 }}">{{ $stats['total_orders'] ?? 0 }}</span></h5>
                <h6>Total Orders</h6>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 col-12">
        <div class="dash-widget dash3">
            <div class="dash-widgetimg">
                <span><img src="{{ asset('assets/img/icons/dash3.svg') }}" alt="img"></span>
            </div>
            <div class="dash-widgetcontent">
                <h5><span class="counters" data-count="{{ $stats['total_products'] ?? 0 }}">{{ $stats['total_products'] ?? 0 }}</span></h5>
                <h6>Total Products</h6>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 col-12">
        <div class="dash-widget dash4">
            <div class="dash-widgetimg">
                <span><img src="{{ asset('assets/img/icons/dash4.svg') }}" alt="img"></span>
            </div>
            <div class="dash-widgetcontent">
                <h5><span class="counters" data-count="{{ $stats['total_customers'] ?? 0 }}">{{ $stats['total_customers'] ?? 0 }}</span></h5>
                <h6>Total Customers</h6>
            </div>
        </div>
    </div>
</div>

{{-- Low Stock Alert --}}
@if(($inventoryStats['low_stock'] ?? 0) > 0 || ($inventoryStats['out_of_stock'] ?? 0) > 0)
<div class="row mt-4">
    <div class="col-12">
        <div class="alert bg-warning-transparent text-warning p-4 rounded-lg flex items-center justify-between">
            <div class="flex items-center">
                <i class="ti ti-alert-triangle text-2xl me-3"></i>
                <div>
                    <p class="font-bold mb-1">Inventory Alert</p>
                    <p class="text-sm">
                        @if(($inventoryStats['out_of_stock'] ?? 0) > 0)
                            <span class="text-danger">{{ $inventoryStats['out_of_stock'] }} product(s) out of stock</span>
                        @endif
                        @if(($inventoryStats['low_stock'] ?? 0) > 0)
                            @if(($inventoryStats['out_of_stock'] ?? 0) > 0) &bull; @endif
                            <span>{{ $inventoryStats['low_stock'] }} product(s) low on stock</span>
                        @endif
                    </p>
                </div>
            </div>
            <a href="{{ route('low-stocks.index') }}" class="btn bg-warning text-white btn-sm">
                View Low Stock <i class="ti ti-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>
@endif

<div class="row mt-4">
    {{-- Sales Chart --}}
    <div class="col-lg-8 col-12">
        <div class="card">
            <div class="card-header flex items-center justify-between">
                <h5 class="card-title mb-0">Sales Overview (Last 7 Days)</h5>
                <a href="{{ route('reports.sales') }}" class="text-primary text-sm">View Full Report</a>
            </div>
            <div class="card-body">
                <div id="sales-chart"></div>
            </div>
        </div>
    </div>

    {{-- Quick Stats --}}
    <div class="col-lg-4 col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Inventory Summary</h5>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-500">Total Stock Value</span>
                        <span class="font-bold">${{ number_format($inventoryStats['total_stock_value'] ?? 0, 2) }}</span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-500">Total Products</span>
                        <span class="font-bold">{{ $stats['total_products'] ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-500">Low Stock Items</span>
                        <span class="font-bold text-warning">{{ $inventoryStats['low_stock'] ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Out of Stock</span>
                        <span class="font-bold text-danger">{{ $inventoryStats['out_of_stock'] ?? 0 }}</span>
                    </div>
                </div>
                <hr class="my-3">
                <h6 class="font-bold mb-3">Top Selling Products</h6>
                @forelse($topProducts ?? [] as $product)
                <div class="flex items-center mb-3">
                    <span class="w-8 h-8 rounded bg-primary-transparent text-primary flex items-center justify-center me-2">
                        <i class="ti ti-package"></i>
                    </span>
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-sm truncate">{{ $product->name }}</p>
                        <p class="text-xs text-gray-500">{{ $product->total_sold ?? 0 }} sold</p>
                    </div>
                    <span class="font-medium text-sm">${{ number_format($product->price, 2) }}</span>
                </div>
                @empty
                <p class="text-center text-gray-500 text-sm">No sales data yet</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    {{-- Low Stock Products Card --}}
    @if(count($lowStockProducts ?? []) > 0)
    <div class="col-lg-4 col-12">
        <div class="card">
            <div class="card-header flex items-center justify-between">
                <h5 class="card-title mb-0 text-warning"><i class="ti ti-alert-triangle me-2"></i>Low Stock</h5>
                <a href="{{ route('low-stocks.index') }}" class="text-primary text-sm">View All</a>
            </div>
            <div class="card-body p-0">
                @foreach($lowStockProducts as $product)
                <a href="{{ route('products.edit', $product) }}" class="flex items-center justify-between p-3 hover:bg-gray-50 border-b last:border-b-0 transition-all">
                    <div class="flex items-center">
                        <span class="w-8 h-8 rounded {{ $product->quantity <= 0 ? 'bg-danger-transparent text-danger' : 'bg-warning-transparent text-warning' }} flex items-center justify-center me-2">
                            <i class="ti ti-package"></i>
                        </span>
                        <div>
                            <p class="font-medium text-sm">{{ $product->name }}</p>
                            <p class="text-xs text-gray-500">{{ $product->sku ?? 'No SKU' }}</p>
                        </div>
                    </div>
                    <span class="badge {{ $product->quantity <= 0 ? 'bg-danger' : 'bg-warning' }}">
                        {{ $product->quantity }} left
                    </span>
                </a>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- Recent Orders --}}
    <div class="{{ count($lowStockProducts ?? []) > 0 ? 'col-lg-8' : 'col-12' }} col-12">
        <div class="card card-table">
            <div class="card-header flex items-center justify-between">
                <h5 class="card-title mb-0">Recent Orders</h5>
                <a href="{{ route('orders.index') }}" class="btn btn-sm bg-primary text-white">View All</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders ?? [] as $order)
                            <tr>
                                <td><a href="{{ route('orders.show', $order->id) }}" class="text-primary font-medium">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</a></td>
                                <td>{{ $order->customer->name ?? 'Walk-in Customer' }}</td>
                                <td>{{ $order->items_count ?? $order->items->count() }} items</td>
                                <td class="font-medium">${{ number_format($order->total, 2) }}</td>
                                <td>
                                    <span class="badge {{ $order->status === 'completed' ? 'bg-success' : ($order->status === 'pending' ? 'bg-warning' : 'bg-danger') }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="text-gray-500">{{ $order->created_at->format('M d, H:i') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-gray-500 py-4">No orders yet. <a href="{{ route('pos.index') }}" class="text-primary">Create your first order</a></td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
                    <a href="{{ route('pos.index') }}" class="flex flex-col items-center p-3 border border-border-color rounded-lg hover:border-primary hover:bg-primary-transparent transition-all group">
                        <i class="ti ti-device-laptop text-2xl text-primary mb-2 group-hover:scale-110 transition-transform"></i>
                        <span class="text-sm font-medium">POS</span>
                    </a>
                    <a href="{{ route('products.create') }}" class="flex flex-col items-center p-3 border border-border-color rounded-lg hover:border-primary hover:bg-primary-transparent transition-all group">
                        <i class="ti ti-package text-2xl text-success mb-2 group-hover:scale-110 transition-transform"></i>
                        <span class="text-sm font-medium">New Product</span>
                    </a>
                    <a href="{{ route('invoices.create') }}" class="flex flex-col items-center p-3 border border-border-color rounded-lg hover:border-primary hover:bg-primary-transparent transition-all group">
                        <i class="ti ti-file-invoice text-2xl text-info mb-2 group-hover:scale-110 transition-transform"></i>
                        <span class="text-sm font-medium">New Invoice</span>
                    </a>
                    <a href="{{ route('customers.create') }}" class="flex flex-col items-center p-3 border border-border-color rounded-lg hover:border-primary hover:bg-primary-transparent transition-all group">
                        <i class="ti ti-user-plus text-2xl text-warning mb-2 group-hover:scale-110 transition-transform"></i>
                        <span class="text-sm font-medium">New Customer</span>
                    </a>
                    <a href="{{ route('stock-adjustment.create') }}" class="flex flex-col items-center p-3 border border-border-color rounded-lg hover:border-primary hover:bg-primary-transparent transition-all group">
                        <i class="ti ti-adjustments text-2xl text-purple-500 mb-2 group-hover:scale-110 transition-transform"></i>
                        <span class="text-sm font-medium">Stock Adjust</span>
                    </a>
                    <a href="{{ route('reports.sales') }}" class="flex flex-col items-center p-3 border border-border-color rounded-lg hover:border-primary hover:bg-primary-transparent transition-all group">
                        <i class="ti ti-chart-bar text-2xl text-danger mb-2 group-hover:scale-110 transition-transform"></i>
                        <span class="text-sm font-medium">Reports</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Sales Chart
    var salesChartOptions = {
        series: [{
            name: 'Sales',
            data: {!! json_encode($salesChartData ?? [0, 0, 0, 0, 0, 0, 0]) !!}
        }],
        chart: {
            type: 'area',
            height: 300,
            toolbar: { show: false }
        },
        colors: ['#ff6b35'],
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth', width: 2 },
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.4,
                opacityTo: 0.1,
            }
        },
        xaxis: {
            categories: {!! json_encode($salesChartLabels ?? ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']) !!}
        },
        tooltip: {
            y: { formatter: function(val) { return '$' + val.toFixed(2); } }
        }
    };

    if (document.querySelector("#sales-chart")) {
        var salesChart = new ApexCharts(document.querySelector("#sales-chart"), salesChartOptions);
        salesChart.render();
    }
</script>
@endpush
