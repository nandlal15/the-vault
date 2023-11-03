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
                        <div class="form-group" style="margin-bottom:5px" id="url">
                            <label for="post_url">url</label>
                            <?php

                                $posts = json_decode($post->url);                   
                            
                                
                                foreach($posts as $post){
                                    ?>
                                    
                                    <input type="text" class="form-control mb-2" id="post_url" placeholder="http://www.google.com"
                                        name="post_url[]" value="{{$post}}"> 
                                <?php
                                } 
                            ?>
                            <!-- <div>
                                <a href="" class="btn btn-primary mr-2" style="font-size:30px; margin-bottom:30px; padding:4px 12px"
                                id="new_url">&#43</a>
                            </div> -->
                        </div>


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