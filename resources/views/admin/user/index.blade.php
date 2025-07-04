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
                        <div class="mb-3">
                            <form id="filter_form">
                                <div class="row mb-3">                                    
                                    <div class="col-md-3">
                                        <select id='promo_code' class="form-control" style="width: auto">
                                            <option value="">Select</option>
                                            @foreach ($promoCodes as $promo_code)
                                                <option value="{{ $promo_code->promo_code }}">{!! $promo_code->promo_code !!}</option>
                                            @endforeach                                                            
                                           
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <button type="reset" class="btn btn-primary btn-lg updateData">Reset</button>
                                    </div>                                
                                </div>
                            </form>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover table-bordered" id="userTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <!-- <th>Promo Code</th> -->
                                        <th>Name</th>
                                        <th>Email</th>                                      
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

        function handleAjaxError(xhr, textStatus, error) {
            console.error('DataTable Error:', error);
            Swal.fire({
                toast: true,
                position: 'top-end',
                title: 'Failed to load data. Please try again.',
                icon: 'error',
                timer: 3000,
                showConfirmButton: false
            });
        }
        console.log('promo code value print------',$('#promo_code').val());

        $('#userTable').DataTable({
            processing: true,
            serverSide: false,
            // ajax: "{{ route('admin.users-list') }}",
            ajax: {
                url: "{{ route('admin.users-list') }}",
                error: handleAjaxError,
                data: function (d) {
                    d.promo_code = $('#promo_code').val();                  
                }
            },  
        
            columns: [{
                    data: 'DT_RowIndex',
                    searchable: false
                },
                // {
                //     data: 'promo_code',
                //     name: 'promo_code',
                //     orderable:true,
                //     searchable:true,
                //     render:function(data){
                //         return data?.data ?? "N/A";
                //     }
                // },
                {
                    data: 'user_name'
                },
                {
                    data: 'email'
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

        $('#promo_code').change(function(){

            table.draw();
        });       

        $('#filter_form').on('reset', function(){
            setTimeout(() => {
                table.draw();
            }, 500);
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
