@extends('layouts.master')
@section('title', 'Bank Accounts')
@section('content')
<div class="page-header"><div class="page-title"><h4>Bank Accounts</h4><h6>Manage bank accounts</h6></div>
<div class="page-btn"><a href="#" class="btn btn-primary"><i data-feather="plus-circle" class="me-2"></i>Add Account</a></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Bank Name</th><th>Account Number</th><th>Account Holder</th><th>Balance</th><th>Status</th><th>Action</th></tr></thead>
<tbody>
<tr><td>Chase Bank</td><td>****4532</td><td>ABC Corp</td><td class="font-bold text-success">$125,000</td><td><span class="badge bg-success">Active</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
<tr><td>Bank of America</td><td>****8921</td><td>ABC Corp</td><td class="font-bold text-success">$45,600</td><td><span class="badge bg-success">Active</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
</tbody></table></div></div></div>
@endsection
