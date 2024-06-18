@extends('admin.layouts.app')
@section('content')

<style>

    .pre {
        white-space: pre-line;
        width: 550px;
    }
</style>


<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 pr-md-1 mb-0">
                        <table class="table table-striped table-bordered">
                            <tbody>

                            
                                <tr>
                                <th> Post User Name </th>
                                @if($post->user == null)
                                <td>Admin</td>
                                @else
                                 <td>{{$post->user->user_name}}</td>
                                @endif
                                </tr>
                                <tr>
                                <th>Post Name</th>
                                
                                <td>{{ $post->post_title }}</td>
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
                                    <th>Status</th>
                                    <td>{{ $post->status? 'Active' : 'Inactive' }}</td>
                                </tr>

                                <tr>
                                    <th>Url</th>
                                    <td >
                                        <?php                                      
                                            if($post->url){
                                               
                                                $url = json_decode($post->url);                                          
                                                foreach ($url as $urls) {                                                
                                        ?>
                                        <h6 class="pre"><a href='{{$urls}}' target="_blank" style="color:blue;"> {{$urls}}</a></h6>                                      
                                        <?php    
                                            }
                                        } 
                                        ?>
                                   </td>
                                </tr>
                                   

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h4>Post Images </h4>
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-striped table-bordered">

                            <tbody>
                                <tr>
                                    <?php 
                                    //  dd($post_images);
                                    ?>
                                    @foreach ($post_images as $data)
                                 

                                    <td><img src="{!! url($data->images)   !!}" height="100" width="80" /> </td>

                                    @endforeach

                                </tr>
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<a href="{{ URL::previous() }}"><button type="button" class="btn btn-primary mt-4">Back</button></a>

@endsection