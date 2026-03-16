<?php


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\HomeController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Api\V1\PostController;
use App\Http\Controllers\Api\V1\GunDetailController;
use App\Http\Controllers\Api\V1\InAppController;
use App\Http\Controllers\Api\V1\UploadCSVController;
use App\Http\Controllers\Api\V1\AccessoryController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('customThrottle:api,60,1')->group(function () { 
    Route::group(['namespace' => 'Api'], function () {
        Route::post('get-auth-token', [HomeController::class, 'getAuthToken']);
        Route::any('free-trail',[InAppController::class,'checkFreeTrialExpiry']);  
        Route::post('error-log',[HomeController::class,'errorLogCheck']);


        Route::group(['middleware' => ['verifyAuthToken']], function () {
            
            Route::post('check-user', [UserController::class, 'checkUser']);
            Route::post('register', [UserController::class, 'register']);
            Route::post('login', [UserController::class, 'login']);
            Route::post('verify-two-factor', [UserController::class, 'verifyTwoFactor']);
            Route::post('forget-password', [UserController::class, 'forgetPassword']);
            Route::post('otp-verify', [UserController::class, 'otpVerify']);
            Route::post('reset-password', [UserController::class, 'resetPassword']);
            Route::post('resend-otp', [UserController::class, 'resendOtp']);
            Route::get("version-control", [HomeController::class, 'versionControl']);
            Route::get('get-category',[GunDetailController::class,'getCategory']);
            Route::get('get-condition',[GunDetailController::class,'getCondition']);
            Route::get('get-manufacturer',[GunDetailController::class,'getManufacturer']);
            Route::post('subscription-plan', [InAppController::class, 'getPlanList']);
            Route::post('download-template',[UploadCSVController::class,'firearmTemplateDownload']);
            // Route::post('download-template',[UploadCSVController::class,'downloadTemplate']);
            
            /************ user add manufacturer */  
             Route::post('custom-manufacturer', [GunDetailController::class, 'customManufacturer']);
        
        });

    });

    Route::group(['namespace' => 'Api', 'middleware' => ['tokenExpiry:api', 'verifyAuthToken', 'userActive']], function () {
        
        Route::post('create-edit-profile', [UserController::class, 'createEditProfile']);
        Route::post('change-password', [UserController::class, 'changePassword']);
        Route::post('get-profile', [UserController::class, 'getProfile']);
        Route::post('get-other-profile', [UserController::class, 'getOtherProfile']);
        Route::post('logout', [UserController::class, 'userLogout']);
        Route::post('delete-account', [UserController::class, 'deleteAccount']);
        Route::post('two-factor-authenticate', [UserController::class, 'updateTwoFactorStatus']);
        Route::post('notification-status', [UserController::class, 'updateNotificationStatus']);
        Route::post('notification-list', [UserController::class, 'getNotification']);
        Route::any('notification-delete', [UserController::class, 'deleteNotification']);
        Route::post('user-block', [UserController::class, 'userBlock']);
        Route::post('user-unblock', [UserController::class, 'userUnblock']);
        Route::any('block-list', [UserController::class, 'blockList']);
        Route::any('update-biometric', [UserController::class, 'updateBioMetric']);
        
        
        
        //delete request
        //    Route::post('delete-request', [UserController::class, 'deleteRequest']);

       // M3 API's sss
       // User post
       Route::post('create-post', [PostController::class, 'createPost']);
       Route::post('update-post', [PostController::class, 'updatePost']);
       Route::post('delete-post', [PostController::class, 'deletePost']);
       Route::post('post-detail', [PostController::class, 'postDetails']);
       Route::post('post-list', [PostController::class, 'postList']);  
       Route::post('my-post-list', [PostController::class, 'myPostList']);  
       Route::post('post-report', [PostController::class, 'postReport']);
     

        /**Firearm route */ 
        Route::post('create-firearms',[GunDetailController::class,'firearmsCreate']);
        Route::any('get-firearms',[GunDetailController::class,'getSaveGuns']);
        Route::post('delete-firearms',[GunDetailController::class,'gunDelete']);
        Route::post('delete-accessory',[GunDetailController::class,'accessoryDelete']);
        Route::post('view-firearms',[GunDetailController::class,'viewGun']);
        Route::post('accessory-create',[GunDetailController::class,'firearmAccessories']);
       
       
        Route::post('transfer-firearm-request',[GunDetailController::class,'firearmTransferRequest']);
        Route::post('transfer-firearms',[GunDetailController::class,'firearmTransfer']);
        Route::post('transfer-firearm-status',[GunDetailController::class,'firearmTransferStatus']);

        Route::any('get-cost-value',[GunDetailController::class,'countGunValueCost']);
        Route::any('get-history',[GunDetailController::class,'getFirearmHistory']);
        Route::post('delete-firearm-revert',[GunDetailController::class,'firearmDeletedRevert']);
        Route::post('firearm-filter',[GunDetailController::class,'firearmFilter']);
        Route::post('firearm-update',[GunDetailController::class,'firearmUpdate']);
        Route::post('accessory-update',[GunDetailController::class,'accessoryUpdate']);
        Route::post('export-multifirearm',[GunDetailController::class,'exportDatas']);
        Route::post('export-firearm',[GunDetailController::class,'exportData']);
        Route::post('export-accessory',[GunDetailController::class,'accessoryExportData']);
        Route::post('manufacturer-create',[GunDetailController::class,'manufacturerCreate']);
        
        Route::any('lookup-value',[GunDetailController::class,'lookupValue']);  

        Route::any('transfer-data',[GunDetailController::class,'transferData']);
        
        /*** subscription plan route */
        Route::post('purchase-plan',[InAppController::class,'purchasePlan']);
        Route::post('restore-plan',[InAppController::class,'restorePlan']);    
        
        //upload csv file
        Route::post('upload-csv',[UploadCSVController::class,'firearmUpload']);
        
        
        /**Accessory Management */
        Route::post('accessory-attach-firearm',[AccessoryController::class,'accessoryAttachFirearm']);  
        Route::post('accessory-detach-firearm',[AccessoryController::class,'accessoryDetachFirearm']);  
        Route::post('un-sign-firearm-accessory',[AccessoryController::class,'unSignedAccessoryList']);
        Route::post('get-accessory',[AccessoryController::class,'accessoryList']);    

    });
// }); 
