@extends('layouts.master')
@section('title', 'Stores')
@section('content')
<div class="page-header"><div class="page-title"><h4>Stores</h4><h6>Manage store locations</h6></div>
<div class="page-btn"><a href="#" class="btn btn-primary"><i data-feather="plus-circle" class="me-2"></i>Add Store</a></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Store Name</th><th>Manager</th><th>Phone</th><th>Address</th><th>Status</th><th>Action</th></tr></thead>
<tbody>
<tr><td><strong>Main Store</strong></td><td>John Manager</td><td>+1 234-567-0001</td><td>100 Business Blvd</td><td><span class="badge bg-success">Active</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
<tr><td><strong>Downtown Branch</strong></td><td>Sarah Lead</td><td>+1 234-567-0002</td><td>200 Center St</td><td><span class="badge bg-success">Active</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
<tr><td><strong>Mall Outlet</strong></td><td>Mike Retail</td><td>+1 234-567-0003</td><td>Mall Plaza #45</td><td><span class="badge bg-warning">Maintenance</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
</tbody></table></div></div></div>
@endsection
