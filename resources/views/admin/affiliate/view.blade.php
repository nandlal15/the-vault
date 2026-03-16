@extends('admin.layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="tile">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">{{ $title }}</h4>
                    <!-- @include('admin.layouts.breadcrumb', ['breadcrumbs' => $breadcrumbs]) -->
                    
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <h5>Affiliate Information</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th width="200">Name:</th>
                                    <td>{{ $affiliate->name }}</td>
                                </tr>
                                <tr>
                                    <th>Email:</th>
                                    <td>{{ $affiliate->email ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Campaign Code:</th>
                                    <td><strong>{{ $affiliate->campaign_code }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Payout Type:</th>
                                    <td>{{ ucfirst(str_replace('_', ' ', $affiliate->payout_type)) }}</td>
                                </tr>
                                <tr>
                                    <th>Payout Value:</th>
                                    <td>
                                        {{ $affiliate->payout_value }}
                                        {{ $affiliate->payout_type == 'percentage' ? '%' : '$' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Status:</th>
                                    <td>
                                        @if($affiliate->status == 1)
                                            <span class="badge badge-success">Active</span>
                                        @else
                                            <span class="badge badge-danger">Inactive</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Created At:</th>
                                    <td>{{ $affiliate->created_at->format('m-d-Y') }}</td>
                                </tr>
                            </table>
                        </div>
                        
                        <div class="col-md-6">
                            <h5>Quick Actions</h5>
                            <div class="d-flex flex-column">
                                <a href="{{ route('admin.affiliates.edit', $affiliate->id) }}" class="btn btn-primary mb-2">
                                    <i class="icon-open"></i> Edit Affiliate
                                </a>
                                <a href="{{ route('admin.affiliates.analytics', $affiliate->id) }}" class="btn btn-info mb-2">
                                    <i class="icon-chart"></i> View Analytics
                                </a>
                                <a href="{{ route('admin.affiliates.index') }}" class="btn btn-secondary">
                                    <i class="icon-arrow-left"></i> Back to List
                                </a>
                            </div>
                        </div>
                    </div>

                    @if($affiliate->status == 1 && $affiliate->campaigns->count() > 0)
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h5>Campaigns</h5>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Campaign Name</th>
                                        <th>Campaign Code</th>
                                        <th>Deep Link</th>
                                        <th>Web Link</th>
                                        <th>Status</th>
                                        <th>Created At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($affiliate->campaigns as $campaign)
                                    <tr>
                                        <td>{{ $campaign->campaign_name }}</td>
                                        <td><code>{{ $campaign->campaign_code }}</code></td>
                                        <td><code>{{ $campaign->deep_link }}</code></td>
                                        <td>
                                            <code>{{ rtrim(config('app.url'), '/') }}/ref?campaign={{ $campaign->campaign_code }}</code>
                                        </td>
                                        <td>
                                            @if($campaign->status == 1)
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td>{{ $campaign->created_at->format('m-d-Y') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @elseif($affiliate->status == 0)
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="alert alert-warning">
                                <i class="icon-info"></i> Campaign details are hidden because this affiliate is inactive. Activate the affiliate to view campaigns.
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($affiliate->attributions->count() > 0)
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h5>Attributed Users ({{ $affiliate->attributions->count() }})</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>User ID</th>
                                            <th>Username</th>
                                            <th>Email</th>
                                            <th>Attributed At</th>
                                            <th>Campaign Code</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($affiliate->attributions->take(10) as $attribution)
                                        <tr>
                                            <td>{{ $attribution->user_id }}</td>
                                            <td>{{ $attribution->user->user_name ?? 'N/A' }}</td>
                                            <td>{{ $attribution->user->email ?? 'N/A' }}</td>
                                            <td>{{ $attribution->attributed_at->format('m-d-Y') }}</td>
                                            <td><code>{{ $attribution->campaign_code }}</code></td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                @if($affiliate->attributions->count() > 10)
                                    <p class="text-muted">Showing first 10 of {{ $affiliate->attributions->count() }} attributed users.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <i class="icon-info"></i> No users have been attributed to this affiliate yet.
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

