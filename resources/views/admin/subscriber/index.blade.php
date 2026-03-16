@extends('admin.layouts.app')

@section('content')
<style>
    div.dt-buttons {
        float: none;
    }
    div#subscriberTable_length {
        display: contents;
    }
    .summary-card {
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        transition: transform 0.2s;
    }
    .summary-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }
    .summary-card-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: white;
    }
    .plan-card {
        border-radius: 8px;
        box-shadow: 0 2px 4px rgb(243, 243, 243);
        margin-bottom: 16px;
        padding: 1rem 1.25rem;
    }
    .plan-card .plan-name {
        font-weight: 600;
        margin-bottom: 8px;
    }
    .plan-card .plan-stats {
        font-size: 0.9rem;
        color: #555;
    }
    .plan-card .plan-total {
        font-weight: 600;
        color: #333;
    }
    /* Active Subscribers by Plan - match design exactly */
    .plan-by-plan-section {
        margin-bottom: 24px;
    }
    .plan-by-plan-section .section-heading {
        font-weight: 700;
        font-size: 1.25rem;
        color: #333;
        margin-bottom: 1rem;
        text-align: left;
    }
    .plan-by-plan-item {
        background: #dee5ef;
        border-radius: 6px;
        padding: 1rem 1.25rem;
        margin-bottom: 10px;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
    }
    .plan-by-plan-item:last-child {
        margin-bottom: 0;
    }
    .plan-by-plan-item .plan-left {
        flex: 1;
        min-width: 200px;
    }
    .plan-by-plan-item .plan-name {
        font-weight: 700;
        font-size: 1rem;
        color: #333;
        margin-bottom: 6px;
    }
    .plan-by-plan-item .plan-counts {
        font-size: 0.9rem;
        color: #555;
    }
    .plan-by-plan-item .plan-right {
        text-align: right;
        flex-shrink: 0;
    }
    .plan-by-plan-item .plan-total {
        font-weight: 700;
        font-size: 1rem;
        color: #333;
        margin-bottom: 4px;
    }
    .plan-by-plan-item .plan-price {
        font-size: 0.875rem;
        color: #555;
        display: block;
    }
    .plan-by-plan-empty {
        background: #f5f5f5;
        border-radius: 6px;
        padding: 1.5rem;
        color: #777;
        text-align: center;
    }
    .giveaway-card {
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        margin-bottom: 24px;
    }
    .giveaway-card .card-header {
        font-weight: 600;
        background: #fff;
        border-bottom: 1px solid #eee;
        padding: 1rem 1.25rem;
        border-radius: 8px 8px 0 0;
    }
    .giveaway-card .card-body {
        padding: 1.25rem;
    }
    .giveaway-buttons {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 1rem;
    }
    .btn-draw-winner {
        background-color: #007bff;
        border-color: #007bff;
        color: #fff;
    }
    .btn-draw-winner:hover {
        background-color: #0069d9;
        border-color: #0062cc;
        color: #fff;
    }
    .btn-export-subscribers {
        background-color: #28a745;
        border-color: #28a745;
        color: #fff;
    }
    .btn-export-subscribers:hover {
        background-color: #218838;
        border-color: #1e7e34;
        color: #fff;
    }
    .winner-box {
        background: #e7f3ff;
        border: 1px solid #b3d7ff;
        border-radius: 8px;
        padding: 1rem 1.25rem;
        margin-top: 1rem;
        display: none;
    }
    .winner-box.show {
        display: block;
    }
    .winner-box .winner-label {
        color: #555;
        margin-bottom: 4px;
    }
    .winner-box .winner-name {
        font-weight: 600;
        font-size: 1.1rem;
    }
    .winner-box .winner-email {
        color: #555;
        font-size: 0.95rem;
    }
    .filter-section {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    /* Subscriber List - font and UI to match design */
    .subscriber-list-card {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        background: #fff;
    }
    .subscriber-list-card .card-title {
        font-weight: 700;
        font-size: 1.25rem;
        color: #333;
        margin-bottom: 1rem;
    }
    .subscriber-list-card .subscriber-list-controls label {
        font-size: 0.875rem;
        color: #555;
        font-weight: 400;
    }
    .subscriber-list-card #plan_status_filter,
    .subscriber-list-card #subscriberTable_length select,
    .subscriber-list-card #subscriberTable_filter input {
        font-size: 0.875rem;
        color: #333;
        border: 1px solid #ced4da;
        background: #fff;
        border-radius: 4px;
        padding: 0.375rem 0.75rem;
    }
    .subscriber-list-card #subscriberTable_filter input {
        margin-left: 0.5rem;
    }
    .subscriber-list-card #subscriberTable_length label,
    .subscriber-list-card #subscriberTable_filter label {
        margin-bottom: 0;
        font-weight: 400;
        font-size: 0.875rem;
        color: #555;
    }
    .subscriber-list-left #subscriberTable_length select {
        margin-left: 0.5rem;
    }
    #subscriberTable {
        font-size: 0.875rem;
        color: #555;
    }
    #subscriberTable thead th {
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 700;
        color: #333;
        border-color: #dee2e6;
        padding: 0.75rem;
        background: #fff;
    }
    #subscriberTable tbody td {
        color: #555;
        border-color: #eee;
        padding: 0.75rem;
        vertical-align: middle;
    }
    #subscriberTable .badge-success {
        background-color: #28a745;
        color: #fff;
        padding: 4px 12px;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    #subscriberTable .badge-danger {
        background-color: #dc3545;
        color: #fff;
        padding: 4px 12px;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    #subscriberTable .badge-secondary {
        background-color: #6c757d;
        color: #fff;
        padding: 4px 12px;
        border-radius: 4px;
        font-size: 0.75rem;
    }
    .dataTables_wrapper .dataTables_info {
        font-size: 0.875rem;
        color: #555;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border-radius: 4px;
        font-size: 0.875rem;
        padding: 0.375rem 0.75rem;
        border: 1px solid #dee2e6;
        background: #fff;
        color: #333;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: #333;
        border-color: #333;
        color: #fff;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #f8f9fa;
        border-color: #dee2e6;
        color: #333;
    }
