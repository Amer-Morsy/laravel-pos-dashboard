@extends('layouts.master')
@section('title', 'Annual Report')
@section('content')
<div class="page-header"><div class="page-title"><h4>Annual Report - 2026</h4></div></div>
<div class="row mb-4">
<div class="col-lg-3"><div class="card bg-success-transparent"><div class="card-body text-center"><h5>$4.5M</h5><p>Revenue</p></div></div></div>
<div class="col-lg-3"><div class="card bg-danger-transparent"><div class="card-body text-center"><h5>$2.8M</h5><p>Expenses</p></div></div></div>
<div class="col-lg-3"><div class="card bg-primary-transparent"><div class="card-body text-center"><h5>$1.7M</h5><p>Net Profit</p></div></div></div>
<div class="col-lg-3"><div class="card bg-info-transparent"><div class="card-body text-center"><h5>37.8%</h5><p>Profit Margin</p></div></div></div>
</div>
<div class="card"><div class="card-header"><h5>Monthly Breakdown</h5></div><div class="card-body"><div id="annual-chart"></div></div></div>
@endsection
