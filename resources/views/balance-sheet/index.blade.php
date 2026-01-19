@extends('layouts.master')
@section('title', 'Balance Sheet')
@section('content')
<div class="page-header"><div class="page-title"><h4>Balance Sheet</h4><h6>Financial overview</h6></div></div>
<div class="row">
<div class="col-lg-6"><div class="card"><div class="card-header"><h5>Assets</h5></div><div class="card-body">
<table class="table"><tr><td>Cash</td><td class="text-end">$170,600</td></tr><tr><td>Inventory</td><td class="text-end">$85,400</td></tr><tr><td>Equipment</td><td class="text-end">$45,000</td></tr><tr class="font-bold"><td>Total Assets</td><td class="text-end">$301,000</td></tr></table>
</div></div></div>
<div class="col-lg-6"><div class="card"><div class="card-header"><h5>Liabilities</h5></div><div class="card-body">
<table class="table"><tr><td>Accounts Payable</td><td class="text-end">$25,000</td></tr><tr><td>Loans</td><td class="text-end">$50,000</td></tr><tr class="font-bold"><td>Total Liabilities</td><td class="text-end">$75,000</td></tr></table>
</div></div></div>
</div>
@endsection
