@extends('layouts.master')
@section('title', 'Tax Report')
@section('content')
<div class="page-header"><div class="page-title"><h4>Tax Report</h4></div></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table datanew">
<thead><tr><th>Tax Type</th><th>Rate</th><th>Sales Tax</th><th>Purchase Tax</th><th>Net Payable</th></tr></thead>
<tbody>
<tr><td>VAT</td><td>15%</td><td>$57,750</td><td>$38,500</td><td class="font-bold">$19,250</td></tr>
<tr><td>Service Tax</td><td>5%</td><td>$3,750</td><td>$0</td><td class="font-bold">$3,750</td></tr>
</tbody></table></div></div></div>
@endsection
