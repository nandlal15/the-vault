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
                                        <th style='width:5%;'>#</th>
                                        <th style='width:15%;'>Report Count</th>
                                        <th style='width:10%;'>Post Type</th>
                                        <th style='width:10%;'>Post Title</th>
                                        <th style='width:35%;'>Post Description</th>                                        
                                        <th style='width:15%;'>Action</th>

                                        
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
                    data: 'report_count'
                },
               
                {
                    data: 'post_type',
                    searchable: false
                },
                {
                    data: 'post_title',
                    searchable: false
                },
                {
                    data: 'post_description',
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
