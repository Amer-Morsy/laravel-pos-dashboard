@extends('layouts.master')

@section('title', 'Stock Transfer')

@section('content')
<div class="page-header">
    <div class="add-item d-flex">
        <div class="page-title">
            <h4>Stock Transfer</h4>
            <h6>Transfer stock between warehouses</h6>
        </div>
    </div>
    <div class="page-btn">
        <a href="javascript:void(0);" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-transfer">
            <i data-feather="plus-circle" class="me-2"></i>Add Transfer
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
                        <th>Transfer ID</th>
                        <th>Date</th>
                        <th>From Warehouse</th>
                        <th>To Warehouse</th>
                        <th>Products</th>
                        <th>Total Qty</th>
                        <th>Status</th>
                        <th class="no-sort">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach([
                        ['TRF-001', '2026-01-19', 'Main Warehouse', 'Branch 1', 5, 120, 'Completed'],
                        ['TRF-002', '2026-01-18', 'Main Warehouse', 'Branch 2', 3, 75, 'Completed'],
                        ['TRF-003', '2026-01-17', 'Branch 1', 'Main Warehouse', 2, 30, 'Pending'],
                        ['TRF-004', '2026-01-16', 'Branch 2', 'Branch 1', 4, 85, 'In Transit'],
                        ['TRF-005', '2026-01-15', 'Main Warehouse', 'Branch 1', 6, 150, 'Completed'],
                    ] as $transfer)
                    <tr>
                        <td><label class="checkboxs"><input type="checkbox"><span class="checkmarks"></span></label></td>
                        <td><a href="#" class="text-primary">{{ $transfer[0] }}</a></td>
                        <td>{{ $transfer[1] }}</td>
                        <td><span class="badge bg-secondary-transparent">{{ $transfer[2] }}</span></td>
                        <td><span class="badge bg-info-transparent">{{ $transfer[3] }}</span></td>
                        <td>{{ $transfer[4] }} items</td>
                        <td><strong>{{ $transfer[5] }}</strong></td>
                        <td>
                            @if($transfer[6] === 'Completed')
                                <span class="badge bg-success">{{ $transfer[6] }}</span>
                            @elseif($transfer[6] === 'Pending')
                                <span class="badge bg-warning">{{ $transfer[6] }}</span>
                            @else
                                <span class="badge bg-info">{{ $transfer[6] }}</span>
                            @endif
                        </td>
                        <td class="action-table-data">
                            <div class="edit-delete-action">
                                <a class="me-2 p-2" href="javascript:void(0);"><i data-feather="eye"></i></a>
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

<!-- Add Transfer Modal -->
<div class="modal fade" id="add-transfer" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Stock Transfer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">From Warehouse <span class="text-danger">*</span></label>
                            <select class="form-select">
                                <option>Select Source Warehouse</option>
                                <option>Main Warehouse</option>
                                <option>Branch 1</option>
                                <option>Branch 2</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">To Warehouse <span class="text-danger">*</span></label>
                            <select class="form-select">
                                <option>Select Destination Warehouse</option>
                                <option>Main Warehouse</option>
                                <option>Branch 1</option>
                                <option>Branch 2</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Select Products</label>
                        <select class="form-select select2" multiple>
                            <option>Apple iPhone 14</option>
                            <option>Samsung Galaxy S23</option>
                            <option>MacBook Pro 16"</option>
                            <option>Nike Air Max</option>
                        </select>
                    </div>
                    <div class="table-responsive mb-3">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Available Qty</th>
                                    <th>Transfer Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Apple iPhone 14</td>
                                    <td>145</td>
                                    <td><input type="number" class="form-control form-control-sm" style="width: 100px;" value="10"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Note</label>
                        <textarea class="form-control" rows="2" placeholder="Enter transfer note"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">Create Transfer</button>
            </div>
        </div>
    </div>
</div>
@endsection
