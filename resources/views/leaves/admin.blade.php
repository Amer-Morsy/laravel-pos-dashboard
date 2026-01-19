@extends('layouts.master')
@section('title', 'Admin Leaves')
@section('content')
<div class="page-header"><div class="page-title"><h4>Leave Management</h4></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Employee</th><th>Leave Type</th><th>From</th><th>To</th><th>Days</th><th>Reason</th><th>Status</th><th>Action</th></tr></thead>
<tbody>
<tr><td>John Smith</td><td>Annual</td><td>Jan 25</td><td>Jan 27</td><td>3</td><td>Family vacation</td><td><span class="badge bg-warning">Pending</span></td><td><button class="btn btn-sm btn-success me-1">Approve</button><button class="btn btn-sm btn-danger">Reject</button></td></tr>
<tr><td>Sarah Johnson</td><td>Sick</td><td>Jan 20</td><td>Jan 20</td><td>1</td><td>Medical appointment</td><td><span class="badge bg-success">Approved</span></td><td><a href="#"><i data-feather="eye"></i></a></td></tr>
</tbody></table></div></div></div>
@endsection
