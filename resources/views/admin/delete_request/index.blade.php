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
                            <table class="table table-hover table-bordered" id="userTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Email</th>
                                        <th>reason</th>
                                       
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


{{-- <div id="deleteaccount" class="modal" tabindex="-1" role="dialog" aria-labelledby="editAppPageModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="">Delete Account Reason</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                
                    <div class="form-group">
                        <label for="page_content">Content</label>
                        <textarea class="form-control" name="page_content" required id="page_content"></textarea>
                    </div>
                  
            </div>
        </div>
    </div>
</div> --}}
@endsection
{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js" integrity="sha512-pumBsjNRGGqkPzKHndZMaAG+bir374sORyzM3uulLV14lN5LyykqNk8eEeUlUkB3U0M4FApyaHraT65ihJhDpQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script>
    
   $(document).on('click', '.delete-action-width', function(event) {   
    $('#deleteaccount').show();
});
$(document).on('click', '.close', function(event) {
    $('#deleteaccount').hide();
});
</script> --}}
@section('scripts')
    <script>

        $('#userTable').DataTable({
            processing: true,
            serverSide: false,
            ajax: "{{ route('deleteRequests') }}",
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
                    data: 'email'
                },
               
                {
                    data: 'reason',
                    searchable: false
                },
              
                // {
                //     data: 'view',
                //     orderable: false,
                //     searchable: false
                // },
              
                {
                    data: 'action',
                    orderable: false,
                    searchable: false
                }
            ],
        });



        /*change user status activate and deactivate*/

        $(document).on('click', '#togbtn', function(event) {
            
            event.preventDefault();
            var id = $(this).data('id');
            var requestid = $(this).data('uid');
            //alert(requestid);
            var el = $(this);
           // alert(id);
            var url = "{{ route('deleteUserAccount') }}";

            $.ajax({
                method: 'POST',
                url: url,
                data: {
                    "_token": "{{ csrf_token() }}",
                    "id": id,
                    "uid": requestid
                },
                success: function(response) {

                    if (response.val) {
                        swal("Success", response.success, "success");

                    } else {
                        swal("Success", response.success, "success");
                    }
                    location.reload();
                    el.prop('checked', response.val);
                }
            });
        });
    </script>
@endsection