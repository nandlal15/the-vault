@extends('admin.layouts.app')
@section('content')

<style>
div.dt-buttons {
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
                            <table class="table table-hover table-bordered" id="notificationTable">
                                <thead>

                                    <tr>
                                        <th>#</th>
                                        <th>Post User</th>
                                        <th>Report User</th>
                                        <th>Notification Title</th>
                                        <th>Notification Type</th>
                                        <th>Description</th>                                       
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
$('#notificationTable').DataTable({
    processing: true,
    serverSide: false,
    ajax: "{{ route('admin.notification') }}",

    columns: [{
            data: 'DT_RowIndex',
            searchable: false
        },
        {
            data: 'receiver_name'
        },
        {
            data: 'sender_name'
        },
        {
            data: 'title'
        },
        {
            data: 'notification_type'
        },
        {
            data: 'description'
        },

        
        {
            data: 'action',
            orderable: false,
            searchable: false
        }
    ],
});



/*change user status activate and deactivate*/

$(document).on('click', '.togbtn', function(event) {

    event.preventDefault();
    var id = $(this).data('id');
    var el = $(this);
    var url = "{{ route('admin.users.status') }}";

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