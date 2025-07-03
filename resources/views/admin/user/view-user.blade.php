@extends('admin.layouts.app')
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="tile p-0">
                {{-- <h4 class="tile-title folder-head">{{ $title }}</h4> --}}
                <div class="tile-body">
                    <div class="card">
                        <div class="card-body">
                            <table class="table table-bordered">
                              
                                <tbody>
                                    
                                    @if ($user->profile_picture)
                                        <tr>
                                            <th>Profile Picture</th>
                                            <td><img class="sm-img" src="{{ url($user->profile_picture) }}"></td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <th>Name</th>
                                        <td>{{ $user->user_name??"" }}</td>
                                    </tr>

                                    <tr>
                                        <th>Promo Code</th>
                                        <td>{{ $user->promo_code ?? "Currently does not use any promo code." }}</td>
                                    </tr>


                                    <tr>
                                        <th>Email</th>
                                        <td>{{ $user->email }}</td>
                                    </tr>

                                    <tr>
                                        <th>Status</th>
                                        <td>{{ $user->status? 'Active' : 'Inactive' }}</td>
                                    </tr>

                                    <tr>
                                        <th>Subscription Status</th>
                                        <td >{{ $user->is_premium == 1 ? 'Active' : 'Inactive' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Subscription Plan</th>
                                        <td  >{{ $user->is_premium == 1 ? $user->plans->name : 'N/A' }}</td>
                                    </tr>
                                   
 
                                    <tr>
                                        <th>Created Date</th>
                                        <td>{{ \Carbon\Carbon::parse($user->created_at)->format('m/d/Y') }}</td>
                                    </tr>

                                    <!-- @if ($user->profile_idcard)
                                        <tr>
                                            <th>Document Id </th>
                                            <td><img class="sm-img" src="{{ url($user->profile_idcard) }}"></td>
                                        </tr>
                                    @endif -->
    
                                </tbody>
                            </table>

                            <a href="{{ URL::previous() }}"><button type="button" class="btn btn-primary mt-4">Back</button></a>

                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
@endsection
