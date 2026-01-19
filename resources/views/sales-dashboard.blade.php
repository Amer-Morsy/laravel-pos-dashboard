@extends('layouts.master')

@section('title', 'Sales Dashboard')

@section('content')
<div class="page-header">
    <div class="add-item d-flex">
        <div class="page-title">
            <h4>Sales Dashboard</h4>
            <h6>Manage your sales activities</h6>
        </div>
    </div>
    <div class="page-btn">
        <a href="{{ route('pos.index') }}" class="btn btn-primary">
            <i class="ti ti-device-laptop me-2"></i>Open POS
        </a>
    </div>
</div>

<!-- Sales Stats -->
<div class="row">
    <div class="col-xl-3 col-sm-6 col-12 d-flex">
        <div class="dash-widget w-100 p-4 bg-gradient-to-r from-primary to-primary-hover text-white rounded-lg">
            <div class="dash-widgetcontent">
                <h5 class="text-2xl font-bold">1,245</h5>
                <h6 class="text-white/80">Orders Today</h6>
            </div>
            <div class="dash-widgetimg">
                <i class="ti ti-shopping-cart text-3xl opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 col-12 d-flex">
        <div class="dash-widget w-100 p-4 bg-gradient-to-r from-success to-success-hover text-white rounded-lg">
            <div class="dash-widgetcontent">
                <h5 class="text-2xl font-bold">$45,890</h5>
                <h6 class="text-white/80">Revenue Today</h6>
            </div>
            <div class="dash-widgetimg">
                <i class="ti ti-currency-dollar text-3xl opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 col-12 d-flex">
        <div class="dash-widget w-100 p-4 bg-gradient-to-r from-info to-info-hover text-white rounded-lg">
            <div class="dash-widgetcontent">
                <h5 class="text-2xl font-bold">856</h5>
                <h6 class="text-white/80">Items Sold</h6>
            </div>
            <div class="dash-widgetimg">
                <i class="ti ti-package text-3xl opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 col-12 d-flex">
        <div class="dash-widget w-100 p-4 bg-gradient-to-r from-warning to-warning-hover text-white rounded-lg">
            <div class="dash-widgetcontent">
                <h5 class="text-2xl font-bold">42</h5>
                <h6 class="text-white/80">Pending Orders</h6>
            </div>
            <div class="dash-widgetimg">
                <i class="ti ti-clock text-3xl opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="row mt-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Sales Overview</h5>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        This Week
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Today</a></li>
                        <li><a class="dropdown-item" href="#">This Week</a></li>
                        <li><a class="dropdown-item" href="#">This Month</a></li>
                        <li><a class="dropdown-item" href="#">This Year</a></li>
                    </ul>
                </div>
            </div>
            <div class="card-body">
                <div id="sales-overview-chart"></div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Top Selling Products</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-borderless">
                        <tbody>
                            <tr>
                                <td class="d-flex align-items-center gap-2">
                                    <img src="{{ asset('assets/img/products/product1.jpg') }}" alt="" class="w-10 h-10 rounded">
                                    <div>
                                        <p class="mb-0 font-medium">Apple iPhone 14</p>
                                        <small class="text-muted">Electronics</small>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <p class="mb-0 font-bold">$999</p>
                                    <small class="text-success">+12%</small>
                                </td>
                            </tr>
                            <tr>
                                <td class="d-flex align-items-center gap-2">
                                    <img src="{{ asset('assets/img/products/product2.jpg') }}" alt="" class="w-10 h-10 rounded">
                                    <div>
                                        <p class="mb-0 font-medium">MacBook Pro</p>
                                        <small class="text-muted">Computers</small>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <p class="mb-0 font-bold">$2,399</p>
                                    <small class="text-success">+8%</small>
                                </td>
                            </tr>
                            <tr>
                                <td class="d-flex align-items-center gap-2">
                                    <img src="{{ asset('assets/img/products/product3.jpg') }}" alt="" class="w-10 h-10 rounded">
                                    <div>
                                        <p class="mb-0 font-medium">AirPods Pro</p>
                                        <small class="text-muted">Accessories</small>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <p class="mb-0 font-bold">$249</p>
                                    <small class="text-danger">-3%</small>
                                </td>
                            </tr>
                            <tr>
                                <td class="d-flex align-items-center gap-2">
                                    <img src="{{ asset('assets/img/products/product4.jpg') }}" alt="" class="w-10 h-10 rounded">
                                    <div>
                                        <p class="mb-0 font-medium">iPad Air</p>
                                        <small class="text-muted">Tablets</small>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <p class="mb-0 font-bold">$599</p>
                                    <small class="text-success">+15%</small>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Recent Orders</h5>
                <a href="{{ route('orders.index') }}" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table datanew">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Products</th>
                                <th>Amount</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><a href="#" class="text-primary">#ORD-0001</a></td>
                                <td>John Doe</td>
                                <td>3 items</td>
                                <td class="font-bold">$1,250.00</td>
                                <td><span class="badge bg-success-transparent">Paid</span></td>
                                <td><span class="badge bg-success">Completed</span></td>
                                <td>Jan 19, 2026</td>
                            </tr>
                            <tr>
                                <td><a href="#" class="text-primary">#ORD-0002</a></td>
                                <td>Jane Smith</td>
                                <td>5 items</td>
                                <td class="font-bold">$2,890.00</td>
                                <td><span class="badge bg-warning-transparent">Pending</span></td>
                                <td><span class="badge bg-warning">Processing</span></td>
                                <td>Jan 19, 2026</td>
                            </tr>
                            <tr>
                                <td><a href="#" class="text-primary">#ORD-0003</a></td>
                                <td>Mike Johnson</td>
                                <td>2 items</td>
                                <td class="font-bold">$650.00</td>
                                <td><span class="badge bg-success-transparent">Paid</span></td>
                                <td><span class="badge bg-info">Shipped</span></td>
                                <td>Jan 18, 2026</td>
                            </tr>
                            <tr>
                                <td><a href="#" class="text-primary">#ORD-0004</a></td>
                                <td>Sarah Brown</td>
                                <td>1 item</td>
                                <td class="font-bold">$199.00</td>
                                <td><span class="badge bg-danger-transparent">Unpaid</span></td>
                                <td><span class="badge bg-warning">Pending</span></td>
                                <td>Jan 18, 2026</td>
                            </tr>
                            <tr>
                                <td><a href="#" class="text-primary">#ORD-0005</a></td>
                                <td>David Wilson</td>
                                <td>4 items</td>
                                <td class="font-bold">$1,750.00</td>
                                <td><span class="badge bg-success-transparent">Paid</span></td>
                                <td><span class="badge bg-success">Delivered</span></td>
                                <td>Jan 17, 2026</td>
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
    var options = {
        series: [{
            name: 'Sales',
            data: [31, 40, 28, 51, 42, 109, 100]
        }],
        chart: {
            height: 300,
            type: 'area',
            toolbar: { show: false }
        },
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth', width: 2 },
        colors: ['#ff6b35'],
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.4,
                opacityTo: 0.1,
            }
        },
        xaxis: {
            categories: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        },
    };

    if (document.querySelector("#sales-overview-chart")) {
        var chart = new ApexCharts(document.querySelector("#sales-overview-chart"), options);
        chart.render();
    }
</script>
@endpush
