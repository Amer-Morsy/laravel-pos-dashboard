@extends('layouts.master')
@section('title', 'Purchase Returns')
@section('content')
<div class="page-header">
    <div class="page-title"><h4>Purchase Returns</h4><h6>Manage purchase returns</h6></div>
    <div class="page-btn"><a href="#" class="btn btn-primary"><i data-feather="plus-circle" class="me-2"></i>Add Return</a></div>
</div>
<div class="card"><div class="card-body">
    <div class="table-responsive"><table class="table datanew">
        <thead><tr><th>Return ID</th><th>Purchase</th><th>Supplier</th><th>Amount</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
            <tr><td>PR-001</td><td>PUR-001</td><td>Apple Inc</td><td>$2,500</td><td><span class="badge bg-success">Approved</span></td><td><a href="#"><i data-feather="eye"></i></a></td></tr>
        </tbody>
    </table></div>
</div></div>
@endsection
