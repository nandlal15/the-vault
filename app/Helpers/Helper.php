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

    
    // Send notification using firebase.
    function sendNotificationFirebase($data)
    {    
        if ($data['receiver_id'] != "") {
           
            $message = $data['description'];
            // dd($message);
             foreach($data['receiver_id'] as $notifacation){
                // dd($notifacation);
                $user = User::where('status' , 1)->find($notifacation);
                if ($user && $user->notification_status == 1) {
        
                    // $serverKey = Config::get('constants.FCM_SECRET');
        
                    $url = 'https://fcm.googleapis.com/fcm/send';
                    $FcmToken = UserDevice::whereNotNull('device_token')->pluck('device_token')->all();
        
                    $data = [
                        "registration_ids" => $FcmToken,
                        "notification" => [
                            "title" => $data['title'],
                            "message" => $message,
                            "priority" => 'high',
                            "click_action" => "FCM_PLUGIN_ACTIVITY",
                            "body" => $data,
                            "sound" => true
                        ]
                    ];
                    $encodedData = json_encode($data);
                    $secret_key = base64_decode(config('constants.google_fcm_value'),config('constants.google_fcm_salt'));

                    // $secret_key = 'AAAAnS4fGCs:APA91bGbQit4TK4LQ7ZdM4ZNSh5vH7EhkUAT9KzZwKfohiAmY2fz70v5b4EhRwPb_OOsxRoUhRpXHsKIgON7hCE-eRcbsEtMUXprClhvVFNrnC6ggFyOR3PPYwvf-Cqvos7iKBpqyLMo';

                    //  dd($secret_key);
                    $headers = [
                        'Authorization:key=' . $secret_key,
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
                    // curl_setopt($ch, CURLOPT_POSTFIELDS, $message);
                    // Execute post
                    $result = curl_exec($ch);
                    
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

