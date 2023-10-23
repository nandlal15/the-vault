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
                    <form class="forms-sample" method="POST" action="{{route('update-subscription')}}" enctype="multipart/form-data">
                @csrf
              <div class="row">
                <div class="col-md-8 mb-2">
                <label for="exampleInputUsername2">Subscription *</label>
                <input type="hidden" class="login-input" name="id" value="{{$data['id']}}">
                    <input type="text" class="form-control " id="exampleInputUsername2" placeholder="Price" name="price" value="{{$data['price']}}">
                    @if ($errors->has('price'))
                     <span class="text-danger">{{ $errors->first('price') }}</span>
                    @endif
                </div>
                
                </div>  
             
             
                <button type="submit" class="btn btn-primary me-2">Submit</button>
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