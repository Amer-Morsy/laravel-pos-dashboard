@extends('layouts.master')

@section('title', 'Sub Categories')

@section('content')
<div class="page-header">
    <div class="add-item d-flex">
        <div class="page-title">
            <h4>Sub Category List</h4>
            <h6>Manage your sub categories</h6>
        </div>
    </div>
    <ul class="table-top-head">
        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf"><img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img"></a></li>
        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel"><img src="{{ asset('assets/img/icons/excel.svg') }}" alt="img"></a></li>
        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="Print"><i data-feather="printer"></i></a></li>
        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh"><i data-feather="rotate-ccw"></i></a></li>
    </ul>
    <div class="page-btn">
        <a href="javascript:void(0);" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-subcategory">
            <i data-feather="plus-circle" class="me-2"></i>Add Sub Category
        </a>
    </div>
</div>

<div class="card table-list-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table datanew">
                <thead>
                    <tr>
                        <th class="no-sort"><label class="checkboxs"><input type="checkbox" id="select-all"><span class="checkmarks"></span></label></th>
                        <th>Sub Category</th>
                        <th>Parent Category</th>
                        <th>Category Code</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th class="no-sort">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach([
                        ['Smartphones', 'Electronics', 'ELEC-SM', 'Mobile phones and accessories'],
                        ['Laptops', 'Electronics', 'ELEC-LP', 'Portable computers'],
                        ['T-Shirts', 'Apparel', 'APP-TS', 'Casual t-shirts'],
                        ['Jeans', 'Apparel', 'APP-JN', 'Denim jeans'],
                        ['Fruits', 'Groceries', 'GRO-FR', 'Fresh fruits'],
                        ['Vegetables', 'Groceries', 'GRO-VG', 'Fresh vegetables'],
                        ['Sofas', 'Furniture', 'FUR-SF', 'Living room sofas'],
                        ['Tables', 'Furniture', 'FUR-TB', 'Dining and office tables'],
                    ] as $subcat)
                    <tr>
                        <td><label class="checkboxs"><input type="checkbox"><span class="checkmarks"></span></label></td>
                        <td>{{ $subcat[0] }}</td>
                        <td><span class="badge bg-info-transparent">{{ $subcat[1] }}</span></td>
                        <td>{{ $subcat[2] }}</td>
                        <td>{{ Str::limit($subcat[3], 30) }}</td>
                        <td><span class="badge bg-success">Active</span></td>
                        <td class="action-table-data">
                            <div class="edit-delete-action">
                                <a class="me-2 p-2" href="javascript:void(0);">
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

<!-- Add Sub Category Modal -->
<div class="modal fade" id="add-subcategory" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Sub Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label">Parent Category <span class="text-danger">*</span></label>
                        <select class="form-select">
                            <option>Select Category</option>
                            <option>Electronics</option>
                            <option>Apparel</option>
                            <option>Groceries</option>
                            <option>Furniture</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sub Category Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" placeholder="Enter sub category name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category Code</label>
                        <input type="text" class="form-control" placeholder="Enter category code">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" rows="3" placeholder="Enter description"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">Save</button>
            </div>
        </div>
    </div>
</div>
@endsection
