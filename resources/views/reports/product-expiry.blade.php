@extends('layouts.master')
@section('title', 'Product Expiry Report')
@section('content')
<div class="page-header"><div class="page-title"><h4>Product Expiry Report</h4></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Product</th><th>Batch</th><th>Qty</th><th>Expiry Date</th><th>Status</th></tr></thead>
<tbody>
<tr><td>Organic Milk</td><td>BATCH-001</td><td>24</td><td>Jan 15, 2026</td><td><span class="badge bg-danger">Expired</span></td></tr>
<tr><td>Fresh Yogurt</td><td>BATCH-002</td><td>50</td><td>Jan 25, 2026</td><td><span class="badge bg-warning">Expiring Soon</span></td></tr>
</tbody></table></div></div></div>
@endsection
