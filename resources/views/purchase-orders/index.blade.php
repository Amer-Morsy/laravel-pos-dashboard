@extends('layouts.master')
@section('title', 'Purchase Orders')
@section('content')
<div class="page-header">
    <div class="page-title"><h4>Purchase Orders</h4><h6>Manage purchase orders</h6></div>
    <div class="page-btn"><a href="#" class="btn btn-primary"><i data-feather="plus-circle" class="me-2"></i>Add Order</a></div>
</div>
<div class="card"><div class="card-body">
    <div class="table-responsive"><table class="table datanew">
        <thead><tr><th>Order ID</th><th>Supplier</th><th>Date</th><th>Total</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
            <tr><td>PO-001</td><td>Apple Inc</td><td>2026-01-19</td><td>$25,000</td><td><span class="badge bg-info">Ordered</span></td><td><a href="#"><i data-feather="eye"></i></a></td></tr>
            <tr><td>PO-002</td><td>Samsung</td><td>2026-01-18</td><td>$18,500</td><td><span class="badge bg-success">Received</span></td><td><a href="#"><i data-feather="eye"></i></a></td></tr>
        </tbody>
    </table></div>
</div></div>
@endsection