</style>

<!-- Subscriber Analytics: Total & Active summary cards -->
<div class="row mb-4">
    <div class="col-md-12">
        <h5 class="mb-3">Subscriber Analytics</h5>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card summary-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Subscribers</h6>
                        <h3 class="mb-0">{{ $totalSubscribers ?? 0 }}</h3>
                    </div>
                    <div class="summary-card-icon" style="background-color: #007bff;">
                        <i class="fa fa-users"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card summary-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Active Subscribers</h6>
                        <h3 class="mb-0">{{ $totalActiveSubscriptions }}</h3>
                    </div>
                    <div class="summary-card-icon" style="background-color: #28a745;">
                        <!-- <i class="fa fa-user-check"></i> -->
                        <i class="fa-solid fa-hand-holding-dollar"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Active Subscribers by Plan - match design: heading + stacked cards with light grey bg -->
<div class="row">
    <div class="col-md-12 plan-by-plan-section">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-1">Active Subscribers by Plan</h5>
            </div>
            <div class="card-body"> @if(!empty($planBreakdown))
            @foreach($planBreakdown as $plan)
            @php
                $total = ($plan['monthly_count'] ?? 0) + ($plan['annual_count'] ?? 0);
            @endphp
            <div class="plan-by-plan-item">
                <div class="plan-left">
                    <div class="plan-name">{{ $plan['name'] }}</div>
                    <div class="plan-counts">
                        Monthly: {{ $plan['monthly_count'] ?? 0 }} <br> Annual: {{ $plan['annual_count'] ?? 0 }}
                    </div>
                </div>
                <div class="plan-right">
                    <div class="plan-total">{{ $total }} Total</div>
                    @if(!empty($plan['monthly_price']))
                        <span class="plan-price">Price: ${{ number_format((float)$plan['monthly_price'], 2) }}</span>
                    @endif
                    @if(!empty($plan['annual_price']))
                        
                        <span class="plan-price">Price: ${{ number_format((float)$plan['annual_price'], 2) }}</span>
                    @endif
                    @if(empty($plan['monthly_price']) && empty($plan['annual_price']))
                        <span class="plan-price">—</span>
                    @endif
                </div>
            </div>
            @endforeach
        @else
            <div class="plan-by-plan-empty">No subscription plans with active subscribers.</div>
        @endif
        </div>
    
        </div>
       
       
    </div>
</div>

<!-- Giveaway Drawing Section -->
<div class="row">
    <div class="col-md-12">
        <div class="card giveaway-card">
            <div class="card-header">Giveaway Drawing</div>
            <div class="card-body">
                <div class="giveaway-buttons">
                    <button type="button" class="btn btn-draw-winner" id="randomDrawBtn">
                        <i class="fa fa-gift"></i> Draw Random Winner
                    </button>
                    <a href="#" class="btn btn-export-subscribers" id="exportBtn">
                        <i class="fa fa-download"></i> Export All Subscribers
                    </a>
                </div>
                <div class="winner-box" id="winnerBox">
                    <div class="winner-label">And the winner is...</div>
                    <div class="winner-name"><i class="fa fa-star text-warning"></i> <span id="winnerUsername"></span></div>
                    <div class="winner-email" id="winnerEmail"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Subscriber List -->
