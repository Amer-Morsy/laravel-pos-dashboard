@extends('layouts.master')
@section('title', 'Expense Categories')
@section('content')
<div class="page-header">
    <div class="page-title"><h4>Expense Categories</h4><h6>Manage expense categories</h6></div>
    <div class="page-btn"><a href="#" class="btn btn-primary"><i data-feather="plus-circle" class="me-2"></i>Add Category</a></div>
</div>
<div class="card"><div class="card-body">
    <div class="table-responsive"><table class="table datanew">
        <thead><tr><th>Category</th><th>Description</th><th>Expenses</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
            <tr><td>Utilities</td><td>Electricity, Water, Gas</td><td>45</td><td><span class="badge bg-success">Active</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
            <tr><td>Rent</td><td>Office and store rent</td><td>12</td><td><span class="badge bg-success">Active</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
            <tr><td>Salary</td><td>Employee salaries</td><td>24</td><td><span class="badge bg-success">Active</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
        </tbody>
    </table></div>
</div></div>
@endsection
