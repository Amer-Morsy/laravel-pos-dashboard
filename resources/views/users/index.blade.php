@extends('layouts.master')
@section('title', 'Users')
@section('content')
<div class="page-header"><div class="page-title"><h4>Users</h4><h6>Manage system users</h6></div>
<div class="page-btn"><a href="#" class="btn btn-primary"><i data-feather="plus-circle" class="me-2"></i>Add User</a></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>User</th><th>Email</th><th>Role</th><th>Last Login</th><th>Status</th><th>Action</th></tr></thead>
<tbody>
<tr><td><div class="d-flex align-items-center"><img src="{{ asset('assets/img/users/user-01.jpg') }}" class="w-10 h-10 rounded-full me-2">Admin User</div></td><td>admin@example.com</td><td><span class="badge bg-danger">Super Admin</span></td><td>Jan 19, 2026</td><td><span class="badge bg-success">Active</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
<tr><td><div class="d-flex align-items-center"><img src="{{ asset('assets/img/users/user-02.jpg') }}" class="w-10 h-10 rounded-full me-2">John Manager</div></td><td>john@example.com</td><td><span class="badge bg-primary">Manager</span></td><td>Jan 19, 2026</td><td><span class="badge bg-success">Active</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
<tr><td><div class="d-flex align-items-center"><img src="{{ asset('assets/img/users/user-03.jpg') }}" class="w-10 h-10 rounded-full me-2">Sarah Cashier</div></td><td>sarah@example.com</td><td><span class="badge bg-info">Cashier</span></td><td>Jan 18, 2026</td><td><span class="badge bg-success">Active</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
</tbody></table></div></div></div>
@endsection
