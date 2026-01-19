@extends('layouts.master')
@section('title', 'Product Report')
@section('content')
<div class="page-header"><div class="page-title"><h4>Product Report</h4></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Product</th><th>Category</th><th>Stock</th><th>Sold</th><th>Revenue</th></tr></thead>
<tbody>
<tr><td>iPhone 14</td><td>Electronics</td><td>145</td><td>1,250</td><td class="text-success font-bold">$1,248,750</td></tr>
<tr><td>MacBook Pro</td><td>Computers</td><td>32</td><td>850</td><td class="text-success font-bold">$2,039,150</td></tr>
</tbody></table></div></div></div>
@endsection
