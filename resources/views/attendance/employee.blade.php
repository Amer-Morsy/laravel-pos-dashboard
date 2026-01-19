@extends('layouts.master')
@section('title', 'Employee Attendance')
@section('content')
<div class="page-header"><div class="page-title"><h4>Employee Attendance</h4></div></div>
<div class="card"><div class="card-body">
<div class="row mb-3"><div class="col-md-3"><input type="month" class="form-control" value="2026-01"></div><div class="col-md-2"><button class="btn btn-primary">Filter</button></div></div>
<div class="table-responsive"><table class="table datanew">
<thead><tr><th>Employee</th><th>Date</th><th>Check In</th><th>Check Out</th><th>Hours</th><th>Status</th></tr></thead>
<tbody>
<tr><td>John Smith</td><td>2026-01-19</td><td>08:00 AM</td><td>05:00 PM</td><td>8h 00m</td><td><span class="badge bg-success">Present</span></td></tr>
<tr><td>Sarah Johnson</td><td>2026-01-19</td><td>08:15 AM</td><td>05:30 PM</td><td>8h 15m</td><td><span class="badge bg-warning">Late</span></td></tr>
<tr><td>Mike Brown</td><td>2026-01-19</td><td>-</td><td>-</td><td>-</td><td><span class="badge bg-danger">Absent</span></td></tr>
</tbody></table></div>
</div></div>
@endsection
