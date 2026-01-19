@extends('layouts.master')

@section('title', 'Print Barcode')

@section('content')
<div class="page-header">
    <div class="add-item d-flex">
        <div class="page-title">
            <h4>Print Barcode</h4>
            <h6>Generate and print product barcodes</h6>
        </div>
    </div>
</div>

<div class="row">
    <!-- Settings Panel -->
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Barcode Settings</h5>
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
                            <option>Sony WH-1000XM5</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Barcode Symbol</label>
                        <select class="form-select">
                            <option>Code 128</option>
                            <option>Code 39</option>
                            <option>EAN-13</option>
                            <option>EAN-8</option>
                            <option>UPC-A</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Paper Size</label>
                            <select class="form-select">
                                <option>A4</option>
                                <option>Letter</option>
                                <option>36mm x 25mm</option>
                                <option>40mm x 30mm</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Quantity</label>
                            <input type="number" class="form-control" value="10" min="1">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Show on Label</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" checked id="showName">
                            <label class="form-check-label" for="showName">Product Name</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" checked id="showPrice">
                            <label class="form-check-label" for="showPrice">Price</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" checked id="showSku">
                            <label class="form-check-label" for="showSku">SKU</label>
                        </div>
                    </div>
                    <button type="button" class="btn btn-primary w-100">
                        <i class="ti ti-barcode me-2"></i>Generate Barcode
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Preview Panel -->
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Barcode Preview</h5>
                <button class="btn btn-sm btn-primary">
                    <i class="ti ti-printer me-1"></i>Print
                </button>
            </div>
            <div class="card-body">
                <div class="row g-3" id="barcode-preview">
                    @for($i = 0; $i < 10; $i++)
                    <div class="col-md-4">
                        <div class="border rounded p-3 text-center">
                            <p class="mb-1 text-sm font-medium">Apple iPhone 14</p>
                            <img src="{{ asset('assets/img/barcode/barcode1.png') }}" alt="Barcode" class="img-fluid my-2" style="height: 50px;">
                            <p class="mb-0 text-xs text-muted">SKU: IPH14-001</p>
                            <p class="mb-0 font-bold">$999.00</p>
                        </div>
                    </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
