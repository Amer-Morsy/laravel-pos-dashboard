@extends('layouts.master')

@section('title', 'Expired Products')

@section('content')
<div class="page-header">
    <div class="add-item d-flex">
        <div class="page-title">
            <h4>Expired Products</h4>
            <h6>Manage your expired product inventory</h6>
        </div>
    </div>
    <ul class="table-top-head">
        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf"><img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img"></a></li>
        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel"><img src="{{ asset('assets/img/icons/excel.svg') }}" alt="img"></a></li>
        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="Print"><i data-feather="printer"></i></a></li>
        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh"><i data-feather="rotate-ccw"></i></a></li>
    </ul>
</div>

<!-- Alert -->
<div class="alert bg-danger-transparent text-danger p-4 rounded-lg mb-4 flex items-center">
    <i class="ti ti-alert-triangle text-2xl me-3"></i>
    <div>
        <p class="font-bold mb-1">Expired Products Alert</p>
        <p class="text-sm">You have 12 products that have expired. Please take necessary action.</p>
    </div>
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
        </div>
        <div class="table-responsive">
            <table class="table datanew">
                <thead>
                    <tr>
                        <th class="no-sort"><label class="checkboxs"><input type="checkbox" id="select-all"><span class="checkmarks"></span></label></th>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Manufactured Date</th>
                        <th>Expiry Date</th>
                        <th>Quantity</th>
                        <th>Days Expired</th>
                        <th class="no-sort">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach([
                        ['Organic Milk', 'MLK001', '2025-01-01', '2026-01-15', 24, 4],
                        ['Fresh Yogurt', 'YGT002', '2025-12-20', '2026-01-10', 50, 9],
                        ['Cheese Block', 'CHS003', '2025-11-15', '2026-01-05', 18, 14],
                        ['Butter Pack', 'BTR004', '2025-12-01', '2026-01-12', 35, 7],
                        ['Fresh Juice', 'JCE005', '2025-12-25', '2026-01-18', 42, 1],
                        ['Cream Cheese', 'CCH006', '2025-10-10', '2026-01-08', 15, 11],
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
                        <td><span class="text-danger">{{ $product[3] }}</span></td>
                        <td>{{ $product[4] }}</td>
                        <td><span class="badge bg-danger">{{ $product[5] }} days</span></td>
                        <td class="action-table-data">
                            <div class="edit-delete-action">
                                <a class="me-2 p-2" href="javascript:void(0);" data-bs-toggle="tooltip" title="Remove from Inventory">
                                    <i data-feather="archive" class="feather-archive"></i>
                                </a>
                                <a class="confirm-text p-2" href="javascript:void(0);">
                                    <i data-feather="trash-2" class="feather-trash-2"></i>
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
@endsection
