@extends('layouts.master')

@section('title', 'Print QR Code')

@section('content')
<div class="page-header">
    <div class="add-item d-flex">
        <div class="page-title">
            <h4>Print QR Code</h4>
            <h6>Generate and print product QR codes</h6>
        </div>
    </div>
</div>

<div class="row">
    <!-- Settings Panel -->
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">QR Code Settings</h5>
            </div>
            <div class="card-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label">Select Product</label>
                        <select class="form-select select2">
                            <option>Choose Product</option>
                            <option>Apple iPhone 14 Pro</option>
                            <option>Samsung Galaxy S23</option>
                            <option>MacBook Pro 16"</option>
                            <option>Dell XPS 13</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">QR Size</label>
                            <select class="form-select">
                                <option>Small (100x100)</option>
                                <option>Medium (150x150)</option>
                                <option selected>Large (200x200)</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Quantity</label>
                            <input type="number" class="form-control" value="10" min="1">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Include Information</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" checked id="qrName">
                            <label class="form-check-label" for="qrName">Product Name</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" checked id="qrPrice">
                            <label class="form-check-label" for="qrPrice">Price</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="qrUrl">
                            <label class="form-check-label" for="qrUrl">Product URL</label>
                        </div>
                    </div>
                    <button type="button" class="btn btn-primary w-100">
                        <i class="ti ti-qrcode me-2"></i>Generate QR Code
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Preview Panel -->
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">QR Code Preview</h5>
                <button class="btn btn-sm btn-primary">
                    <i class="ti ti-printer me-1"></i>Print
                </button>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @for($i = 0; $i < 6; $i++)
                    <div class="col-md-4">
                        <div class="border rounded p-3 text-center">
                            <img src="{{ asset('assets/img/qr/qrcode1.png') }}" alt="QR Code" class="img-fluid mb-2" style="width: 100px; height: 100px;">
                            <p class="mb-0 text-sm font-medium">Apple iPhone 14</p>
                            <p class="mb-0 font-bold text-primary">$999.00</p>
                        </div>
                    </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
