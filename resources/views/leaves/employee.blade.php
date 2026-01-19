@extends('layouts.master')
@section('title', 'Employee Leaves')
@section('content')
<div class="page-header"><div class="page-title"><h4>My Leaves</h4></div>
<div class="page-btn"><a href="#" class="btn btn-primary"><i data-feather="plus-circle" class="me-2"></i>Apply Leave</a></div></div>
<div class="row mb-4">
<div class="col-md-3"><div class="card bg-success-transparent"><div class="card-body text-center"><h5>12</h5><p class="mb-0">Available</p></div></div></div>
<div class="col-md-3"><div class="card bg-info-transparent"><div class="card-body text-center"><h5>5</h5><p class="mb-0">Used</p></div></div></div>
<div class="col-md-3"><div class="card bg-warning-transparent"><div class="card-body text-center"><h5>2</h5><p class="mb-0">Pending</p></div></div></div>
</div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Type</th><th>From</th><th>To</th><th>Days</th><th>Status</th></tr></thead>
<tbody>
<tr><td>Annual</td><td>Jan 25</td><td>Jan 27</td><td>3</td><td><span class="badge bg-warning">Pending</span></td></tr>
<tr><td>Sick</td><td>Jan 10</td><td>Jan 11</td><td>2</td><td><span class="badge bg-success">Approved</span></td></tr>
</tbody></table></div></div></div>
@endsection
