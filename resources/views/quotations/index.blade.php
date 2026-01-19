@extends('layouts.master')

@section('title', 'Quotations')

@section('content')
<div class="page-header">
    <div class="add-item d-flex">
        <div class="page-title">
            <h4>Quotation List</h4>
            <h6>Manage your price quotations</h6>
        </div>
    </div>
    <div class="page-btn">
        <a href="javascript:void(0);" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-quotation">
            <i data-feather="plus-circle" class="me-2"></i>Create Quotation
        </a>
    </div>
</div>

<div class="card table-list-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table datanew">
                <thead>
                    <tr>
                        <th class="no-sort"><label class="checkboxs"><input type="checkbox" id="select-all"><span class="checkmarks"></span></label></th>
                        <th>Quotation ID</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Products</th>
                        <th>Amount</th>
                        <th>Valid Until</th>
                        <th>Status</th>
                        <th class="no-sort">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach([
                        ['QT-001', '2026-01-19', 'ABC Corporation', 8, 15890.00, '2026-02-19', 'Pending'],
                        ['QT-002', '2026-01-18', 'XYZ Ltd', 5, 8450.00, '2026-02-18', 'Sent'],
                        ['QT-003', '2026-01-17', 'Tech Solutions', 12, 24500.00, '2026-02-17', 'Accepted'],
                        ['QT-004', '2026-01-16', 'Global Inc', 3, 3200.00, '2026-02-16', 'Rejected'],
                        ['QT-005', '2026-01-15', 'Smart Systems', 6, 9800.00, '2026-02-15', 'Expired'],
                    ] as $quote)
                    <tr>
                        <td><label class="checkboxs"><input type="checkbox"><span class="checkmarks"></span></label></td>
                        <td><a href="#" class="text-primary font-bold">{{ $quote[0] }}</a></td>
                        <td>{{ $quote[1] }}</td>
                        <td>{{ $quote[2] }}</td>
                        <td>{{ $quote[3] }} items</td>
                        <td class="font-bold">${{ number_format($quote[4], 2) }}</td>
                        <td>{{ $quote[5] }}</td>
                        <td>
                            @if($quote[6] === 'Accepted')
                                <span class="badge bg-success">{{ $quote[6] }}</span>
                            @elseif($quote[6] === 'Pending')
                                <span class="badge bg-warning">{{ $quote[6] }}</span>
                            @elseif($quote[6] === 'Sent')
                                <span class="badge bg-info">{{ $quote[6] }}</span>
                            @elseif($quote[6] === 'Rejected')
                                <span class="badge bg-danger">{{ $quote[6] }}</span>
                            @else
                                <span class="badge bg-secondary">{{ $quote[6] }}</span>
                            @endif
                        </td>
                        <td class="action-table-data">
                            <div class="edit-delete-action">
                                <a class="me-2 p-2" href="javascript:void(0);" title="View"><i data-feather="eye"></i></a>
                                <a class="me-2 p-2" href="javascript:void(0);" title="Edit"><i data-feather="edit"></i></a>
                                <a class="me-2 p-2" href="javascript:void(0);" title="Convert to Invoice"><i data-feather="file-text"></i></a>
                                <a class="confirm-text p-2" href="javascript:void(0);"><i data-feather="trash-2"></i></a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
