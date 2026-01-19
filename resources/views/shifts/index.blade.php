@extends('layouts.master')
@section('title', 'Shifts')
@section('content')
<div class="page-header"><div class="page-title"><h4>Shifts</h4></div>
<div class="page-btn"><a href="#" class="btn btn-primary"><i data-feather="plus-circle" class="me-2"></i>Add Shift</a></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Shift Name</th><th>Start Time</th><th>End Time</th><th>Break</th><th>Employees</th><th>Action</th></tr></thead>
<tbody>
<tr><td>Morning</td><td>08:00 AM</td><td>04:00 PM</td><td>1 hour</td><td>15</td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
<tr><td>Evening</td><td>04:00 PM</td><td>12:00 AM</td><td>1 hour</td><td>10</td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
<tr><td>Night</td><td>12:00 AM</td><td>08:00 AM</td><td>1 hour</td><td>5</td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
</tbody></table></div></div></div>
@endsection
