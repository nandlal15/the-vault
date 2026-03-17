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
                                <a href="{{ route('admin.affiliates.index') }}" class="btn btn-secondary mb-2">
                                    <i class="icon-arrow-left"></i> Back to List
                                </a>
                                @if($affiliate->status == 1)
                                <a type="button"
                                        class="btn btn-primary btn-copy-deeplink mb-2"
                                        data-deep-link="{{ $affiliate->deep_link }}"
                                        data-toggle="tooltip"
                                        title="Copy Deep Link">
                                    <i class="icon-copy"></i> Copy Deep Link
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>                   

                    @if($affiliate->users->count() > 0)
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h5>Attributed Users ({{ $affiliate->users->count() }})</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>User ID</th>
                                            <th>Username</th>
                                            <th>Email</th>
                                            <th>Joined At</th>
                                            <th>Campaign Code</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($affiliate->users->take(10) as $user)
                                        <tr>
                                            <td>{{ $user->id }}</td>
                                            <td>{{ $user->user_name ?? 'N/A' }}</td>
                                            <td>{{ $user->email ?? 'N/A' }}</td>
                                            <td>{{ $user->created_at->format('m-d-Y') }}</td>
                                            <td><code>{{ $user->campaign_code ?? '—' }}</code></td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                @if($affiliate->users->count() > 10)
                                    <p class="text-muted">Showing first 10 of {{ $affiliate->users->count() }} attributed users.</p>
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

@section('scripts')
<script>
    // Copy deep link to clipboard (same behavior as affiliate index)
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
    $(function () {
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>
@endsection

