@extends('layouts.master')
@section('title', 'Departments')
@section('content')
<div class="page-header"><div class="page-title"><h4>Departments</h4></div>
<div class="page-btn"><a href="#" class="btn btn-primary"><i data-feather="plus-circle" class="me-2"></i>Add</a></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Department</th><th>Head</th><th>Employees</th><th>Status</th><th>Action</th></tr></thead>
<tbody>
<tr><td>Sales</td><td>John Manager</td><td>12</td><td><span class="badge bg-success">Active</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
<tr><td>Finance</td><td>Sarah Lead</td><td>5</td><td><span class="badge bg-success">Active</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
<tr><td>IT</td><td>Mike Tech</td><td>8</td><td><span class="badge bg-success">Active</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
<tr><td>HR</td><td>Emily HR</td><td>3</td><td><span class="badge bg-success">Active</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
</tbody></table></div></div></div>
@endsection
