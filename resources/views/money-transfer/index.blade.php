@extends('layouts.master')
@section('title', 'Money Transfer')
@section('content')
<div class="page-header"><div class="page-title"><h4>Money Transfer</h4></div>
<div class="page-btn"><a href="#" class="btn btn-primary"><i data-feather="plus-circle" class="me-2"></i>New Transfer</a></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Date</th><th>From</th><th>To</th><th>Amount</th><th>Status</th></tr></thead>
<tbody>
<tr><td>2026-01-19</td><td>Chase Bank</td><td>Bank of America</td><td>$10,000</td><td><span class="badge bg-success">Completed</span></td></tr>
</tbody></table></div></div></div>
@endsection
