@extends('layouts.master')

@section('title', 'Customers')

@section('content')
<div class="page-header">
    <div class="add-item flex items-center justify-between flex-wrap">
        <div class="page-title">
            <h4>Customers</h4>
            <h6>Manage your customers</h6>
        </div>
        <div class="page-btn">
            <a href="{{ route('customers.create') }}" class="btn bg-primary border border-primary text-white text-center hover:bg-primary-hover btn-md">
                <i class="ti ti-circle-plus me-1"></i>Add New Customer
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
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>City</th>
                        <th>Orders</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                    <tr>
                        <td>
                            <div class="flex items-center">
                                <span class="w-8 h-8 rounded-full bg-primary-transparent text-primary flex items-center justify-center me-2">
                                    {{ strtoupper(substr($customer->name, 0, 1)) }}
                                </span>
                                {{ $customer->name }}
                            </div>
                        </td>
                        <td>{{ $customer->email ?? '-' }}</td>
                        <td>{{ $customer->phone ?? '-' }}</td>
                        <td>{{ $customer->city ?? '-' }}</td>
                        <td>{{ $customer->orders_count }}</td>
                        <td>
                            <span class="badge {{ $customer->status === 'active' ? 'bg-success' : 'bg-danger' }}">
                                {{ ucfirst($customer->status) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm bg-primary-transparent text-primary me-1">
                                <i class="ti ti-edit"></i>
                            </a>
                            <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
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
                            No customers found. <a href="{{ route('customers.create') }}" class="text-primary">Add your first customer</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $customers->links() }}
        </div>
    </div>
</div>
@endsection
