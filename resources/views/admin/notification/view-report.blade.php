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
                                    <td>{{ $notification->post_user[0]->user_name }}</td>
                                </tr>
                                <tr>
                                    <th>Report User</th>
                                    <td>{{ $notification['user_reported'][0]['user_name'] }}</td>
                                </tr>
                                <tr>
                                    <th>Report Title</th>
                                    <td>{{ $notification['title'] }}</td>
                                </tr>
                                <tr>
                                    <th>Post Title</th>
                                    <td>{{ $notification->report_post[0]->post_title}}</td>
                                </tr>
                                <tr>
                                    <th>Description</th>
                                    <td>{{ $notification->report_post[0]->post_description }}</td>
                                </tr>
                                <tr>
                                    <th>Report Count</th>
                                    <td>{{ $notification->report_post[0]->post_description }}</td>
                                </tr>
                                <tr>
                                    <th>Post Images</th>

                                    <td> @foreach($notification->report_post[0]->post_images as $images)
                                        <img src="{!! url( $images->images)   !!}" height="100" width="90"
                                            style="margin:5px 15px;" />

                                        @endforeach
                                    </td>
                                </tr>


                                <tr>
                                    <th>Action</th>
                                    <td>
                                        <a href="{{ url('admin/report/delete/' . $notification->report_post_id) }}"
                                            id="cat_delete">
                                            <button class="btn btn-primary btn-sm updateData"><i
                                                    class="bi bi-x-square"></i></button>
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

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