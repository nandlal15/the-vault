<div class="row">
    <div class="col-sm-12 mb-4 mb-xl-0">
        <h3 class="font-weight-bold text-dark"><i
                class="{{ $breadcrumbs[0]['icon'] ?? 'fa fa-th-list mr-2' }}"></i>{{ isset($title) ? $title : '' }}</h3>
        <ul class="app-breadcrumb breadcrumb side">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="fa fa-home fa-lg"></i></a></li>

            <?php if(isset($breadcrumbs) && count($breadcrumbs)>0){ ?>
            <?php  foreach($breadcrumbs as $breadcrumb){ ?>
            <?php if($breadcrumb['relation']=="link"){?>
            <li class="breadcrumb-item"><a href="{{ $breadcrumb['url'] }}">{{ $breadcrumb['name'] }}</a></li>
            <?php }else{ ?>
            <li class="breadcrumb-item active">{{ $breadcrumb['name'] }}</li>
            <?php } ?>
            <?php } ?>
            <?php } ?>

        </ul>
    </div>

</div>
<style>

.closebtn {
  margin-left: 15px;
  color: white;
  font-weight: bold;
  float: right;
  font-size: 22px;
  line-height: 20px;
  cursor: pointer;
  transition: 0.3s;
}
.alert {
  padding: 20px;
  background-color:#455251;
  color: white;
  opacity: 1;
  transition: opacity 0.6s;
  margin-bottom: 15px;
}

.closebtn:hover {
  color: black;
}
</style>
@if (session('success_msg'))
    <div class="alert alert-success"  id='Message' >
    <span class="closebtn"onclick="this.parentElement.style.display='none';">&times;</span>  
        {{ session('success_msg') }}
    </div>
    <!-- <div class="alert success">
  <span class="closebtn">&times;</span>  
  <strong>Success!</strong> Indicates a successful or positive action.
</div> -->
@endif
@if (session('error_msg'))
    <div class="alert alert-danger" id='Message'>
    <span class="closebtn"  onclick="this.parentElement.style.display='none';">&times;</span>  
        {{ session('error_msg') }}
    </div>
@endif

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
<script>

$(document).ready(function(){
    $("#Message").delay(1500).slideUp(300);
});
  </script>



