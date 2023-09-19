@extends('admin.layouts.app')
@section('content')
    <div class="row mt-3">
        <div class="col-xl-12 flex-column d-flex grid-margin stretch-card">
            <div class="row flex-grow">


                <div class="col-sm-4 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title"><a class="text-decoration-none" target="_blank"
                                    href="{{route('admin.users-list')}}">Users</a></h4>
                            <p>Total Users</p>
                            <h4 class="text-dark font-weight-bold mb-2">{{ $users }}</h4>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>
@endsection

@section('scripts')
@endsection
