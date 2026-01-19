@extends('layouts.master')

@section('title', 'Sales Report')

@section('content')
<div class="page-header">
    <div class="add-item flex items-center justify-between flex-wrap">
        <div class="page-title">
            <h4>Sales Report</h4>
            <h6>View sales performance</h6>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('reports.sales') }}" method="GET" class="flex items-end gap-3">
            <div class="flex-1">
                <label class="form-label">Start Date</label>
                <input type="date" class="form-control" name="start_date" value="{{ $startDate }}">
            </div>
            <div class="flex-1">
                <label class="form-label">End Date</label>
                <input type="date" class="form-control" name="end_date" value="{{ $endDate }}">
            </div>
            <button type="submit" class="btn bg-primary text-white btn-md">
                <i class="ti ti-filter me-1"></i>Filter
            </button>
        </form>
    </div>
</div>

<div class="row mb-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <div class="flex items-center">
                    <span class="w-12 h-12 rounded bg-primary-transparent text-primary flex items-center justify-center me-3">
                        <i class="ti ti-currency-dollar text-2xl"></i>
                    </span>
                    <div>
                        <p class="text-gray-500 mb-1">Total Sales</p>
                        <h4 class="font-bold">${{ number_format($totalSales, 2) }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <div class="flex items-center">
                    <span class="w-12 h-12 rounded bg-success-transparent text-success flex items-center justify-center me-3">
                        <i class="ti ti-shopping-cart text-2xl"></i>
                    </span>
                    <div>
                        <p class="text-gray-500 mb-1">Total Orders</p>
                        <h4 class="font-bold">{{ $totalOrders }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <div class="flex items-center">
                    <span class="w-12 h-12 rounded bg-info-transparent text-info flex items-center justify-center me-3">
                        <i class="ti ti-chart-bar text-2xl"></i>
                    </span>
                    <div>
                        <p class="text-gray-500 mb-1">Average Order</p>
                        <h4 class="font-bold">${{ number_format($averageOrder, 2) }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card card-table">
    <div class="card-body">
        <h5 class="mb-3">Order Details</h5>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                        <td>{{ $order->customer->name ?? 'Walk-in Customer' }}</td>
                        <td>{{ $order->items->count() }} item(s)</td>
                        <td>${{ number_format($order->total, 2) }}</td>
                        <td>
                            <span class="badge {{ $order->status === 'completed' ? 'bg-success' : 'bg-warning' }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-gray-500">
                            No orders found in this date range.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
