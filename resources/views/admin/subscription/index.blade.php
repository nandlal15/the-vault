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
                            <table class="table table-hover table-bordered" id="userTable">
                                <thead>
                                    @php
                                    $count=1;
                                    @endphp


                                    <tr>
                                        <th>No</th>
                                        <th>Name</th>
                                        <th>Duration</th>
                                        <th>Description</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th width="100px">Action</th>
                                    </tr>

                                </thead>

                                <tbody>
                                    @foreach($data as $plan)

                                    <tr>
                                        <td>{{ $count }}</td>
                                        <td>{{$plan['name']}}</td>
                                        <td>{{$plan['duration']}}</td>
                                        <td>{{$plan['description']}}</td>
                                        <td>{{$plan['amount']}}</td>
                                        @php
                                        $status = ($plan['status'] == 1) ? 'checked="checked"' : '';

                                        @endphp

                                        <td>
                                            <label class="switch"><input type="checkbox" {{$status}} class="togbtn"
                                                    data-id=' {{ $plan->id }} ' id="togBtn">
                                                <div class="slider round"> <span class="on">Active</span> <span
                                                        class="off">Inactive</span></div>
                                            </label>
                                        </td>


                                     
                                        <td>
                                            <a href="{{ url('admin/subscription/edit/' . $plan['id'])}}"><button
                                                    class="btn btn-primary btn-sm updateData ml-2"><i class="icon-open"
                                                        aria-hidden="true"></i></button></a>
                                            </a>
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
//     ajax: "{{ route('subscription.plan') }}",
//     columns: [{
//             data: 'DT_RowIndex',
//             searchable: false
//         },
//         {
//             data: 'name'
//         },
//         {
//             data: 'duration'
//         },
//         {
//             data: 'description'
//         },
//         {
//             data: 'amount'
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
    var url = "{{ route('admin.subscription.status') }}";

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