@extends('layouts.master')

@section('title', 'POS Orders')

@section('content')
<div class="page-header">
    <div class="add-item d-flex">
        <div class="page-title">
            <h4>POS Orders</h4>
            <h6>View all point of sale transactions</h6>
        </div>
    </div>
    <ul class="table-top-head">
        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf"><img src="{{ asset('assets/img/icons/pdf.svg') }}" alt="img"></a></li>
        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel"><img src="{{ asset('assets/img/icons/excel.svg') }}" alt="img"></a></li>
        <li><a data-bs-toggle="tooltip" data-bs-placement="top" title="Print"><i data-feather="printer"></i></a></li>
    </ul>
    <div class="page-btn">
        <a href="{{ route('pos.index') }}" class="btn btn-primary">
            <i class="ti ti-device-laptop me-2"></i>Open POS
        </a>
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
            <div class="d-flex gap-2">
                <input type="date" class="form-control" style="width: 150px;">
                <select class="form-select" style="width: 150px;">
                    <option>All Status</option>
                    <option>Completed</option>
                    <option>Pending</option>
                    <option>Cancelled</option>
                </select>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table datanew">
                <thead>
                    <tr>
                        <th class="no-sort"><label class="checkboxs"><input type="checkbox" id="select-all"><span class="checkmarks"></span></label></th>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Cashier</th>
                        <th>Items</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th class="no-sort">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach([
                        ['POS-0001', '2026-01-19 14:32', 'John Doe', 'Admin', 5, 1250.00, 'Cash', 'Completed'],
                        ['POS-0002', '2026-01-19 13:45', 'Jane Smith', 'Sarah', 3, 890.00, 'Card', 'Completed'],
                        ['POS-0003', '2026-01-19 12:20', 'Walk-in Customer', 'Admin', 2, 450.00, 'Cash', 'Completed'],
                        ['POS-0004', '2026-01-19 11:15', 'Mike Johnson', 'Sarah', 7, 2150.00, 'Card', 'Pending'],
                        ['POS-0005', '2026-01-19 10:30', 'Sarah Brown', 'Admin', 1, 99.00, 'Cash', 'Completed'],
                        ['POS-0006', '2026-01-18 16:45', 'Walk-in Customer', 'Admin', 4, 680.00, 'Cash', 'Cancelled'],
                    ] as $order)
                    <tr>
                        <td><label class="checkboxs"><input type="checkbox"><span class="checkmarks"></span></label></td>
                        <td><a href="#" class="text-primary font-bold">{{ $order[0] }}</a></td>
                        <td>{{ $order[1] }}</td>
                        <td>{{ $order[2] }}</td>
                        <td>{{ $order[3] }}</td>
                        <td>{{ $order[4] }} items</td>
                        <td class="font-bold">${{ number_format($order[5], 2) }}</td>
                        <td><span class="badge {{ $order[6] === 'Cash' ? 'bg-success-transparent' : 'bg-info-transparent' }}">{{ $order[6] }}</span></td>
                        <td>
                            @if($order[7] === 'Completed')
                                <span class="badge bg-success">{{ $order[7] }}</span>
                            @elseif($order[7] === 'Pending')
                                <span class="badge bg-warning">{{ $order[7] }}</span>
                            @else
                                <span class="badge bg-danger">{{ $order[7] }}</span>
                            @endif
                        </td>
                        <td class="action-table-data">
                            <div class="edit-delete-action">
                                <a class="me-2 p-2" href="javascript:void(0);"><i data-feather="eye"></i></a>
                                <a class="me-2 p-2" href="javascript:void(0);"><i data-feather="printer"></i></a>
                                <a class="me-2 p-2" href="javascript:void(0);"><i data-feather="download"></i></a>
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