<div class="row">
    <div class="col-md-12">
        <div class="tile">
            <div class="card subscriber-list-card">
                <div class="card-body">
                    <h5 class="card-title">Subscriber List</h5>
                    <div class="tile-body">
                        <div id="subscriberListControls" class="subscriber-list-controls d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
                            <div class="d-flex align-items-end flex-wrap gap-3 subscriber-list-left" id="subscriberTable_length_wrap"></div>
                            <div class="d-flex align-items-end flex-wrap gap-3 subscriber-list-right">
                                <div>
                                    <label for="plan_status_filter" class="d-block text-muted">Filter by Plan Status
                                    <select class="form-control form-control-sm" id="plan_status_filter" name="plan_status_filter" style="min-width: 140px;">
                                        <option value="">All</option>
                                        <option value="active">Active</option>
                                        <option value="expired">Expired</option>
                                    </select>
                                    </label>
                                </div>

                                <div id="subscriberTable_filter_wrap"></div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered" id="subscriberTable">
                                <thead>
                                    <tr>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>Plan</th>
                                        <th>Billing</th>
                                        <th>Price</th>
                                        <th>Active</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Filled by DataTables -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function showSwalOrAlert(options) {
        if (typeof Swal !== 'undefined' && Swal && typeof Swal.fire === 'function') {
            return Swal.fire(options);
        }

        if (options.icon === 'error') {
            alert(options.title ? options.title + ': ' + (options.text || '') : (options.text || 'An error occurred.'));
        } else {
            alert(options.text || options.title || '');
        }
    }

    function handleAjaxError(xhr, textStatus, error) {
        console.error('DataTable Error:', error);
        console.error('Response:', xhr.responseText);
        showSwalOrAlert({
            title: 'Failed to load data. Please try again.',
            icon: 'error'
        });
    }

    var table = $('#subscriberTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('admin.subscribers.index') }}",
            error: handleAjaxError,
            data: function (d) {
                d.plan_status = $('#plan_status_filter').val();
            }
        },
        columns: [
            { data: 'user_name', orderable: true },
            { data: 'email', orderable: true },
            { data: 'plan_name', orderable: false, searchable: false },
            { data: 'billing_frequency', orderable: false, searchable: false },
            { data: 'amount', orderable: false, searchable: false },
            { data: 'active_status', orderable: false, searchable: false }
        ],
        order: [[0, 'asc']],
        pageLength: 25,
        initComplete: function() {
            $('#subscriberTable_length').appendTo('#subscriberTable_length_wrap');
            $('#subscriberTable_filter').appendTo('#subscriberTable_filter_wrap');
        }
    });

    $('#plan_status_filter').change(function () {
        table.draw();
    });

    $('#exportBtn').click(function(e) {
        e.preventDefault();
        var planStatus = $('#plan_status_filter').val();
        var exportUrl = "{{ route('admin.subscribers.export') }}";
        if (planStatus) {
            exportUrl += '?plan_status=' + planStatus;
        }
        window.location.href = exportUrl;
    });

    $('#randomDrawBtn').click(function() {
        if (typeof Swal !== 'undefined' && Swal && typeof Swal.fire === 'function') {
            Swal.fire({
                title: 'Selecting Winner...',
                text: 'Please wait while we select a random subscriber.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
        }

        $.ajax({
            method: 'POST',
            url: "{{ route('admin.subscribers.random-draw') }}",
            data: {
                "_token": "{{ csrf_token() }}"
            },
            success: function(response) {
                if (typeof Swal !== 'undefined' && Swal && typeof Swal.close === 'function') {
                    Swal.close();
                }
                var box = $('#winnerBox');
                if (response.status) {
                    $('#winnerUsername').text(response.data.username);
                    $('#winnerEmail').text(response.data.email);
                    box.addClass('show');
                } else {
                    box.removeClass('show');
                    showSwalOrAlert({
                        title: 'No Winner',
                        text: response.message,
                        icon: 'info'
                    });
                }
            },
            error: function(xhr) {
                if (typeof Swal !== 'undefined' && Swal && typeof Swal.close === 'function') {
                    Swal.close();
                }
                $('#winnerBox').removeClass('show');
                showSwalOrAlert({
                    title: 'Error',
                    text: 'Failed to select winner. Please try again.',
                    icon: 'error'
                });
            }
        });
    });
</script>
@endsection
