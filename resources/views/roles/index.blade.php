@extends('layouts.master')
@section('title', 'Roles & Permissions')
@section('content')
<div class="page-header"><div class="page-title"><h4>Roles & Permissions</h4></div>
<div class="page-btn"><a href="#" class="btn btn-primary"><i data-feather="plus-circle" class="me-2"></i>Add Role</a></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Role</th><th>Users</th><th>Permissions</th><th>Action</th></tr></thead>
<tbody>
<tr><td><span class="badge bg-danger">Super Admin</span></td><td>1</td><td>All Permissions</td><td><a href="#"><i data-feather="eye"></i></a></td></tr>
<tr><td><span class="badge bg-primary">Manager</span></td><td>3</td><td>Sales, Reports, Inventory</td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
<tr><td><span class="badge bg-info">Cashier</span></td><td>8</td><td>POS, Sales</td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
<tr><td><span class="badge bg-warning">Accountant</span></td><td>2</td><td>Finance, Reports</td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
</tbody></table></div></div></div>
@endsection
