@extends('layouts.master')
@section('title', 'Best Seller Report')
@section('content')
<div class="page-header"><div class="page-title"><h4>Best Seller Report</h4></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>#</th><th>Product</th><th>Category</th><th>Units Sold</th><th>Revenue</th></tr></thead>
<tbody>
<tr><td>1</td><td>iPhone 14 Pro</td><td>Electronics</td><td>1,250</td><td class="text-success font-bold">$1,248,750</td></tr>
<tr><td>2</td><td>MacBook Pro</td><td>Computers</td><td>850</td><td class="text-success font-bold">$2,039,150</td></tr>
<tr><td>3</td><td>AirPods Pro</td><td>Audio</td><td>2,100</td><td class="text-success font-bold">$522,900</td></tr>
<tr><td>4</td><td>Samsung Galaxy S23</td><td>Electronics</td><td>980</td><td class="text-success font-bold">$832,020</td></tr>
</tbody></table></div></div></div>
@endsection
