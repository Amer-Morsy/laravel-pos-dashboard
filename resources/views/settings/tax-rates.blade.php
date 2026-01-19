@extends('layouts.master')
@section('title', 'Tax Rates')
@section('content')
<div class="page-header"><div class="page-title"><h4>Tax Rates</h4></div>
<div class="page-btn"><a href="#" class="btn btn-primary"><i data-feather="plus-circle" class="me-2"></i>Add Tax</a></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Tax Name</th><th>Rate</th><th>Type</th><th>Status</th><th>Action</th></tr></thead>
<tbody>
<tr><td>VAT</td><td>15%</td><td>Percentage</td><td><span class="badge bg-success">Active</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
<tr><td>Service Tax</td><td>5%</td><td>Percentage</td><td><span class="badge bg-success">Active</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
<tr><td>Import Duty</td><td>10%</td><td>Percentage</td><td><span class="badge bg-warning">Inactive</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
</tbody></table></div></div></div>
@endsection
