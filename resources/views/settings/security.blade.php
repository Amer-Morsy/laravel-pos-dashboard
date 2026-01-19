@extends('layouts.master')
@section('title', 'Security Settings')
@section('content')
<div class="page-header"><div class="page-title"><h4>Security Settings</h4></div></div>
<div class="card"><div class="card-body">
<h5 class="mb-4">Password Settings</h5>
<form><div class="row">
<div class="col-md-6 mb-3"><label class="form-label">Current Password</label><input type="password" class="form-control"></div>
<div class="col-md-6"></div>
<div class="col-md-6 mb-3"><label class="form-label">New Password</label><input type="password" class="form-control"></div>
<div class="col-md-6 mb-3"><label class="form-label">Confirm Password</label><input type="password" class="form-control"></div>
</div>
<h5 class="mb-4 mt-4">Two-Factor Authentication</h5>
<div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" id="2fa"><label class="form-check-label" for="2fa">Enable 2FA</label></div>
<button class="btn btn-primary">Save Changes</button></form>
</div></div>
@endsection
