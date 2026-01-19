@extends('layouts.master')
@section('title', 'Employees')
@section('content')
<div class="page-header"><div class="page-title"><h4>Employees</h4><h6>Manage your staff</h6></div>
<div class="page-btn"><a href="#" class="btn btn-primary"><i data-feather="plus-circle" class="me-2"></i>Add Employee</a></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Employee</th><th>Email</th><th>Department</th><th>Designation</th><th>Phone</th><th>Status</th><th>Action</th></tr></thead>
<tbody>
<tr><td><div class="d-flex align-items-center"><img src="{{ asset('assets/img/users/user-01.jpg') }}" class="w-10 h-10 rounded-full me-2"><div><strong>John Smith</strong><br><small class="text-muted">EMP001</small></div></div></td><td>john@company.com</td><td>Sales</td><td>Sales Manager</td><td>+1 234-0001</td><td><span class="badge bg-success">Active</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
<tr><td><div class="d-flex align-items-center"><img src="{{ asset('assets/img/users/user-02.jpg') }}" class="w-10 h-10 rounded-full me-2"><div><strong>Sarah Johnson</strong><br><small class="text-muted">EMP002</small></div></div></td><td>sarah@company.com</td><td>Finance</td><td>Accountant</td><td>+1 234-0002</td><td><span class="badge bg-success">Active</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
</tbody></table></div></div></div>
@endsection
