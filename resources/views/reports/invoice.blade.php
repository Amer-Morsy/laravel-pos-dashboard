@extends('layouts.master')
@section('title', 'Invoice Report')
@section('content')
<div class="page-header"><div class="page-title"><h4>Invoice Report</h4></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Invoice</th><th>Customer</th><th>Date</th><th>Amount</th><th>Paid</th><th>Due</th><th>Status</th></tr></thead>
<tbody>
<tr><td>INV-001</td><td>John Doe</td><td>Jan 19</td><td>$1,500</td><td>$1,500</td><td>$0</td><td><span class="badge bg-success">Paid</span></td></tr>
<tr><td>INV-002</td><td>Jane Smith</td><td>Jan 18</td><td>$2,800</td><td>$1,500</td><td>$1,300</td><td><span class="badge bg-warning">Partial</span></td></tr>
</tbody></table></div></div></div>
@endsection
