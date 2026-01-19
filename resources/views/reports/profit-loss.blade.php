@extends('layouts.master')

@section('title', 'Profit & Loss Report')

@section('content')
<div class="page-header">
    <div class="add-item flex items-center justify-between flex-wrap">
        <div class="page-title">
            <h4>Profit & Loss Report</h4>
            <h6>View your business profitability</h6>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('reports.profit-loss') }}" method="GET" class="flex items-end gap-3">
            <div class="flex-1">
                <label class="form-label">Start Date</label>
                <input type="date" class="form-control" name="start_date" value="{{ $startDate }}">
            </div>
            <div class="flex-1">
                <label class="form-label">End Date</label>
                <input type="date" class="form-control" name="end_date" value="{{ $endDate }}">
            </div>
            <button type="submit" class="btn bg-primary text-white btn-md">
                <i class="ti ti-filter me-1"></i>Filter
            </button>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Financial Summary</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tbody>
                        <tr class="border-b">
                            <td class="ps-0">
                                <strong>Revenue</strong>
                                <p class="text-gray-500 mb-0 mt-1">Total sales income</p>
                            </td>
                            <td class="text-end pe-0">
                                <h4 class="text-success mb-0">${{ number_format($totalRevenue, 2) }}</h4>
                            </td>
                        </tr>
                        <tr class="border-b">
                            <td class="ps-0">
                                <strong>Cost of Goods Sold</strong>
                                <p class="text-gray-500 mb-0 mt-1">Product costs</p>
                            </td>
                            <td class="text-end pe-0">
                                <h4 class="text-danger mb-0">-${{ number_format($cogs, 2) }}</h4>
                            </td>
                        </tr>
                        <tr class="border-b bg-light">
                            <td class="ps-0">
                                <strong>Gross Profit</strong>
                                <p class="text-gray-500 mb-0 mt-1">Revenue minus COGS</p>
                            </td>
                            <td class="text-end pe-0">
                                <h4 class="{{ $grossProfit >= 0 ? 'text-success' : 'text-danger' }} mb-0">
                                    ${{ number_format($grossProfit, 2) }}
                                </h4>
                            </td>
                        </tr>
                        <tr class="border-b">
                            <td class="ps-0">
                                <strong>Returns & Refunds</strong>
                                <p class="text-gray-500 mb-0 mt-1">Completed returns</p>
                            </td>
                            <td class="text-end pe-0">
                                <h4 class="text-danger mb-0">-${{ number_format($returns, 2) }}</h4>
                            </td>
                        </tr>
                        <tr class="bg-primary-transparent">
                            <td class="ps-0 py-3">
                                <strong class="text-lg">Net Profit</strong>
                                <p class="text-gray-500 mb-0 mt-1">Final profit/loss</p>
                            </td>
                            <td class="text-end pe-0 py-3">
                                <h3 class="{{ $netProfit >= 0 ? 'text-success' : 'text-danger' }} mb-0 font-bold">
                                    ${{ number_format($netProfit, 2) }}
                                </h3>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Profit Margin</h5>
            </div>
            <div class="card-body text-center">
                <div class="mb-3">
                    <svg width="150" height="150" viewBox="0 0 36 36" class="mx-auto">
                        <path
                            d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                            fill="none"
                            stroke="#e0e0e0"
                            stroke-width="3"
                        />
                        <path
                            d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                            fill="none"
                            stroke="{{ $profitMargin >= 0 ? '#28c76f' : '#ea5455' }}"
                            stroke-width="3"
                            stroke-dasharray="{{ min(abs($profitMargin), 100) }}, 100"
                            stroke-linecap="round"
                        />
                        <text x="18" y="20.35" class="font-bold" text-anchor="middle" style="font-size: 6px; fill: {{ $profitMargin >= 0 ? '#28c76f' : '#ea5455' }}">
                            {{ number_format($profitMargin, 1) }}%
                        </text>
                    </svg>
                </div>
                <p class="text-gray-500 mb-0">
                    @if($profitMargin >= 20)
                        <span class="text-success"><i class="ti ti-trending-up me-1"></i>Excellent margin!</span>
                    @elseif($profitMargin >= 10)
                        <span class="text-success"><i class="ti ti-trending-up me-1"></i>Good margin</span>
                    @elseif($profitMargin >= 0)
                        <span class="text-warning"><i class="ti ti-minus me-1"></i>Low margin</span>
                    @else
                        <span class="text-danger"><i class="ti ti-trending-down me-1"></i>Negative margin</span>
                    @endif
                </p>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-body">
                <h6 class="mb-3">Quick Stats</h6>
                <div class="flex justify-between mb-2">
                    <span class="text-gray-500">Period:</span>
                    <span>{{ \Carbon\Carbon::parse($startDate)->format('M d') }} - {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}</span>
                </div>
                <div class="flex justify-between mb-2">
                    <span class="text-gray-500">Margin %:</span>
                    <span class="{{ $profitMargin >= 0 ? 'text-success' : 'text-danger' }}">{{ number_format($profitMargin, 1) }}%</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
