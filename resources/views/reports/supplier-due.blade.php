@extends('layouts.master')
@section('title', 'Supplier Due Report')
@section('content')
<div class="page-header"><div class="page-title"><h4>Supplier Due Report</h4></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Supplier</th><th>Total Purchases</th><th>Paid</th><th>Due</th><th>Action</th></tr></thead>
<tbody>
<tr><td>Apple Inc</td><td>$250,000</td><td>$240,000</td><td class="text-danger font-bold">$10,000</td><td><a href="#" class="btn btn-sm btn-primary">Pay</a></td></tr>
<tr><td>Samsung</td><td>$180,000</td><td>$160,000</td><td class="text-danger font-bold">$20,000</td><td><a href="#" class="btn btn-sm btn-primary">Pay</a></td></tr>
</tbody></table></div></div></div>
@endsection
