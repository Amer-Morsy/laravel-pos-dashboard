@extends('layouts.master')
@section('title', 'Trial Balance')
@section('content')
<div class="page-header"><div class="page-title"><h4>Trial Balance</h4><h6>Financial trial balance report</h6></div></div>
<div class="card"><div class="card-body">
<table class="table"><thead><tr><th>Account</th><th class="text-end">Debit</th><th class="text-end">Credit</th></tr></thead>
<tbody>
<tr><td>Cash</td><td class="text-end">$170,600</td><td class="text-end">-</td></tr>
<tr><td>Inventory</td><td class="text-end">$85,400</td><td class="text-end">-</td></tr>
<tr><td>Accounts Payable</td><td class="text-end">-</td><td class="text-end">$25,000</td></tr>
<tr><td>Sales Revenue</td><td class="text-end">-</td><td class="text-end">$385,000</td></tr>
<tr class="font-bold bg-light"><td>Total</td><td class="text-end">$256,000</td><td class="text-end">$410,000</td></tr>
</tbody></table>
</div></div>
@endsection
