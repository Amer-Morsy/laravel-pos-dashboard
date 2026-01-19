@extends('layouts.master')

@section('title', 'Edit Sales Return')

@section('content')
<div class="page-header">
    <div class="add-item flex items-center justify-between flex-wrap">
        <div class="page-title">
            <h4>Edit Sales Return</h4>
            <h6>Update return {{ $salesReturn->return_number }}</h6>
        </div>
        <div class="page-btn">
            <a href="{{ route('sales-returns.index') }}" class="btn bg-secondary border border-secondary text-white btn-md">
                <i class="ti ti-arrow-left me-1"></i>Back to List
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('sales-returns.update', $salesReturn) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label class="form-label">Customer</label>
                        <select class="form-control @error('customer_id') is-invalid @enderror" name="customer_id">
                            <option value="">Walk-in Customer</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ old('customer_id', $salesReturn->customer_id) == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('customer_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label class="form-label">Related Order</label>
                        <select class="form-control @error('order_id') is-invalid @enderror" name="order_id">
                            <option value="">No linked order</option>
                            @foreach($orders as $order)
                                <option value="{{ $order->id }}" {{ old('order_id', $salesReturn->order_id) == $order->id ? 'selected' : '' }}>
                                    Order #{{ $order->id }} - ${{ number_format($order->total, 2) }}
                                </option>
                            @endforeach
                        </select>
                        @error('order_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label class="form-label">Return Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('date') is-invalid @enderror" 
                               name="date" value="{{ old('date', $salesReturn->date->format('Y-m-d')) }}" required>
                        @error('date')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label class="form-label">Refund Amount <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control @error('total') is-invalid @enderror" 
                               name="total" value="{{ old('total', $salesReturn->total) }}" min="0" required>
                        @error('total')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label class="form-label">Reason</label>
                        <select class="form-control" name="reason">
                            <option value="">Select Reason</option>
                            <option value="Defective product" {{ old('reason', $salesReturn->reason) == 'Defective product' ? 'selected' : '' }}>Defective product</option>
                            <option value="Wrong item shipped" {{ old('reason', $salesReturn->reason) == 'Wrong item shipped' ? 'selected' : '' }}>Wrong item shipped</option>
                            <option value="Customer changed mind" {{ old('reason', $salesReturn->reason) == 'Customer changed mind' ? 'selected' : '' }}>Customer changed mind</option>
                            <option value="Product not as described" {{ old('reason', $salesReturn->reason) == 'Product not as described' ? 'selected' : '' }}>Product not as described</option>
                            <option value="Damaged in shipping" {{ old('reason', $salesReturn->reason) == 'Damaged in shipping' ? 'selected' : '' }}>Damaged in shipping</option>
                            <option value="Other" {{ old('reason', $salesReturn->reason) == 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-control" name="status" required>
                            <option value="pending" {{ old('status', $salesReturn->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ old('status', $salesReturn->status) == 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ old('status', $salesReturn->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            <option value="completed" {{ old('status', $salesReturn->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Notes</label>
                <textarea class="form-control" name="notes" rows="3">{{ old('notes', $salesReturn->notes) }}</textarea>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="btn bg-primary border border-primary text-white btn-md">
                    <i class="ti ti-device-floppy me-1"></i>Update Return
                </button>
                <a href="{{ route('sales-returns.index') }}" class="btn bg-secondary border border-secondary text-white btn-md">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
