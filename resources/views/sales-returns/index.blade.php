@extends('layouts.master')

@section('title', 'Sales Returns')

@section('content')
<div class="page-header">
    <div class="add-item flex items-center justify-between flex-wrap">
        <div class="page-title">
            <h4>Sales Returns</h4>
            <h6>Manage product returns</h6>
        </div>
        <div class="page-btn">
            <a href="{{ route('sales-returns.create') }}" class="btn bg-primary border border-primary text-white text-center hover:bg-primary-hover btn-md">
                <i class="ti ti-circle-plus me-1"></i>New Return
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
                        <th>Return #</th>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($returns as $return)
                    <tr>
                        <td class="font-medium">{{ $return->return_number }}</td>
                        <td>{{ $return->order ? '#' . $return->order->id : '-' }}</td>
                        <td>{{ $return->customer->name ?? 'Walk-in Customer' }}</td>
                        <td>{{ $return->date->format('M d, Y') }}</td>
                        <td>${{ number_format($return->total, 2) }}</td>
                        <td>
                            @php
                                $statusColors = [
                                    'pending' => 'bg-warning',
                                    'approved' => 'bg-info',
                                    'rejected' => 'bg-danger',
                                    'completed' => 'bg-success',
                                ];
                            @endphp
                            <span class="badge {{ $statusColors[$return->status] ?? 'bg-secondary' }}">
                                {{ ucfirst($return->status) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('sales-returns.edit', $return) }}" class="btn btn-sm bg-primary-transparent text-primary me-1">
                                <i class="ti ti-edit"></i>
                            </a>
                            <form action="{{ route('sales-returns.destroy', $return) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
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
                            No sales returns found. <a href="{{ route('sales-returns.create') }}" class="text-primary">Create your first return</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $returns->links() }}
        </div>
    </div>
</div>
@endsection
