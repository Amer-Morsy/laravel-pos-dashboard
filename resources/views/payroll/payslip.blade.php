@extends('layouts.master')
@section('title', 'Payslip')
@section('content')
<div class="page-header"><div class="page-title"><h4>Payslip</h4></div></div>
<div class="card"><div class="card-body">
<div class="row mb-4"><div class="col-md-4"><select class="form-select"><option>John Smith</option><option>Sarah Johnson</option></select></div>
<div class="col-md-3"><input type="month" class="form-control" value="2026-01"></div>
<div class="col-md-2"><button class="btn btn-primary">Generate</button></div></div>
<div class="border rounded p-4">
<div class="d-flex justify-content-between mb-4"><div><h4>Company Name</h4><p>Payslip for January 2026</p></div><div class="text-end"><h5>John Smith</h5><p>Sales Manager</p></div></div>
<div class="row"><div class="col-md-6"><h6>Earnings</h6><table class="table table-sm"><tr><td>Basic Salary</td><td>$4,000</td></tr><tr><td>Allowances</td><td>$500</td></tr><tr class="font-bold"><td>Total</td><td>$4,500</td></tr></table></div>
<div class="col-md-6"><h6>Deductions</h6><table class="table table-sm"><tr><td>Tax</td><td>$200</td></tr><tr><td>Insurance</td><td>$100</td></tr><tr class="font-bold"><td>Total</td><td>$300</td></tr></table></div></div>
<div class="text-center mt-4"><h4>Net Salary: <span class="text-success">$4,200</span></h4><button class="btn btn-primary mt-2"><i data-feather="printer" class="me-1"></i>Print</button></div>
</div></div></div>
@endsection
