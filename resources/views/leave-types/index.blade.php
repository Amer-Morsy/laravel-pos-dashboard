@extends('layouts.master')
@section('title', 'Leave Types')
@section('content')
<div class="page-header"><div class="page-title"><h4>Leave Types</h4></div>
<div class="page-btn"><a href="#" class="btn btn-primary"><i data-feather="plus-circle" class="me-2"></i>Add</a></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Leave Type</th><th>Days/Year</th><th>Description</th><th>Action</th></tr></thead>
<tbody>
<tr><td>Annual Leave</td><td>21</td><td>Paid vacation days</td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
<tr><td>Sick Leave</td><td>10</td><td>Medical leave</td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
<tr><td>Personal Leave</td><td>5</td><td>Personal matters</td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
</tbody></table></div></div></div>
@endsection
