@extends('admin.layouts.app')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/common/css/bootstrap-datepicker.min.css') }}" />
@endsection

@section('content')
<style>
    .tile-height {
        min-height: 125px;
        height: auto !important;
    }

    div.dt-buttons {
        float: none;
    }
    div#affiliateTable_length {
        display: contents;
    }
    .action-width {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        justify-content: center;
        align-items: center;
    }
    .action-width .btn {
        padding: 5px 10px;
        min-width: 35px;
        border-radius: 4px;
        transition: all 0.3s ease;
    }
    .action-width .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
    .action-width .btn-info {
        background-color: #17a2b8;
        border-color: #17a2b8;
        color: #fff;
    }
    .action-width .btn-info:hover {
        background-color: #138496;
        border-color: #117a8b;
    }
    .action-width .btn-warning {
        background-color: #ffc107;
        border-color: #ffc107;
        color: #212529;
    }
    .action-width .btn-warning:hover {
        background-color: #e0a800;
        border-color: #d39e00;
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
        min-width: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: white;
    }
    .filter-section {
        background: #f8f9fa;
        padding: 1.25rem;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    .filter-section .row {
        margin-bottom: -0.75rem;
    }
    .filter-section .form-group-like {
        margin-bottom: 0.75rem;
    }
    .filter-section-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: flex-start;
        align-items: center;
    }
    .filter-section-buttons .btn {
        margin-bottom: 0.5rem;
    }
    @media (min-width: 768px) {
        .filter-section-buttons {
            justify-content: flex-end;
        }
    }

    .payout-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        margin-right: 8px;
    }
    .payout-percentage {
        background-color: #e3f2fd;
        color: #1976d2;
        border: 1px solid #90caf9;
    }
    .payout-flatfee {
        background-color: #fff3e0;
        color: #e65100;
        border: 1px solid #ffb74d;
    }
    .payout-value {
        font-weight: 600;
        color: #333;
        font-size: 14px;
    }
    #affiliateTable th:nth-child(3),
    #affiliateTable td:nth-child(3) {
        min-width: 80px;
        white-space: nowrap;
    }
    @media (min-width: 992px) {
        #affiliateTable th:nth-child(3),
        #affiliateTable td:nth-child(3) {
            min-width: 120px;
        }
    }

    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .table-responsive .table {
        margin-bottom: 0;
    }

    select.form-control, .select2-container--default select.select2-selection--single, .select2-container--default .select2-selection--single select.select2-search__field, select.typeahead, select.tt-query, select.tt-hint {
        padding: 0.875rem 1.375rem !important;
    }
    @media (max-width: 767px) {
        select.form-control, .select2-container--default .select2-selection--single {
            padding: 0.5rem 0.75rem !important;
        }
    }

    /* DataTables responsive: length and search stack on small screens */
    @media (max-width: 767px) {
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            float: none !important;
            text-align: left;
            margin-bottom: 0.75rem;
        }
        .dataTables_wrapper .dataTables_filter input {
            width: 100% !important;
            max-width: 100%;
            margin-left: 0 !important;
        }
        .dataTables_wrapper .dataTables_paginate {
            margin-top: 0.75rem;
        }
    }
</style>

