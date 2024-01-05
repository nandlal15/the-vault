@extends('admin.layouts.app')
@section('content')

{{--<style>
.select2-container--default .select2-selection--multiple .select2-selection__choice__display {
    cursor: default;
    padding-left: 10px !important;
    padding-right: 10px !important;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice {
    background-color: #007bff;
    border-color: #006fe6;
    color:
        #322929;
    padding: 0 10px;
    margin-top: 0.31rem;
}

.select2-container--default .select2-dropdown .select2-search__field:focus,
.select2-container--default .select2-search--inline .select2-search__field:focus {
    outline: 0;
    border: none;
}
</style>--}}
{{-- selec2 cdn --}}

<style>
.chosen-container-multi .chosen-choices {
    background-color: #007bff;
    border-color: #e4e6f6 !important;
    color: #322929;
    box-shadow: none !important;
    padding: 0.4375rem 0.75rem !important;
    border: 0;   
    color: #666666;
    font-size: 0.800rem !important;
    font-weight:600 !important;
}   
.form-control{
    padding: 0.875rem 1.350rem !important;
}
</style>

<link href="https://cdn.rawgit.com/harvesthq/chosen/gh-pages/chosen.min.css" rel="stylesheet" />

<div class="row">
    <div class="col-md-12">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Broadcasting</h3>
            </div>
            <form method="POST" action="{{ route('send_broadcast_notification') }}"> @csrf <div class="card-body">
                    <div class="form-group">

                        <div class="form-group">
                            <label class="d-block required">Send to</label>
                            <select name="type" id="type" class="form-control" required>
                                <option value="0">Selected Users</option>
                                <option value="1">All Users</option>
                            </select>
                        </div>

                        <div class="form-group selected-users-box users-tab"> <label>Select Users</label>
                            <select class="chosen-select form-control" name="users[]" multiple>
                                @foreach ($data as $user)
                                <option value="{{ $user->id }}">{{ $user->user_name }}</option>
                                @endforeach
                            </select>
                            <span id="users_error" class="text-danger" role="alert">
                                @error('users')
                                {{ $message }}
                                @enderror
                            </span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" name="title" placeholder="Enter Title">
                        @error('title')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label>Message</label>
                        <textarea class="form-control @error('message') is-invalid @enderror"
                            placeholder="Enter Your Message" name="message"></textarea>
                        @error('message')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary" style="background-color: gray;">Submit</button>
                    </div>
                    @if(Session::has('error'))
                    <div class="form-group text-right">
                        <span class="text-danger" role="alert">
                            <strong>{{ session()->get('error') }}</strong>
                        </span>
                    </div>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
<div>



    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="https://cdn.rawgit.com/harvesthq/chosen/gh-pages/chosen.jquery.min.js"></script>



    <script>
    $(".chosen-select").chosen({
        no_results_text: "Oops, nothing found!"
    })

    $('#type').on('change', function() {
        if ($(this).val() == '1') {
            $('.users-tab').hide();
            $(".select-users").val([]).change();
        } else {
            $('.users-tab').show();
        }
    });
    </script>
    @endsection