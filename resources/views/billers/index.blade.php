@extends('layouts.master')
@section('title', 'Billers')
@section('content')
<div class="page-header"><div class="page-title"><h4>Billers</h4><h6>Manage billing staff</h6></div>
<div class="page-btn"><a href="#" class="btn btn-primary"><i data-feather="plus-circle" class="me-2"></i>Add Biller</a></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Address</th><th>Status</th><th>Action</th></tr></thead>
<tbody>
<tr><td><div class="d-flex align-items-center"><img src="{{ asset('assets/img/users/user-01.jpg') }}" class="w-8 h-8 rounded-full me-2">John Smith</div></td><td>john@example.com</td><td>+1 234-567-8901</td><td>123 Main St</td><td><span class="badge bg-success">Active</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
<tr><td><div class="d-flex align-items-center"><img src="{{ asset('assets/img/users/user-02.jpg') }}" class="w-8 h-8 rounded-full me-2">Sarah Johnson</div></td><td>sarah@example.com</td><td>+1 234-567-8902</td><td>456 Oak Ave</td><td><span class="badge bg-success">Active</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
</tbody></table></div></div></div>
@endsection
