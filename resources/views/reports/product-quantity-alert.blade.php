@extends('layouts.master')
@section('title', 'Product Quantity Alert')
@section('content')
<div class="page-header"><div class="page-title"><h4>Product Quantity Alert</h4></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Product</th><th>Current Qty</th><th>Alert Level</th><th>Status</th></tr></thead>
<tbody>
<tr><td>Nike Air Max</td><td>8</td><td>10</td><td><span class="badge bg-danger">Low Stock</span></td></tr>
<tr><td>Sony WH-1000XM5</td><td>0</td><td>5</td><td><span class="badge bg-danger">Out of Stock</span></td></tr>
<tr><td>Adidas Ultraboost</td><td>5</td><td>10</td><td><span class="badge bg-warning">Low Stock</span></td></tr>
</tbody></table></div></div></div>
@endsection
