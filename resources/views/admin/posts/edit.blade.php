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
                    <form method="POST" action="{{ url('admin/menufracture/update/' . $menufracturer->id) }}"
                        class="forms-sample" accept-charset="UTF-8" id="menufractureform" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="makers_name">Menufracturer</label>
                            <input type="text" class="form-control"
                                value="{{ old('menufracturer_name') ?? $menufracturer->menufracturer_name }}"
                                id="makers_name" placeholder="
                                Menufracturer Name" name="makers_name">
                        </div>



                        <button type="submit" class="btn btn-primary mr-2">Submit</button>
                        <a href="{{ url('admin/menufracturer-list') }}"><button type="button"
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
// $(document).on( 'submit','#categoryform',function(e) {
//             e.preventDefault();           

//         $.ajax({
//                type: "get",
//                url: "update",
//                data: new FormData(this),
//                processData: false,
//                contentType: false,
//                async: false,
//             success: function(response) {
//                 // alert(response);
//                 var response = JSON.parse(response);
//                 // var response = response;
//                 var status = response.status;
//                 var massage = response.massage;
//                 // console.log('resposne=======',response);
//                 // alert(response.status);
//                 if(response.status == true ){

//                    swal({
//                             title: response.message,
//                             icon: "success",
//                             dangerMode: false,
//                         }).then(function(isConfirm) {
//                             if (isConfirm) {}
//                         });
//                             // window.location.href="{{url('admin/category-list')}}";

//                         setTimeout( function(){
//                             window.location.href="{{url('admin/category-list')}}";
//                         },1000);

//                  }else{                 

//                    swal({
//                             title: response.message,
//                             icon: "error",
//                             dangerMode: true,
//                         }).then(function(isConfirm) {
//                             if (isConfirm) {}
//                         });
//                 }          
//             }

//      });
//     });


$(function() {
    $('#menufracturerform').ajaxForm({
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
                
                setTimeout( function(){
                            window.location.href="{{url('admin/menufracturer-list')}}";
                        },1000);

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