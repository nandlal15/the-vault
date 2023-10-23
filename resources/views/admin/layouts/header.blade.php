<!-- partial:partials/_navbar.html -->

<style>
.icon-bell{
    font-size: 1.25rem !important;
}
.notification-icon {
    position: absolute;
    bottom:50%;
    background:green;
    left: 10px;
    height: 15px;
    width: 15px;
    border-radius: 50%;
    color: white;
    text-align: center; 
    font-size: 9px; 


}
.navbar .navbar-menu-wrapper .navbar-nav .nav-item {
    margin-left: 0.5rem;
    margin-right: .5rem;
}
.notification .dropdown-menu {
   padding: 10px;
    min-width: 500px;
}

</style>
                

<nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
    <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
        <a class="navbar-brand brand-logo" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('assets/common/images/tv_logo.png') }}" alt="logo"  /></a>
                {{-- <h4>{{ config('app.name') }}</h4> --}}
        <a class="navbar-brand brand-logo-mini" href="index.html"><img
                src="{{ asset('assets/common/images/tv_logo.png') }}" style="width: 35px; height:30px;" alt="logo" /></a>

    </div>
    <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize"
            style="border-right:none">
            <span class="icon-menu"></span>
        </button>

        <ul class="navbar-nav navbar-nav-right">
            <li class="nav-item dropdown d-flex notification" >   
                    @php                   
                     
                     $notification_count =  \App\Models\Notification::where('is_read',0)->where('notification_type','post-report')->count();              
                    
                    @endphp                  

                    @if(!empty($notification_count))
                    <span class="notification-icon">{{ $notification_count }}</span>
                    @endif
                    <a class="nav-link count-indicator dropdown-toggle d-flex align-items-center justify-content-center"
                    href="{{route('admin.report')}}"   id="notification" >
                    <i class="icon-bell menu-icon"></i>
                </a>       
            </li>

            <li class="nav-item dropdown d-flex mr-2 ">
                <a class="nav-link count-indicator dropdown-toggle d-flex align-items-center justify-content-center"
                    id="notificationDropdown" href="#" data-toggle="dropdown">
                    <i class="icon-cog"></i>
                </a>
                <div class="dropdown-menu top-right-menu-dropdown dropdown-menu-right navbar-dropdown preview-list"
                    aria-labelledby="notificationDropdown">
                    <p class="mb-0 font-weight-normal float-left dropdown-header">Settings</p>
                    <a href="{{ route('admin.profile') }}" class="dropdown-item preview-item">
                        <i class="icon-head"></i> Profile
                    </a>
                    <a href="{{ route('admin.changepassword') }}" class="dropdown-item preview-item">
                        <i class="icon-head fa fa-key fa-lg"></i> Change Password
                    </a>

                    <a href="{{ route('admin.logout') }}" class="dropdown-item preview-item">
                        <i class="icon-inbox"></i> Logout
                    </a>
                </div>
            </li>


        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button"
            data-toggle="offcanvas">
            <span class="icon-menu"></span>
        </button>
    </div>
</nav>
<!-- partial -->
