@extends('admin.layouts.app')
@section('content')

{{dd($post)}}
    <div class="row">
        <div class="col-md-12">
            <div class="tile p-0">
                {{-- <h4 class="tile-title folder-head">{{ $title }}</h4> --}}
                <div class="tile-body">
                    <div class="card">
                        <div class="card-body">
                            <table class="table table-bordered">

                                <tbody>
                                    <th>Post Name</th>
                                    <td>{{ $post->post_name }}</td>
                                </tr>
                                <tr>
                                    <th>Post Type</th>
                                    <td>{{ $post->post_type }}</td>
                                </tr>
                                <tr>
                                    <th>Description</th>
                                    <td>{{ $post->post_description }}</td>
                                </tr>
                                
                                <tr>
                                    <th>Post Image</th>
                                @if ($post->post_image)
                                        <td><img class="lg-img" src="{{ url($post->post_image) }}"></td>
                                    </tr>
                                @endif
                                <tr>
                                <tr>
                                    <th>Status</th>
                                    <td>{{ $post->status? 'Active' : 'Inactive' }}</td>
                                </tr>
                                
                                </tbody>
                            </table>
                            
                            <br />
                            @if(count($reports) > 0)
                            <ul class="app-breadcrumb breadcrumb side">
                            <li class="breadcrumb-item active">Post Reports</li>                             
                            </ul>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Reporter Name</th>
                                        <th>Post</th>
                                        <th>Report</th>
                                    </tr>
                                    
                                </thead> 
                                @php
                                     $i=1 ;
                                @endphp
                            @foreach($reports as $report)
                            @php
                               //  dd($report);
                            @endphp
                            <tr>
                                <td> {{ $i++ }} </td>
                                <td> {{ $report->user->user_name }}</td>
                                <td></td>
                                <td>{{$report->report}}
                                    <button class="btn btn-primary btn-sm updateData"><i class="icon-eye" aria-hidden="true"></i></button>
                                </td>
                            </tr>
                            @endforeach
                            
                            </table>
                            @endif
                            <a href="{{ URL::previous() }}"><button type="button" class="btn btn-primary mt-4">Back</button></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
