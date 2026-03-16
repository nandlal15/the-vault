<?php
$adminData = Auth::guard('admin')->user();
$currentAction = \Route::currentRouteAction();
[$controller, $action] = explode('@', $currentAction);
$controller = preg_replace('/.*\\\/', '', $controller);

?>

<!-- partial:partials/_sidebar.html -->
<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <div class="user-profile">
        <div class="user-image">
            <img src="{{asset( $adminData->profile_picture ) }}">
        </div>
        <div class="user-name">
            {{ $adminData->name }}
        </div>
        <div class="user-designation">
            {{ $adminData->email }}
        </div>
    </div>
    <ul class="nav">
        <li class="nav-item  {{ \Request::is('admin/home') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                <i class="icon-box menu-icon"></i>
                <span class="menu-title">Dashboard</span>
            </a>
        </li>



        <?php $active = $controller == 'UserController' && in_array($action, ['usersList']) ? 'active selected' : ''; ?>


        <li class="nav-item">
          
             <a class="nav-link" href="{{route('admin.users-list')}}">  <i class="icon-head menu-icon"></i><span class="menu-title">User Management</span>  </a>
          
        </li>   

        <?php $active = $controller == 'AffiliateController' && in_array($action, ['index', 'create', 'store', 'view', 'edit', 'update', 'analytics', 'status', 'exportAffiliates']) ? 'active selected' : ''; ?>
        <li class="nav-item {{ $active }}">
            <a class="nav-link" href="{{ route('admin.affiliates.index') }}">
                <i class="icon-link menu-icon"></i>
                <span class="menu-title">Affiliate Management</span>
            </a>
        </li>

        <?php $active = $controller == 'SubscriberController' ? 'active selected' : ''; ?>
        <li class="nav-item {{ $active }}">
            <a class="nav-link" href="{{ route('admin.subscribers.index') }}">
                <!-- <i class="icon-people menu-icon"></i> -->
                <i class="fa fa-users menu-icon"></i>
                <span class="menu-title">Subscriber Management</span>
            </a>
        </li>

        <?php $active = $controller == 'GunCategoryController' && in_array($action, ['categorylist']) ? 'active selected' : ''; ?>
        <li class="nav-item {{ $active }}">
            <a class="nav-link" href="{{route('admin.category-list')}}">
               <i class="bi bi-bookmark-star menu-icon"></i>
                <span class="menu-title">Firearm Category</span>
            </a>
        </li>

        <?php $active = $controller == 'MenufracturerController' && in_array($action, ['makerslist']) ? 'active selected' : ''; ?>
        <li class="nav-item {{ $active }}">
            <a class="nav-link" href="{{route('admin.menufracturer-list')}}">
               <i class="bi bi-bookmark-star menu-icon"></i>
                <span class="menu-title">Manufacturer</span>
            </a>
        </li>
        <?php $active = $controller == 'PostController' && in_array($action, ['postList']) ? 'active selected' : ''; ?>
        <li class="nav-item {{ $active }}">
            <a class="nav-link" href="{{ route('admin.posts-list') }}">
                <i class="icon-file menu-icon"></i>
                <span class="menu-title">Posts</span>
            </a>
        </li>
        <?php $active = $controller == 'ConditionController' && in_array($action, ['conditionlist']) ? 'active selected' : ''; ?>
        <li class="nav-item {{ $active }}">
            <a class="nav-link" href="{{route('admin.condition-list')}}">
               <i class="bi bi-bookmark-star menu-icon"></i>
                <span class="menu-title">Condition</span>
            </a>
        </li>

        <?php $active = $controller == 'PostController' && in_array($action, ['reportList']) ? 'active selected' : ''; ?>
        <li class="nav-item {{ $active }}">
            <a class="nav-link" href="{{ route('admin.report-list') }}">
                <i class="icon-file menu-icon"></i>
                <span class="menu-title">Report Post</span>
            </a>
        </li>        

       
        <?php $active = $controller == 'AppPageController' && in_array($action, ['appPageList']) ? 'active selected' : ''; ?>
        <li class="nav-item {{ $active }}">
            <a class="nav-link" href="{{ route('appPage') }}">
                <i class="icon-file menu-icon"></i>
                <span class="menu-title">App Pages</span>
            </a>
        </li>  
        

        <?php $active = $controller == 'BroadcastController' && in_array($action, ['broadcast']) ? 'active selected' : ''; ?>
        <li class="nav-item {{ $active }}">
            <a class="nav-link" href="{{ route('broadcast') }}">
                <i class="icon-book menu-icon"></i>
                <span class="menu-title">Broadcast</span>
            </a>
        </li>

        <?php $active = $controller == 'SettingController' && in_array($action, ['editSetting']) ? 'active selected' : ''; ?>
        <li class="nav-item {{ $active }}">
            <a class="nav-link" href="{{ route('edit_version') }}">
                <i class="icon-book menu-icon"></i>
                <span class="menu-title">App Version</span>
            </a>
        </li>

     <?php $active = $controller == 'SubscriptionController' && in_array($action, ['index']) ? 'active selected' : ''; ?>
        <li class="nav-item {{ $active }}">
            <a class="nav-link" href="{{ route('subscription.plan') }}">
                <i class="icon-bell menu-icon"></i>
                <span class="menu-title">Subscription</span>
            </a>
        </li> 

        @php $active = $controller == 'UserController' && in_array($action, ['deleteRequests']) ? 'active selected' : ''; @endphp
        <li class="nav-item {{ $active }}">
            <a class="nav-link" href="{{ route('deleteRequests') }}">
                <i class="icon-book menu-icon"></i>
                <span class="menu-title">User Delete Requests</span>
            </a>
        </li>
       

    </ul>
</nav>
<!-- partial -->
