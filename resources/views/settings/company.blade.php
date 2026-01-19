@extends('layouts.master')
@section('title', 'Company Settings')
@section('content')
<div class="page-header"><div class="page-title"><h4>Company Settings</h4></div></div>
<div class="card"><div class="card-body">
<form><div class="row">
<div class="col-md-6 mb-3"><label class="form-label">Company Name</label><input type="text" class="form-control" value="DreamsPOS Inc."></div>
<div class="col-md-6 mb-3"><label class="form-label">Registration Number</label><input type="text" class="form-control" value="REG-12345"></div>
<div class="col-md-6 mb-3"><label class="form-label">Tax ID</label><input type="text" class="form-control" value="TAX-67890"></div>
<div class="col-md-6 mb-3"><label class="form-label">Phone</label><input type="text" class="form-control" value="+1 234-567-8900"></div>
<div class="col-12 mb-3"><label class="form-label">Address</label><textarea class="form-control" rows="2">123 Business Street, City, Country</textarea></div>
<div class="col-12 mb-3"><label class="form-label">Logo</label><input type="file" class="form-control"></div>
</div><button class="btn btn-primary">Save</button></form>
</div></div>
@endsection
