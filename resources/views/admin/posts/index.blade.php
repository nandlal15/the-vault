@extends('admin.layouts.app')
@section('content')

 <style>
     div.dt-buttons{
        float: none;
        }
        div#userTable_length {
    display: contents;
}




 </style>

<div class="row">
    <div class="col-md-12">
      <a class="btn btn-primary btn-lg float-right mb-2" href="{{ url('admin/posts/create')}}">Add</a>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="tile">
            <div class="card">
                <div class="card-body">
                    <div class="tile-body">

                        <div class="table-responsive">
                            <table class="table table-hover table-bordered" id="postTable">
                                <thead>
                                    <tr>
                                        <th style='width:5%;'>#</th>
                                        <th style='width:10%;'>Post Name</th>
                                        <th style='width:15%;'>Post Type</th>
                                        <th style='width:40%;'>Post Description</th>
                                        <th style='width:10%;'>Status</th>
                                        <th style='width:20%;'>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


@section('scripts')
    <script>

        $('#postTable').DataTable({
            processing: true,
            serverSide: false,
            ajax: "{{ route('admin.posts-list') }}",
            /*dom: 'Blfrtip',
              buttons: [
                   {
                       extend: 'pdf',
                       exportOptions: {
                           columns: [1,2,3] // Column index which needs to export
                       }
                   },
                   {
                       extend: 'csv',
                       exportOptions: {
                           columns: [1,2,3] // Column index which needs to export
                       }
                   },
                   {
                       extend: 'excel',
                       exportOptions: {
                           columns: [1,2,3] // Column index which needs to export
                       }
                   },
              ],*/
            columns: [{
                    data: 'DT_RowIndex',
                    searchable: false
                },
                {
                    data: 'post_title',
                    searchable: true
                },
                {
                    data: 'post_type',
                    searchable: false
                }, 
                {
                    data: 'post_description',
                    searchable: false
                },
                // {
                //     data: 'post_image',
                //     render: function(data, type, row) {
                //      return '<div><img src="{{url(base_url())}}/' + data + '" alt="Post Image" width="100" height="100"></div>';
                //     }
                // },                
                {
                    data: 'status',
                    searchable: false
                },
                {
                    data: 'action',
                    orderable: false,
                    searchable: false
                }
            ],
        });

        /*change user status activate and deactivate*/

        $(document).on('click', '.status_togBtn', function(event) {

            event.preventDefault();
            var id = $(this).data('id');
            var el = $(this);
            var url = "{{ route('admin.posts.status') }}";

            $.ajax({
                method: 'POST',
                url: url,
                data: {
                    "_token": "{{ csrf_token() }}",
                    "id": id
                },
                success: function(response) {

                    if (response.val) {
                        swal("Success", response.success, "success");

                    } else {
                        swal("Success", response.success, "success");
                    }

                    el.prop('checked', response.val);
                }
            });
        });
    </script>
@endsection
