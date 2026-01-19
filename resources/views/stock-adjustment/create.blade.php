@extends('layouts.master')

@section('title', 'New Stock Adjustment')

@section('content')
<div class="page-header">
    <div class="add-item flex items-center justify-between flex-wrap">
        <div class="page-title">
            <h4>New Stock Adjustment</h4>
            <h6>Adjust product stock levels</h6>
        </div>
        <div class="page-btn">
            <a href="{{ route('stock-adjustment.index') }}" class="btn bg-secondary border border-secondary text-white btn-md">
                <i class="ti ti-arrow-left me-1"></i>Back to List
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('stock-adjustment.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label class="form-label">Product <span class="text-danger">*</span></label>
                        <select class="form-control @error('product_id') is-invalid @enderror" name="product_id" required>
                            <option value="">Select Product</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }} (Current Stock: {{ $product->quantity }})
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label class="form-label">Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('date') is-invalid @enderror" 
                               name="date" value="{{ old('date', date('Y-m-d')) }}" required>
                        @error('date')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label class="form-label">Adjustment Type <span class="text-danger">*</span></label>
                        <select class="form-control @error('adjustment_type') is-invalid @enderror" name="adjustment_type" required>
                            <option value="addition" {{ old('adjustment_type') == 'addition' ? 'selected' : '' }}>Addition (Add Stock)</option>
                            <option value="subtraction" {{ old('adjustment_type') == 'subtraction' ? 'selected' : '' }}>Subtraction (Remove Stock)</option>
                        </select>
                        @error('adjustment_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label class="form-label">Quantity <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                               name="quantity" value="{{ old('quantity', 1) }}" min="1" required>
                        @error('quantity')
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
                            <option value="Stock received" {{ old('reason') == 'Stock received' ? 'selected' : '' }}>Stock received</option>
                            <option value="Damaged goods" {{ old('reason') == 'Damaged goods' ? 'selected' : '' }}>Damaged goods</option>
                            <option value="Stock correction" {{ old('reason') == 'Stock correction' ? 'selected' : '' }}>Stock correction</option>
                            <option value="Returned to supplier" {{ old('reason') == 'Returned to supplier' ? 'selected' : '' }}>Returned to supplier</option>
                            <option value="Theft/Loss" {{ old('reason') == 'Theft/Loss' ? 'selected' : '' }}>Theft/Loss</option>
                            <option value="Other" {{ old('reason') == 'Other' ? 'selected' : '' }}>Other</option>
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
                    <i class="ti ti-device-floppy me-1"></i>Save Adjustment
                </button>
                <a href="{{ route('stock-adjustment.index') }}" class="btn bg-secondary border border-secondary text-white btn-md">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
