@extends('layouts.master')
@section('title', 'Purchase Report')
@section('content')
<div class="page-header"><div class="page-title"><h4>Purchase Report</h4></div></div>
<div class="row mb-4">
<div class="col-lg-3"><div class="card bg-primary-transparent"><div class="card-body text-center"><h5>$385,000</h5><p>Total Purchases</p></div></div></div>
<div class="col-lg-3"><div class="card bg-success-transparent"><div class="card-body text-center"><h5>$350,000</h5><p>Paid</p></div></div></div>
<div class="col-lg-3"><div class="card bg-warning-transparent"><div class="card-body text-center"><h5>$35,000</h5><p>Due</p></div></div></div>
</div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Supplier</th><th>Purchases</th><th>Total Amount</th><th>Paid</th><th>Due</th></tr></thead>
<tbody>
<tr><td>Apple Inc</td><td>15</td><td>$150,000</td><td>$145,000</td><td class="text-danger">$5,000</td></tr>
<tr><td>Samsung</td><td>12</td><td>$120,000</td><td>$110,000</td><td class="text-danger">$10,000</td></tr>
</tbody></table></div></div></div>
@endsection
