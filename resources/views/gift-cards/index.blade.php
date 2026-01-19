@extends('layouts.master')

@section('title', 'Gift Cards')

@section('content')
<div class="page-header">
    <div class="add-item d-flex">
        <div class="page-title">
            <h4>Gift Cards</h4>
            <h6>Manage gift card programs</h6>
        </div>
    </div>
    <div class="page-btn">
        <a href="javascript:void(0);" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-giftcard">
            <i data-feather="plus-circle" class="me-2"></i>Create Gift Card
        </a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-lg-3 col-sm-6">
        <div class="dash-widget dash3">
            <div class="dash-widgetimg"><span><i class="ti ti-cards text-2xl"></i></span></div>
            <div class="dash-widgetcontent">
                <h5>150</h5>
                <h6>Total Gift Cards</h6>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6">
        <div class="dash-widget dash1">
            <div class="dash-widgetimg"><span><i class="ti ti-currency-dollar text-2xl"></i></span></div>
            <div class="dash-widgetcontent">
                <h5>$15,000</h5>
                <h6>Total Value</h6>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6">
        <div class="dash-widget dash2">
            <div class="dash-widgetimg"><span><i class="ti ti-check text-2xl"></i></span></div>
            <div class="dash-widgetcontent">
                <h5>82</h5>
                <h6>Redeemed</h6>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6">
        <div class="dash-widget dash4">
            <div class="dash-widgetimg"><span><i class="ti ti-clock text-2xl"></i></span></div>
            <div class="dash-widgetcontent">
                <h5>68</h5>
                <h6>Active</h6>
            </div>
        </div>
    </div>
</div>

<div class="card table-list-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table datanew">
                <thead>
                    <tr>
                        <th class="no-sort"><label class="checkboxs"><input type="checkbox" id="select-all"><span class="checkmarks"></span></label></th>
                        <th>Card Number</th>
                        <th>Recipient</th>
                        <th>Initial Value</th>
                        <th>Balance</th>
                        <th>Issue Date</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                        <th class="no-sort">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach([
                        ['GC-1234-5678-9012', 'John Doe', 100.00, 75.00, '2026-01-01', '2027-01-01', 'Active'],
                        ['GC-2345-6789-0123', 'Jane Smith', 50.00, 50.00, '2026-01-05', '2027-01-05', 'Active'],
                        ['GC-3456-7890-1234', 'Mike Johnson', 200.00, 0.00, '2025-12-01', '2026-12-01', 'Redeemed'],
                        ['GC-4567-8901-2345', 'Sarah Brown', 75.00, 25.00, '2025-11-15', '2026-11-15', 'Active'],
                        ['GC-5678-9012-3456', 'David Wilson', 150.00, 150.00, '2025-06-01', '2026-01-01', 'Expired'],
                    ] as $card)
                    <tr>
                        <td><label class="checkboxs"><input type="checkbox"><span class="checkmarks"></span></label></td>
                        <td><strong class="text-primary">{{ $card[0] }}</strong></td>
                        <td>{{ $card[1] }}</td>
                        <td>${{ number_format($card[2], 2) }}</td>
                        <td class="font-bold {{ $card[3] > 0 ? 'text-success' : 'text-muted' }}">${{ number_format($card[3], 2) }}</td>
                        <td>{{ $card[4] }}</td>
                        <td>{{ $card[5] }}</td>
                        <td>
                            @if($card[6] === 'Active')
                                <span class="badge bg-success">{{ $card[6] }}</span>
                            @elseif($card[6] === 'Redeemed')
                                <span class="badge bg-info">{{ $card[6] }}</span>
                            @else
                                <span class="badge bg-secondary">{{ $card[6] }}</span>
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
@endsection
