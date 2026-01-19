@extends('layouts.master')

@section('title', 'Create Invoice')

@section('content')
<div class="page-header">
    <div class="add-item flex items-center justify-between flex-wrap">
        <div class="page-title">
            <h4>Create Invoice</h4>
            <h6>Generate a new invoice</h6>
        </div>
        <div class="page-btn">
            <a href="{{ route('invoices.index') }}" class="btn bg-secondary border border-secondary text-white btn-md">
                <i class="ti ti-arrow-left me-1"></i>Back to List
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('invoices.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label class="form-label">Customer</label>
                        <select class="form-control @error('customer_id') is-invalid @enderror" name="customer_id">
                            <option value="">Walk-in Customer</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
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
                        <label class="form-label">Link to Order</label>
                        <select class="form-control @error('order_id') is-invalid @enderror" name="order_id">
                            <option value="">No linked order</option>
                            @foreach($orders as $order)
                                <option value="{{ $order->id }}" {{ old('order_id') == $order->id ? 'selected' : '' }}>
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
                        <label class="form-label">Invoice Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('date') is-invalid @enderror" 
                               name="date" value="{{ old('date', date('Y-m-d')) }}" required>
                        @error('date')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label class="form-label">Due Date</label>
                        <input type="date" class="form-control @error('due_date') is-invalid @enderror" 
                               name="due_date" value="{{ old('due_date') }}">
                        @error('due_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4">
                    <div class="mb-3">
                        <label class="form-label">Subtotal <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control @error('subtotal') is-invalid @enderror" 
                               name="subtotal" value="{{ old('subtotal', 0) }}" required>
                        @error('subtotal')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="mb-3">
                        <label class="form-label">Tax</label>
                        <input type="number" step="0.01" class="form-control @error('tax') is-invalid @enderror" 
                               name="tax" value="{{ old('tax', 0) }}">
                        @error('tax')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="mb-3">
                        <label class="form-label">Discount</label>
                        <input type="number" step="0.01" class="form-control @error('discount') is-invalid @enderror" 
                               name="discount" value="{{ old('discount', 0) }}">
                        @error('discount')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label class="form-label">Total <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control @error('total') is-invalid @enderror" 
                               name="total" value="{{ old('total', 0) }}" required>
                        @error('total')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-control" name="status" required>
                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="sent" {{ old('status') == 'sent' ? 'selected' : '' }}>Sent</option>
                            <option value="paid" {{ old('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="overdue" {{ old('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                            <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Notes</label>
                <textarea class="form-control" name="notes" rows="3">{{ old('notes') }}</textarea>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="btn bg-primary border border-primary text-white btn-md">
                    <i class="ti ti-device-floppy me-1"></i>Save Invoice
                </button>
                <a href="{{ route('invoices.index') }}" class="btn bg-secondary border border-secondary text-white btn-md">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
