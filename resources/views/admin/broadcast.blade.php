@extends('admin.layouts.app')
@section('content')
<style>
    .select2-container--default .select2-selection--multiple .select2-selection__choice .select2-selection__choice__remove{
        margin: -1px;
    border: none;

    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice .select2-selection__choice__remove:hover{
        background-color: transparent;
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background: #8C9291;
    }
</style>

<div class="row">
    <div class="col-md-12">
        <div class="card card-primary">          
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
                            <select class="select2 form-control" name="users[]" multiple>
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
                        <button type="submit" class="btn btn-primary" >Submit</button>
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


    <script>
    

        $('#type').on('change', function() {
            if ($(this).val() == '1') {
                $('.users-tab').hide();
                $(".select-users").val([]).change();
            } else {
                $('.users-tab').show();
            }
        });
        $(document).ready(function() {

          
            $('.select2').select2({
                placeholder: "Select Users",
                allowClear: true,
            });

            $('#send_notification').submit(function() {
                $('#loaderModal').modal('show');
            });
        })
    </script>
    @endsection