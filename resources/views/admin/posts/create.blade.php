@extends('admin.layouts.app')
@section('content')

    
    <div class="row">
        <div class="col-md-12">

            @if (count($errors) > 0)
                <div class="alert alert-danger" >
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
                        <form method="POST" action="{{ route('admin.posts.store') }}" class="forms-sample"
                            accept-charset="UTF-8" id="menufracturerform" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="post_title">Post Title</label>
                                <input type="text" class="form-control" 
                                    id="post_title" placeholder="Post Title/Name" name="post_title">
                            </div> 
                            <div class="form-group">
                                <label for="post_type">Post Type</label>
                                <input type="text" class="form-control" 
                                    id="post_type" placeholder="Post Type" name="post_type">
                            </div>    
                            <div class="form-group">
                                <label for="post_desc">Description</label>
                                <textarea type="text" class="form-control" 
                                    id="post_desc" placeholder="Post Description" name="post_desc"></textarea>
                            </div> 
                            <div class="form-group">
                                <label for="post_image">Post Images</label>
                                <input type="file" class="form-control" 
                                    id="post_image" placeholder="Post Description" name="post_image">
                            </div>   
                            <div class="form-group">
                                <label for="post_url">url</label>
                                <input type="text" class="form-control" 
                                    id="post_url" placeholder="http://www.google.com/" name="post_url">
                            </div>                                         
                            <div>
                            <a href="" class="btn btn-primary mr-2" style="font-size:30px; margin-bottom:10px; padding:4px 12px">+</a>                              
                           </div>
                            
                            
                          

                            <button type="submit" class="btn btn-primary mr-2">Submit</button>
                            <a href="#"><button type="button"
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

    
$(document).on( 'submit','#menufracturerform',function(e) {
            e.preventDefault();           
           
        $.ajax({
               type: "POST",
               url: "store",
               data: new FormData(this),
               processData: false,
               contentType: false,
               async: false,
            success: function(response) {
                // alert(response);

                var response = JSON.parse(response);
                // var response = response;
                var status = response.status;
                var massage = response.massage;
                // console.log('resposne=======',response);
                // alert(response.status);
                if(response.status == true ){
                  
                   swal({
                            title: response.message,
                            icon: "success",
                            dangerMode: false,
                        }).then(function(isConfirm) {
                            if (isConfirm) {}
                        });
                            // window.location.href="{{url('admin/category-list')}}";
                        
                        setTimeout( function(){
                            window.location.href="{{url('admin/menufracturer-list')}}";
                        },1000);
                           
                 }else{                 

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


        
        // $(function() {

        //     $('#categoryform').ajaxForm({
        //         beforeSubmit: function() {
        //             $(".error").remove();
        //             disable("#submit-btn", true);
        //             $("body").LoadingOverlay("show");
        //         },
        //         error: function(err) {
        //             $("body").LoadingOverlay("hide");
        //             handleError(err);
        //             disable("#submit-btn", false);
        //         },

        //         success: function(response) {
        //             disable("#submit-btn", false);
        //             $("body").LoadingOverlay("hide");
        //             if (response.status == 'true') {
        //                 // $('#turn-up-error').html('');
        //                 swal({
        //                     title: response.message,
        //                     icon: "success",
        //                     dangerMode: false,
        //                 }).then(function(isConfirm) {
        //                     if (isConfirm) {}
        //                 });
        //                 window.location.href = response.redirect_url;

        //             } else {
        //                 // $('#turn-up-error').html('');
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
