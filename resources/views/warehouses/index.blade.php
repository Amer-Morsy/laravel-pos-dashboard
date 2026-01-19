@extends('layouts.master')

@section('title', 'Warehouses')

@section('content')
<div class="page-header">
    <div class="add-item flex items-center justify-between flex-wrap">
        <div class="page-title">
            <h4>Warehouses</h4>
            <h6>Manage your warehouses and stores</h6>
        </div>
        <div class="page-btn">
            <a href="{{ route('warehouses.create') }}" class="btn bg-primary border border-primary text-white text-center hover:bg-primary-hover btn-md">
                <i class="ti ti-circle-plus me-1"></i>Add Warehouse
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
                        <th>Code</th>
                        <th>Phone</th>
                        <th>City</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($warehouses as $warehouse)
                    <tr>
                        <td>
                            <div class="flex items-center">
                                <span class="w-8 h-8 rounded-full bg-info-transparent text-info flex items-center justify-center me-2">
                                    <i class="ti ti-archive"></i>
                                </span>
                                {{ $warehouse->name }}
                            </div>
                        </td>
                        <td>{{ $warehouse->code ?? '-' }}</td>
                        <td>{{ $warehouse->phone ?? '-' }}</td>
                        <td>{{ $warehouse->city ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $warehouse->status ? 'bg-success' : 'bg-danger' }}">
                                {{ $warehouse->status ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('warehouses.edit', $warehouse) }}" class="btn btn-sm bg-primary-transparent text-primary me-1">
                                <i class="ti ti-edit"></i>
                            </a>
                            <form action="{{ route('warehouses.destroy', $warehouse) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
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
                        <td colspan="6" class="text-center py-4 text-gray-500">
                            No warehouses found. <a href="{{ route('warehouses.create') }}" class="text-primary">Add your first warehouse</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $warehouses->links() }}
        </div>
    </div>
</div>
@endsection
