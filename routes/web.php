<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\CustomPageViewController;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AppPageController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ConditionController;
use App\Http\Controllers\Admin\GunCategoryController;
use App\Http\Controllers\Admin\MenufracturerController;
use App\Http\Controllers\Admin\BroadcastController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Api\V1\InAppController as CronController;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//Reoptimized class loader:
Route::get('/optimize-clear', function () {
    $exitCode = Artisan::call('optimize:clear');
    return '<h1>Reoptimized class loader</h1>';
});

Route::get('/', function () {
    return redirect('/admin/login');


});
    

Route::any('/subscription-status-cron', [CronController::class, 'subscriptionStatusCron']);
Route::any('/free-subscription-status-cron', [CronController::class, 'checkFreeTrialExpiry']);

Route::get('page/{slug}', [CustomPageViewController::class,'showPages'])->name('show-custom-page');

/*****************************Support Page Management****************************/
Route::get('/support', [CustomPageViewController::class,'support']);
Route::post('submit-support-form', [CustomPageViewController::class, 'submitSupportForm'])->name('submit_support-form');
/**************************Delete Request Page Route**************************/ 
Route::any('/delete-request', [UserController::class, 'deleteFormRequests']);
Route::any('/submit-delete-request', [UserController::class, 'submitDeleteRequest'])->name('submitDeleteRequest');

Route::group(['prefix' => 'admin', 'middleware' => 'guest:admin'], function(){
    Route::any('login', [AuthController::class,'login'])->name('admin.login');
    Route::get('forgot-password', [AuthController::class, 'forgotPasswordView'])->name('admin.forgetpassword.view');
    Route::post('forgot-password', [AuthController::class, 'forgotPassword'])->name('admin.forgotpassword');
    Route::any('reset-password/{token}', [AuthController::class,'resetPassword'])->name('admin.resetpassword');
});