<div class="row">
    <!-- Summary Cards -->
    <div class="col-12 col-sm-6 col-lg-4 mb-4">
        <div class="card summary-card h-100">
            <div class="card-body tile-height">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="min-w-0 flex-grow-1">
                        <h6 class="text-muted mb-2">Total Affiliates</h6>
                        <h3 class="mb-0">{{ $totalAffiliates }}</h3>
                    </div>
                    <div class="summary-card-icon flex-shrink-0" style="background-color: #007bff;">
                        <i class="fa fa-users"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-4 mb-4">
        <div class="card summary-card h-100">
            <div class="card-body tile-height">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="min-w-0 flex-grow-1">
                        <h6 class="text-muted mb-2">Total Active Subscribers</h6>
                        <h6 class="text-muted mb-2">(from Affiliates)</h6>
                        <h3 class="mb-0">{{ $totalActiveSubs }}</h3>
                    </div>
                    <div class="summary-card-icon flex-shrink-0" style="background-color: #28a745;">
                        <i class="fa fa-user"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-4 mb-4">
        <div class="card summary-card h-100">
            <div class="card-body tile-height">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="min-w-0 flex-grow-1">
                        <h6 class="text-muted mb-2">Total Monthly Payouts Due</h6>
                        <h3 class="mb-0">${{ number_format($totalMonthlyPayouts, 2) }}</h3>
                    </div>
                    <div class="summary-card-icon flex-shrink-0" style="background-color: #ffc107;">
                        <i class="fa fa-money"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="row">
    <div class="col-12">
        <div class="filter-section">
            <div class="row align-items-end">
                <div class="col-12 col-sm-6 col-md-4 col-lg-2 form-group-like">
                    <label for="start_date">Start Date</label>
                    <input type="text" class="form-control affiliate-date" id="start_date" name="start_date" value="{{ $startDate ? \Carbon\Carbon::parse($startDate)->format('m-d-Y') : '' }}" placeholder="" autocomplete="off">
                </div>
                <div class="col-12 col-sm-6 col-md-4 col-lg-2 form-group-like">
                    <label for="end_date">End Date</label>
                    <input type="text" class="form-control affiliate-date" id="end_date" name="end_date" value="{{ $endDate ? \Carbon\Carbon::parse($endDate)->format('m-d-Y') : '' }}" placeholder="" autocomplete="off">
                </div>
                <div class="col-12 col-md-4 col-lg-3 form-group-like">
                    <label for="campaign_filter">Filter by Campaign</label>
                    <select class="form-control" id="campaign_filter" name="campaign_filter">
                        <option value="">All Campaigns</option>
                        @foreach($campaigns as $campaign)
                            <option value="{{ $campaign->campaign_code }}">{{ $campaign->campaign_code }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-lg-5 form-group-like filter-section-buttons">
                    <a href="{{ route('admin.affiliates.create') }}" class="btn btn-primary">
                        <i class="icon-plus"></i> Create Affiliate
                    </a>
                    <a href="{{ route('admin.affiliates.export') }}" id="exportAffiliatesBtn" class="btn btn-success">
                        <i class="icon-download"></i> Export Data
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Affiliate Table -->
<div class="row">
    <div class="col-12">
        <div class="tile">
            <div class="card">
                <div class="card-body">
                    <div class="tile-body">
                        <div class="table-responsive" style="min-width: 0;">

                            <table class="table table-hover table-bordered mb-0" id="affiliateTable" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>Affiliate Name</th>
                                        <th>Campaign Code</th>
                                        <th style="min-width: 40px; width: 40px;">Payout Setting</th>
                                        <th>Active Subs</th>
                                        <th>New Subs (Period)</th>
                                        <th>Cancels (Period)</th>
                                        <th>Gross Revenue</th>
                                        <th>Payout Due</th>
                                        <th>Action</th>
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
    function handleAjaxError(xhr, textStatus, error) {
        console.error('DataTable Error:', error);
        console.error('Response:', xhr.responseText);
        Swal.fire({
            toast: true,
            position: 'top-end',
            title: 'Failed to load data. Please try again.',
            icon: 'error',
            timer: 3000,
            showConfirmButton: false
        });
    }

    // Display: m-d-y | Send to server: y-m-d
    function getDateValueYmd($el) {
        if (!$el.length) return '';
        var dt = $el.datepicker('getDate');
        if (!dt) return '';
        var y = dt.getFullYear();
        var m = ('0' + (dt.getMonth() + 1)).slice(-2);
        var d = ('0' + dt.getDate()).slice(-2);
        return y + '-' + m + '-' + d;
    }

    $('.affiliate-date').datepicker({
        format: 'mm-dd-yyyy',
        autoclose: true,
        orientation: 'auto',
        todayHighlight: true
    });

    var table = $('#affiliateTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('admin.affiliates.index') }}",
            error: handleAjaxError,
            data: function (d) {
                d.start_date = getDateValueYmd($('#start_date'));
                d.end_date = getDateValueYmd($('#end_date'));
                d.campaign_filter = $('#campaign_filter').val() || '';
            }
        },
        columns: [
            { data: 'name', orderable: true },
            { data: 'campaign_code', orderable: true },
            { data: 'payout_setting', orderable: false },
            { data: 'active_subscribers', searchable: false, orderable: false },
            { data: 'new_subscribers', searchable: false, orderable: false },
            { data: 'cancellations', searchable: false, orderable: false },
            { data: 'gross_revenue', searchable: false, orderable: false },
            { data: 'payout_due', searchable: false, orderable: false },
            { data: 'action', orderable: false, searchable: false }
        ],
        order: [[0, 'asc']],
        pageLength: 10
    });

    // Filter on date/campaign change
    $('#start_date, #end_date, #campaign_filter').change(function () {
        table.draw();
    });

    // Copy deep link (no alerts, update button title to "Copied")
    $(document).on('click', '.btn-copy-deeplink', function () {
        var $btn = $(this);
        var deepLink = $btn.data('deep-link');
        if (!deepLink || !(navigator.clipboard && navigator.clipboard.writeText)) {
            return;
        }

        navigator.clipboard.writeText(deepLink).then(function () {
            var originalTitle = $btn.attr('title') || '';
            $btn.attr('title', 'Copied');
            $btn.tooltip('hide').attr('data-original-title', 'Copied').tooltip('show');

            setTimeout(function () {
                $btn.attr('title', originalTitle);
                $btn.tooltip('hide').attr('data-original-title', originalTitle);
            }, 2000);
        }).catch(function (err) {
            console.error('Clipboard copy failed', err);
        });
    });

    $(document).on('click', '.togbtn', function(event) {
        event.preventDefault();
        var id = $(this).data('id');
        var el = $(this);
        var url = "{{ route('admin.affiliates.status') }}";

        $.ajax({
            method: 'POST',
            url: url,
            data: {
                "_token": "{{ csrf_token() }}",
                "id": id
            },
            success: function(response) {
                if (response.val) {
                    swal("Success", response.success, "success");
                } else {
                    swal("Success", response.success, "success");
                }
                el.prop('checked', response.val);
            }
        });
    });

    // Export: send y-m-d (if both set) or export all when empty
    $('#exportAffiliatesBtn').on('click', function (e) {
        e.preventDefault();
        var startDate = getDateValueYmd($('#start_date'));
        var endDate = getDateValueYmd($('#end_date'));
        var baseUrl = "{{ route('admin.affiliates.export') }}";
        var url = baseUrl;
        if (startDate && endDate) {
            url += '?start_date=' + encodeURIComponent(startDate) + '&end_date=' + encodeURIComponent(endDate);
        }
        window.location.href = url;
    });

    // Initialize tooltips
    $(function () {
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>
@endsection
