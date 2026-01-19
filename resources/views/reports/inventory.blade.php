@extends('layouts.master')

@section('title', 'Inventory Report')

@section('content')
<div class="page-header">
    <div class="add-item flex items-center justify-between flex-wrap">
        <div class="page-title">
            <h4>Inventory Report</h4>
            <h6>View stock levels across all products</h6>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="flex items-center">
                    <span class="w-12 h-12 rounded bg-primary-transparent text-primary flex items-center justify-center me-3">
                        <i class="ti ti-package text-2xl"></i>
                    </span>
                    <div>
                        <p class="text-gray-500 mb-1">Total Products</p>
                        <h4 class="font-bold">{{ $totalProducts }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="flex items-center">
                    <span class="w-12 h-12 rounded bg-success-transparent text-success flex items-center justify-center me-3">
                        <i class="ti ti-stack-3 text-2xl"></i>
                    </span>
                    <div>
                        <p class="text-gray-500 mb-1">Total Stock</p>
                        <h4 class="font-bold">{{ number_format($totalStock) }} units</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="flex items-center">
                    <span class="w-12 h-12 rounded bg-warning-transparent text-warning flex items-center justify-center me-3">
                        <i class="ti ti-alert-triangle text-2xl"></i>
                    </span>
                    <div>
                        <p class="text-gray-500 mb-1">Low Stock</p>
                        <h4 class="font-bold">{{ $lowStockCount }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="flex items-center">
                    <span class="w-12 h-12 rounded bg-danger-transparent text-danger flex items-center justify-center me-3">
                        <i class="ti ti-alert-circle text-2xl"></i>
                    </span>
                    <div>
                        <p class="text-gray-500 mb-1">Out of Stock</p>
                        <h4 class="font-bold">{{ $outOfStockCount }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card card-table">
    <div class="card-body">
        <h5 class="mb-3">Product Stock Details</h5>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Category</th>
                        <th>Stock</th>
                        <th>Cost Price</th>
                        <th>Sell Price</th>
                        <th>Stock Value</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->sku ?? '-' }}</td>
                        <td>{{ $product->category->name ?? 'Uncategorized' }}</td>
                        <td>
                            @if($product->quantity <= 0)
                                <span class="badge bg-danger">Out of Stock</span>
                            @elseif($product->quantity <= 10)
                                <span class="badge bg-warning">{{ $product->quantity }}</span>
                            @else
                                <span class="badge bg-success">{{ $product->quantity }}</span>
                            @endif
                        </td>
                        <td>${{ number_format($product->cost_price ?? 0, 2) }}</td>
                        <td>${{ number_format($product->price, 2) }}</td>
                        <td>${{ number_format($product->quantity * ($product->cost_price ?? 0), 2) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-gray-500">
                            No products found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
