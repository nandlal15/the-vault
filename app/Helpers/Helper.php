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





// function sendNotification($row)
// {    
//       // dd($row['type']);
//     if($row['ids'] != ""){
//         foreach($row['ids'] as $row_ids){            
//         $user = User::where('status' , 1)->find($row_ids); 
//         if($user){   
            
//             $device_arr = [];
//             $device_arr = UserDevice::select('user_devices.*')
//                 ->leftJoin('users', 'users.id', '=', 'user_devices.user_id')
//                 ->whereIn('user_devices.device_type', array('ANDROID', 'IOS'))
//                 ->where('user_devices.user_id',$user->id)
//                 ->whereNotNull('device_token')
//                 ->pluck('device_token')->toArray();

//             // Log::info(json_encode($device_arr));
//             if (!empty($device_arr)) {

//                 # code...
//                 $fields['include_player_ids'] = $device_arr;
//                 $fields['contents'] = ['en' => $row['description']];
//                 $payload = [
//                     'action' => $row['type'],
//                     'user_id' => $user->id,
//                 ];
//                 $fields['data'] = $payload;

//                 // $result = OneSignal::sendPush($fields);

//                 // Log::info($result);
//             }
//         }      
//         }
       
//         if($user){      
//             // dd($user['ids']);
//             $device_arr = [];
//             $device_arr = UserDevice::select('user_devices.*')
//                 ->leftJoin('users', 'users.id', '=', 'user_devices.user_id')
//                 ->whereIn('user_devices.device_type', array('ANDROID', 'IOS'))
//                 ->where('user_devices.user_id', $row['user_id'])
//                 ->whereNotNull('device_token')
//                 ->pluck('device_token')->toArray();

//             // Log::info(json_encode($device_arr));
//             if (!empty($device_arr)) {

//                 # code...
//                 $fields['include_player_ids'] = $device_arr;
//                 $fields['contents'] = ['en' => $row['message']];
//                 $payload = [
//                     'action' => $row['notification_type'],
//                     'user_id' => $row['sender_id'],
//                 ];
//                 $fields['data'] = $payload;

//                 $result = OneSignal::sendPush($fields);

//                 // Log::info($result);
//             }
//         }
//     }
    
    
    
    // Send notification using firebase.
    function sendNotificationFirebase($data)
    {    
        if ($data['user_id'] != "") {

            $message = $data['description'];
            // dd($message);
             foreach($data['user_id'] as $notifacation){
                
                $user = User::where('status' , 1)->find($notifacation);
                if ($user && $user->notification_status == 1) {
        
                    $serverKey = Config::get('constants.FCM_SECRET');
        
                    $url = 'https://fcm.googleapis.com/fcm/send';
                    $FcmToken = UserDevice::whereNotNull('device_token')->pluck('device_token')->all();
        
                    $data = [
                        "registration_ids" => $FcmToken,
                        "notification" => [
                            "title" => 'firebase',
                            "body" => $data,
                            "message" => $message,
                            "priority" => 'high',
                            "click_action" => "FCM_PLUGIN_ACTIVITY",
                            "sound" => true
                        ]
                    ];
                    $encodedData = json_encode($data);
                     // dd($encodedData);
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

           
    
        }
    }



    // function sendNotification_firebase($value, $data = [])
    // {
    //     $firebaseToken = UserDevice::whereHas('user_id', function($q)
    //     {
    //         $q->where('notification_setting', '=' , 1 );
    //     })->distinct('-')->whereIn('user_id' ,$value['ids'])->whereNotNull('device_id')->pluck('device_id')->all();

    //     $SERVER_API_KEY = Config::get('constants.FCM_SECRET');

    //     $notification = [
    //             'title' => $value['title'],
    //             'body' =>  $value['message'],
    //             'message' => $value['message'],
    //             'sound' => true,
    //         ];

    //     $extraNotificationData = [
    //             "force-start" => 1,
    //             "click_action" => 'FLUTTER_NOTIFICATION_CLICK',
    //             'title' => $value['title'],
    //             'message' => $value['message'],
    //             'value' => $value
    //         ];

    //     $fcmNotification = [
    //             'registration_ids' => $firebaseToken, //single token
    //             //'notification' => $notification,
    //             'data' => $extraNotificationData,
    //             'priority'=>'high'
    //         ];


    //     $headers = [
    //         'Authorization: key=' . $SERVER_API_KEY,
    //         'Content-Type: application/json',
    //     ];

    //     $ch = curl_init();

    //     curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
    //     curl_setopt($ch, CURLOPT_POST, true);
    //     curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    //     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //     curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcmNotification));

    //     $response = curl_exec($ch);
    //     curl_close($ch);
    //     Log::info($response);
    //     // dd($response); 
    // }

