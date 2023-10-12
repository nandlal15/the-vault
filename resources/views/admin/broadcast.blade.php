@extends('admin.layouts.app')
@section('content')

<style>
    .select2-container--default .select2-selection--multiple .select2-selection__choice__display {
        cursor: default;
        padding-left: 10px !important;
        padding-right: 10px !important;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: #007bff;
        border-color: #006fe6;
        color: #322929;
        padding: 0 10px;
        margin-top: 0.31rem;
    }

    .select2-container--default .select2-dropdown .select2-search__field:focus, .select2-container--default .select2-search--inline .select2-search__field:focus {
        outline: 0;
        border: none;
    }
</style>
{{-- selec2 cdn --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

         <div class="row">
          <div class="col-md-12">
                <div class="card card-primary">  
                    <div class="card-header">
                        <h3 class="card-title">Broadcasting Messages</h3>
                    </div> 
                 
                    <form method="POST" action="{{ route('send_broadcast_notification') }}">
                        @csrf
                        <div class="card-body">  
                            <div class="form-group">

                                <div class="form-group">
                                    <label class="d-block required">Send to</label>
                                    <select name="type" id="type" class="form-control" required>
                                        <option value="0">Selected Users</option>
                                        <option value="1">All Users</option>
                                    </select>
                                </div>

                                <div class="form-group selected-users-box users-tab">                                    
                                    <label>Select Users</label>
                                    <select class="select2-multiple form-control select-users" name="users[]" multiple="multiple" id="select2Multiple">
                                        @foreach ($data as $user)
                                            <option value="{{ $user->id }}">{{ $user->name  }}</option>
                                        @endforeach
                                    </select>
                                    <div class="form-group">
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

                                <label>Message</label>
                                <textarea class="form-control @error('message') is-invalid @enderror" placeholder="Enter Your Message" name="message"></textarea>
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
    
========================================================

<div class="row">
        <div class="col-md-12">
            <div class="tile">
                <div class="card">
                    <div class="card-body">
                    <form method="POST" action="{{ route('send_broadcast_notification') }}">
                        @csrf
                        <div class="card-body">  
                            <div class="form-group">

                                <div class="form-group">
                                    <label class="d-block required">Send to</label>
                                    <select name="type" id="type" class="form-control" required>
                                        <option value="0">Selected Users</option>
                                        <option value="1">All Users</option>
                                    </select>
                                </div>

                                <div class="form-group selected-users-box users-tab">                                    
                                    <label>Select Users</label>
                                    <select class="select2-multiple form-control select-users" name="users[]" multiple="multiple" id="select2Multiple">
                                        @foreach ($data as $user)
                                            <option value="{{ $user->id }}">{{ $user->name  }}</option>
                                        @endforeach
                                    </select>
                                    <div class="form-group">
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

                                <label>Message</label>
                                <textarea class="form-control @error('message') is-invalid @enderror" placeholder="Enter Your Message" name="message"></textarea>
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
        </div>
    </div>



<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        // Select2 Multiple
        $('.select2-multiple').select2({
            placeholder: "Search Users",
            allowClear: true
        });
    });

    
    $('#type').on('change',function () {
        if($(this).val()=='1'){
            $('.users-tab').hide();
            $(".select-users").val([]).change();
        }else{
            $('.users-tab').show();
        }
    });

</script>
@endsection
