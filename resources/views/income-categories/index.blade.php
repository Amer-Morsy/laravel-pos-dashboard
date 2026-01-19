@extends('layouts.master')
@section('title', 'Income Categories')
@section('content')
<div class="page-header"><div class="page-title"><h4>Income Categories</h4></div>
<div class="page-btn"><a href="#" class="btn btn-primary"><i data-feather="plus-circle" class="me-2"></i>Add</a></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Category</th><th>Description</th><th>Records</th><th>Action</th></tr></thead>
<tbody>
<tr><td>Sales</td><td>Revenue from sales</td><td>156</td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
<tr><td>Investment</td><td>Investment returns</td><td>12</td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
</tbody></table></div></div></div>
@endsection
