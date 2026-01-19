@extends('layouts.master')
@section('title', 'Income')
@section('content')
<div class="page-header"><div class="page-title"><h4>Income</h4><h6>Manage income records</h6></div>
<div class="page-btn"><a href="#" class="btn btn-primary"><i data-feather="plus-circle" class="me-2"></i>Add Income</a></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Date</th><th>Category</th><th>Description</th><th>Amount</th><th>Action</th></tr></thead>
<tbody>
<tr><td>2026-01-19</td><td>Sales</td><td>Daily Sales Revenue</td><td class="text-success">$12,500</td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
<tr><td>2026-01-18</td><td>Investment</td><td>Return on Investment</td><td class="text-success">$3,200</td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
</tbody></table></div></div></div>
@endsection
