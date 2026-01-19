@extends('layouts.master')

@section('title', 'Low Stock Products')

@section('content')
<div class="page-header">
    <div class="add-item flex items-center justify-between flex-wrap">
        <div class="page-title">
            <h4>Low Stock Products</h4>
            <h6>Products that need restocking</h6>
        </div>
        <div class="page-btn">
            <a href="{{ route('products.index') }}" class="btn bg-secondary border border-secondary text-white btn-md">
                <i class="ti ti-arrow-left me-1"></i>All Products
            </a>
        </div>
    </div>
</div>

@if($lowStockProducts->isEmpty())
<div class="card">
    <div class="card-body text-center py-5">
        <div class="mb-4">
            <i class="ti ti-check-circle text-success" style="font-size: 48px;"></i>
        </div>
        <h5 class="text-gray-900">All Stock Levels Healthy!</h5>
        <p class="text-gray-500">No products are currently below the minimum stock level.</p>
    </div>
</div>
@else
<div class="card card-table">
    <div class="card-body">
        <div class="alert bg-warning-transparent text-warning p-3 rounded mb-4">
            <i class="ti ti-alert-triangle me-2"></i>
            <strong>Attention!</strong> The following {{ $lowStockProducts->total() }} product(s) have low stock levels and may need restocking.
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Category</th>
                        <th>Current Stock</th>
                        <th>Price</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lowStockProducts as $product)
                    <tr>
                        <td>
                            <div class="flex items-center">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                                         class="w-10 h-10 rounded me-2 object-cover">
                                @else
                                    <span class="w-10 h-10 rounded bg-primary-transparent text-primary flex items-center justify-center me-2">
                                        <i class="ti ti-package"></i>
                                    </span>
                                @endif
                                <span class="font-medium">{{ $product->name }}</span>
                            </div>
                        </td>
                        <td>{{ $product->sku ?? '-' }}</td>
                        <td>{{ $product->category->name ?? 'Uncategorized' }}</td>
                        <td>
                            @if($product->quantity <= 0)
                                <span class="badge bg-danger">Out of Stock</span>
                            @elseif($product->quantity <= 5)
                                <span class="badge bg-danger">{{ $product->quantity }} left</span>
                            @else
                                <span class="badge bg-warning">{{ $product->quantity }} left</span>
                            @endif
                        </td>
                        <td>${{ number_format($product->price, 2) }}</td>
                        <td class="text-end">
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-sm bg-primary-transparent text-primary">
                                <i class="ti ti-edit me-1"></i>Update Stock
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $lowStockProducts->links() }}
        </div>
    </div>
</div>
@endif
@endsection
