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


      <a class="btn btn-primary btn-lg float-right" href="{{ url('admin/menufracturer/create')}}">Add</a>
    </div>

</div>

<div class="row" style="margin-top: 0.5rem">
    <div class="col-md-12">
      
        <div class="tile">
            <div class="card">
                <div class="card-body">
                    <div class="tile-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered" id="menufracturerTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Manufacturer Name</th>                               
                                        <th>Status</th>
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

        $('#menufracturerTable').DataTable({
            processing: true,
            serverSide: false,
            ajax: "{{ route('admin.menufracturer-list') }}",
            
            columns: [{
                    data: 'DT_RowIndex',
                    searchable: false
                },
                {
                    data: 'manufacturer_name'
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

        $(document).on('click', '.togbtn', function(event) {

            event.preventDefault();
            var id = $(this).data('id');
            var el = $(this);
            var url = "{{ route('admin.menufracturer.status') }}";

            $.ajax({
                method: 'POST',
                url: url,
                data: {
                    "_token": "{{ csrf_token() }}",
                    "id": id
                },
                success: function(response) {
                    console.log('response', response);

                    if (response.status) {
                        swal("Success", response.message, "success");
                    } else {
                        swal("Error", response.message, "error");
                    }

                    el.prop('checked', response.val);
                },
                error: function(xhr) {
                    swal("Error", xhr.responseJSON?.message || "Something went wrong", "error");
                }
            });
        });
    </script>
@endsection
