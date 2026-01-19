@extends('layouts.master')
@section('title', 'Sold Stock Report')
@section('content')
<div class="page-header"><div class="page-title"><h4>Sold Stock Report</h4></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Product</th><th>Qty Sold</th><th>Revenue</th><th>Cost</th><th>Profit</th></tr></thead>
<tbody>
<tr><td>iPhone 14</td><td>1,250</td><td>$1,248,750</td><td>$999,000</td><td class="text-success font-bold">$249,750</td></tr>
<tr><td>MacBook Pro</td><td>850</td><td>$2,039,150</td><td>$1,700,000</td><td class="text-success font-bold">$339,150</td></tr>
</tbody></table></div></div></div>
@endsection
