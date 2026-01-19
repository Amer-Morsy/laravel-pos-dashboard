@extends('layouts.master')
@section('title', 'Currency Settings')
@section('content')
<div class="page-header"><div class="page-title"><h4>Currency Settings</h4></div>
<div class="page-btn"><a href="#" class="btn btn-primary"><i data-feather="plus-circle" class="me-2"></i>Add</a></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Currency</th><th>Code</th><th>Symbol</th><th>Rate</th><th>Default</th><th>Action</th></tr></thead>
<tbody>
<tr><td>US Dollar</td><td>USD</td><td>$</td><td>1.00</td><td><span class="badge bg-success">Yes</span></td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
<tr><td>Euro</td><td>EUR</td><td>€</td><td>0.92</td><td>-</td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
<tr><td>British Pound</td><td>GBP</td><td>£</td><td>0.79</td><td>-</td><td><a href="#"><i data-feather="edit"></i></a></td></tr>
</tbody></table></div></div></div>
@endsection
