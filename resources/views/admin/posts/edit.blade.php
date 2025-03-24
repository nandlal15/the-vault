@extends('admin.layouts.app')
@section('content')


<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1></h1>
            </div>
        </div>
    </div>
</section>
<section class="content">
    @if(session()->has('status'))
    <div class="alert alert-success">
        {{ session()->get('message') }}
    </div>
    @endif
    @if(Session::has('error'))
    <div class="form-group text-right">
        <span class="text-danger" role="alert">
            <strong>{{ session()->get('error') }}</strong>
        </span>
    </div>
    @endif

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
                                    
                                    <input type="text" class="form-control mb-2" id="post_url" placeholder="http://www.example.com"
                                        name="post_url[]" value="{{$post}}"> 

                                        <div style="margin-top: 15px" class="form-group">
                                            <span id="post_url_error" class="text-danger" role="alert"> </span>
                                        </div>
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
                }else {
                console.log('response>>>>>>',response);
                    $('.alert-danger').html('');
                    for (var key in response.error) {                
                        
                        console.log('value: ' + response.error[key]);
                        $("#" + key + "_error").html(response.error[key]);
                        if (key.startsWith('post_url')) {
                            var index = key.split('.')[0];
                            console.log('index=======',index);
                            $("#" + index + "_error").html(response.error[key]);
                        } else {
                            $("#" + key + "_error").html(response.error[key]);
                        }
                    }
                }
            // } else {
            //     alert('error=====++++++>',response.error);
            //     // $('#turn-up-error').html('');
            //     swal({
            //         title: response.error,
            //         icon: "error",
            //         dangerMode: true,
            //     }).then(function(isConfirm) {
            //         if (isConfirm) {}
            //     });
            // }

        }

    });
});
</script>
@endsection