Route::group(['prefix' => 'admin', 'middleware' => 'auth:admin'], function () {

    Route::get('home', [HomeController::class, 'index'])->name('admin.dashboard');
    Route::any('profile', [HomeController::class, 'profile'])->name('admin.profile');
    Route::any('change-password', [HomeController::class, 'changePassword'])->name('admin.changepassword');
    Route::get('logout', [AuthController::class, 'logout'])->name('admin.logout');
   


     //**************** User management *****************
     Route::get('/users-list', [UserController::class, 'userList'])->name('admin.users-list');
     Route::any('/users/status', [UserController::class, 'status'])->name('admin.users.status');
     Route::get('/users/view/{id}', [UserController::class, 'viewUser']);
     Route::get('/users/edit/{id}', [UserController::class, 'edit']);
     Route::post('/users/update/{id}', [UserController::class, 'update']);

     


     //******************* App Pages Management ********************
    Route::get('/appPage', [AppPageController::class, 'appPageList'])->name('appPage');
    Route::get('/appPage/list', [AppPageController::class, 'showAppPageList'])->name('appPage.list');
    Route::post('/appPage/detail', [AppPageController::class, 'viewAppPageDetail'])->name('appPage.detail');
    Route::post('/appPage/edit', [AppPageController::class, 'editAppPage'])->name('appPage.edit');

    // App Version
    Route::any('/editSetting', [SettingController::class, 'editSetting'])->name('edit_version');

    
     // -------- Subscription route ----------
    Route::any('subscription-plan',[SubscriptionController::class,'index'])->name('admin.subscription.index');
    
    Route::any('setting-update',[SubscriptionController::class,'updateSetting'])->name('update-setting'); 
  

   
      //.............Broadcast Notification............./

      Route::get('broadcast-notification',[BroadcastController::class,'index'])->name('broadcast');
      Route::post('sendMessage',[BroadcastController::class,'broadcast_notification'])->name('send_broadcast_notification');

    // posts
    Route::get('/posts-list', [PostController::class, 'postList'])->name('admin.posts-list');
    Route::any('/posts/status', [PostController::class, 'status'])->name('admin.posts.status');
    Route::any('/posts/create', [PostController::class, 'createPost'])->name('admin.posts.create');
    Route::post('/posts/store', [PostController::class, 'store'])->name('admin.posts.store');     
    Route::get('/posts/view/{id}', [PostController::class, 'viewPost']);
    Route::get('/posts/edit/{id}', [PostController::class, 'edit']);
    Route::post('/posts/update/{id}', [PostController::class, 'update']);
    Route::any('/posts/delete/{id}', [PostController::class, 'destroy']); 

   

    //**************** Category management *****************
     Route::get('/category-list', [GunCategoryController::class, 'categoryList'])->name('admin.category-list');
     Route::any('/category/status', [GunCategoryController::class, 'status'])->name('admin.category.status');
     Route::any('/category/create', [GunCategoryController::class, 'createCategory'])->name('admin.category.create');
     Route::post('/category/store', [GunCategoryController::class, 'store'])->name('admin.category.store');     
     Route::get('/category/edit/{id}', [GunCategoryController::class, 'edit']);
     Route::post('/category/update/{id}', [GunCategoryController::class, 'update']);
     Route::any('/category/delete/{id}', [GunCategoryController::class, 'destroy']); 
    
   //**************** Menufracturer management *****************
     Route::get('/menufracturer-list', [MenufracturerController::class, 'makersList'])->name('admin.menufracturer-list');
     Route::any('/menufracturer/status', [MenufracturerController::class, 'status'])->name('admin.menufracturer.status');
     Route::any('/menufracturer/create', [MenufracturerController::class, 'create'])->name('admin.menufracturer.create');
     Route::post('/menufracturer/store', [MenufracturerController::class, 'store'])->name('admin.menufracturer.store');     
     Route::get('/menufracturer/edit/{id}', [MenufracturerController::class, 'edit']);
     Route::post('/menufracturer/update/{id}', [MenufracturerController::class, 'update']);
     Route::any('/menufracturer/delete/{id}', [MenufracturerController::class, 'destroy']);



     /**************Report Mangement********************/         
    Route::any('notification-list', [PostController::class, 'notificatinRead'])->name('admin.notification');
    Route::any('/reports-list', [PostController::class, 'reportList'])->name('admin.report-list');
    Route::any('/report/delete/{id}', [PostController::class, 'reportPostDelete']); 
    Route::any('/notification/delete/{id}', [PostController::class, 'reportNotificationPostDelete']); 
    Route::any('/report/view-report/{id}', [PostController::class, 'viewReport'])->name('admin.view-report');
    Route::any('/notification/view-notification/{id}', [PostController::class, 'viewNotification']);
    
    //**************** Condition management *****************
    Route::get('/condition-list', [ConditionController::class, 'conditionList'])->name('admin.condition-list');
    Route::any('/condition/status', [ConditionController::class, 'status'])->name('admin.condition.status');
    Route::any('/condition/create', [ConditionController::class, 'createCondition'])->name('admin.condition.create');
    Route::post('/condition/store', [ConditionController::class, 'store'])->name('admin.condition.store');     
    Route::get('/condition/edit/{id}', [ConditionController::class, 'edit']);
    Route::post('/condition/update/{id}', [ConditionController::class, 'update']);
    Route::any('/condition/delete/{id}', [ConditionController::class, 'destroy']); 


    /*************************Subscription Management****************************/
    Route::any('subscription-plan',[SubscriptionController::class,'index'])->name('subscription.plan'); 
    Route::any('subscription/edit/{id?}',[SubscriptionController::class,'editSubscriptionPlan'])->name('admin.edit'); 
    Route::any('subscription-update',[SubscriptionController::class,'updateSubscriptionPlan'])->name('update-subscription');
    Route::any('/subscription/status', [SubscriptionController::class, 'status'])->name('admin.subscription.status');

    /**************************Delete Request Management**************************/
    Route::any('/delete-request-list', [UserController::class, 'deleteRequestslist'])->name('deleteRequests');
    Route::any('/delete-user-account', [UserController::class, 'deleteUserAccount'])->name('deleteUserAccount');

    
 
    // Route::get('/support', [CustomPageViewController::class,'support']);
    // Route::post('submit-support-form', [CustomPageViewController::class, 'submitSupportForm'])->name('submit_support-form');
    


});
