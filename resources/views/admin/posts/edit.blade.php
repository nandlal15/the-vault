@extends('admin.layouts.app')
@section('content')


<div class="row">
    <div class="col-md-12">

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
</div>

<div class="row">
    <div class="col-md-12">
        <div class="tile">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ url('admin/posts/update/' . $post->id) }}"
                        class="forms-sample" accept-charset="UTF-8" id="postform" enctype="multipart/form-data">
                        @csrf <div class="form-group">
                            <label for="post_desc">Description</label>
                            <textarea type="text" class="form-control" id="post_desc" placeholder="Post Description"
                                name="post_desc">{{ $post->post_description}}</textarea>
                        </div>
                        <?php

                            $posts = json_decode($post->url);                   
                          
                            // dd($posts);
                            foreach($posts as $post){
                                ?>
                                <div class="form-group" style="margin-bottom:5px" id="url">
                                    <label for="post_url">url</label>
                                    <input type="text" class="form-control mt" id="post_url" placeholder="http://www.google.com"
                                        name="post_url[]" value="{{$post}}"> 
                                </div>
                            <?php
                            } 
                        ?>



                        <button type="submit" class="btn btn-primary mr-2">Submit</button>
                        <a href="{{ url('admin/posts-list') }}"><button type="button"
                                class="btn btn-light">Cancel</button></a>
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
    $('#postform').ajaxForm({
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
                // $('#turn-up-error').html('');
                swal({
                    title: response.message,
                    icon: "success",    
                    dangerMode: false,
                }).then(function(isConfirm) {
                    if (isConfirm) {}
                });

                setTimeout(function() {
                    window.location.href = "{{url('admin/posts-list')}}";
                }, 1000);

            } else {
                // $('#turn-up-error').html('');
                swal({
                    title: response.message,
                    icon: "error",
                    dangerMode: true,
                }).then(function(isConfirm) {
                    if (isConfirm) {}
                });
            }
        }

    });
});
</script>
@endsection