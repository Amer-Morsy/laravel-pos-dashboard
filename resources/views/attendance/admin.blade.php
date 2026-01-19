@extends('layouts.master')
@section('title', 'Admin Attendance')
@section('content')
<div class="page-header"><div class="page-title"><h4>Admin Attendance</h4></div>
<div class="page-btn"><a href="#" class="btn btn-primary"><i data-feather="plus-circle" class="me-2"></i>Mark Attendance</a></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Employee</th><th>Department</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
<tbody>
<tr><td>John Smith</td><td>Sales</td><td>2026-01-19</td><td><span class="badge bg-success">Present</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
<tr><td>Sarah Johnson</td><td>Finance</td><td>2026-01-19</td><td><span class="badge bg-warning">Late</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
</tbody></table></div></div></div>
@endsection
