@extends('layouts.master')

@section('title', 'Coupons')

@section('content')
<div class="page-header">
    <div class="add-item d-flex">
        <div class="page-title">
            <h4>Coupons</h4>
            <h6>Manage discount coupons</h6>
        </div>
    </div>
    <div class="page-btn">
        <a href="javascript:void(0);" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-coupon">
            <i data-feather="plus-circle" class="me-2"></i>Add Coupon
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
                        <th>Coupon Code</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Discount</th>
                        <th>Min Purchase</th>
                        <th>Valid From</th>
                        <th>Valid To</th>
                        <th>Used</th>
                        <th>Status</th>
                        <th class="no-sort">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach([
                        ['SAVE20', 'Summer Sale', 'Percentage', '20%', 100, '2026-01-01', '2026-03-31', 145, 'Active'],
                        ['FLAT50', 'Flat Discount', 'Fixed', '$50', 200, '2026-01-15', '2026-02-28', 78, 'Active'],
                        ['NEWYEAR', 'New Year Special', 'Percentage', '15%', 50, '2026-01-01', '2026-01-15', 320, 'Expired'],
                        ['WELCOME10', 'Welcome Offer', 'Percentage', '10%', 0, '2026-01-01', '2026-12-31', 892, 'Active'],
                        ['VIP25', 'VIP Members', 'Percentage', '25%', 500, '2026-01-01', '2026-06-30', 45, 'Active'],
                    ] as $coupon)
                    <tr>
                        <td><label class="checkboxs"><input type="checkbox"><span class="checkmarks"></span></label></td>
                        <td><strong class="text-primary">{{ $coupon[0] }}</strong></td>
                        <td>{{ $coupon[1] }}</td>
                        <td><span class="badge bg-secondary-transparent">{{ $coupon[2] }}</span></td>
                        <td class="font-bold text-success">{{ $coupon[3] }}</td>
                        <td>${{ $coupon[4] }}</td>
                        <td>{{ $coupon[5] }}</td>
                        <td>{{ $coupon[6] }}</td>
                        <td>{{ $coupon[7] }}</td>
                        <td>
                            @if($coupon[8] === 'Active')
                                <span class="badge bg-success">{{ $coupon[8] }}</span>
                            @else
                                <span class="badge bg-secondary">{{ $coupon[8] }}</span>
                            @endif
                        </td>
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

<!-- Add Coupon Modal -->
<div class="modal fade" id="add-coupon" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Coupon</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Coupon Code <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="e.g., SAVE20">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Coupon name">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Discount Type</label>
                            <select class="form-select">
                                <option>Percentage</option>
                                <option>Fixed Amount</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Discount Value</label>
                            <input type="number" class="form-control" placeholder="20">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Min Purchase</label>
                            <input type="number" class="form-control" placeholder="0">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Valid From</label>
                            <input type="date" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Valid To</label>
                            <input type="date" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Usage Limit (optional)</label>
                        <input type="number" class="form-control" placeholder="Leave empty for unlimited">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">Save Coupon</button>
            </div>
        </div>
    </div>
</div>
@endsection
