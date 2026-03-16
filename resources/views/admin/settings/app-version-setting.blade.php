@extends('admin.layouts.app')
@section('content')

<div class="row">
    @if (count($errors) > 0)
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>

<div class="row">
    <div class="col-md-12">
        <div class="tile">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="" accept-charset="UTF-8" id="submit-form" enctype="multipart/form-data">
                        @csrf
                        <div class="card-block">
                            <div class="form-group row">
                                <label class="col-md-3 form-control-label" for="android_version">Android Version</label>
                                <div class="col-md-9">
                                    <input type="number" step="any" min="0" name="android_version" placeholder="Enter Android Version"
                                        class="form-control" required value="{{ $user->android_version }}" />
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-3 form-control-label" for="ios_version">iOS Version</label>
                                <div class="col-md-9">
                                    <!-- <input type="text" name="ios_version" placeholder="Enter iOS Version"
                                        class="form-control" required
                                        pattern="^\d+\.\d+(\.\d+)?$"
                                        title="Version must be in the format X.Y or X.Y.Z (e.g., 1.0 or 1.0.1)"
                                        value="{{ $user->ios_version }}" /> -->
                                        <input type="number" step="any" min="0" name="ios_version" placeholder="Enter Android Version"
                                        class="form-control" required value="{{ $user->ios_version }}" />
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-3 form-control-label" for="lookup_url">Lookup Url</label>
                                <div class="col-md-9">
                                    <input type="text" name="lookup_url" placeholder="Enter lookup url"
                                        class="form-control" required value="{{ $user->lookup_url }}" />
                                </div>
                            </div>

                            <!-- Android Force Update -->
                            <div class="form-group row">
                                <label class="col-md-3 form-control-label">Android Force Update</label>
                                <div class="col-md-6">
                                    <div class="custom-control custom-checkbox mr-sm-2">
                                        <input type="radio" name="android_force_update"
                                            {{ $user->android_force_update == 1 ? 'checked' : '' }}
                                            class="custom-control-input" id="android_force_update" value="1">
                                        <label class="custom-control-label" for="android_force_update">Yes</label>
                                    </div>
                                    <div class="custom-control custom-checkbox mr-sm-2">
                                        <input type="radio" name="android_force_update"
                                            {{ $user->android_force_update == 0 ? 'checked' : '' }}
                                            class="custom-control-input" id="android_force_update1" value="0">
                                        <label class="custom-control-label" for="android_force_update1">No</label>
                                    </div>
                                </div>
                            </div>

                            <!-- iOS Force Update -->
                            <div class="form-group row">
                                <label class="col-md-3 form-control-label">iOS Force Update</label>
                                <div class="col-md-6">
                                    <div class="custom-control custom-checkbox mr-sm-2">
                                        <input type="radio" name="ios_force_update"
                                            {{ $user->ios_force_update == 1 ? 'checked' : '' }}
                                            class="custom-control-input" id="ios_force_update" value="1">
                                        <label class="custom-control-label" for="ios_force_update">Yes</label>
                                    </div>
                                    <div class="custom-control custom-checkbox mr-sm-2">
                                        <input type="radio" name="ios_force_update"
                                            {{ $user->ios_force_update == 0 ? 'checked' : '' }}
                                            class="custom-control-input" id="ios_force_update1" value="0">
                                        <label class="custom-control-label" for="ios_force_update1">No</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Maintenance Mode -->
                            <div class="form-group row">
                                <label class="col-md-3 form-control-label">Is Maintenance</label>
                                <div class="col-md-6">
                                    <div class="custom-control custom-checkbox mr-sm-2">
                                        <input type="radio" name="is_maintenance"
                                            {{ $user->is_maintenance == 1 ? 'checked' : '' }}
                                            class="custom-control-input" id="is_maintenance" value="1">
                                        <label class="custom-control-label" for="is_maintenance">Yes</label>
                                    </div>
                                    <div class="custom-control custom-checkbox mr-sm-2">
                                        <input type="radio" name="is_maintenance"
                                            {{ $user->is_maintenance == 0 ? 'checked' : '' }}
                                            class="custom-control-input" id="is_maintenance1" value="0">
                                        <label class="custom-control-label" for="is_maintenance1">No</label>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" id="submit-btn" class="btn btn-lg btn-primary">
                                <i class="fa fa-dot-circle-o"></i> Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(function () {
        $('#submit-form').ajaxForm({
            beforeSubmit: function(formData, jqForm, options) {
                $(".error").remove();

                const androidVersion = parseFloat(jqForm.find('input[name="android_version"]').val());
                const iosVersion = parseFloat(jqForm.find('input[name="ios_version"]').val());

                if (isNaN(androidVersion) || androidVersion < 0) {
                    jqForm.find('input[name="android_version"]').after('<span class="error text-danger">Please enter a valid Android version (float only).</span>');
                    return false;
                }

                if (isNaN(iosVersion) || iosVersion < 0) {
                    jqForm.find('input[name="ios_version"]').after('<span class="error text-danger">Please enter a valid iOS version (float only).</span>');
                    return false;
                }

                disable("#submit-btn", true);
                $("body").LoadingOverlay("show");
            },

            error: function (err) {
                $("body").LoadingOverlay("hide");
                handleError(err);
                disable("#submit-btn", false);
            },

            success: function (response) {
                disable("#submit-btn", false);
                $("body").LoadingOverlay("hide");

                if (response.status == 'true') {
                    $('#turn-up-error').html('');
                    swal({
                        title: response.message,
                        icon: "success",
                        dangerMode: false,
                    }).then(function (isConfirm) {
                        if (isConfirm) {
                            window.location.href = '{{ route('edit_version') }}';
                        }
                    });
                } else {
                    $('#turn-up-error').html('');
                    swal({
                        title: response.message,
                        icon: "error",
                        dangerMode: true,
                    }).then(function (isConfirm) {
                        if (isConfirm) {
                            window.location.href = '{{ route('edit_version') }}';
                        }
                    });
                }
            }
        });
    });
</script>
@endsection
