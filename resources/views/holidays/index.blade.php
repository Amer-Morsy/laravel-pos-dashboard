@extends('layouts.master')
@section('title', 'Holidays')
@section('content')
<div class="page-header"><div class="page-title"><h4>Holidays</h4></div>
<div class="page-btn"><a href="#" class="btn btn-primary"><i data-feather="plus-circle" class="me-2"></i>Add Holiday</a></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Holiday</th><th>Date</th><th>Day</th><th>Type</th><th>Action</th></tr></thead>
<tbody>
<tr><td>New Year's Day</td><td>Jan 01, 2026</td><td>Thursday</td><td><span class="badge bg-success">Public</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
<tr><td>Independence Day</td><td>Jul 04, 2026</td><td>Saturday</td><td><span class="badge bg-success">Public</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
<tr><td>Christmas</td><td>Dec 25, 2026</td><td>Friday</td><td><span class="badge bg-success">Public</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
</tbody></table></div></div></div>
@endsection
