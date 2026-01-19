@extends('layouts.master')

@section('title', 'Order Details')

@section('content')
<div class="page-header">
    <div class="add-item flex items-center justify-between flex-wrap">
        <div class="page-title">
            <h4>Order {{ $order->order_number }}</h4>
            <h6>Order details and items</h6>
        </div>
        <div class="page-btn flex gap-2">
            <a href="{{ route('orders.index') }}" class="btn bg-secondary border border-secondary text-white btn-md">
                <i class="ti ti-arrow-left me-1"></i>Back
            </a>
            <button onclick="window.print()" class="btn bg-primary border border-primary text-white btn-md">
                <i class="ti ti-printer me-1"></i>Print
            </button>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        {{-- Order Items --}}
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Order Items</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Unit Price</th>
                                <th>Quantity</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <div class="flex items-center">
                                        @if($item->product && $item->product->image)
                                        <img src="{{ Storage::url($item->product->image) }}" alt="{{ $item->product_name }}" class="w-10 h-10 rounded object-cover me-3">
                                        @else
                                        <div class="w-10 h-10 rounded bg-gray-100 flex items-center justify-center me-3">
                                            <i class="ti ti-package text-gray-400"></i>
                                        </div>
                                        @endif
                                        {{ $item->product_name }}
                                    </div>
                                </td>
                                <td>${{ number_format($item->unit_price, 2) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td class="text-end font-medium">${{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end font-medium">Subtotal:</td>
                                <td class="text-end">${{ number_format($order->subtotal, 2) }}</td>
                            </tr>
                            @if($order->discount > 0)
                            <tr>
                                <td colspan="3" class="text-end font-medium">Discount:</td>
                                <td class="text-end text-danger">-${{ number_format($order->discount, 2) }}</td>
                            </tr>
                            @endif
                            @if($order->tax > 0)
                            <tr>
                                <td colspan="3" class="text-end font-medium">Tax:</td>
                                <td class="text-end">${{ number_format($order->tax, 2) }}</td>
                            </tr>
                            @endif
                            <tr class="border-t-2">
                                <td colspan="3" class="text-end font-bold text-lg">Total:</td>
                                <td class="text-end font-bold text-lg text-primary">${{ number_format($order->total, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        {{-- Order Info --}}
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Order Information</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="text-sm text-gray-500">Order Number</label>
                    <p class="font-medium">{{ $order->order_number }}</p>
                </div>
                <div class="mb-3">
                    <label class="text-sm text-gray-500">Status</label>
                    <p>
                        <span class="badge {{ $order->status === 'completed' ? 'bg-success' : ($order->status === 'pending' ? 'bg-warning' : 'bg-danger') }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </p>
                </div>
                <div class="mb-3">
                    <label class="text-sm text-gray-500">Payment Method</label>
                    <p class="font-medium">{{ ucfirst($order->payment_method) }}</p>
                </div>
                <div class="mb-3">
                    <label class="text-sm text-gray-500">Payment Status</label>
                    <p>
                        <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-warning' }}">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </p>
                </div>
                <div class="mb-3">
                    <label class="text-sm text-gray-500">Date</label>
                    <p class="font-medium">{{ $order->created_at->format('M d, Y H:i:s') }}</p>
                </div>
            </div>
        </div>

        {{-- Customer Info --}}
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="card-title">Customer</h5>
            </div>
            <div class="card-body">
                @if($order->customer)
                <div class="mb-3">
                    <label class="text-sm text-gray-500">Name</label>
                    <p class="font-medium">{{ $order->customer->name }}</p>
                </div>
                @if($order->customer->email)
                <div class="mb-3">
                    <label class="text-sm text-gray-500">Email</label>
                    <p>{{ $order->customer->email }}</p>
                </div>
                @endif
                @if($order->customer->phone)
                <div class="mb-3">
                    <label class="text-sm text-gray-500">Phone</label>
                    <p>{{ $order->customer->phone }}</p>
                </div>
                @endif
                @else
                <p class="text-gray-500">Walk-in Customer</p>
                @endif
            </div>
        </div>

        @if($order->notes)
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="card-title">Notes</h5>
            </div>
            <div class="card-body">
                <p>{{ $order->notes }}</p>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
