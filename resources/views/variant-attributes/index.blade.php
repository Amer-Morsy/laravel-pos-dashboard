@extends('layouts.master')

@section('title', 'Variant Attributes')

@section('content')
<div class="page-header">
    <div class="add-item d-flex">
        <div class="page-title">
            <h4>Variant Attributes</h4>
            <h6>Manage product variants like size, color, etc.</h6>
        </div>
    </div>
    <div class="page-btn">
        <a href="javascript:void(0);" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-attribute">
            <i data-feather="plus-circle" class="me-2"></i>Add Attribute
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
                        <th>Attribute Name</th>
                        <th>Values</th>
                        <th>Products Using</th>
                        <th>Status</th>
                        <th class="no-sort">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><label class="checkboxs"><input type="checkbox"><span class="checkmarks"></span></label></td>
                        <td><strong>Size</strong></td>
                        <td>
                            <span class="badge bg-secondary-transparent me-1">XS</span>
                            <span class="badge bg-secondary-transparent me-1">S</span>
                            <span class="badge bg-secondary-transparent me-1">M</span>
                            <span class="badge bg-secondary-transparent me-1">L</span>
                            <span class="badge bg-secondary-transparent">XL</span>
                        </td>
                        <td>45</td>
                        <td><span class="badge bg-success">Active</span></td>
                        <td class="action-table-data">
                            <div class="edit-delete-action">
                                <a class="me-2 p-2" href="javascript:void(0);"><i data-feather="edit"></i></a>
                                <a class="confirm-text p-2" href="javascript:void(0);"><i data-feather="trash-2"></i></a>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><label class="checkboxs"><input type="checkbox"><span class="checkmarks"></span></label></td>
                        <td><strong>Color</strong></td>
                        <td>
                            <span class="badge" style="background:#000;color:#fff">Black</span>
                            <span class="badge" style="background:#fff;color:#000;border:1px solid #ddd">White</span>
                            <span class="badge" style="background:#ff0000;color:#fff">Red</span>
                            <span class="badge" style="background:#0000ff;color:#fff">Blue</span>
                            <span class="badge" style="background:#00ff00;color:#000">Green</span>
                        </td>
                        <td>78</td>
                        <td><span class="badge bg-success">Active</span></td>
                        <td class="action-table-data">
                            <div class="edit-delete-action">
                                <a class="me-2 p-2" href="javascript:void(0);"><i data-feather="edit"></i></a>
                                <a class="confirm-text p-2" href="javascript:void(0);"><i data-feather="trash-2"></i></a>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><label class="checkboxs"><input type="checkbox"><span class="checkmarks"></span></label></td>
                        <td><strong>Material</strong></td>
                        <td>
                            <span class="badge bg-secondary-transparent me-1">Cotton</span>
                            <span class="badge bg-secondary-transparent me-1">Polyester</span>
                            <span class="badge bg-secondary-transparent me-1">Leather</span>
                            <span class="badge bg-secondary-transparent">Silk</span>
                        </td>
                        <td>32</td>
                        <td><span class="badge bg-success">Active</span></td>
                        <td class="action-table-data">
                            <div class="edit-delete-action">
                                <a class="me-2 p-2" href="javascript:void(0);"><i data-feather="edit"></i></a>
                                <a class="confirm-text p-2" href="javascript:void(0);"><i data-feather="trash-2"></i></a>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td><label class="checkboxs"><input type="checkbox"><span class="checkmarks"></span></label></td>
                        <td><strong>Storage</strong></td>
                        <td>
                            <span class="badge bg-secondary-transparent me-1">64GB</span>
                            <span class="badge bg-secondary-transparent me-1">128GB</span>
                            <span class="badge bg-secondary-transparent me-1">256GB</span>
                            <span class="badge bg-secondary-transparent">512GB</span>
                        </td>
                        <td>15</td>
                        <td><span class="badge bg-success">Active</span></td>
                        <td class="action-table-data">
                            <div class="edit-delete-action">
                                <a class="me-2 p-2" href="javascript:void(0);"><i data-feather="edit"></i></a>
                                <a class="confirm-text p-2" href="javascript:void(0);"><i data-feather="trash-2"></i></a>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Attribute Modal -->
<div class="modal fade" id="add-attribute" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Variant Attribute</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label">Attribute Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" placeholder="e.g., Size, Color, Material">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Attribute Values <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" placeholder="Enter values separated by commas">
                        <small class="text-muted">Example: Small, Medium, Large, X-Large</small>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">Save Attribute</button>
            </div>
        </div>
    </div>
</div>
@endsection
