<?php

use App\Models\Setting;
use App\Models\UserDevice;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;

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





function sendNotification($row)
{
    // Log::info('sending notification'. json_encode($row));
    // echo "<pre>";print_r($row);exit;
    if($row['user_id'] != ""){
        $user = User::where('status' , 1)->find($row['user_id']);
        // dd($user[0]['notification_status']);
        // echo "pre";print_r($user[0]['notification_status']);exit;
        if($user ){
        //   foreach($user){}
            
            $device_arr = [];

            $device_arr = UserDevice::select('user_devices.*')
                ->leftJoin('users', 'users.id', '=', 'user_devices.user_id')
                ->whereIn('user_devices.device_type', array('ANDROID', 'IOS'))
                ->where('user_devices.user_id', $row['user_id'])
                ->whereNotNull('device_token')
                ->pluck('device_token')->toArray();

            // Log::info(json_encode($device_arr));
            if (!empty($device_arr)) {

                # code...
                $fields['include_player_ids'] = $device_arr;
                $fields['contents'] = ['en' => $row['message']];
                $payload = [
                    'action' => $row['notification_type'],
                    'user_id' => $row['sender_id'],
                ];
                $fields['data'] = $payload;

                $result = OneSignal::sendPush($fields);

                // Log::info($result);
            }
        }
    }
    
    
    
    // Send notification using firebase.
    /*function sendNotificationFirebase($data)
    {
    
        // Log::info('sending notification'. json_encode($row));
        if ($data['user_id'] != "") {
            $user = User::where('status' , 1)->find($data['user_id']);
    
            if ($user && $user->notification_status) {
    
                $serverKey = Config::get('constants.FCM_SECRET');
    
                $url = 'https://fcm.googleapis.com/fcm/send';
                $FcmToken = UserDevice::whereNotNull('device_token')->pluck('device_token')->all();
    
                $data = [
                    "registration_ids" => $FcmToken,
                    "notification" => [
                        "title" => 'firebase',
                        "body" => $val,
                        "message" => $val,
                        "priority" => 'high',
                        "click_action" => "FCM_PLUGIN_ACTIVITY",
                        "sound" => true
                    ]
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
            }
        }
    }*/
}
