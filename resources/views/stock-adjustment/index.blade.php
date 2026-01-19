@extends('layouts.master')

@section('title', 'Stock Adjustments')

@section('content')
<div class="page-header">
    <div class="add-item flex items-center justify-between flex-wrap">
        <div class="page-title">
            <h4>Stock Adjustments</h4>
            <h6>Manage stock adjustments</h6>
        </div>
        <div class="page-btn">
            <a href="{{ route('stock-adjustment.create') }}" class="btn bg-primary border border-primary text-white text-center hover:bg-primary-hover btn-md">
                <i class="ti ti-circle-plus me-1"></i>New Adjustment
            </a>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert bg-success-transparent text-success mb-4 p-3 rounded">
    {{ session('success') }}
</div>
@endif

<div class="card card-table">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Reference #</th>
                        <th>Date</th>
                        <th>Product</th>
                        <th>Type</th>
                        <th>Quantity</th>
                        <th>Reason</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($adjustments as $adjustment)
                    <tr>
                        <td class="font-medium">{{ $adjustment->reference_number }}</td>
                        <td>{{ $adjustment->date->format('M d, Y') }}</td>
                        <td>{{ $adjustment->product->name ?? 'N/A' }}</td>
                        <td>
                            @if($adjustment->adjustment_type === 'addition')
                                <span class="badge bg-success">
                                    <i class="ti ti-plus me-1"></i>Addition
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    <i class="ti ti-minus me-1"></i>Subtraction
                                </span>
                            @endif
                        </td>
                        <td>
                            <span class="{{ $adjustment->adjustment_type === 'addition' ? 'text-success' : 'text-danger' }}">
                                {{ $adjustment->adjustment_type === 'addition' ? '+' : '-' }}{{ $adjustment->quantity }}
                            </span>
                        </td>
                        <td>{{ $adjustment->reason ?? '-' }}</td>
                        <td class="text-end">
                            <form action="{{ route('stock-adjustment.destroy', $adjustment) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure? This will reverse the stock adjustment.')">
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
                        <td colspan="7" class="text-center py-4 text-gray-500">
                            No stock adjustments found. <a href="{{ route('stock-adjustment.create') }}" class="text-primary">Create your first adjustment</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $adjustments->links() }}
        </div>
    </div>
</div>
@endsection
