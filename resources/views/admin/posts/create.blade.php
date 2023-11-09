@extends('admin.layouts.app')
@section('content')
<style>
    .alert-danger {
        color: red;
        background-color: #ffff !important;
        border-color: #fec7c0;
    }

    .form-group {
        margin-bottom: 1rem !important;

    }
</style>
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
                    <form method="POST" action="" class="forms-sample" accept-charset="UTF-8" id="postform"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="post_title">Post Title</label>
                            <input type="text" class="form-control " id="post_title" placeholder="Post Title/Name"
                                name="post_title">
                            <div style="margin-top:2px" class="form-group">
                                <span id="post_title_error" class="alert-danger error-msg" role="alert"> </span>
                            </div>

                        </div>
                        <div class="form-group">
                            <label for="post_type">Post Type</label>
                            <input type="text" class="form-control" id="post_type" placeholder="Post Type"
                                name="post_type">
                            <div style="margin-top:2px" class="form-group">
                                <span id="post_type_error" class="alert-danger error-msg" role="alert"> </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="post_desc">Description</label>
                            <textarea type="text" class="form-control" id="post_desc" placeholder="Post Description"
                                name="post_desc"></textarea>
                            <div style="margin-top:2px" class="form-group">
                                <span id="post_desc_error" class="alert-danger error-msg" role="alert"> </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="post_image">Post Images</label>
                            <input type="file" class="form-control" id="post_image" placeholder="Post Description"
                                name="post_image[]" multiple>
                        </div>
                        <div class="form-group" style="margin-bottom:5px" id="url">
                            <label for="post_url">url</label>
                            <input type="text" class="form-control mt" id="post_url"
                                placeholder="https://www.google.com" name="post_url[]">
                            <div style="margin-top:2px" class="form-group">
                                <span class="post_url_error alert-danger error-msg" role="alert"> </span>
                            </div>
                        </div>
                        <div>
                            <a href="" class="btn btn-primary mr-2"
                                style="font-size:30px; margin-bottom:30px; padding:4px 12px" id="new_url">&#43</a>
                        </div>

                        <button type="submit" id="submit" class="btn btn-primary mr-2">Submit</button>
                        <a href="#"><button type="button" class="btn btn-light">Cancel</button></a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function () {
      

 
        let count = 2;
        $('#new_url').on("click", function (e) {
            e.preventDefault();
            if (count > 5) {
                alert("Only 5 textboxes allow");
                return false;
            } else {
                console.log(count);

                const input = $("<input>")
                    .attr("type", "text")
                    .attr('name', 'post_url[]')
                    .attr("class", "form-control")
                    .attr("placeholder", "http://www.google.com")
                    .attr("style", "margin-top:10px");
                // .attr("required", "true");

                $('#url').append(input);


                // const errorMessage = $("<span>")
                //     .addClass(+ post_url + " alert-danger error-msg")
                //     .attr("role", "alert");
                // $('#url').append(errorMessage);

                count++;
                
            }

        });
    }); 

    $(document).on("click", "#submit", function (e) {
        e.preventDefault();       
        var formdata = new FormData($('#postform ')[0]);
        $.ajax({
            type: 'POST',
            url: "{{ route('admin.posts.store') }}",
            data: formdata,
            cache: false,
            contentType: false,
            processData: false,
            success: function (response) {
               
                console.log(response.status);
                if (response.status == true) {

                    swal({
                        title: response.message,
                        icon: "success",
                        dangerMode: false,
                    }).then(function (isConfirm) {
                        if (isConfirm) {
                        }
                    });

                    setTimeout(function () {
                        window.location.href = "{{url('admin/posts-list')}}";
                    }, 1000);

                } else {
                    for (var key in response.error) {
                                  
                            $("#" + key + "_error").html(response.error[key]);                           
                    }
                }
            }
        });
    });








// $(document).on('submit', '#postform', function(e) {
//     e.preventDefault();
//     var form_data = new FormData(this);

//     $.ajax({
//         type: "POST",
//         url: "store",
//         data: form,
//         processData: false,
//         contentType: false,
//         async: false,
//         success: function(response) {

//             var response = JSON.parse(response);
//             // var response = response;
//             var status = response.status;
//             var massage = response.massage;
//             console.log('resposne=======', response);
//             // alert(response.status);
//             if (response.status == true) {

//                 swal({
//                     title: response.message,
//                     icon: "success",
//                     dangerMode: false,
//                 }).then(function(isConfirm) {
//                     if (isConfirm) {}
//                 });
//                 // window.location.href="{{url('admin/category-list')}}";

//                 setTimeout(function() {
//                     window.location.href = "{{url('admin/posts-list')}}";
//                 }, 1000);

//             } else {

//                 swal({
//                     title: response.message,
//                     icon: "error",
//                     dangerMode: true,
//                 }).then(function(isConfirm) {
//                     if (isConfirm) {}
//                 });
//             }
//         }

//     });
// });
</script>
@endsection