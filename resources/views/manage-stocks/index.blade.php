@extends('layouts.master')

@section('title', 'Manage Stocks')

@section('content')
<div class="page-header">
    <div class="add-item d-flex">
        <div class="page-title">
            <h4>Manage Stock</h4>
            <h6>View and manage product stock levels</h6>
        </div>
    </div>
    <ul class="table-top-head">
        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf"><img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img"></a></li>
        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel"><img src="{{ asset('assets/img/icons/excel.svg') }}" alt="img"></a></li>
        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="Print"><i data-feather="printer"></i></a></li>
        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh"><i data-feather="rotate-ccw"></i></a></li>
    </ul>
</div>

<div class="card table-list-card">
    <div class="card-body">
        <div class="table-top">
            <div class="search-set">
                <div class="search-input">
                    <a href="#" class="btn btn-searchset"><i data-feather="search"></i></a>
                    <input type="search" class="form-control" placeholder="Search">
                </div>
            </div>
            <div class="d-flex gap-2">
                <select class="form-select" style="width: 150px;">
                    <option>All Warehouses</option>
                    <option>Main Warehouse</option>
                    <option>Branch 1</option>
                    <option>Branch 2</option>
                </select>
                <select class="form-select" style="width: 150px;">
                    <option>All Categories</option>
                    <option>Electronics</option>
                    <option>Apparel</option>
                    <option>Groceries</option>
                </select>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table datanew">
                <thead>
                    <tr>
                        <th class="no-sort"><label class="checkboxs"><input type="checkbox" id="select-all"><span class="checkmarks"></span></label></th>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Category</th>
                        <th>Warehouse</th>
                        <th>Qty In Hand</th>
                        <th>Qty Alert</th>
                        <th>Status</th>
                        <th class="no-sort">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach([
                        ['Apple iPhone 14', 'IPH14-001', 'Electronics', 'Main Warehouse', 145, 20, 'In Stock'],
                        ['Samsung Galaxy S23', 'SGS23-002', 'Electronics', 'Main Warehouse', 85, 15, 'In Stock'],
                        ['MacBook Pro 16"', 'MBP16-003', 'Computers', 'Main Warehouse', 32, 10, 'In Stock'],
                        ['Nike Air Max', 'NAM-004', 'Footwear', 'Branch 1', 8, 10, 'Low Stock'],
                        ['Sony WH-1000XM5', 'SWXM5-005', 'Audio', 'Main Warehouse', 0, 5, 'Out of Stock'],
                        ['Dell XPS 13', 'DX13-006', 'Computers', 'Branch 2', 45, 10, 'In Stock'],
                        ['Adidas Ultraboost', 'AUB-007', 'Footwear', 'Branch 1', 5, 10, 'Low Stock'],
                        ['Canon EOS R5', 'CER5-008', 'Cameras', 'Main Warehouse', 18, 5, 'In Stock'],
                    ] as $product)
                    <tr>
                        <td><label class="checkboxs"><input type="checkbox"><span class="checkmarks"></span></label></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('assets/img/products/product' . rand(1,10) . '.jpg') }}" alt="Product" class="w-10 h-10 rounded me-2">
                                <span>{{ $product[0] }}</span>
                            </div>
                        </td>
                        <td>{{ $product[1] }}</td>
                        <td>{{ $product[2] }}</td>
                        <td><span class="badge bg-info-transparent">{{ $product[3] }}</span></td>
                        <td><strong>{{ $product[4] }}</strong></td>
                        <td>{{ $product[5] }}</td>
                        <td>
                            @if($product[6] === 'In Stock')
                                <span class="badge bg-success">{{ $product[6] }}</span>
                            @elseif($product[6] === 'Low Stock')
                                <span class="badge bg-warning">{{ $product[6] }}</span>
                            @else
                                <span class="badge bg-danger">{{ $product[6] }}</span>
                            @endif
                        </td>
                        <td class="action-table-data">
                            <div class="edit-delete-action">
                                <a class="me-2 p-2" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#update-stock">
                                    <i data-feather="edit"></i>
                                </a>
                                <a class="p-2" href="javascript:void(0);">
                                    <i data-feather="eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Update Stock Modal -->
<div class="modal fade" id="update-stock" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label">Product</label>
                        <input type="text" class="form-control" value="Apple iPhone 14" readonly>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Current Stock</label>
                            <input type="number" class="form-control" value="145" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Add/Remove Qty</label>
                            <input type="number" class="form-control" value="0">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Warehouse</label>
                        <select class="form-select">
                            <option>Main Warehouse</option>
                            <option>Branch 1</option>
                            <option>Branch 2</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Note</label>
                        <textarea class="form-control" rows="2" placeholder="Enter reason for stock update"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">Update Stock</button>
            </div>
        </div>
    </div>
</div>
@endsection
