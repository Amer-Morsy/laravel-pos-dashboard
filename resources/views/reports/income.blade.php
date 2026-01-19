@extends('layouts.master')
@section('title', 'Income Report')
@section('content')
<div class="page-header"><div class="page-title"><h4>Income Report</h4></div></div>
<div class="row mb-4">
<div class="col-lg-4"><div class="card bg-success-transparent"><div class="card-body text-center"><h5>$385,000</h5><p>Total Income</p></div></div></div>
</div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Source</th><th>Transactions</th><th>Amount</th></tr></thead>
<tbody>
<tr><td>Sales Revenue</td><td>1,250</td><td class="text-success font-bold">$350,000</td></tr>
<tr><td>Service Income</td><td>85</td><td class="text-success font-bold">$25,000</td></tr>
<tr><td>Other Income</td><td>15</td><td class="text-success font-bold">$10,000</td></tr>
</tbody></table></div></div></div>
@endsection
