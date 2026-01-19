@extends('layouts.master')

@section('title', 'Orders')

@section('content')
<div class="page-header">
    <div class="add-item flex items-center justify-between flex-wrap">
        <div class="page-title">
            <h4>Orders</h4>
            <h6>Manage all orders</h6>
        </div>
        <div class="page-btn">
            <a href="{{ route('pos.index') }}" class="btn bg-primary border border-primary text-white text-center hover:bg-primary-hover btn-md">
                <i class="ti ti-device-laptop me-1"></i>Go to POS
            </a>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert bg-success-transparent text-success mb-4 p-3 rounded">
    {{ session('success') }}
</div>
@endif

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('orders.index') }}" method="GET" class="flex flex-wrap gap-3 items-end">
            <div>
                <label class="form-label text-sm">Search</label>
                <input type="text" name="search" class="form-control" placeholder="Order number..." value="{{ request('search') }}">
            </div>
            <div>
                <label class="form-label text-sm">Status</label>
                <select name="status" class="form-control">
                    <option value="">All</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div>
                <label class="form-label text-sm">From</label>
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
            </div>
            <div>
                <label class="form-label text-sm">To</label>
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
            </div>
            <div>
                <button type="submit" class="btn bg-primary text-white btn-md">Filter</button>
                <a href="{{ route('orders.index') }}" class="btn bg-secondary text-white btn-md">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card card-table">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td>
                            <a href="{{ route('orders.show', $order) }}" class="text-primary font-medium">
                                {{ $order->order_number }}
                            </a>
                        </td>
                        <td>{{ $order->customer->name ?? 'Walk-in Customer' }}</td>
                        <td>{{ $order->items_count }} items</td>
                        <td class="font-medium">${{ number_format($order->total, 2) }}</td>
                        <td>
                            <span class="badge bg-info-transparent text-info">{{ ucfirst($order->payment_method) }}</span>
                        </td>
                        <td>
                            <span class="badge {{ $order->status === 'completed' ? 'bg-success' : ($order->status === 'pending' ? 'bg-warning' : 'bg-danger') }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                        <td class="text-end">
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm bg-primary-transparent text-primary me-1">
                                <i class="ti ti-eye"></i>
                            </a>
                            <form action="{{ route('orders.destroy', $order) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm bg-danger-transparent text-danger">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-gray-500">
                            No orders found. <a href="{{ route('pos.index') }}" class="text-primary">Create an order in POS</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $orders->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
