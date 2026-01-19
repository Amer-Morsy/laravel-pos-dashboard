@extends('layouts.master')

@section('title', 'Warranties')

@section('content')
<div class="page-header">
    <div class="add-item d-flex">
        <div class="page-title">
            <h4>Warranties</h4>
            <h6>Manage product warranty types</h6>
        </div>
    </div>
    <div class="page-btn">
        <a href="javascript:void(0);" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-warranty">
            <i data-feather="plus-circle" class="me-2"></i>Add Warranty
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
                        <th>Warranty Name</th>
                        <th>Duration</th>
                        <th>Description</th>
                        <th>Products</th>
                        <th>Status</th>
                        <th class="no-sort">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach([
                        ['Standard Warranty', '1 Year', 'Basic manufacturer warranty coverage', 125],
                        ['Extended Warranty', '2 Years', 'Extended coverage with additional benefits', 45],
                        ['Premium Warranty', '3 Years', 'Comprehensive coverage including accidental damage', 28],
                        ['Limited Warranty', '6 Months', 'Limited coverage for specific parts', 67],
                        ['Lifetime Warranty', 'Lifetime', 'Warranty for the lifetime of the product', 12],
                    ] as $warranty)
                    <tr>
                        <td><label class="checkboxs"><input type="checkbox"><span class="checkmarks"></span></label></td>
                        <td><strong>{{ $warranty[0] }}</strong></td>
                        <td><span class="badge bg-primary-transparent">{{ $warranty[1] }}</span></td>
                        <td>{{ Str::limit($warranty[2], 40) }}</td>
                        <td>{{ $warranty[3] }}</td>
                        <td><span class="badge bg-success">Active</span></td>
                        <td class="action-table-data">
                            <div class="edit-delete-action">
                                <a class="me-2 p-2" href="javascript:void(0);"><i data-feather="edit"></i></a>
                                <a class="confirm-text p-2" href="javascript:void(0);"><i data-feather="trash-2"></i></a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Warranty Modal -->
<div class="modal fade" id="add-warranty" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Warranty</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label">Warranty Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" placeholder="Enter warranty name">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Duration <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" placeholder="Duration">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Period</label>
                            <select class="form-select">
                                <option>Days</option>
                                <option>Months</option>
                                <option selected>Years</option>
                                <option>Lifetime</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" rows="3" placeholder="Enter warranty description"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">Save Warranty</button>
            </div>
        </div>
    </div>
</div>
@endsection
