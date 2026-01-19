@extends('layouts.master')
@section('title', 'Expense Report')
@section('content')
<div class="page-header"><div class="page-title"><h4>Expense Report</h4></div></div>
<div class="row mb-4">
<div class="col-lg-4"><div class="card bg-danger-transparent"><div class="card-body text-center"><h5>$45,000</h5><p>Total Expenses</p></div></div></div>
</div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Category</th><th>Transactions</th><th>Amount</th></tr></thead>
<tbody>
<tr><td>Salary</td><td>12</td><td class="font-bold">$25,000</td></tr>
<tr><td>Rent</td><td>1</td><td class="font-bold">$5,000</td></tr>
<tr><td>Utilities</td><td>8</td><td class="font-bold">$2,500</td></tr>
</tbody></table></div></div></div>
@endsection
