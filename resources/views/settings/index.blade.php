@extends('layouts.master')

@section('title', 'Settings')

@section('content')
<div class="page-header">
    <div class="page-title">
        <h4>Settings</h4>
        <h6>Manage your system settings</h6>
    </div>
</div>

{{-- Settings Navigation Tabs --}}
<div class="mb-4">
    <ul class="flex flex-wrap gap-2 border-b border-border-color">
        <li>
            <a href="#general" class="inline-flex items-center px-4 py-3 text-sm font-medium border-b-2 border-primary text-primary bg-primary-transparent rounded-t-lg">
                <i class="ti ti-settings me-2"></i>General
            </a>
        </li>
        <li>
            <a href="#pos" class="inline-flex items-center px-4 py-3 text-sm font-medium text-gray-500 hover:text-primary hover:bg-primary-transparent rounded-t-lg transition-all">
                <i class="ti ti-device-laptop me-2"></i>POS
            </a>
        </li>
        <li>
            <a href="#inventory" class="inline-flex items-center px-4 py-3 text-sm font-medium text-gray-500 hover:text-primary hover:bg-primary-transparent rounded-t-lg transition-all">
                <i class="ti ti-package me-2"></i>Inventory
            </a>
        </li>
        <li>
            <a href="#invoice" class="inline-flex items-center px-4 py-3 text-sm font-medium text-gray-500 hover:text-primary hover:bg-primary-transparent rounded-t-lg transition-all">
                <i class="ti ti-file-invoice me-2"></i>Invoice
            </a>
        </li>
    </ul>
</div>

<div class="row">
    {{-- General Settings --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header flex items-center justify-between">
                <h5 class="card-title mb-0">
                    <i class="ti ti-building-store text-primary me-2"></i>Store Information
                </h5>
            </div>
            <div class="card-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label">Store Name</label>
                        <input type="text" class="form-control" value="Dreams POS">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="admin@dreamspos.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" class="form-control" value="+1 234 567 890">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea class="form-control" rows="2">123 Business Street, City, Country</textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Currency</label>
                                <select class="form-control">
                                    <option value="USD" selected>USD ($)</option>
                                    <option value="EUR">EUR (€)</option>
                                    <option value="GBP">GBP (£)</option>
                                    <option value="SAR">SAR (ر.س)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Timezone</label>
                                <select class="form-control">
                                    <option value="UTC">UTC</option>
                                    <option value="America/New_York">America/New_York</option>
                                    <option value="Europe/London">Europe/London</option>
                                    <option value="Asia/Riyadh" selected>Asia/Riyadh</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn bg-primary text-white btn-md">
                        <i class="ti ti-device-floppy me-1"></i>Save Settings
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- POS Settings --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header flex items-center justify-between">
                <h5 class="card-title mb-0">
                    <i class="ti ti-device-laptop text-primary me-2"></i>POS Configuration
                </h5>
            </div>
            <div class="card-body">
                <form>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Default Tax Rate (%)</label>
                                <input type="number" class="form-control" value="0" step="0.01">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Low Stock Threshold</label>
                                <input type="number" class="form-control" value="10">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Receipt Header</label>
                        <input type="text" class="form-control" value="Dreams POS">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Receipt Footer</label>
                        <textarea class="form-control" rows="2">Thank you for your purchase!</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label mb-2">POS Options</label>
                        <div class="space-y-2">
                            <div class="flex items-center">
                                <input type="checkbox" id="print_receipt" class="me-2">
                                <label for="print_receipt">Print receipt automatically</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" id="low_stock" class="me-2" checked>
                                <label for="low_stock">Enable low stock alerts</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" id="sound_notification" class="me-2" checked>
                                <label for="sound_notification">Enable sound notifications</label>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn bg-primary text-white btn-md">
                        <i class="ti ti-device-floppy me-1"></i>Save Settings
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Quick Links --}}
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="ti ti-link text-primary me-2"></i>Quick Access
                </h5>
            </div>
            <div class="card-body">
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    <a href="{{ route('products.index') }}" class="flex flex-col items-center p-4 border border-border-color rounded-lg hover:border-primary hover:bg-primary-transparent transition-all group">
                        <i class="ti ti-package text-3xl text-primary mb-2 group-hover:scale-110 transition-transform"></i>
                        <span class="text-sm font-medium">Products</span>
                    </a>
                    <a href="{{ route('categories.index') }}" class="flex flex-col items-center p-4 border border-border-color rounded-lg hover:border-primary hover:bg-primary-transparent transition-all group">
                        <i class="ti ti-list-details text-3xl text-info mb-2 group-hover:scale-110 transition-transform"></i>
                        <span class="text-sm font-medium">Categories</span>
                    </a>
                    <a href="{{ route('customers.index') }}" class="flex flex-col items-center p-4 border border-border-color rounded-lg hover:border-primary hover:bg-primary-transparent transition-all group">
                        <i class="ti ti-users-group text-3xl text-success mb-2 group-hover:scale-110 transition-transform"></i>
                        <span class="text-sm font-medium">Customers</span>
                    </a>
                    <a href="{{ route('suppliers.index') }}" class="flex flex-col items-center p-4 border border-border-color rounded-lg hover:border-primary hover:bg-primary-transparent transition-all group">
                        <i class="ti ti-user-dollar text-3xl text-warning mb-2 group-hover:scale-110 transition-transform"></i>
                        <span class="text-sm font-medium">Suppliers</span>
                    </a>
                    <a href="{{ route('warehouses.index') }}" class="flex flex-col items-center p-4 border border-border-color rounded-lg hover:border-primary hover:bg-primary-transparent transition-all group">
                        <i class="ti ti-building-warehouse text-3xl text-purple-500 mb-2 group-hover:scale-110 transition-transform"></i>
                        <span class="text-sm font-medium">Warehouses</span>
                    </a>
                    <a href="{{ route('reports.sales') }}" class="flex flex-col items-center p-4 border border-border-color rounded-lg hover:border-primary hover:bg-primary-transparent transition-all group">
                        <i class="ti ti-chart-bar text-3xl text-danger mb-2 group-hover:scale-110 transition-transform"></i>
                        <span class="text-sm font-medium">Reports</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
