@extends('layouts.master')
@section('title', 'Expenses')
@section('content')
<div class="page-header">
    <div class="page-title"><h4>Expenses</h4><h6>Manage your expenses</h6></div>
    <div class="page-btn"><a href="#" class="btn btn-primary"><i data-feather="plus-circle" class="me-2"></i>Add Expense</a></div>
</div>
<div class="card"><div class="card-body">
    <div class="table-responsive"><table class="table datanew">
        <thead><tr><th>Date</th><th>Category</th><th>Description</th><th>Amount</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
            <tr><td>2026-01-19</td><td>Utilities</td><td>Electricity Bill</td><td>$450</td><td><span class="badge bg-success">Paid</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
            <tr><td>2026-01-18</td><td>Rent</td><td>Office Rent</td><td>$2,500</td><td><span class="badge bg-success">Paid</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
            <tr><td>2026-01-17</td><td>Salary</td><td>Staff Salaries</td><td>$15,000</td><td><span class="badge bg-warning">Pending</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
        </tbody>
    </table></div>
</div></div>
@endsection
