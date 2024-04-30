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
                        <form method="POST" action="{{ route('admin.condition.store') }}" class="forms-sample"
                            accept-charset="UTF-8" id="conditionform" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="condition_title">Condition</label>
                                <input type="text" class="form-control" 
                                    id="condition_title" placeholder="Condition title" name="condition_title">
                                    
                                    @error('condition_title')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                            </div>                 
                          

                            <button type="submit" class="btn btn-primary mr-2">Submit</button>
                            <a href="{{ url('admin/condition-list') }}"><button type="button"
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

    
$(document).on( 'submit','#conditionform',function(e) {  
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
                            // window.location.href="{{url('admin/condition-list')}}";
                        
                        setTimeout( function(){
                            // alert('hello');
                            window.location.href="{{url('admin/condition-list')}}";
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


        
        


    </script>
@endsection
