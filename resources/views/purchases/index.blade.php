@extends('layouts.master')

@section('title', 'Purchases')

@section('content')
<div class="page-header">
    <div class="add-item d-flex">
        <div class="page-title">
            <h4>Purchase List</h4>
            <h6>Manage your purchase orders</h6>
        </div>
    </div>
    <div class="page-btn">
        <a href="javascript:void(0);" class="btn btn-primary">
            <i data-feather="plus-circle" class="me-2"></i>Add Purchase
        </a>
    </div>
</div>

<div class="card table-list-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table datanew">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Date</th>
                        <th>Supplier</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><a href="#" class="text-primary">PUR-001</a></td>
                        <td>2026-01-19</td>
                        <td>Apple Distributors</td>
                        <td class="font-bold">$45,000.00</td>
                        <td><span class="badge bg-success">Received</span></td>
                        <td><a class="p-2" href="#"><i data-feather="eye"></i></a></td>
                    </tr>
                    <tr>
                        <td><a href="#" class="text-primary">PUR-002</a></td>
                        <td>2026-01-18</td>
                        <td>Samsung Electronics</td>
                        <td class="font-bold">$38,500.00</td>
                        <td><span class="badge bg-warning">Partial</span></td>
                        <td><a class="p-2" href="#"><i data-feather="eye"></i></a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
