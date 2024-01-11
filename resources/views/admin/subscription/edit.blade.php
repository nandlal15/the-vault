@extends('admin.layouts.app')
@section('content')
<section>  
<div class="main-panel" style="width:100%;">
    <div class="content-wrapper">
      <div class="page-header">
        <h4 class="card-title pb-2">{{$title}} <a class="btn btn-success" href="{{route('subscription.plan')}}" style="float: right;">Back</a></h4>
        <br>
       
      </div>
     
      <div class="row">
          <div class="col-md-6 grid-margin stretch-card">
          <div class="card">
            <div class="card-body">
            <form class="forms-sample" method="POST" action="{{route('update-subscription')}}" enctype="multipart/form-data">
                @csrf
              <div class="row">
                <div class="col-md-8 mb-2">
                <label for="exampleInputUsername2">Subscription *</label>
                <input type="hidden" class="login-input" name="id" value="{{$data['id']}}">
                    <input type="text" class="form-control " id="exampleInputUsername2" placeholder="Price" name="amount" value="{{$data['amount']}}">
                    @if ($errors->has('amount'))
                     <span class="text-danger">{{ $errors->first('amount') }}</span>
                    @endif
                </div>
                
                </div>  
             
             
                <button type="submit" class="btn btn-primary me-2">Submit</button>
            </form>
            </div>
          </div>
        </div>
       
    </div>
 
</div>
</section>  
@endsection


