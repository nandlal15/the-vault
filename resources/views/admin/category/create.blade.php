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

    
$(document).on( 'submit','#categoryform',function(e) {  // $formData = ['name' => $request->get('name')];
                    // if ($request->hasFile('profile_picture')) {
                    //     if ($request->file('profile_picture')->isValid()) {
                    //         $path = "/uploads/admin/";

                    //         if (!file_exists(public_path($path))) {
                    //             mkdir(public_path($path), 0777, true);
                    //         }

                    //         //unlink already exist image
                    //         if (file_exists($data->profile_picture)) {
                    //             unlink($data->profile_picture);
                    //         }

                    //         $responseData =  Uploader::doUpload($request->file('profile_picture'), $path, false);
                    //         $formData['profile_picture'] = $responseData['file'];
                    //     }
                    // }
                    // $data->update($formData);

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
