@extends('layouts.master')
@section('title', 'Payment Gateway')
@section('content')
<div class="page-header"><div class="page-title"><h4>Payment Gateway Settings</h4></div></div>
<div class="card"><div class="card-body">
<div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
<div class="d-flex align-items-center"><img src="{{ asset('assets/img/icons/stripe.png') }}" class="w-12 me-3" alt="Stripe"><div><h6>Stripe</h6><small class="text-muted">Credit/Debit cards</small></div></div>
<div class="form-check form-switch"><input class="form-check-input" type="checkbox" checked></div>
</div>
<div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
<div class="d-flex align-items-center"><img src="{{ asset('assets/img/icons/paypal.png') }}" class="w-12 me-3" alt="PayPal"><div><h6>PayPal</h6><small class="text-muted">PayPal payments</small></div></div>
<div class="form-check form-switch"><input class="form-check-input" type="checkbox"></div>
</div>
<div class="d-flex justify-content-between align-items-center">
<div class="d-flex align-items-center"><i class="ti ti-cash text-3xl me-3 text-success"></i><div><h6>Cash on Delivery</h6><small class="text-muted">Pay on delivery</small></div></div>
<div class="form-check form-switch"><input class="form-check-input" type="checkbox" checked></div>
</div>
</div></div>
@endsection
