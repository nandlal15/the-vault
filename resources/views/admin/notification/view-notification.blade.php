@extends('admin.layouts.app')
@section('content')

<div class="row">
    <div class="col-md-12">
        <div class="tile p-0">
            {{-- <h4 class="tile-title folder-head">{{ $title }}</h4> --}}
            <div class="tile-body">
                <div class="card">
                    <div class="card-body">
                        <table class="table table-striped table-bordered">
                            <tbody>
                                <tr>
                                
                                    <th>Post User</th>
                                    <td>{{$report_post['user']->user_name}}</td>
                                </tr>

                                <tr>
                                    <th>Post Title</th>
                                    <td>{{ $report_post['post_title']}}</td>
                                </tr>
                                <tr>
                                    <th>Description</th>
                                    <td>{{$report_post['post_description']}}</td>
                                </tr>

                                <tr>
                                    <th>Post Images</th>

                                    <td> 
                                        @foreach($report_post['post_images'] as $images)
                                        <img src="{!! url( $images->images)   !!}" height="100" width="90"
                                            style="margin:5px 15px;" />

                                        @endforeach
                                    </td>
                                </tr>


                                <tr>
                                    <th>Action</th>
                                    <td>
                                    
                                        <a href="{{ url('admin/notification/delete/' . $report_post->id) }}" id="cat_delete">
                                            <button class="btn btn-primary btn-sm updateData"><i
                                                    class="bi bi-x-square"></i></button>
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="row mt-2" style="margin-top: 0.5rem ">
                            <div class="col-md-12">

                                <div class="tile">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="tile-body">
                                                <div class="table-responsive">
                                                    <table class="table table-hover table-bordered" id="reportUser">
                                                        <thead>
                                                            <tr>
                                                                
                                                                <th>#</th>
                                                                <th>Reprot User Name</th>
                                                                <th>Reprot description</th>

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

                        <a href="{{ URL::previous() }}">
                            <button type="button" class="btn btn-primary mt-4">Back</button>
                        </a>
                    </div>

                </div>

            </div>
        </div>
    </div>

</div>
@endsection
@section('scripts')

<script>
    // alert('hello');
$('#reportUser').DataTable({
    processing: true,
    serverSide: true,
    ajax: "{{route('admin.view-report', ['id' => $report_post->id])}}",   
    columns: [{
            data: 'DT_RowIndex',
            searchable: false
        },
        {
            data: 'user_name'
        },
        {
            data: 'description'
        },

    ],
});

</script>

@endsection