@extends('layouts.master')
@section('title', 'Designations')
@section('content')
<div class="page-header"><div class="page-title"><h4>Designations</h4></div>
<div class="page-btn"><a href="#" class="btn btn-primary"><i data-feather="plus-circle" class="me-2"></i>Add</a></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Designation</th><th>Department</th><th>Employees</th><th>Action</th></tr></thead>
<tbody>
<tr><td>Sales Manager</td><td>Sales</td><td>2</td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
<tr><td>Sales Executive</td><td>Sales</td><td>10</td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
<tr><td>Accountant</td><td>Finance</td><td>3</td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
<tr><td>Developer</td><td>IT</td><td>5</td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
</tbody></table></div></div></div>
@endsection
