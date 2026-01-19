@extends('layouts.master')
@section('title', 'Delete Account Requests')
@section('content')
<div class="page-header"><div class="page-title"><h4>Delete Account Requests</h4></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>User</th><th>Email</th><th>Request Date</th><th>Reason</th><th>Status</th><th>Action</th></tr></thead>
<tbody>
<tr><td>John Doe</td><td>john@example.com</td><td>Jan 18, 2026</td><td>No longer using service</td><td><span class="badge bg-warning">Pending</span></td><td><button class="btn btn-sm btn-success me-1">Approve</button><button class="btn btn-sm btn-danger">Reject</button></td></tr>
</tbody></table></div></div></div>
@endsection
