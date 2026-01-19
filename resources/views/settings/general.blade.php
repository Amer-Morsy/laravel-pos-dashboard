@extends('layouts.master')
@section('title', 'General Settings')
@section('content')
<div class="page-header"><div class="page-title"><h4>General Settings</h4></div></div>
<div class="row">
<div class="col-lg-3">
<div class="card"><div class="card-body p-3">
<ul class="nav flex-column nav-pills">
<li class="nav-item"><a class="nav-link active" href="{{ route('settings.general') }}">General</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('settings.security') }}">Security</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('settings.notification') }}">Notifications</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('settings.company') }}">Company</a></li>
</ul>
</div></div>
</div>
<div class="col-lg-9">
<div class="card"><div class="card-body">
<form><div class="mb-3"><label class="form-label">Site Name</label><input type="text" class="form-control" value="DreamsPOS"></div>
<div class="mb-3"><label class="form-label">Site Email</label><input type="email" class="form-control" value="admin@dreamspos.com"></div>
<div class="mb-3"><label class="form-label">Phone</label><input type="text" class="form-control" value="+1 234-567-8900"></div>
<div class="mb-3"><label class="form-label">Address</label><textarea class="form-control" rows="2">123 Business St, City, Country</textarea></div>
<button class="btn btn-primary">Save Settings</button></form>
</div></div>
</div>
</div>
@endsection
