@extends('layouts.master')
@section('title', 'Stock History')
@section('content')
<div class="page-header"><div class="page-title"><h4>Stock History</h4></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Date</th><th>Product</th><th>Type</th><th>Qty Change</th><th>Reference</th><th>Note</th></tr></thead>
<tbody>
<tr><td>Jan 19</td><td>iPhone 14</td><td><span class="badge bg-success">In</span></td><td>+50</td><td>PUR-001</td><td>Purchase</td></tr>
<tr><td>Jan 19</td><td>iPhone 14</td><td><span class="badge bg-danger">Out</span></td><td>-5</td><td>ORD-125</td><td>Sale</td></tr>
<tr><td>Jan 18</td><td>MacBook</td><td><span class="badge bg-warning">Adjust</span></td><td>-2</td><td>ADJ-015</td><td>Damaged</td></tr>
</tbody></table></div></div></div>
@endsection
