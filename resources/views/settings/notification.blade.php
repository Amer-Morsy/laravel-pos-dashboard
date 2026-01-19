@extends('layouts.master')
@section('title', 'Notification Settings')
@section('content')
<div class="page-header"><div class="page-title"><h4>Notification Settings</h4></div></div>
<div class="card"><div class="card-body">
<h5 class="mb-4">Email Notifications</h5>
<div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" checked><label class="form-check-label">Order confirmations</label></div>
<div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" checked><label class="form-check-label">Low stock alerts</label></div>
<div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox"><label class="form-check-label">Weekly reports</label></div>
<h5 class="mb-4 mt-4">Push Notifications</h5>
<div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" checked><label class="form-check-label">New orders</label></div>
<div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox"><label class="form-check-label">Payment received</label></div>
<button class="btn btn-primary">Save Changes</button>
</div></div>
@endsection
