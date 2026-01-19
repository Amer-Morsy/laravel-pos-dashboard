@extends('layouts.master')
@section('title', 'Connected Apps')
@section('content')
<div class="page-header"><div class="page-title"><h4>Connected Apps</h4></div></div>
<div class="card"><div class="card-body">
<div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
<div class="d-flex align-items-center"><i class="ti ti-brand-google text-3xl me-3 text-danger"></i><div><h6>Google</h6><small class="text-muted">Calendar, Drive sync</small></div></div>
<span class="badge bg-success">Connected</span>
</div>
<div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
<div class="d-flex align-items-center"><i class="ti ti-brand-slack text-3xl me-3 text-purple-600"></i><div><h6>Slack</h6><small class="text-muted">Team notifications</small></div></div>
<button class="btn btn-sm btn-outline-primary">Connect</button>
</div>
<div class="d-flex justify-content-between align-items-center">
<div class="d-flex align-items-center"><i class="ti ti-mail text-3xl me-3 text-info"></i><div><h6>Mailchimp</h6><small class="text-muted">Email marketing</small></div></div>
<button class="btn btn-sm btn-outline-primary">Connect</button>
</div>
</div></div>
@endsection
