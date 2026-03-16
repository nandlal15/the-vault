@extends('admin.layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="tile">
            <div class="card">
                <div class="card-body">
                    <!-- <h4 class="card-title">{{ $title }}</h4> -->
                    <!-- @include('admin.layouts.breadcrumb', ['breadcrumbs' => $breadcrumbs]) -->
                    
                    <form action="{{ route('admin.affiliates.update', $affiliate->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="name">Affiliate Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $affiliate->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback d-block">
                                    <small class="text-danger">{{ $message }}</small>
                                </div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $affiliate->email) }}" placeholder="example@email.com" required>
                            @error('email')
                                <div class="invalid-feedback d-block">
                                    <small class="text-danger">{{ $message }}</small>
                                </div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="campaign_code">Campaign Code <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('campaign_code') is-invalid @enderror" id="campaign_code" name="campaign_code" value="{{ old('campaign_code', $affiliate->campaign_code) }}" required readonly>
                            @error('campaign_code')
                                <div class="invalid-feedback d-block">
                                    <small class="text-danger">{{ $message }}</small>
                                </div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="payout_type">Payout Type <span class="text-danger">*</span></label>
                            <select class="form-control @error('payout_type') is-invalid @enderror" id="payout_type" name="payout_type" required>
                                <option value="percentage" {{ old('payout_type', $affiliate->payout_type) == 'percentage' ? 'selected' : '' }}>Percentage</option>
                                <option value="flat_fee" {{ old('payout_type', $affiliate->payout_type) == 'flat_fee' ? 'selected' : '' }}>Flat Fee</option>
                            </select>
                            @error('payout_type')
                                <div class="invalid-feedback d-block">
                                    <small class="text-danger">{{ $message }}</small>
                                </div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="payout_value">Payout Value <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" class="form-control @error('payout_value') is-invalid @enderror" id="payout_value" name="payout_value" value="{{ old('payout_value', $affiliate->payout_value) }}" required>
                            <small id="payout_value_help" class="form-text text-muted">
                                @if(old('payout_type', $affiliate->payout_type) === 'flat_fee')
                                    Enter flat fee amount in $.
                                @else
                                    Enter percentage (0 - 100).
                                @endif
                            </small>
                            @error('payout_value')
                                <div class="invalid-feedback d-block">
                                    <small class="text-danger">{{ $message }}</small>
                                </div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Update Affiliate</button>
                        <a href="{{ route('admin.affiliates.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
    (function () {
        var payoutTypeEl = document.getElementById('payout_type');
        var payoutValueEl = document.getElementById('payout_value');
        var helpEl = document.getElementById('payout_value_help');

        function enforceMaxOnInput() {
            if (!payoutTypeEl || !payoutValueEl) {
                return;
            }
            if (payoutTypeEl.value === 'percentage') {
                var val = parseFloat(payoutValueEl.value);
                if (!isNaN(val) && val > 100) {
                    payoutValueEl.value = 100;
                }
            }
        }

        function updatePayoutConstraints() {
            if (!payoutTypeEl || !payoutValueEl || !helpEl) {
                return;
            }

            if (payoutTypeEl.value === 'percentage') {
                payoutValueEl.setAttribute('max', '100');
                helpEl.textContent = 'Enter percentage (0 - 100).';
                enforceMaxOnInput();
            } else {
                payoutValueEl.removeAttribute('max');
                helpEl.textContent = 'Enter flat fee amount in $.';
            }
        }

        if (payoutTypeEl) {
            payoutTypeEl.addEventListener('change', updatePayoutConstraints);
        }
        if (payoutValueEl) {
            payoutValueEl.addEventListener('input', enforceMaxOnInput);
            // Initialize on page load
            updatePayoutConstraints();
        }
    })();
</script>
@endpush
@endsection

