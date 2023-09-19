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
        <div class="tile">
            <div class="card">
                <div class="card-body">
                    <div class="tile-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered" id="reportTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Post Image</th>
                                        <th>Report Users</th>
                                        <th>Post Status</th>
                                        <th>Action</th>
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

        $('#reportTable').DataTable({
            processing: true,
            serverSide: false,
            ajax: "{{ route('admin.report-list') }}",
        
            columns: [{
                    data: 'DT_RowIndex',
                    searchable: false
                },
                {
                    data: 'post_image',
                    render: function(data, type, row) {
                     return '<div><img src="{{url(base_url())}}/' + data + '" alt="Post Image" width="100" height="100"></div>';
                    }
                },
                
                {
                    data: 'reports_count',
                    render: function (data) {
                    return '<span>User (' + data + ')</span>';
                     }
                },
                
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
