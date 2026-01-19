@extends('layouts.master')

@section('title', 'Brands')

@section('content')
<div class="page-header">
    <div class="add-item d-flex">
        <div class="page-title">
            <h4>Brands</h4>
            <h6>Manage your product brands</h6>
        </div>
    </div>
    <ul class="table-top-head">
        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf"><img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img"></a></li>
        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel"><img src="{{ asset('assets/img/icons/excel.svg') }}" alt="img"></a></li>
        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="Print"><i data-feather="printer" class="feather-rotate-ccw"></i></a></li>
        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh"><i data-feather="rotate-ccw" class="feather-rotate-ccw"></i></a></li>
        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i data-feather="chevron-up" class="feather-chevron-up"></i></a></li>
    </ul>
    <div class="page-btn">
        <a href="javascript:void(0);" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-brand">
            <i data-feather="plus-circle" class="me-2"></i>Add New Brand
        </a>
    </div>
</div>

<div class="card table-list-card">
    <div class="card-body">
        <div class="table-top">
            <div class="search-set">
                <div class="search-input">
                    <a href="#" class="btn btn-searchset"><i data-feather="search" class="feather-search"></i></a>
                    <input type="search" class="form-control" placeholder="Search">
                </div>
            </div>
            <div class="search-path">
                <a class="btn btn-filter" id="filter_search">
                    <i data-feather="filter" class="filter-icon"></i>
                    <span><img src="{{ asset('assets/img/icons/closes.svg') }}" alt="img"></span>
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table datanew">
                <thead>
                    <tr>
                        <th class="no-sort"><label class="checkboxs"><input type="checkbox" id="select-all"><span class="checkmarks"></span></label></th>
                        <th>Brand</th>
                        <th>Logo</th>
                        <th>Products</th>
                        <th>Status</th>
                        <th>Created On</th>
                        <th class="no-sort">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach([
                        ['Apple', 'brand-01.png', 25, 'Active'],
                        ['Samsung', 'brand-02.png', 42, 'Active'],
                        ['Nike', 'brand-03.png', 18, 'Active'],
                        ['Adidas', 'brand-04.png', 32, 'Active'],
                        ['Sony', 'brand-05.png', 15, 'Inactive'],
                        ['LG', 'brand-06.png', 22, 'Active'],
                        ['HP', 'brand-07.png', 28, 'Active'],
                        ['Dell', 'brand-08.png', 19, 'Inactive'],
                    ] as $index => $brand)
                    <tr>
                        <td><label class="checkboxs"><input type="checkbox"><span class="checkmarks"></span></label></td>
                        <td>{{ $brand[0] }}</td>
                        <td><img src="{{ asset('assets/img/brand/' . $brand[1]) }}" alt="Brand" class="w-10 h-10 rounded"></td>
                        <td>{{ $brand[2] }}</td>
                        <td><span class="badge {{ $brand[3] === 'Active' ? 'bg-success' : 'bg-danger' }}">{{ $brand[3] }}</span></td>
                        <td>{{ now()->subDays($index * 5)->format('d M Y') }}</td>
                        <td class="action-table-data">
                            <div class="edit-delete-action">
                                <a class="me-2 p-2" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#edit-brand">
                                    <i data-feather="edit" class="feather-edit"></i>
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

<!-- Add Brand Modal -->
<div class="modal fade" id="add-brand" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Brand</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label">Brand Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" placeholder="Enter brand name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Brand Logo</label>
                        <div class="image-upload">
                            <input type="file">
                            <div class="image-uploads">
                                <i data-feather="upload" class="me-2"></i>
                                <h4>Upload Image</h4>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">Save Brand</button>
            </div>
        </div>
    </div>
</div>
@endsection
