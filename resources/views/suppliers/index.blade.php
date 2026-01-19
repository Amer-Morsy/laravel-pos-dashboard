@extends('layouts.master')

@section('title', 'Suppliers')

@section('content')
<div class="page-header">
    <div class="add-item flex items-center justify-between flex-wrap">
        <div class="page-title">
            <h4>Suppliers</h4>
            <h6>Manage your suppliers</h6>
        </div>
        <div class="page-btn">
            <a href="{{ route('suppliers.create') }}" class="btn bg-primary border border-primary text-white text-center hover:bg-primary-hover btn-md">
                <i class="ti ti-circle-plus me-1"></i>Add New Supplier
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
                        <th>Company</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>City</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suppliers as $supplier)
                    <tr>
                        <td>
                            <div class="flex items-center">
                                <span class="w-8 h-8 rounded-full bg-secondary-transparent text-secondary flex items-center justify-center me-2">
                                    <i class="ti ti-user-dollar"></i>
                                </span>
                                {{ $supplier->name }}
                            </div>
                        </td>
                        <td>{{ $supplier->company ?? '-' }}</td>
                        <td>{{ $supplier->email ?? '-' }}</td>
                        <td>{{ $supplier->phone ?? '-' }}</td>
                        <td>{{ $supplier->city ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $supplier->status ? 'bg-success' : 'bg-danger' }}">
                                {{ $supplier->status ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-sm bg-primary-transparent text-primary me-1">
                                <i class="ti ti-edit"></i>
                            </a>
                            <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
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
                            No suppliers found. <a href="{{ route('suppliers.create') }}" class="text-primary">Add your first supplier</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $suppliers->links() }}
        </div>
    </div>
</div>
@endsection
