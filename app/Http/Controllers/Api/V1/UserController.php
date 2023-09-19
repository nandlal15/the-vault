<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\FirearmImage;
use App\Models\GunDetail;
use App\Models\Notifications;
use Illuminate\Http\Request;
use App\Models\UserDevice;
use App\Models\BlockUser;
use App\Models\UserOtp;
use App\Models\Setting;
use App\Lib\Uploader;
use App\Models\User;
use App\Lib\Email;
use Validator;
use JWTAuth;
use Hash;

class UserController extends Controller
{

    public $otpExpiryTime = '+1 minute';


    /** check user function start */
    public function checkUser(Request $req)
    {
        try {
            $message = ['email.required'=>'Please enter your email'];
            $validator = Validator::make($req->all(), [
                'email' => 'required|email',
            ],$message);

            if ($validator->fails()) {
                $response['status'] = false;
                $response['message'] = $validator->errors()->first();
                $response['data'] = (object) [];
                return response()->json($response);
            } else {

                $formData = $req->all();

                //check for mobile number
                // $checkMobile = User::where(['country_code' => $req->country_code, 'mobile' => $req->mobile])->count('id');

                // if ($checkMobile > 0) {
                //     return response()->json(['status' => false, 'message' => 'Mobile number already exist.', 'data' => (object)[]]);
                // }

                $checkEmail = User::where('email', '=', $req->email)->first();
                if ($checkEmail) {
                    return response()->json(['status' => false, 'message' => 'Email already exist.', 'data' => (object) []]);
                } else {

                    $otp_expiry = date('Y-m-d H:i:s', strtotime($this->otpExpiryTime));
                    $otp = mt_rand(100000, 999999);
                    $otp = 123456;


                    $userOtp = UserOtp::where('email', '=', $req->email)->first();
                    if ($userOtp) {

                        $current_time = date('Y-m-d H:i:s');
                        $otp_expiry_time = date('Y-m-d H:i:s', strtotime($userOtp->opt_expiry));


                        /*  if (strtotime($current_time) <= strtotime($otp_expiry_time)) {
                              $message = "You can resend OTP after 5 minute.";
                              return response()->json(['status' => false, 'message' => $message, 'data' => (object)[]]);
                          } */


                        $userOtp->update(['otp' => $otp, 'opt_expiry' => $otp_expiry]);


                        $email_data['link'] = '<h2>Hello, ' . $req->email . '</h2>';
                        $email_data['link'] .= '<h3>Welcome to My Next Vote family</h3>';
                        $email_data['link'] .= '<p>Your verification code is <b>' . $otp . '</b> please verify your account.</p>';

                        // Email::send('email-verification', $email_data, $req->email, "Verify Email OTP");

                        $message = "OTP resent successfully.";

                        $formData['otp'] = $otp;

                        return response()->json(['status' => true, 'message' => $message, 'data' => $formData]);
                    } else {
                        UserOtp::create(['email' => $req->email, 'otp' => $otp, 'opt_expiry' => $otp_expiry]);

                        $email_data['link'] = '<h2>Hello, ' . $req->email . '</h2>';
                        $email_data['link'] .= '<h3>Welcome to My Next Vote family</h3>';
                        $email_data['link'] .= '<p>Your verification code is <b>' . $otp . '</b> please verify your account.</p>';

                        // Email::send('email-verification', $email_data, $req->email, "Verify Email OTP");

                        $message = "OTP for verification has been sent to your email. Please check your mail box.";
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
            'email.required'=> 'Please enter your email',
            'email.unique'=>'Your email address already exists',
            'otp.required'=>'Please Enter OTP', 
            'password.password'=>'Password should contain upper,lower,digit and Special character',       

        ];

            $validator = Validator::make($data, [
                'email' => 'required|string|email|max:100|unique:users,email',
                'password' => 'required|min:8|max:15',
                'device_type' => 'required|in:IPHONE,ANDROID,IOS',
                'device_token' => 'required',
                'device_id' => 'required',
                'otp' => 'required|min:6|max:6',
                'isdont_askon' => 'required',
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

                    $user = User::create($formData);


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
                    $user->is_two_factor = 0;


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
                    return response()->json(['status' => false, 'message' => 'Your account has been deactivated please contact administrator', 'data' => (object) []], 201);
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

                        $user->isdont_askon = $device->isdont_askon;

                        return response()->json([
                            'status' => true,
                            //'expires' => auth('api')->factory()->getTTL() * 6000, // time to expiration
                            'message' => 'Login successful',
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
                        return response()->json(['status' => false, 'message' => 'Your account is not verified. Please try again.', 'data' => (object) []]);
                    } else if ($user->status == 0) {
                        return response()->json(['status' => false, 'message' => 'Your account is deactivated. Please contact to admin.', 'data' => (object) []]);
                    } else {

                        $otp_expiry = date('Y-m-d H:i:s', strtotime($this->otpExpiryTime));
                        // $otp = mt_rand(100000, 999999);
                        $otp = 123456;
                        $data['otp'] = $otp;
                        $userOtp = UserOtp::where('email', '=', $request->email)->first();
                        if ($userOtp) {

                            $current_time = date('Y-m-d H:i:s');
                            $otp_expiry_time = date('Y-m-d H:i:s', strtotime($userOtp->opt_expiry));


                            /* if (strtotime($current_time) <= strtotime($otp_expiry_time)) {
                                 $message = "You can resend OTP after 5 minute.";
                                 return response()->json(['status' => false, 'message' => $message, 'data' => (object)[]]);
                             } */


                            $userOtp->update(['otp' => $otp, 'opt_expiry' => $otp_expiry]);

                            // Send Email
                            if (!empty($user->first_name)) {
                                $email_data['link'] = '<h2>Hello, ' . $user->first_name . '</h2>';
                            } else {
                                $email_data['link'] = '<h2>Hello, ' . $user->email . '</h2>';
                            }
                            $email_data['link'] .= '<h3>You are receiving this email because we received a password reset request for your account.</h3>';
                            $email_data['link'] .= '<p>The Verification Code Is: <b>' . $otp . '</b></p>';
                            $email_data['link'] .= '<p>Please use this for verification check.</p>';
                            $email_data['url'] = '';
                            // Email::send('reset-password', $email_data, $request->email, "Reset Password Verification Code");
                            return response()->json(['status' => true, 'message' => 'OTP for resetting your password has been sent to your mail. Check your inbox.', 'data' => $data]);
                        } else {
                            UserOtp::create(['email' => $request->email, 'otp' => $otp, 'opt_expiry' => $otp_expiry]);

                            // Send Email
                            if (!empty($user->first_name)) {
                                $email_data['link'] = '<h2>Hello, ' . $user->first_name . '</h2>';
                            } else {
                                $email_data['link'] = '<h2>Hello, ' . $user->email . '</h2>';
                            }
                            $email_data['link'] .= '<h3>You are receiving this email because we received a password reset request for your account.</h3>';
                            $email_data['link'] .= '<p>The Verification Code Is: <b>' . $otp . '</b></p>';
                            $email_data['link'] .= '<p>Please use this for verification check.</p>';
                            $email_data['url'] = '';
                            // Email::send('reset-password', $email_data, $request->email, "Reset Password Verification Code");
                            return response()->json(['status' => true, 'message' => 'OTP for resetting your password has been sent to your mail. Check your inbox.', 'data' => $data]);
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
                'password' => 'required',
            ]);
            if ($validator->fails()) {
                $response['status'] = false;
                $response['message'] = $validator->errors()->first();
                $response['data'] = (object) [];
                return response()->json($response);
            } else {
                $user = User::where(['email' => $data['email'], 'status' => 1])->first();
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

                        if ($user->status == 0) {
                            return response()->json(['status' => false, 'message' => 'Your account is deactivated. Please contact to admin.', 'data' => (object) []]);
                        } else if (Hash::check($data['password'], $user->password)) {
                            return response()->json(['status' => false, 'message' => 'You have entered old password.', 'data' => (object) []]);
                        } else {

                            //delete OTP.
                            UserOtp::where('email', $user->email)->delete();

                            $user->password = Hash::make($data['password']);
                            $user->save();


                            return response()->json(['status' => true, 'message' => 'Password reset successfully.', 'data' => $user]);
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
                    $message = "Otp for verification has been resent to your mail. Check your inbox.";
                } else {
                    $message = "Otp for verification has been sent to your mail. Check your inbox.";
                }

                $checkEmail = User::where('email', $request->email)->first();
                if (!$checkEmail) {
                    return response()->json(['status' => false, 'message' => 'Email does not exist.', 'data' => (object) []]);
                } else {

                    $otp_expiry_time = date('Y-m-d H:i:s', strtotime($this->otpExpiryTime));
                    // $otp =  mt_rand(100000, 999999);
                    $otp = 123456;

                    $data = [];
                    $data['email'] = $request->email;
                    $data['otp'] = $otp;

                    $userOtp = UserOtp::where('email', $request->email)->first();
                    if ($userOtp) {


                        $current_time = date('Y-m-d H:i:s');
                        $otp_expiry = date('Y-m-d H:i:s', strtotime($userOtp->opt_expiry));

                        /* if (strtotime($current_time) <= strtotime($otp_expiry)) {
                             $message = "You can resend OTP after 5 minute.";
                             return response()->json(['status' => false, 'message' => $message, 'data' => (object)[]]);
                         } */

                        $userOtp->update(['otp' => $otp, 'opt_expiry' => $otp_expiry_time]);

                        $email_data['link'] = '<h2>Hello, ' . $request->email . '</h2>';
                        $email_data['link'] .= '<p>Your verification code is <b>' . $otp . '</b></p>';

                        // Email::send('otp-verification', $email_data, $request->email, "Verify Email OTP");

                        return response()->json(['status' => true, 'message' => $message, 'data' => $data]);
                    } else {
                        UserOtp::create(['email' => $request->email, 'otp' => $otp, 'opt_expiry' => $otp_expiry_time]);

                        $email_data['link'] = '<h2>Hello, ' . $request->email . '</h2>';
                        $email_data['link'] .= '<p>Your verification code is <b>' . $otp . '</b></p>';

                        // Email::send('otp-verification', $email_data, $request->email, "Verify Email OTP");

                        return response()->json(['status' => true, 'message' => $message, 'data' => $data]);
                    }
                }
            }
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }
    /** Resend Otp function end*/

    /** Verify Two Factor Auth function start*/
    protected function verifyTwoFactorAuth(Request $request)
    {
        try {

            $data = $request->all();
            $date = date('Y-m-d h:i:s', time());
            $validator = Validator::make($data, [
                'device_id' => 'required|string|max:255',
                'isdont_askon' => 'required|in:0,1',
                'otp' => 'required|min:6|max:6',
            ]);

            if ($validator->fails()) {
                $error = $validator->errors()->first();
                return response()->json(['status' => false, 'message' => $error]);
            } else {

                $userId = JWTAuth::toUser(JWTAuth::getToken())->id;

                $user = User::where('status', 1)->find($userId);
                if (!$user) {
                    return response()->json(['status' => false, 'message' => 'User does not exist.', 'data' => (object) []]);
                }

                $userOtp = UserOtp::where(['email' => $user->email, 'otp' => $request->otp])->first();

                if ($userOtp) {

                    $current_time = date('Y-m-d H:i:s');
                    $otp_expiry = date('Y-m-d H:i:s', strtotime($userOtp->opt_expiry));

                    if (strtotime($current_time) > strtotime($otp_expiry)) {
                        $message = "OTP expired please resend OTP.";
                        return response()->json(['status' => false, 'message' => $message, 'data' => (object) []]);
                    }



                    $chkDevice = UserDevice::where(['user_id' => $userId, 'device_id' => $request->device_id])->first();
                    if ($chkDevice) {
                        $chkDevice->isdont_askon = $request->isdont_askon;
                        $chkDevice->save();

                        //delete OTP.
                        UserOtp::where('email', $user->email)->delete();

                        return response()->json(['status' => true, 'message' => 'Success', 'data' => $chkDevice]);
                    } else {
                        return response()->json(['status' => false, 'message' => 'User data not found.', 'data' => (object) []]);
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
    /** Verify Two Factor Auth function end*/


    /** User Logout function start*/
    public function Logout(Request $request)
    {
        try {

            $data = $request->all();
            $response['status'] = false;
            $response['message'] = '';
            $response['data'] = (object) [];

            $userId = JWTAuth::toUser(JWTAuth::getToken())->id;

            if (!$userId) {
                throw new \Exception("Error Processing Request", 1);
            }

            $validator = Validator::make($request->all(), [
                'device_type' => 'required|in:IPHONE,ANDROID,IOS',
                'device_token' => 'required',
            ]);

            if ($validator->fails()) {
                $response['message'] = $validator->errors()->first();
            } else {
                $userLogged = JWTAuth::toUser(JWTAuth::getToken());
                $userDevice = UserDevice::where(['user_id' => $userLogged->id, 'device_type' => $data['device_type'], 'device_token' => $data['device_token']])->first();
                if ($userDevice) {
                    JWTAuth::invalidate(JWTAuth::getToken());
                    $userDevice->device_type = NULL;
                    $userDevice->device_token = NULL;
                    $userDevice->save();
                    $response['status'] = true;
                    $response['message'] = 'Logout successful';
                } else {
                    $response['message'] = 'Invalid Device ID';
                }
            }
            return response()->json($response);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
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
                // 'country_code_name' => 'nullable',
                'dob' => 'nullable',
                'bio' => 'required|max:100',
                'address' => 'nullable|string',
                'profile_image' => 'nullable|mimes:jpeg,png,jpg,gif,svg',
                'photoID'=>'nullable|mimes:jpeg,png,jpg,pdf'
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
            if ($request->file('photoID')) {
                $imagePath = $request->file('photoID');
                $imageName = time() . '.' . $imagePath->extension();
                $request->photoID->move(public_path('uploads/document/'), $imageName);
                $user_data->profile_idcard = '/public/uploads/document/' . $imageName;
            }
            

            $user_data->user_name = $request->user_name;
            $user_data->email = $request->email ? $request->email : $user_data->email;
            $user_data->mobile = $request->phone_number ? $request->phone_number : $user_data->phone_number;
            $user_data->country_code = $request->country_code ? $request->country_code : $user_data->country_code;
            $user_data->dob = $request->dob ? $request->dob : $user_data->dob;
            $user_data->address = $request->address ? $request->address : $user_data->address;
            $user_data->bio = $request->bio;
            // $user_data->is_deleted = 0;
            $user_data->save();
            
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

    public function changePassword(Request $request)
    {
        try {
            $response['status'] = false;
            $response['data'] = (object) [];
            $data = $request->all();
            $validator = Validator::make($request->all(), [
                'current_password' => 'required|min:7|max:45',
                'new_password' => 'required|min:7|max:45',
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'data' => []
                ]);   
            } else {
                $userId = JWTAuth::toUser(JWTAuth::getToken())->id;

                $user = User::find($userId);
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
                            'message' => "Current password is incorrect.",
                            'data' => []
                        ]);   
                        
                    }
                }
            }
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }

    /** User Profile get function start*/
    public function getProfile()
    {
        try {

            $user = JWTAuth::parseToken()->authenticate();            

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
                    'status'=>false,
                    'message'=>$validator->errors()->first(),
                    'data'=>[]
                ]);
            } else {

                $user = User::where('status', 1)->find($request->user_id);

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
                $response['status'] = false;
                $response['message'] = $validator->errors()->first();
                $response['data'] = (object) [];
                return response()->json($response);
            } else {
                $user_data = User::find($userId);
                $user_data->update(["is_two_factor" => (integer) $request->status_key]);

                return response()->json(['status' => true, 'message' => 'Success.', 'data' => $user_data]);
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
            $user = JWTAuth::parseToken()->authenticate(); 
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'User does not exist.', 'data' => (object) []]);
            }

            //delete user data from all the related table
            UserDevice::where('user_id', $user->id)->delete();
            GunDetail::where('user_id',$user->id)->delete();
            FirearmImage::where('user_id',$user->id)->delete();
            Notifications::where('user_id', $user->id)->orWhere('sender_id', $user->id)->delete();

            $user->delete();

            return response()->json([
                'status' => true, 
                'message' => 'Account deleted successfully.', 
                'data' => $user
            ]);
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }
    /** User delete account function start*/


    //sync contacts and return registered users list
    public function syncContacts(Request $request)
    {
        try {
            $userId = JWTAuth::toUser(JWTAuth::getToken())->id;
            $limit = 10;
            $validator = Validator::make($request->all(), [
                'contacts' => 'required',
            ]);
            if ($validator->fails()) {
                $response['status'] = false;
                $response['message'] = $validator->errors()->first();
                $response['data'] = (object) [];
                return response()->json($response);
            } else {
                $contacts = json_decode($request->contacts);
                $mobile_numbers = [];
                foreach ($contacts as $contact) {
                    array_push($mobile_numbers, $contact->mobile);
                }

                $user = User::whereIn('mobile_number', $mobile_numbers)
                    ->where('id', '<>', $userId)
                    ->where('status', 1)
                    ->paginate();

                return response()->json(['status' => true, 'message' => 'Successfully', 'data' => $user]);
            }
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }


    public function clearNotification(Request $request)
    {
        try {

            $userId = JWTAuth::toUser(JWTAuth::getToken())->id;

            $validator = Validator::make($request->all(), [
                'notification_id' => 'nullable|numeric',
            ]);

            if ($validator->fails()) {
                $response['status'] = false;
                $response['message'] = $validator->errors()->first();
                $response['data'] = (object) [];
                return response()->json($response);
            } else {

                $whereArr = [
                    'user_id' => $userId,
                ];

                if ($request->has('notification_id')) {
                    $whereArr['id'] = $request->notification_id;

                    $notification = Notifications::where($whereArr)->first();

                    if (!$notification) {
                        return response()->json(['status' => false, 'message' => 'Notification not exist.', 'data' => (object) []]);
                    }
                }

                Notifications::where($whereArr)->delete();

                return response()->json(['status' => true, 'message' => 'Notification cleared successfully.', 'data' => (object) []]);

            }

        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }


    public function notificationList()
    {
        try {

            $data = [];
            $limit = 10;

            $userLogged = JWTAuth::toUser(JWTAuth::getToken());
            $result = Notifications::where('user_id', $userLogged->id)->with('user')->orderBy('id', 'DESC')->paginate($limit);

            return response()->json(['status' => true, 'message' => 'Success.', 'data' => $result]);

        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => []]);
        }
    }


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

                return response()->json(['status' => true, 'message' => 'Notification status updated.', 'data' => $user_data]);
            }
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }



    public function blockUnblockUser(Request $request)
    {
        try {
            $userId = JWTAuth::toUser(JWTAuth::getToken())->id;

            $validator = Validator::make($request->all(), [
                'other_user_id' => 'required|numeric',
                'status_key' => 'required|in:0,1',
            ]);
            if ($validator->fails()) {
                $response['status'] = false;
                $response['message'] = $validator->errors()->first();
                $response['data'] = (object) [];
                return response()->json($response);
            } else {

                $otherUser = User::where('status', 1)->find($request->other_user_id);

                if (!$otherUser) {
                    return response()->json(['status' => false, 'message' => 'User does not exist.', 'data' => (object) []]);
                }

                if ($request->status_key) {
                    BlockUser::updateOrCreate([
                        'blocked_by' => $userId,
                        'blocked_to' => $request->other_user_id
                    ]);

                    return response()->json(['status' => true, 'message' => 'User blocked successfully.', 'data' => (object) []]);
                } else {

                    BlockUser::where([
                        'blocked_by' => $userId,
                        'blocked_to' => $request->other_user_id
                    ])->delete();

                    return response()->json(['status' => true, 'message' => 'User unblocked successfully.', 'data' => (object) []]);
                }

            }

        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }




    public function blockedUsersList(Request $request)
    {
        try {
            $userId = JWTAuth::toUser(JWTAuth::getToken())->id;
            $limit = 10;


            $blockedUsers = BlockUser::where('blocked_by', $userId)->with('blockedToUser')->orderBy('id', 'DESC')->paginate($limit);

            return response()->json(['status' => true, 'message' => 'Success', 'data' => $blockedUsers]);


        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => (object) []]);
        }
    }

}