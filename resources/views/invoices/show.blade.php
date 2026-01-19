@extends('layouts.master')

@section('title', 'Invoice Details')

@section('content')
<div class="page-header">
    <div class="add-item flex items-center justify-between flex-wrap">
        <div class="page-title">
            <h4>Invoice {{ $invoice->invoice_number }}</h4>
            <h6>View invoice details</h6>
        </div>
        <div class="page-btn flex gap-2">
            <a href="{{ route('invoices.edit', $invoice) }}" class="btn bg-primary border border-primary text-white btn-md">
                <i class="ti ti-edit me-1"></i>Edit
            </a>
            <a href="{{ route('invoices.index') }}" class="btn bg-secondary border border-secondary text-white btn-md">
                <i class="ti ti-arrow-left me-1"></i>Back to List
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-lg-6">
                <h5 class="text-gray-900 font-bold mb-3">Invoice Information</h5>
                <table class="table table-borderless">
                    <tr>
                        <td class="ps-0 text-gray-500" style="width: 150px;">Invoice Number:</td>
                        <td class="font-medium">{{ $invoice->invoice_number }}</td>
                    </tr>
                    <tr>
                        <td class="ps-0 text-gray-500">Date:</td>
                        <td>{{ $invoice->date->format('M d, Y') }}</td>
                    </tr>
                    <tr>
                        <td class="ps-0 text-gray-500">Due Date:</td>
                        <td>{{ $invoice->due_date?->format('M d, Y') ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="ps-0 text-gray-500">Status:</td>
                        <td>
                            @php
                                $statusColors = [
                                    'draft' => 'bg-secondary',
                                    'sent' => 'bg-info',
                                    'paid' => 'bg-success',
                                    'overdue' => 'bg-warning',
                                    'cancelled' => 'bg-danger',
                                ];
                            @endphp
                            <span class="badge {{ $statusColors[$invoice->status] ?? 'bg-secondary' }}">
                                {{ ucfirst($invoice->status) }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
            <div class="col-lg-6">
                <h5 class="text-gray-900 font-bold mb-3">Customer Details</h5>
                @if($invoice->customer)
                <table class="table table-borderless">
                    <tr>
                        <td class="ps-0 text-gray-500" style="width: 100px;">Name:</td>
                        <td>{{ $invoice->customer->name }}</td>
                    </tr>
                    <tr>
                        <td class="ps-0 text-gray-500">Email:</td>
                        <td>{{ $invoice->customer->email ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="ps-0 text-gray-500">Phone:</td>
                        <td>{{ $invoice->customer->phone ?? '-' }}</td>
                    </tr>
                </table>
                @else
                <p class="text-gray-500">Walk-in Customer</p>
                @endif
            </div>
        </div>

        @if($invoice->order)
        <div class="mb-4">
            <h5 class="text-gray-900 font-bold mb-3">Order Items</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->order->items as $item)
                        <tr>
                            <td>{{ $item->product->name ?? 'Unknown Product' }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>${{ number_format($item->price, 2) }}</td>
                            <td class="text-end">${{ number_format($item->quantity * $item->price, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <div class="row">
            <div class="col-lg-6 ms-auto">
                <div class="bg-light rounded p-4">
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-500">Subtotal:</span>
                        <span>${{ number_format($invoice->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-500">Tax:</span>
                        <span>${{ number_format($invoice->tax, 2) }}</span>
                    </div>
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-500">Discount:</span>
                        <span>-${{ number_format($invoice->discount, 2) }}</span>
                    </div>
                    <hr>
                    <div class="flex justify-between">
                        <span class="font-bold text-lg">Total:</span>
                        <span class="font-bold text-lg text-primary">${{ number_format($invoice->total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        @if($invoice->notes)
        <div class="mt-4">
            <h5 class="text-gray-900 font-bold mb-2">Notes</h5>
            <p class="text-gray-500">{{ $invoice->notes }}</p>
        </div>
        @endif
    </div>
</div>
@endsection
