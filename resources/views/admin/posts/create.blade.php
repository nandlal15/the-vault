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
        <div class="col-12">
            <div class="card card-primary">
                <div class="card-body">
                    <!-- form -->


                    <form method="POST" id="client_add" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="post_title">Post Title</label>
                            <input type="text" class="form-control" id="post_title" placeholder="Post Title/Name"
                                name="post_title">
                            <div style="margin-top: 15px" class="form-group">
                                <span id="post_title_error" class="text-danger" role="alert"> </span>
                            </div>

                        </div>

                        <div class="form-group">
                            <label for="post_type">Post Type</label>                            
                            <select name="post_type" id="post_type" class="form-control">
                                <option value="none">None</option>
                                <option value="news">News</option>
                                <option value="rebate">Rebate</option>                                
                            </select>


                            <div style="margin-top: 15px" class="form-group">
                                <span id="post_type_error" class="text-danger" role="alert"> </span>
                            </div>

                        </div>
                        <div class="form-group">
                            <label for="post_desc">Description</label>
                            <textarea type="text" class="form-control" id="post_desc" placeholder="Post Description"
                                name="post_desc"></textarea>
                            <div style="margin-top: 15px" class="form-group">
                                <span id="post_desc_error" class="text-danger" role="alert"> </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="post_image">Post Images</label>
                            <input type="file" class="form-control" id="post_image" placeholder="Post Description"
                                name="post_image[]" multiple>
                            <div style="margin-top: 15px" class="form-group">
                                <span id="post_image_error" class="text-danger" role="alert"> </span>
                            </div>
                        </div>
                        <div class="form-group" style="margin-bottom:5px" id="url">
                            <label for="post_url">Url</label>
                            <input type="text" class="form-control mt" id="post_url" placeholder="http://www.example.com"
                                name="post_url[]">
                            <div style="margin-top: 15px" class="form-group">
                                <span id="post_url_error" class="text-danger" role="alert"> </span>
                            </div>
                        </div>
                        <div>
                            <a href="" class="btn btn-primary mr-2"
                                style="font-size:30px; margin-bottom:30px; padding:4px 12px" id="new_url">&#43</a>
                        </div>

                        <button type="submit" class="btn btn-primary mr-2" id="submit-form">Submit</button>
                        <a href="#"><button type="button" class="btn btn-light">Cancel</button></a>
                    </form>



                </div>
            </div>
        </div>
    </div>

</section>
@endsection
@section('scripts')


<script type="text/javascript">

$(document).ready(function () {

        
let count = 2;
$('#new_url').on("click", function (e) {
    e.preventDefault();
    if(count > 5){
        alert("Only 5 text boxes allow");
        return false;
    }else{
        console.log(count);
        
        const input = $("<input>")
            .attr("type", "text")
            .attr('name','post_url[]')                  
            .attr("class", "form-control")
            .attr("placeholder", "http://www.example.com")
            .attr("style", "margin-top:10px;")          
            $('#url').append(input);
            count++;
    }
    
});
});
$(document).on("click", "#submit-form", function(e) {
    e.preventDefault();
    // Disable the submit button
    $(this).prop('disabled', true);
    $(this).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Submitting...');
    
    var formdata = new FormData($('#client_add ')[0]);
    $.ajax({
        type: 'POST',
        url: "{{ route('admin.posts.store') }}",
        data: formdata,
        cache: false,
        contentType: false,
        processData: false,
        success: function(response) {
            // Re-enable the submit button
            $('#submit-form').prop('disabled', false);
            $('#submit-form').html('Submit');

            if (response.status == true) {
                swal({
                    icon: 'success',
                    title: response.message,
                    timer: 2000,
                }).then(function() {
                    window.location.href = "{{ url('admin/posts-list') }}";
                });
            } else {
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
        },
        error: function() {
            // Re-enable the submit button in case of error
            $('#submit-form').prop('disabled', false);
            $('#submit-form').html('Submit');
        }
    });
});
</script>

@endsection