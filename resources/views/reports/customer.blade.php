@extends('layouts.master')
@section('title', 'Customer Report')
@section('content')
<div class="page-header"><div class="page-title"><h4>Customer Report</h4></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Customer</th><th>Orders</th><th>Total Spent</th><th>Returns</th><th>Net</th></tr></thead>
<tbody>
<tr><td>John Doe</td><td>45</td><td>$15,500</td><td>$500</td><td class="font-bold text-success">$15,000</td></tr>
<tr><td>Jane Smith</td><td>32</td><td>$28,000</td><td>$0</td><td class="font-bold text-success">$28,000</td></tr>
</tbody></table></div></div></div>
@endsection
