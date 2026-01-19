@extends('layouts.master')
@section('title', 'Employee Salary')
@section('content')
<div class="page-header"><div class="page-title"><h4>Employee Salary</h4></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Employee</th><th>Department</th><th>Basic Salary</th><th>Allowances</th><th>Deductions</th><th>Net Salary</th><th>Action</th></tr></thead>
<tbody>
<tr><td>John Smith</td><td>Sales</td><td>$4,000</td><td>$500</td><td>$300</td><td class="font-bold text-success">$4,200</td><td><a href="#"><i data-feather="eye"></i></a></td></tr>
<tr><td>Sarah Johnson</td><td>Finance</td><td>$3,500</td><td>$400</td><td>$250</td><td class="font-bold text-success">$3,650</td><td><a href="#"><i data-feather="eye"></i></a></td></tr>
</tbody></table></div></div></div>
@endsection
