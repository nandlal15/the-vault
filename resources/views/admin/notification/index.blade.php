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
                            <table class="table table-hover table-bordered" id="notificationTable">
                                <thead>
                                    <tr> 
                                        <th>#</th>                                        
                                        <th>Post User</th>
                                        <th>Report User</th>
                                        <th> Post Title</th>
                                        <th>Notification Type</th>                                              
                                        <!-- <th>Description</th>                                               -->
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $count =1; @endphp
                                    @foreach($notification as $notification_read)
                                    
                                    @php
                                    $post_user=json_decode($notification_read['data']);
                                   
                                    @endphp   
                                    <tr>
                                        <td>{{$count}}</td>                                        
                                        <!-- <td><img src="{!! url($post_user->post_images['0']->images)   !!}" height="60" width="50" /> </td> -->
                                        <td>{{$post_user->user->user_name}}</td>
                                        <td>{{ $notification_read['user_reported'][0]['user_name']}}</td>
                                        <td>{{$post_user->post_title}}</td>                            
                                        <td>{{$notification_read['notification_type']}}</td>                              
                                       <!-- <td>{{$notification_read['description'] ?? ''}}</td>                               -->
                                        <td>
                                            <a href="{{ url('admin/report/view/' . $notification_read['id'])}}"><button class="btn btn-primary btn-sm updateData"><i class="icon-eye" aria-hidden="true"></i></button></a>

                                            <!-- <a href="{{ url('admin/report/delete/' . $post_user->id )}}" id="cat_delete" ><button class="btn btn-primary btn-sm updateData"><i class="bi bi-x-square"></i></button></a> -->
                                        </td>

                                    </tr>
                                    @php
                                    $count++;
                                    @endphp
                                    @endforeach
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

        // $('#userTable').DataTable({
        //     processing: true,
        //     serverSide: false,
        //     ajax: "{{ route('admin.users-list') }}",
        //     /*dom: 'Blfrtip',
        //       buttons: [
        //            {
        //                extend: 'pdf',
        //                exportOptions: {
        //                    columns: [1,2,3] // Column index which needs to export
        //                }
        //            },
        //            {
        //                extend: 'csv',
        //                exportOptions: {
        //                    columns: [1,2,3] // Column index which needs to export
        //                }
        //            },
        //            {
        //                extend: 'excel',
        //                exportOptions: {
        //                    columns: [1,2,3] // Column index which needs
        //            }, to export
        //                }
        //       ],*/
        //     columns: [{
        //             data: 'DT_RowIndex',
        //             searchable: false
        //         },
        //         {
        //             data: 'user_name'
        //         },
        //         {
        //             data: 'email'
        //         },

        //         {
        //             data: 'status',
        //             searchable: false
        //         },
        //         {
        //             data: 'action',
        //             orderable: false,
        //             searchable: false
        //         }
        //     ],
        // });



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
