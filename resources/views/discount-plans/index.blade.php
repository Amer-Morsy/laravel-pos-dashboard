@extends('layouts.master')

@section('title', 'Discount Plans')

@section('content')
<div class="page-header">
    <div class="add-item d-flex">
        <div class="page-title">
            <h4>Discount Plans</h4>
            <h6>Manage scheduled discount campaigns</h6>
        </div>
    </div>
    <div class="page-btn">
        <a href="javascript:void(0);" class="btn btn-primary">
            <i data-feather="plus-circle" class="me-2"></i>Add Plan
        </a>
    </div>
</div>

<div class="card table-list-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table datanew">
                <thead>
                    <tr>
                        <th class="no-sort"><label class="checkboxs"><input type="checkbox"><span class="checkmarks"></span></label></th>
                        <th>Plan Name</th>
                        <th>Products</th>
                        <th>Discount</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th class="no-sort">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach([
                        ['Weekend Sale', 45, '15%', '2026-01-18', '2026-01-19', 'Active'],
                        ['Monthly Clearance', 120, '30%', '2026-01-25', '2026-01-31', 'Scheduled'],
                        ['Flash Sale', 25, '50%', '2026-01-15', '2026-01-15', 'Completed'],
                        ['Member Exclusive', 80, '20%', '2026-01-01', '2026-03-31', 'Active'],
                    ] as $plan)
                    <tr>
                        <td><label class="checkboxs"><input type="checkbox"><span class="checkmarks"></span></label></td>
                        <td><strong>{{ $plan[0] }}</strong></td>
                        <td>{{ $plan[1] }} products</td>
                        <td class="font-bold text-success">{{ $plan[2] }}</td>
                        <td>{{ $plan[3] }}</td>
                        <td>{{ $plan[4] }}</td>
                        <td>
                            @if($plan[5] === 'Active')
                                <span class="badge bg-success">{{ $plan[5] }}</span>
                            @elseif($plan[5] === 'Scheduled')
                                <span class="badge bg-info">{{ $plan[5] }}</span>
                            @else
                                <span class="badge bg-secondary">{{ $plan[5] }}</span>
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
@endsection
