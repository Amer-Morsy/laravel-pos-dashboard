@extends('layouts.master')
@section('title', 'Account Statement')
@section('content')
<div class="page-header"><div class="page-title"><h4>Account Statement</h4></div></div>
<div class="card"><div class="card-body">
<div class="row mb-3"><div class="col-md-4"><select class="form-select"><option>Chase Bank - ****4532</option></select></div>
<div class="col-md-3"><input type="date" class="form-control" value="2026-01-01"></div>
<div class="col-md-3"><input type="date" class="form-control" value="2026-01-19"></div>
<div class="col-md-2"><button class="btn btn-primary w-100">Generate</button></div></div>
<div class="table-responsive"><table class="table">
<thead><tr><th>Date</th><th>Description</th><th>Debit</th><th>Credit</th><th>Balance</th></tr></thead>
<tbody>
<tr><td>Jan 01</td><td>Opening Balance</td><td>-</td><td>-</td><td>$100,000</td></tr>
<tr><td>Jan 05</td><td>Sales Deposit</td><td>-</td><td>$15,000</td><td>$115,000</td></tr>
<tr><td>Jan 10</td><td>Rent Payment</td><td>$2,500</td><td>-</td><td>$112,500</td></tr>
<tr><td>Jan 15</td><td>Supplier Payment</td><td>$8,000</td><td>-</td><td>$104,500</td></tr>
<tr><td>Jan 19</td><td>Sales Deposit</td><td>-</td><td>$20,500</td><td>$125,000</td></tr>
</tbody></table></div>
</div></div>
@endsection
