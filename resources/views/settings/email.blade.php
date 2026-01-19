@extends('layouts.master')
@section('title', 'Email Settings')
@section('content')
<div class="page-header"><div class="page-title"><h4>Email Settings</h4></div></div>
<div class="card"><div class="card-body">
<form><div class="row">
<div class="col-md-6 mb-3"><label class="form-label">SMTP Host</label><input type="text" class="form-control" value="smtp.gmail.com"></div>
<div class="col-md-6 mb-3"><label class="form-label">SMTP Port</label><input type="text" class="form-control" value="587"></div>
<div class="col-md-6 mb-3"><label class="form-label">SMTP Username</label><input type="email" class="form-control" value="noreply@example.com"></div>
<div class="col-md-6 mb-3"><label class="form-label">SMTP Password</label><input type="password" class="form-control" value="********"></div>
<div class="col-md-6 mb-3"><label class="form-label">Encryption</label><select class="form-select"><option>TLS</option><option>SSL</option></select></div>
</div><button class="btn btn-primary me-2">Save</button><button type="button" class="btn btn-outline-primary">Test</button></form>
</div></div>
@endsection
