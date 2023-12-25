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
                        <form method="POST" action="{{ route('admin.category.store') }}" class="forms-sample"
                            accept-charset="UTF-8" id="categoryform" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="category_name">Gun Category</label>
                                <input type="text" class="form-control" 
                                    id="category_name" placeholder="Category Name" name="category_name">
                                    
                                    @error('category_name')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                            </div>                 
                          

                            <button type="submit" class="btn btn-primary mr-2">Submit</button>
                            <a href="{{ url('admin/category-list') }}"><button type="button"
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

    
$(document).on( 'submit','#categoryform',function(e) {  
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
                            // alert('hello');
                            window.location.href="{{url('admin/category-list')}}";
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
