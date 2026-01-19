@extends('layouts.master')

@section('title', 'Dashboard V2')

@section('content')
<div class="page-header">
    <div class="add-item d-flex">
        <div class="page-title">
            <h4>Admin Dashboard</h4>
            <h6>Manage your business overview</h6>
        </div>
    </div>
</div>

<!-- Stats Cards Row -->
<div class="row">
    <div class="col-xl-3 col-sm-6 col-12">
        <div class="dash-widget dash1">
            <div class="dash-widgetimg">
                <span><img src="{{ asset('assets/img/icons/dash1.svg') }}" alt="img"></span>
            </div>
            <div class="dash-widgetcontent">
                <h5>$<span class="counters">307,144</span></h5>
                <h6>Total Purchase Due</h6>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 col-12">
        <div class="dash-widget dash2">
            <div class="dash-widgetimg">
                <span><img src="{{ asset('assets/img/icons/dash2.svg') }}" alt="img"></span>
            </div>
            <div class="dash-widgetcontent">
                <h5>$<span class="counters">4,385</span></h5>
                <h6>Total Sales Due</h6>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 col-12">
        <div class="dash-widget dash3">
            <div class="dash-widgetimg">
                <span><img src="{{ asset('assets/img/icons/dash3.svg') }}" alt="img"></span>
            </div>
            <div class="dash-widgetcontent">
                <h5>$<span class="counters">385,656.00</span></h5>
                <h6>Total Sale Amount</h6>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 col-12">
        <div class="dash-widget dash4">
            <div class="dash-widgetimg">
                <span><img src="{{ asset('assets/img/icons/dash4.svg') }}" alt="img"></span>
            </div>
            <div class="dash-widgetcontent">
                <h5>$<span class="counters">40,000</span></h5>
                <h6>Total Expense Amount</h6>
            </div>
        </div>
    </div>
</div>

<!-- Secondary Stats -->
<div class="row">
    <div class="col-xl-3 col-sm-6 col-12 d-flex">
        <div class="dash-count">
            <div class="dash-counts">
                <h4>100</h4>
                <h5>Customers</h5>
            </div>
            <div class="dash-imgs">
                <i data-feather="user"></i>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 col-12 d-flex">
        <div class="dash-count das1">
            <div class="dash-counts">
                <h4>110</h4>
                <h5>Suppliers</h5>
            </div>
            <div class="dash-imgs">
                <i data-feather="user-check"></i>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 col-12 d-flex">
        <div class="dash-count das2">
            <div class="dash-counts">
                <h4>150</h4>
                <h5>Purchase Invoice</h5>
            </div>
            <div class="dash-imgs">
                <i data-feather="file-text"></i>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 col-12 d-flex">
        <div class="dash-count das3">
            <div class="dash-counts">
                <h4>170</h4>
                <h5>Sales Invoice</h5>
            </div>
            <div class="dash-imgs">
                <i data-feather="file"></i>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row">
    <div class="col-xl-7 col-sm-12 col-12 d-flex">
        <div class="card flex-fill">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Purchase & Sales</h5>
                <div class="graph-sets">
                    <ul class="list-unstyled d-flex align-items-center gap-3 mb-0">
                        <li><span></span>Sales</li>
                        <li><span class="bg-primary"></span>Purchase</li>
                    </ul>
                </div>
            </div>
            <div class="card-body">
                <div id="sales-chart-v2" class="chart-set"></div>
            </div>
        </div>
    </div>
    <div class="col-xl-5 col-sm-12 col-12 d-flex">
        <div class="card flex-fill default-cover mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Recent Activity</h4>
                <a href="{{ route('orders.index') }}" class="view-all-link">View All</a>
            </div>
            <div class="card-body">
                <div class="table-responsive dataview">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#ORD-001</td>
                                <td>$1,500</td>
                                <td><span class="badges bg-success">Completed</span></td>
                            </tr>
                            <tr>
                                <td>#ORD-002</td>
                                <td>$2,300</td>
                                <td><span class="badges bg-warning">Pending</span></td>
                            </tr>
                            <tr>
                                <td>#ORD-003</td>
                                <td>$850</td>
                                <td><span class="badges bg-success">Completed</span></td>
                            </tr>
                            <tr>
                                <td>#ORD-004</td>
                                <td>$3,200</td>
                                <td><span class="badges bg-danger">Cancelled</span></td>
                            </tr>
                            <tr>
                                <td>#ORD-005</td>
                                <td>$1,800</td>
                                <td><span class="badges bg-success">Completed</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    var salesChartOptions = {
        series: [{
            name: 'Sales',
            data: [44, 55, 57, 56, 61, 58, 63, 60, 66]
        }, {
            name: 'Purchase',
            data: [76, 85, 101, 98, 87, 105, 91, 114, 94]
        }],
        chart: {
            type: 'bar',
            height: 300,
            toolbar: { show: false }
        },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '55%',
                borderRadius: 5
            },
        },
        colors: ['#ff6b35', '#28c76f'],
        dataLabels: { enabled: false },
        stroke: { show: true, width: 2, colors: ['transparent'] },
        xaxis: {
            categories: ['Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct'],
        },
        fill: { opacity: 1 },
    };

    if (document.querySelector("#sales-chart-v2")) {
        var chart = new ApexCharts(document.querySelector("#sales-chart-v2"), salesChartOptions);
        chart.render();
    }
</script>
@endpush
