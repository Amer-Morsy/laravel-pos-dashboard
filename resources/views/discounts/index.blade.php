@extends('layouts.master')

@section('title', 'Discounts')

@section('content')
<div class="page-header">
    <div class="add-item d-flex">
        <div class="page-title">
            <h4>Product Discounts</h4>
            <h6>Manage individual product discounts</h6>
        </div>
    </div>
    <div class="page-btn">
        <a href="javascript:void(0);" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-discount">
            <i data-feather="plus-circle" class="me-2"></i>Add Discount
        </a>
    </div>
</div>

<div class="card table-list-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table datanew">
                <thead>
                    <tr>
                        <th class="no-sort"><label class="checkboxs"><input type="checkbox"><span class="checkmarks"></span></label></th>
                        <th>Product</th>
                        <th>Original Price</th>
                        <th>Discount</th>
                        <th>Final Price</th>
                        <th>Valid Until</th>
                        <th>Status</th>
                        <th class="no-sort">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach([
                        ['Apple iPhone 14', 999, '10%', 899.10, '2026-02-28', 'Active'],
                        ['Samsung Galaxy S23', 849, '$100', 749.00, '2026-01-31', 'Active'],
                        ['MacBook Pro 16"', 2499, '5%', 2374.05, '2026-03-15', 'Active'],
                        ['Sony WH-1000XM5', 399, '15%', 339.15, '2026-01-25', 'Active'],
                        ['Nike Air Max', 180, '$30', 150.00, '2026-01-20', 'Expiring Soon'],
                    ] as $discount)
                    <tr>
                        <td><label class="checkboxs"><input type="checkbox"><span class="checkmarks"></span></label></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('assets/img/products/product' . rand(1,10) . '.jpg') }}" alt="Product" class="w-10 h-10 rounded me-2">
                                <span>{{ $discount[0] }}</span>
                            </div>
                        </td>
                        <td class="text-muted"><del>${{ number_format($discount[1], 2) }}</del></td>
                        <td class="font-bold text-danger">-{{ $discount[2] }}</td>
                        <td class="font-bold text-success">${{ number_format($discount[3], 2) }}</td>
                        <td>{{ $discount[4] }}</td>
                        <td>
                            @if($discount[5] === 'Active')
                                <span class="badge bg-success">{{ $discount[5] }}</span>
                            @else
                                <span class="badge bg-warning">{{ $discount[5] }}</span>
                            @endif
                        </td>
                        <td class="action-table-data">
                            <div class="edit-delete-action">
                                <a class="me-2 p-2" href="javascript:void(0);"><i data-feather="edit"></i></a>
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
