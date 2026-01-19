@extends('layouts.master')
@section('title', 'Supplier Report')
@section('content')
<div class="page-header"><div class="page-title"><h4>Supplier Report</h4></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Supplier</th><th>Purchases</th><th>Total Amount</th><th>Returns</th><th>Net</th></tr></thead>
<tbody>
<tr><td>Apple Inc</td><td>25</td><td>$250,000</td><td>$5,000</td><td class="font-bold">$245,000</td></tr>
<tr><td>Samsung</td><td>18</td><td>$180,000</td><td>$2,500</td><td class="font-bold">$177,500</td></tr>
</tbody></table></div></div></div>
@endsection
