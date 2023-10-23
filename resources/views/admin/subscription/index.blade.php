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

{{ dd($data)}}
<div class="row">
    <div class="col-md-12">
        <div class="tile">
            <div class="card">
                <div class="card-body">
                    <div class="tile-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered" id="planTable">
                                <thead>
                                    <tr>
                                        <th style='width:5%;'>#</th>
                                        <th style='width:40%;'>Subscription Plan</th>
                                        <th style='width:15%;'>Duration</th>
                                        <th style='width:10%;'>Amount</th>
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

        $('#planTable').DataTable({
            processing: true,
            serverSide: false,
            method: 'POST',
            ajax: "{{ route('admin.subscription.index') }}",
            data: {
                    "_token": "{{ csrf_token() }}",                   
                },
            
            columns: [{
                    data: 'DT_RowIndex',
                    searchable: false
                },
                {
                    data: 'plan_id',
                    searchable: true
                },
                {
                    data: 'duration',
                    searchable: false
                }, 
                {
                    data: 'amount',
                    searchable: false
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
