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
        <!-- Start Content Box -->
        <div class="col-md-12">
            <div class="tile">
                {{-- <h3 class="tile-title">{{ $title }}</h3> --}}
                <div class="card">
                    <div class="card-body">
                        <form method="POST" action="" accept-charset="UTF-8" id="submit-form" enctype="multipart/form-data">
                            @csrf
                            <div class="card-block">
                                <div class="form-group row">
                                    <label class="col-md-3 form-control-label" for="android_version">Android Version</label>
                                    <div class="col-md-9">
                                        <input type="text" name="android_version" placeholder="Enter Android Version"
                                            class="form-control" required="" value="{{ $user->android_version }}" />
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-3 form-control-label" for="ios_version">Ios Version</label>
                                    <div class="col-md-9">
                                        <input type="text" class="form-control" name="ios_version"
                                            placeholder="Enter Ios Version" required=""
                                            value="{{ $user->ios_version }}" />
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-3 form-control-label" for="android_version">Lookup Url</label>
                                    <div class="col-md-9">
                                        <input type="text" name="lookup_url" placeholder="Enter lookup url"
                                            class="form-control" required="" value="{{ $user->lookup_url }}" />
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-3 form-control-label" for="android_force_update">Android Force
                                        Update</label>
                                    <div class="col-md-6">
                                        <div class="custom-control custom-checkbox mr-sm-2">
                                            <input type="radio" name="android_force_update"
                                                {{ $user->android_force_update == 1 ? 'checked' : '' }}
                                                class="custom-control-input" id="android_force_update" value="1">
                                            <label class="custom-control-label" for="android_force_update">Yes</label>
                                        </div>
                                        <div class="custom-control custom-checkbox mr-sm-2">
                                            <input type="radio" name="android_force_update" class="custom-control-input"
                                                id="android_force_update1" value="0"
                                                {{ $user->android_force_update == 0 ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="android_force_update1">No</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-3 form-control-label" for="ios_force_update">Ios Force
                                        Update</label>
                                    <div class="col-md-6">
                                        <div class="custom-control custom-checkbox mr-sm-2">
                                            <input type="radio" name="ios_force_update"
                                                {{ $user->ios_force_update == 1 ? 'checked' : '' }}
                                                class="custom-control-input" id="ios_force_update" value="1">
                                            <label class="custom-control-label" for="ios_force_update">Yes</label>
                                        </div>
                                        <div class="custom-control custom-checkbox mr-sm-2">
                                            <input type="radio" name="ios_force_update" class="custom-control-input"
                                                id="ios_force_update1" value="0"
                                                {{ $user->ios_force_update == 0 ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="ios_force_update1">No</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-3 form-control-label" for="ios_maintenance">Is Maintenance</label>
                                    <div class="col-md-6">
                                        <div class="custom-control custom-checkbox mr-sm-2">
                                            <input type="radio" name="is_maintenance"
                                                {{ $user->is_maintenance == 1 ? 'checked' : '' }}
                                                class="custom-control-input" id="is_maintenance" value="1">
                                            <label class="custom-control-label" for="is_maintenance">Yes</label>
                                        </div>
                                        <div class="custom-control custom-checkbox mr-sm-2">
                                            <input type="radio" name="is_maintenance" class="custom-control-input"
                                                id="is_maintenance1" value="0"
                                                {{ $user->is_maintenance == 0 ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="is_maintenance1">No</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-lg btn-primary"><i class="fa fa-dot-circle-o"></i>Update</button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(function() {

            $('#submit-form').ajaxForm({

                beforeSubmit: function() {
                    $(".error").remove();
                    disable("#submit-btn", true);
                    $("body").LoadingOverlay("show");
                },
                error: function(err) {
                    $("body").LoadingOverlay("hide");
                    handleError(err);
                    disable("#submit-btn", false);
                },

                success: function(response) {
                    disable("#submit-btn", false);
                    $("body").LoadingOverlay("hide");
                    if (response.status == 'true') {
                        $('#turn-up-error').html('');
                        swal({
                            title: response.message,
                            icon: "success",
                            dangerMode: false,
                        }).then(function(isConfirm) {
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
                        }).then(function(isConfirm) {
                            if (isConfirm) {
                                //console.log(response);
                                window.location.href = '{{ route('edit_version') }}';
                            }
                        });
                        // Alert(response.message,false);
                    }
                }
            });
        });
    </script>
@endsection
