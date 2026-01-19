@extends('layouts.master')
@section('title', 'Customer Due Report')
@section('content')
<div class="page-header"><div class="page-title"><h4>Customer Due Report</h4></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Customer</th><th>Orders</th><th>Total</th><th>Paid</th><th>Due</th></tr></thead>
<tbody>
<tr><td>Mike Corp</td><td>5</td><td>$12,000</td><td>$8,000</td><td class="text-danger font-bold">$4,000</td></tr>
<tr><td>Tech Solutions</td><td>8</td><td>$25,000</td><td>$20,000</td><td class="text-danger font-bold">$5,000</td></tr>
</tbody></table></div></div></div>
@endsection
