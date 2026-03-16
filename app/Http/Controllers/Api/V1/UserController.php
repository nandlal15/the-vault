<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\FirearmImage;
use App\Models\GunDetail;
use App\Models\PromoCode;
use Illuminate\Http\Request;
use App\Models\UserDevice;
use App\Models\TransferRequest;
use App\Models\UserOtp;
use App\Models\UserBlock;
use App\Models\Post;
use App\Lib\Uploader;
use App\Models\User;
use App\Models\Notification;
use App\Models\DetachTransferAccessory;
use App\Models\AccessoryDocument;
use App\Models\FirearmDocument;
use App\Models\FirearmAccessory;
use App\Models\SubscriptionPayment;
use App\Lib\Email;
use Illuminate\Support\Facades\Mail;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Validator;
use Hash;
use Carbon\Carbon;
use App\Models\UserAffiliateAttribution;

class UserController extends Controller
{

    public $otpExpiryTime = '+10 minute';

    /** check user function start */
    public function checkUser(Request $req)
    {
        try {
            $message = ['email.required' => 'Please enter your email'];
            $validator = Validator::make($req->all(), [
                'email' => 'required|email',
            ], $message);

            if ($validator->fails()) {
                $response['status'] = false;
                $response['message'] = $validator->errors()->first();
                $response['data'] = (object) [];
                return response()->json($response);
            } else {

               
                $formData = $req->all();
                $checkEmail = User::where('email', '=', $req->email)->first();

                if ($checkEmail) {
                    return response()->json(['status' => false, 'message' => 'Email already exist.', 'data' => (object) []]);
                } else {

                    $otp_expiry = date('Y-m-d H:i:s', strtotime($this->otpExpiryTime));
                    $otp = mt_rand(100000, 999999);
                    // $otp = 123456;


                    $userOtp = UserOtp::where('email', '=', $req->email)->first();

                    if ($userOtp) {                        
                        $otp_expiry = date('Y-m-d H:i:s', strtotime($otp_expiry));
                        /*  if (strtotime($current_time) <= strtotime($otp_expiry_time)) {
                              $message = "You can resend OTP after 5 minute.";
                              return response()->json(['status' => false, 'message' => $message, 'data' => (object)[]]);
                          } */


                        $userOtp->update(['otp' => $otp, 'opt_expiry' => $otp_expiry]);                       
                        $message = "OTP resent successfully.";

                        $mail_data = [
                          'email' => $req->email,
                          'otp' => $otp
                        ];                       

                        $email_subject = "Otp From ".config('app.name');
                          Mail::send('emails.email_otp',  ['mail_data' => $mail_data], function ($message) use ($email_subject, $formData) {
                              $message->to($formData['email'], config('app.name'))->subject($email_subject);
                          });
                        

                        $message = "OTP resent successfully.";

                        $formData['otp'] = $otp;

                        return response()->json(['status' => true, 'message' => $message, 'data' => $formData]);
                    } else {
                       
                        UserOtp::create(['email' => $req->email, 'otp' => $otp, 'opt_expiry' => $otp_expiry]);
                    
                        $message = "OTP for verification has been sent to your email. Please check your mail box.";

                        $mail_data = [
                            'email' => $req->email,
                            'otp' => $otp
                        ];                       
                        
                          $email_subject = "Otp From ".config('app.name');
                            Mail::send('emails.email_otp',  ['mail_data' => $mail_data], function ($message) use ($email_subject, $formData) {
                                $message->to($formData['email'], config('app.name'))->subject($email_subject);
                            });
                      

                        $formData['otp'] = $otp;

                        return response()->json(['status' => true, 'message' => $message, 'data' => $formData]);
                    }
                }
            }
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }
    /**check user function end */

    /** user register function start */
    protected function register(Request $request)
    {
        try {
            $data = $request->all();
            $otp_expiry = date('Y-m-d H:i:s', strtotime($this->otpExpiryTime));
            $message = [
                'email.required' => 'Please enter your email',
                'email.unique' => 'Your email address already exists',
                'otp.required' => 'Please Enter OTP',
                'password.password' => 'Password should contain upper,lower,digit and Special character',


            ];

            $validator = Validator::make($data, [
                'email' => 'required|string|email|max:100|unique:users,email',
                'password' => 'required|min:8|max:15',
                'device_type' => 'required|in:IPHONE,ANDROID,IOS',
                'device_token' => 'required',
                'device_id' => 'required',
                'otp' => 'required|min:6|max:6',
                'is_two_factor' => 'required', 
                'isdont_askon' => 'required',
                'affiliate_id' => 'nullable',
                'campaign_code' => 'nullable',
               
            ]);

            if ($validator->fails()) {
                $error = $validator->errors()->first();
                return response()->json(['status' => false, 'message' => $error]);
            } else {
                $date = date('Y-m-d h:i:s', time());

                //Verify otp before registering user
                $userOtp = UserOtp::where(['email' => $data['email'], 'otp' => $data['otp']])->first();
                if ($userOtp) {

                    $current_time = date('Y-m-d H:i:s');
                    $otp_expiry = date('Y-m-d H:i:s', strtotime($userOtp->opt_expiry));

                    if (strtotime($current_time) > strtotime($otp_expiry)) {
                        $message = "OTP expired please resend OTP.";
                        return response()->json(['status' => false, 'message' => $message, 'data' => (object) []]);
                    }

                    //delete OTP.
                    UserOtp::where('email', $data['email'])->delete();


                    // Saving user data into table
                    $formData['email'] = $data['email'];
                    $formData['password'] = Hash::make($data['password']);
                    $formData['verified_at'] = $date;
                    $formData['otp_verify'] = 1;
                    $formData['status'] = 1;
                    $formData['is_two_factor'] = (integer)$data['is_two_factor'];
                    $formData['affiliate_id'] = $data['affiliate_id'] ? decrypt($data['affiliate_id']) : null;
                    $formData['campaign_code'] = $data['campaign_code'];

                    $user = User::create($formData);

                    if($data['affiliate_id']){
                        UserAffiliateAttribution::create([
                            'user_id' => $user->id,
                            'affiliate_id' => $data['affiliate_id'],
                            'campaign_code' => $data['campaign_code'],
                            'attributed_at' => Carbon::now('UTC')->format('Y-m-d H:i:s'),
                        ]);                        
                    }


                    //Inserting data in user device table
                    UserDevice::deviceHandle([
                        "id" => $user->id,
                        "device_type" => $data['device_type'],
                        "device_token" => $data['device_token'],
                        "device_id" => $data['device_id'],
                        'isdont_askon' => $data['isdont_askon'], 
                    ]);


                    $jwtToken = JWTAuth::fromUser($user);
                    $user->isdont_askon = (int) $data['isdont_askon'];                    

                    $message = "Sign-up successful.";
                    return response()->json(['status' => true, 'message' => $message, 'data' => $user, 'token' => $jwtToken]);
                    
                } else {

                    $message = "Invalid OTP, please try again.";
                    return response()->json(['status' => false, 'message' => $message, 'data' => (object) []]);
                }
            }
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }
    /** user register function end */


    /** user login function start */
    protected function login(Request $request)
    {
        try {
            $data = $request->all();
            $date = date('Y-m-d h:i:s', time());
            $validator = Validator::make($data, [
                'email' => 'required|email|string|max:100',
                'password' => 'required',
                'device_type' => 'required|in:IPHONE,ANDROID,IOS',
                'device_token' => 'required',
                'device_id' => 'required',
            ]);
            if ($validator->fails()) {
                $error = $validator->errors()->first();
                return response()->json(['status' => false, 'message' => $error]);
            } else {
                $user = User::where(['email' => $data['email']])->first();

                if (!$user) {
                    return response()->json(['status' => false, 'message' => 'User does not exist.', 'data' => (object) []]);
                }
                if ($user->verified_at == '' && $user->status == 0 && $user->otp_verify == 0) {
                    return response()->json(['status' => false, 'message' => 'Your account is not verified.', 'data' => (object) []], 201);
                }
                if ($user->status == 0) {
                    return response()->json(['status' => false, 'message' => 'Your account has been deactivated by admin, Please contact to administrator', 'data' => (object) []], 201);
                }

                if (Hash::check($data['password'], $user->password)) {
                    $input = $request->only('email', 'password');
                    $jwtToken = JWTAuth::attempt($input);
                    //$jwtToken = JWTAuth::fromUser($user);
                    if (!$jwtToken) {

                        // if the credentials are wrong we send an unauthorized error in json format
                        return response()->json(['status' => false, 'message' => 'Invalid credentials.', 'data' => (object) []]);
                    } else {
                        UserDevice::deviceHandle([
                            "id" => $user->id,
                            "device_type" => $data['device_type'],
                            "device_token" => $data['device_token'],
                            "device_id" => $data['device_id'],
                            "isdont_askon" => '',
                        ]);

                        //get device detail
                        $device = UserDevice::where(['user_id' => $user->id, 'device_type' => $data['device_type'], 'device_id' => $data['device_id']])->first();


                        //if isdont_askon = 1 then dont send otp
                        //if isdont_askon = 0 then send otp

                        if($user->is_two_factor == 1){
                            $user->isdont_askon = $device->isdont_askon;
                            // $device->update(['isdont_askon' => 1]);
                        }else{
                            $user->isdont_askon = 1;
                        }

                        return response()->json([
                            'status' => true,                          
                            'message' => 'Login successful.',
                            'data' => $user,
                            'type' => 'bearer',
                            'token' => $jwtToken,
                        ]);
                    }
                } else {
                    return response()->json(['status' => false, 'message' => 'Invalid credentials.', 'data' => (object) []]);
                }
            }
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }
    /** user login function end */


     /** Forget Password function start*/
    public function forgetPassword(Request $request)
    {
        try {

            $data = $request->all();
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
            ]);
            if ($validator->fails()) {

                $response['status'] = false;
                $response['message'] = $validator->errors()->first();
                $response['data'] = (object) [];
                return response()->json($response);
            } else {
                $user = User::where('email', $data['email'])->first();

                $data = [];
                $data['email'] = $request->email;
                if (!$user) {
                    return response()->json(['status' => false, 'message' => 'User does not exist.']);
                } else {
                    if ($user->otp_verify == 0 && $user->status == 0) {
                        return response()->json([
                            'status' => false, 
                            'message' => "Your account doesn't verified. Please try again.", 
                            'data' => (object) []
                        ]);

                    } else if ($user->status == 0) {
                        return response()->json([
                            'status' => false, 
                            'message' => 'Your account has been deactivated by admin, please contact to administrator.', 
                            'data' => (object) []
                        ]);

                    } else {

                        $otp_expiry = date('Y-m-d H:i:s', strtotime($this->otpExpiryTime));
                        $otp = mt_rand(100000, 999999);
                        // $otp = 123456;
                        $data['otp'] = $otp;
                        $userOtp = UserOtp::where('email', '=', $request->email)->first();
                        if ($userOtp) {

                            // $otp_expiry = date('Y-m-d H:i:s', strtotime($userOtp->opt_expiry));

                            /* if (strtotime($current_time) <= strtotime($otp_expiry_time)) {
                                 $message = "You can resend OTP after 5 minute.";
                                 return response()->json(['status' => false, 'message' => $message, 'data' => (object)[]]);
                             } */


                            $userOtp->update(['otp' => $otp, 'opt_expiry' => $otp_expiry]);

                            // Send Email
                            $mail_data = [
                                'email' => $request->email,
                                'otp' => $otp
                            ];                       
      
                              $email_subject = "Otp From ".config('app.name');
                                Mail::send('emails.email_otp',  ['mail_data' => $mail_data], function ($message) use ($email_subject, $data) {
                                    $message->to($data['email'], config('app.name'))->subject($email_subject);
                                });                           

                            return response()->json([
                                'status' => true, 
                                'message' => 'OTP for resetting your password has been sent to your mail. Check your inbox.', 
                                'data' => $data
                            ]);
                        
                        } else {

                            UserOtp::create(['email' => $request->email, 'otp' => $otp, 'opt_expiry' => $otp_expiry]);

                            // Send Email
                            
                            $mail_data = [
                                'email' => $request->email,
                                'otp' => $otp
                            ];                       
      
                            $email_subject = "Otp From ".config('app.name');

                            Mail::send('emails.email_otp',  ['mail_data' => $mail_data], function ($message) use ($email_subject, $data) {
                                $message->to($data['email'], config('app.name'))->subject($email_subject);
                            });                           

                            return response()->json([
                                'status' => true, 
                                'message' => 'OTP for resetting your password has been sent to your mail. Check your inbox.', 
                                'data' => $data
                            ]);
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }
    /** Forget Password function end*/

    /** Reset Password function start*/
    public function resetPassword(Request $request)
    {
        try {
            $response['status'] = false;
            $response['data'] = (object) [];
            $data = $request->all();
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'otp' => 'required|min:6|max:6',
                'password' => 'required|max:15|min:8',
            ]);
            if ($validator->fails()) {
                $response['status'] = false;
                $response['message'] = $validator->errors()->first();
                $response['data'] = (object) [];
                return response()->json($response);
            } else {
                $user = User::where(['email' => $data['email'], 'status' => 1])->where('deleted_at', 0)->first();
                if (!$user) {
                    return response()->json(['status' => false, 'message' => 'User does not exist.', 'data' => (object) []]);
                } else {
                    $userOtp = UserOtp::where(['email' => $user->email, 'otp' => $request->otp])->first();

                    if ($userOtp) {

                        $current_time = date('Y-m-d H:i:s');
                        $otp_expiry = date('Y-m-d H:i:s', strtotime($userOtp->opt_expiry));

                        if (strtotime($current_time) > strtotime($otp_expiry)) {
                            $message = "OTP expired please resend OTP.";
                            return response()->json(['status' => false, 'message' => $message, 'data' => (object) []]);
                        }
                        
                        // $current_time = date('Y-m-d H:i:s');
                        // $otp_expiry = date('Y-m-d H:i:s', strtotime($userOtp->opt_expiry));

                        // if (strtotime($current_time) > strtotime($otp_expiry)) {
                        //     $message = "OTP expired please resend OTP.";
                        //     return response()->json(['status' => false, 'message' => $message, 'data' => (object) []]);
                        // }

                        if ($user->status == 0) {
                            return response()->json(['status' => false, 'message' => 'Your account has been deactivated by admin, Please contact to administrator.', 'data' => (object) []]);
                        } else if (Hash::check($data['password'], $user->password)) {
                            return response()->json(['status' => false, 'message' => "You've entered your old password. Please enter a new password to reset.", 'data' => (object) []]);
                        } else {

                            //delete OTP.
                            UserOtp::where('email', $user->email)->delete();

                            $user->password = Hash::make($data['password']);
                            $user->save();


                            return response()->json(['status' => true, 'message' => 'Password updated successfully.', 'data' => $user]);
                        }
                    } else {
                        $message = "Invalid OTP, please try again.";
                        return response()->json(['status' => false, 'message' => $message, 'data' => (object) []]);
                    }
                }
            }
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }
    /** Reset Password function end*/

    /** Resend Otp function start*/
    protected function resendOtp(Request $request)
    {
        try {
            $data = $request->all();
            $validator = Validator::make($data, [
                'email' => 'required|string|email|max:100',
                'is_resend' => 'required|in:0,1',
            ]);

            if ($validator->fails()) {
                $error = $validator->errors()->first();
                return response()->json(['status' => false, 'message' => $error]);
            } else {
                if ($request->is_resend) {
                    $message = "OTP for verification has been resent to your mail. Check your inbox.";
                } else {
                    $message = "Otp for verification has been sent to your mail. Check your inbox.";
                }

                $checkEmail = User::where('email', $request->email)->where('deleted_at', 0)->first();
                if (!$checkEmail) {
                    return response()->json(['status' => false, 'message' => 'Email does not exist.', 'data' => (object) []]);
                } else {

                    $otp_expiry_time = date('Y-m-d H:i:s', strtotime($this->otpExpiryTime));
                    $otp =  mt_rand(100000, 999999);
                    // $otp = 123456;

                    $data = [];
                    $data['email'] = $request->email;
                    $data['otp'] = $otp;
                    // $data['opt_expiry'] = date('Y-m-d H:i:s');



                    $userOtp = UserOtp::where('email', $request->email)->first();
                    if ($userOtp) {

                        $current_time = date('Y-m-d H:i:s');
                        $otp_expiry = date('Y-m-d H:i:s', strtotime($userOtp->opt_expiry));

                        /* if (strtotime($current_time) <= strtotime($otp_expiry)) {
                             $message = "You can resend OTP after 5 minute.";
                             return response()->json(['status' => false, 'message' => $message, 'data' => (object)[]]);
                         } */

                        $userOtp->update(['otp' => $otp, 'opt_expiry' => $otp_expiry_time]);  

                        $mail_data = [
                          'email' => $request->email,
                          'otp' => $otp
                        ];                       

                        $email_subject = "Otp From ".config('app.name');
                          Mail::send('emails.email_otp',  ['mail_data' => $mail_data], function ($message) use ($email_subject, $data) {
                              $message->to($data['email'], config('app.name'))->subject($email_subject);
                          });

                        return response()->json(['status' => true, 'message' => $message, 'data' => $data]);
                    } else {
                        UserOtp::create(['email' => $request->email, 'otp' => $otp, 'opt_expiry' => $otp_expiry_time]);

                        $mail_data = [
                          'email' => $request->email,
                          'otp' => $otp
                        ];                       

                        $email_subject = "Otp From ".config('app.name');
                          Mail::send('emails.email_otp',  ['mail_data' => $mail_data], function ($message) use ($email_subject, $data) {
                              $message->to($data['email'], config('app.name'))->subject($email_subject);
                          });

                        return response()->json(['status' => true, 'message' => $message, 'data' => $data]);
                    }
                }
            }
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }
    /** Resend Otp function end*/

    /** otp verify function start */
    public function otpVerify(Request $request)
    {
        // dd('test');
        try{
            $data = $request->all();
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'otp' => 'required'
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status'=> false,
                    'message' => $validator->errors()->first(),
                    'data'=> (object) [],
                ]);
            }else{
                $user = User::where(['email'=> $data['email'], 'status' => 1])->first();
                 $userOtp = UserOtp::where(['email' => $user->email, 'otp' => $request->otp])->first();
 
                if ($userOtp) {
                
                    $current_time = date('Y-m-d H:i:s');
                    $otp_expiry = date('Y-m-d H:i:s', strtotime($userOtp->opt_expiry));

                    if (strtotime($current_time) > strtotime($otp_expiry)) {
                        $message = "OTP expired please resend OTP.";
                        return response()->json(['status' => false, 'message' => $message, 'data' => (object) []]);
                    } else {

                        //delete OTP.
                        UserOtp::where('email', $user->email)->delete();
                        
                        return response()->json(['status' => true, 'message' => 'Otp verified.', 'data' => $user]);
                    }
                } else {
                    $message = "Invalid OTP, please try again.";
                    return response()->json(['status' => false, 'message' => $message, 'data' => (object) []]);
                }
            }
 
        } catch (\Exception $e) {
             return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }
    /** otp verify function end */

    /** otp verify function start */
    public function otpVerifyold(Request $request)
    {
        // dd('test');
        try{
            $data = $request->all();
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'otp' => 'required'
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status'=> false,
                    'message' => $validator->errors()->first(),
                    'data'=> (object) [],
                ]);
            }else{
                $user = User::where(['email'=> $data['email'], 'status' => 1])->first();
                 $userOtp = UserOtp::where(['email' => $user->email, 'otp' => $request->otp])->first();
 
                if ($userOtp) {
                
                    $current_time = date('Y-m-d H:i:s');
                    $otp_expiry = date('Y-m-d H:i:s', strtotime($userOtp->opt_expiry));

                    if (strtotime($current_time) > strtotime($otp_expiry)) {
                        $message = "OTP expired please resend OTP.";
                        return response()->json(['status' => false, 'message' => $message, 'data' => (object) []]);
                    } else {

                        //delete OTP.
                        UserOtp::where('email', $user->email)->delete();
                        
                        return response()->json(['status' => true, 'message' => 'Otp verified.', 'data' => $user]);
                    }
                } else {
                    $message = "Invalid OTP, please try again.";
                    return response()->json(['status' => false, 'message' => $message, 'data' => (object) []]);
                }
            }
 
        } catch (\Exception $e) {
             return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }
    /** otp verify function end */
 

    /** Verify Two Factor function start*/
    public function verifyTwoFactor(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'otp' => 'required',
                'email' => 'required|email',
                'device_id' => 'required',
                'device_type' => 'required',
                'device_token' => 'required',
            ]);

            if ($validator->fails()) {

                return response()->json(array('status' => false, 'message' => $validator->errors()->first()));
            }
            $formData = $request->all();

            if ($formData['email'] && UserOtp::where(['email' => $request->email])->exists() == false) {
                return response()->json([
                    'status' => false,
                    'message' => "Invalid Email.",
                ]);
            }

            //vaildate OTP
            if ($formData['otp'] && UserOtp::where(['otp' => $request->otp, 'email' => $request->email])->exists() == true) {

                $user = User::whereEmail($request->email)->first();
               
                if ($user) {

                    $token = JWTAuth::fromUser($user);
                    $user = User::whereId($user->id)->first();
                    $is_avilable = UserDevice::where('user_id', $user->id)->where('device_id', $request->device_id)->first();

                    if ($is_avilable) {

                        $device = UserDevice::where('user_id', $user->id)->where('device_id', $request->device_id)->first();
                        $device->device_type = $request->device_type;
                        $device->device_token = $request->device_token;
                        $device->isdont_askon = 1;
                        $device->save();

                    } else {

                        $device = new UserDevice();     
                        $device->user_id = $user->id;
                        $device->device_id = $request->device_id;
                        $device->device_type = $request->device_type;
                        $device->device_token = $request->device_token;
                        $device->isdont_askon = 1;
                        $device->save();
                    }

                    return response()->json([
                        "status" => true,
                        'message' => 'Two-factor authentication verified successfully.',
                        "data" => $user,
                        "security_token" => $token
                    ]);
                } else {
                    return response()->json([
                        "status" => false,
                        'message' => "User Not found."
                    ]);
                }
            } else {
                return response()->json([
                    "status" => false,
                    'message' => "Invalid OTP."
                ]);

            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => (object) []
            ]);
        }
    }
    /** Verify Two Factor Auth function end*/

    
    /** User Logout function start*/
    // public function userLogout(Request $request)
    // {
    //     try {

    //         $data = $request->all();
           

    //         $userId = JWTAuth::toUser(JWTAuth::getToken())->id;

    //         if (!$userId) {
    //             throw new \Exception("Error Processing Request", 1);
    //         }

    //         $validator = Validator::make($request->all(), [
    //             'device_type' => 'required|in:IPHONE,ANDROID,IOS',
    //             'device_token' => 'required',
    //         ]);

    //         if ($validator->fails()) {
    //             $response['message'] = $validator->errors()->first();
    //         } else {
    //             $userLogged = JWTAuth::toUser(JWTAuth::getToken());
    //             $userDevice = UserDevice::where(['user_id' => $userLogged->id, 'device_type' => $data['device_type'], 'device_token' => $data['device_token']])->first();
    //             if ($userDevice) {

    //                 JWTAuth::invalidate(JWTAuth::getToken());
    //                 $userDevice->device_type = NULL;
    //                 $userDevice->device_token = NULL;
    //                 $userDevice->save();
    //                 $response['status'] = true;
    //                 $response['message'] = 'Logout successful.';
                
    //             } else {                    
    //                 $response['message'] = 'Invalid Device ID';

    //             }
    //         }
    //         return response()->json($response);
    //     } catch (\Exception $e) {
    //         return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
    //     }
    // }

    public function userLogout(Request $request)
    {
        try {
            $data = $request->all();

            // Validate input
            $validator = Validator::make($data, [
                'device_type' => 'required|in:IPHONE,ANDROID,IOS',
                'device_token' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'data' => (object)[]
                ]);
            }

            // Get authenticated user
            $user = JWTAuth::toUser(JWTAuth::getToken());

            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not authenticated.',
                    'data' => (object)[]
                ]);
            }

            // Find device entry
            $userDevice = UserDevice::where([
                'user_id' => $user->id,
                'device_type' => $data['device_type'],
                'device_token' => $data['device_token'],
            ])->first();

            if (!$userDevice) {
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid device credentials.',
                    'data' => (object)[]
                ]);
            }

            // Invalidate token and clear device info
            JWTAuth::invalidate(JWTAuth::getToken());

            $userDevice->device_type = null;
            $userDevice->device_token = null;
            $userDevice->save();

            return response()->json([
                'status' => true,
                'message' => 'Logout successful.',
                'data' => (object)[]
            ]);

        } catch (\Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Token has expired.',
                'data' => (object)[]
            ]);
        } catch (\Tymon\JWTAuth\Exceptions\TokenInvalidException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid token.',
                'data' => (object)[]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Logout failed: ' . $e->getMessage(),
                'data' => (object)[]
            ]);
        }
    }

    /** User Logout function end*/

    /** User Edit Profile function start*/
    public function createEditProfile(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_name' => 'required|regex:/^[\pL\s\-]+$/u',
                'phone_number' => 'nullable',
                'country_code' => 'nullable',
                'address' => 'nullable',
                'profile_image' => 'nullable|mimes:jpeg,png,jpg,gif,svg',
                'document_image' => 'nullable|mimes:jpeg,png,jpg,pdf',
                'affiliate_id' => 'nullable',
                'campaign_code' => 'nullable',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => $validator->errors()->first()]);
            }

            $user_data = JWTAuth::parseToken()->authenticate();

            if ($request->file('profile_image')) {
                $imagePath = $request->file('profile_image');
                $imageName = time() . '.' . $imagePath->extension();
                $request->profile_image->move(public_path('uploads/profile/'), $imageName);
                $user_data->profile_picture = '/public/uploads/profile/' . $imageName;
            }
            if ($request->file('document_image')) {
                $imagePath = $request->file('document_image');
                $imageName = time() . '.' . $imagePath->extension();
                $request->document_image->move(public_path('uploads/document/'), $imageName);
                $user_data->profile_idcard = '/public/uploads/document/' . $imageName;
            }


            $user_data->user_name = $request->user_name;
            $user_data->email = $request->email ? $request->email : $user_data->email;
            $user_data->mobile = $request->phone_number ? $request->phone_number : $user_data->phone_number;
            $user_data->country_code = $request->country_code ? $request->country_code : $user_data->country_code;
            $user_data->dob = $request->dob ? $request->dob : $user_data->dob;
            $user_data->address = $request->address ? $request->address : $user_data->address;
            $user_data->affiliate_id = $request->affiliate_id ? decrypt($request->affiliate_id) : $user_data->affiliate_id;
            $user_data->campaign_code = $request->campaign_code ?? $user_data->campaign_code;
            $user_data->save();

            if($request->affiliate_id){
                UserAffiliateAttribution::create([
                    'user_id' => $user_data->id,
                    'affiliate_id' => $request->affiliate_id,
                    'campaign_code' => $request->campaign_code,
                    'attributed_at' => Carbon::now('UTC')->format('Y-m-d H:i:s'),
                ]);
            }

            return response()->json([
                'status' => true,
                'message' => "Profile updated successfully.",
                'data' => $user_data
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => []
            ]);
        }
    }
    /** User Edit Profile function end*/

    /** change password function start */
    public function changePassword(Request $request)
    {
        try {
            $response['status'] = false;
            $response['data'] = (object) [];
            $data = $request->all();
            $validator = Validator::make($request->all(), [
                'current_password' => 'required|min:8|max:15',
                'new_password' => 'required|min:8|max:15|different:current_password',
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'data' => (object) []
                ]);
            } else {
                $userId = JWTAuth::toUser(JWTAuth::getToken())->id;

                $user = User::where('status', 1)->where('deleted_at', 0)->where('id', $userId)->first();
                if (!$user) {
                    return response()->json(['status' => false, 'message' => 'User Not Found.', 'data' => (object) []]);
                } else {
                    if ($data['current_password'] == $data['new_password']) {
                        return response()->json([
                            'status' => false,
                            'message' => "Old password and new password must not be same.",
                            'data' => []
                        ]);

                    } else if (Hash::check($data['current_password'], $user->password)) {
                        $user->password = Hash::make($data['new_password']);

                        $user->save();
                        return response()->json([
                            'status' => true,
                            'message' => "Password changed successfully.",
                            'data' => $user
                        ]);
                    } else {
                        return response()->json([
                            'status' => false,
                            'message' => "Old password is incorrect.",
                            'data' => (object) []
                        ]);

                    }
                }
            }
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }
    /** change password function end */

    
    /** User Profile get function start*/
    public function getProfile()
    {
        try {

            $user = JWTAuth::parseToken()->authenticate();
            $user->notification_count = Notification::where('receiver_id',$user->id)->where('is_read',0)->count();

            

            if (!$user) {
                return response()->json(['status' => false, 'message' => 'User not found.', 'data' => (object) []]);
            } else {
                return response()->json(['status' => true, 'message' => 'Success.', 'data' => $user]);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }
    /** User Profile get function end*/

    /** Other User Profile get function start*/
    public function getOtherProfile(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|numeric',
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'data' => []
                ]);
            } else {

                $user = User::where('status', 1)->where('deleted_at', 0)->find($request->user_id);

                if (!$user) {

                    return response()->json(['status' => false, 'message' => 'User not found.', 'data' => (object) []]);
                } else {

                    return response()->json(['status' => true, 'message' => 'Success.', 'data' => $user]);
                }
            }

        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }
    /** Other User Profile get function end*/

    /** enable/disable 2FA function start*/
    public function updateTwoFactorStatus(Request $request)
    {
        try {
            $userId = JWTAuth::toUser(JWTAuth::getToken())->id;
            $validator = Validator::make($request->all(), [
                'status_key' => 'required|in:0,1',
            ]);
            if ($validator->fails()) {

                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'data' => (object) [],
                ]);
            } else {
                $user_data = User::where('deleted_at', 0)->where('status', 1)->find($userId);
                $user_data->update(["is_two_factor" => (integer) $request->status_key]);

                if ($request->status_key == 1) {

                    return response()->json(['status' => true, 'message' => 'Two factor Authentication enable.', 'data' => $user_data]);
                } else {
                    return response()->json(['status' => true, 'message' => 'Two factor Authentication disable.', 'data' => $user_data]);

                }
                // dd($request->status_key);

            }
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => []]);
        }
    }
    /** enable/disable 2FA function end*/

    /** User delete account function start*/
    public function deleteAccount(Request $request)
    {
        try {
            $message = [
                'password.required' => 'Enter your password to delete your account.',
            ];

            $validator = Validator::make($request->all(), [
                'password' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'data' => (object) []
                ]);
            }
            $user = JWTAuth::parseToken()->authenticate();
            // dd($user->password);
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'User does not exist.', 'data' => (object) []]);
            }
            if (Hash::check($request->password, $user->password)) {
                //delete user data from all the related table           
                UserDevice::where('user_id', $user->id)->delete();
                $firearms = GunDetail::where('user_id', $user->id)->get();
                // FirearmAccessory::where('user_id',$user->id)->delete();
                FirearmImage::where('user_id', $user->id)->delete();
                Post::where('user_id', $user->id)->delete();                
                Notification::where('user_id', $user->id)->orWhere('receiver_id', $user->id)->delete();
                SubscriptionPayment::where('user_id', $user->id)->delete();

                foreach($firearms as $firearm){
                    $document = FirearmDocument::where('firearm_id',$firearm->id)->first();
                    if($document){
                        if(file_exists($document->document_path)){
                            unlink($document->document_path);

                        }                        
                    }
                    $firearm->delete();
                }
                if (file_exists($user->profile_picture)) {
                    unlink($user->profile_picture);
                }
                $user->delete();
                return response()->json([
                    'status' => true,
                    'message' => 'Account deleted successfully.',
                ]);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Your password is incorrect.',
                    'data' => (object) []
                ]);
            }

        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }
    /** User delete account function start*/

    /** user notification status function start */
    public function updateNotificationStatus(Request $request)
    {
        try {
            $userId = JWTAuth::toUser(JWTAuth::getToken())->id;

            $validator = Validator::make($request->all(), [
                'status_key' => 'required|in:0,1',
            ]);
            if ($validator->fails()) {
                $response['status'] = false;
                $response['message'] = $validator->errors()->first();
                $response['data'] = (object) [];
                return response()->json($response);
            } else {

                $user_data = User::find($userId);
                $user_data->update(["notification_status" => (integer) $request->status_key]);
                if ($request->status_key == 1) {

                    return response()->json(['status' => true, 'message' => 'Notification enable.', 'data' => $user_data]);
                } else {
                    return response()->json(['status' => true, 'message' => 'Notification disable.', 'data' => $user_data]);

                }
            }
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }
    /** user notification status function end */

    /** get notification function start */
    public function getNotification(Request $request)
    {
        try {

            $userId = JWTAuth::parseToken()->authenticate()->id;
            Notification::where('receiver_id', $userId)->update(['is_read' => '1']);
            $user_notifications = Notification::where('receiver_id', $userId)->orderBy('id', 'DESC')->paginate();

            if (!$user_notifications && $user_notifications == ''&& $user_notifications == null) {

                return response()->json([
                    'status' => false,
                    'message' => 'Notification not found.',
                    'data' => [],
                ]);
            }

            return response()->json([
                'status' => true,
                'message' => 'Notification list.',
                'data' => $user_notifications

            ]);

        } catch (\Exception $e) {
            return response()->json([
                "status" => false,
                "message" => $e->getMessage(),
                "data" => []
            ]);
        }
    }    
    /** get notification function end */
   
    /**notification delete function start */
    public function deleteNotification(Request $request){
        try{
            $user_id = JWTAuth::parseToken()->authenticate()->id;
            Notification::where('receiver_id',$user_id)->delete();

            return response()->json([
                'status'=>true,
                'message'=>'Notification delete successfully.',
                'data'=>(object)[]
            ]);
        }catch (\Exception $e){
            return response()->json([
                'status'=>false,
                'message'=>$e->getMessage(),
                'data'=>(object)[]
            ]);
        }
    }
    /** notification delete function end */
    
    
     /** User Block Function Start */
    public function userBlock(Request $request)
    {
        try {
            $user_id = JWTAuth::parseToken()->authenticate()->id;
            $validator = Validator::make($request->all(), [
                'other_user_id' => 'required|unique:user_block,other_id',
            ]);            
            if ($validator->fails()) {             
                return response()->json([
                'status'=>false,
                'message' => $validator->errors()->first(),
                'data'=>(object)[],
                ]);
            }
            $user_block = UserBlock::where('user_id',$user_id)->where('other_id',$request->other_user_id)->first();
            if($user_block){
            return response()->json([
                'status'=>false,
                'message'=>'You are already blocked this user.',
                'data'=>(object)[],
            ]);
            }

            $userblock = new UserBlock();
            $userblock->user_id = $user_id;
            $userblock->other_id = (integer)$request->other_user_id;
            $userblock->save();
            return response()->json([
                'status' => true,
                'message' => 'Blocked successfully.',
                'data' => $userblock,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => []
            ]);
        }
    }
    /** User Block Function End */

   /** User Unblock Function Start */
    public function userUnblock(Request $request)
    {
        try {
            $user_id = JWTAuth::parseToken()->authenticate()->id;
            $user_unblock = UserBlock::where('other_id', $request->other_user_id)->where('user_id', $user_id)->first();
            $user_unblock->delete();
            return response()->json([
                'status' => true,
                'message' => 'Unblocked successfully.',
                'data' => $user_unblock,

            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => []
            ]);
        }
    }
    /** User Unblock Function End */

    /** User Blocked list Function start */
    public function blockList()
    {
        try {
            $user_id = JWTAuth::parseToken()->authenticate()->id;
            
            $block_users = UserBlock::where('user_id', $user_id)
                ->join('users', 'users.id', 'user_block.other_id')
                ->select('users.*')
                ->paginate(10);
            return response()->json([
                'status' => true,
                'message' => 'Blocked users list',
                'data' => $block_users
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => []
            ]);
        }
    }
    /** User Blocked list Function End */


    /** user notification status function start */
    public function updateBioMetric(Request $request)
    {
        try {
            
            $validator = Validator::make($request->all(), [
                'bio_metric' => 'required|in:0,1',
            ]);
            if ($validator->fails()) {
                $response['status'] = false;
                $response['message'] = $validator->errors()->first();
                $response['data'] = (object) [];
                return response()->json($response);
            } else {
                
                $userId = JWTAuth::toUser(JWTAuth::getToken())->id;
                $user_data = User::find($userId);
                $user_data->update(["bio_metric" => (integer) $request->bio_metric]);
                if ($request->bio_metric == 1) {

                    return response()->json(['status' => true, 'message' => 'Bio metric enable.', 'data' => $user_data]);
                } else {
                    return response()->json(['status' => true, 'message' => 'Bio metric disable.', 'data' => $user_data]);

                }
            }
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }
    /** user notification status function end */



}
