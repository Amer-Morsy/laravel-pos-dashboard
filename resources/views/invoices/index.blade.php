@extends('layouts.master')

@section('title', 'Invoices')

@section('content')
<div class="page-header">
    <div class="add-item flex items-center justify-between flex-wrap">
        <div class="page-title">
            <h4>Invoices</h4>
            <h6>Manage your invoices</h6>
        </div>
        <div class="page-btn">
            <a href="{{ route('invoices.create') }}" class="btn bg-primary border border-primary text-white text-center hover:bg-primary-hover btn-md">
                <i class="ti ti-circle-plus me-1"></i>Create Invoice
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
                        <th>Invoice #</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Due Date</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                    <tr>
                        <td>
                            <a href="{{ route('invoices.show', $invoice) }}" class="text-primary font-medium">
                                {{ $invoice->invoice_number }}
                            </a>
                        </td>
                        <td>{{ $invoice->customer->name ?? 'Walk-in Customer' }}</td>
                        <td>{{ $invoice->date->format('M d, Y') }}</td>
                        <td>{{ $invoice->due_date?->format('M d, Y') ?? '-' }}</td>
                        <td class="font-medium">${{ number_format($invoice->total, 2) }}</td>
                        <td>
                            @php
                                $statusColors = [
                                    'draft' => 'bg-secondary',
                                    'sent' => 'bg-info',
                                    'paid' => 'bg-success',
                                    'overdue' => 'bg-warning',
                                    'cancelled' => 'bg-danger',
                                ];
                            @endphp
                            <span class="badge {{ $statusColors[$invoice->status] ?? 'bg-secondary' }}">
                                {{ ucfirst($invoice->status) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-sm bg-info-transparent text-info me-1">
                                <i class="ti ti-eye"></i>
                            </a>
                            <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-sm bg-primary-transparent text-primary me-1">
                                <i class="ti ti-edit"></i>
                            </a>
                            <form action="{{ route('invoices.destroy', $invoice) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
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
                            No invoices found. <a href="{{ route('invoices.create') }}" class="text-primary">Create your first invoice</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $invoices->links() }}
        </div>
    </div>
</div>
@endsection
