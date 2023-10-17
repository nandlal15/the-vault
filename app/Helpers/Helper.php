<?php

use App\Models\Setting;
use App\Models\UserDevice;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;
// use OneSignal;

function base_url($url = "")
{

    $url = (string)$url;
    return  str_replace("public", "", url($url));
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

 function sendNotification($user_id, $type='', $title='', $message='', $json_data =[])
{

    if ($user_id != "") {           
        $serverKey = Config::get('constants.FCM_SECRET');

        $url = 'https://fcm.googleapis.com/fcm/send';
        $device_arr = [];
        $device_arr = DeviceDetails::whereIn('device_type', array('ANDROID', 'IOS'))->whereIn('user_id', $user_id)
        ->where('device_token','<>'," ")
                // ->whereNotNull('device_token')
        ->pluck('device_token')
        ->toArray();

        if (!empty($device_arr)) {

            $data = [
                "registration_ids" => $device_arr,
                "notification"     => [
                    "title"        => $title,
                    "body"         => $message,
                    "message"      => $message,
                    "priority"     => 'high',
                    "click_action" => "FLUTTER_NOTIFICATION_CLICK",
                    "sound"        => true,
                ],

                "data" => $json_data

            ];

            $encodedData = json_encode($data);

            $headers = [
                'Authorization:key=' . $serverKey,
                'Content-Type: application/json',
            ];

            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
                    // Disabling SSL Certificate support temporarly
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $encodedData);
                    // Execute post
            $result = curl_exec($ch);
                    // if ($result === FALSE) {
                    //     die('Curl failed: ' . curl_error($ch));
                    // }
                    // Close connection
            curl_close($ch);
                    // FCM response
                    // dd($result);
                    // \Log::info($result);

        }


    }
}


