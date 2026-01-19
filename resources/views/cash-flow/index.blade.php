@extends('layouts.master')
@section('title', 'Cash Flow')
@section('content')
<div class="page-header"><div class="page-title"><h4>Cash Flow Statement</h4></div></div>
<div class="row">
<div class="col-lg-4"><div class="card bg-success-transparent"><div class="card-body text-center">
<h6>Cash Inflow</h6><h3 class="text-success">$385,000</h3></div></div></div>
<div class="col-lg-4"><div class="card bg-danger-transparent"><div class="card-body text-center">
<h6>Cash Outflow</h6><h3 class="text-danger">$245,000</h3></div></div></div>
<div class="col-lg-4"><div class="card bg-primary-transparent"><div class="card-body text-center">
<h6>Net Cash Flow</h6><h3 class="text-primary">$140,000</h3></div></div></div>
</div>
<div class="card"><div class="card-body"><div id="cash-flow-chart"></div></div></div>
@endsection
