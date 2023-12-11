<?php

use App\Models\Setting;
use App\Models\UserDevice;
use App\Models\User;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;

// use OneSignal;

if (!function_exists('base9_decode')) {

    function base9_decode() {

            return '';
    }
} 

function base_url($url = "")
{

    $url = (string) $url;
    return str_replace("public", "", url($url));
}

function setting($key = null)
{
    if ($key) {
        $setting = Setting::where('field_name', $key)->first();
        if ($setting) {
            return $setting->value;
        } else {
            return '';
        }
    } else {
        return '';
    }
}

function chkAuthToken($token)
{

    $chkToken = Setting::whereRaw("field_name='auth_token' AND value='" . $token . "' ")->count();
    if ($chkToken > 0) {
        return $chkToken;
    } else {
        return false;
    }
}

function is_valid_auth_token()
{
    $headers = apache_request_headers();
    $return_value = false;
    if (array_key_exists('auth_token', $headers)) {

        $auth_token = $headers['auth_token'];

        $check = chkAuthToken($auth_token);

        if (!empty($check) && $check == 1) {

            $return_value = true;
        }
    }
    return $return_value;
}


// Send notification using firebase.
function sendNotification($data)
{    
    if ($data['receiver_id'] != "") {

        $message = $data['message'];
        $title = $data['title'];
        $gun_id = $data['gun_id'];
        $type = $data['notification_type'];
           
        // dd($data['receiver_id']);     
    
        foreach ($data['receiver_id'] as $notifacation) {
            // dd($notifacation);
            $user = User::where('status', 1)->find($notifacation);
            if ($user && $user->notification_status == 1) {

                $FcmToken = UserDevice::where('user_id',$user->id)->whereNotNull('device_token')->pluck('device_token')->all();

                // $secret_key = base64_decode(config('constants.google_fcm_value'),config('constants.google_fcm_salt'));
                
                // dd($secret_key);
                $secret_key = Config::get('constants.google_fcm_key');

                //  dd($secret_key);
                $headers = [
                    'Authorization:key=' . $secret_key,
                    'Content-Type: application/json',
                ];

                $rowdata = [
                    "registration_ids" => $FcmToken,
                    "notification" => [
                        "title" => $title,
                        "message" => $message,
                        'data'=>[$gun_id,$type],                        
                        "priority" => 'high',
                        "click_action" => "FCM_PLUGIN_ACTIVITY",
                        "body" => $message,
                        "sound" => true,                 

                    ]
                ];
                $encodedData = json_encode($rowdata);

                // $url = 'https://fcm.googleapis.com/fcm/send';

                $ch = curl_init();

                curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
                // Disabling SSL Certificate support temporarly
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $encodedData);
                // curl_setopt($ch, CURLOPT_POSTFIELDS, $message);
                // Execute post

                $result = curl_exec($ch);
                
                // print_r($result);
                // exit;
                // if ($result === FALSE) {
                //     die('Curl failed: ' . curl_error($ch));
                // }
                // Close connection
                curl_close($ch);
                // dd($result);
                // FCM response
            }
        }



    }
}



