<?php

use App\Models\Setting;
use App\Models\UserDevice;
use App\Models\User;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;

use App\Models\Parameter;
use App\Models\AccessoriesParameters;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\ApnsConfig;
use Kreait\Firebase\Messaging\ApnsPayload;
use Kreait\Firebase\Messaging\Notification;
use Kreait\Firebase\Messaging\MulticastMessage;
use Kreait\Firebase\Messaging\Aps;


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


// Send notification using Firebase.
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
                        'data'=>$gun_id,                        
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

// Send notification using Firebase.
function sendPushNotification1($data)
{
    if ($data['receiver_id'] != "") {

        $query = UserDevice::whereHas('user', function ($q) {
            $q->where('notification_status', 1);
        });
        if (is_array($data['receiver_id'])) {
            $FcmUserToken = $query->whereIn('user_id', $data['receiver_id'])->whereNotNull('device_token')->where('device_token', '<>', " ")->pluck('device_token')->all();
        } else {
            $FcmUserToken = $query->where('user_id', $data['receiver_id'])->whereNotNull('device_token')->pluck('device_token')->all();
        }      

        if (!empty($FcmUserToken)) {

            $extra = $data;

            $extra = [];
            foreach ($data as $key => $value) {
                if (is_string($value)) {
                    $extra[$key] = $value;
                } else {
                    $extra[$key] = json_encode($value);
                }
            }

            $firebase = (new Factory)
                ->withServiceAccount(public_path() . '/inapp_android.json');

            $messaging = $firebase->createMessaging();

            $message = CloudMessage::fromArray([
                'notification' => [
                    "title" => $data['title'],
                    "body" => $data['message'],
                ],
                'data' => $extra
            ]);

            $res = $messaging->sendMulticast($message, $FcmUserToken);

             // // Process the result
             $successful = $res->successes()->count();

             $failed = $res->failures()->count();
 
             $failures = $res->failures()->map(function ($failure) {
                 return [
                     'token' => $failure->target(),
                     'error' => $failure->error()->getMessage(),
                 ];
             });
 
             $result = json_encode([
                 'successful' => $successful,
                 'failed' => $failed,
                 'failures' => $failures,
             ]);
 
             \Log::info(`Notification error info ===== ` . $result);

        }
    }
}


function sendPushNotification($data)
{
    if (!$data['receiver_id']) return;

    $query = UserDevice::whereHas('user', fn($q) =>
        $q->where('notification_status', 1)
    );

    $deviceQuery = is_array($data['receiver_id'])
        ? $query->whereIn('user_id', $data['receiver_id'])
        : $query->where('user_id', $data['receiver_id']);

    $FcmUserToken = $deviceQuery
        ->whereNotNull('device_token')
        ->where('device_token', '!=', '')
        ->where('device_token', '!=', ' ')
        ->pluck('device_token')
        ->all();

    \Log::info("Device Tokens", $FcmUserToken);

    if (empty($FcmUserToken)) return;

    // --- Data must be strings ---
    $extra = [];
    foreach ($data as $key => $value) {
        $extra[$key] = is_scalar($value) ? (string)$value : json_encode($value);
    }

    $messaging = (new Factory)
        ->withServiceAccount(public_path('inapp_android.json'))
        ->createMessaging();

    // --- APNS config for iOS ---
    $apnsConfig = ApnsConfig::fromArray([
        'payload' => [
            'aps' => [
                'alert' => [
                    'title' => $data['title'],
                    'body'  => $data['message'],
                ],
                'sound' => 'default'
            ]
        ]
    ]);

    // --- Notification (Android + iOS) ---
    $notification = Notification::create($data['title'], $data['message']);

    // --- Final message ---
    $message = CloudMessage::new()
        ->withNotification($notification)
        ->withApnsConfig($apnsConfig)
        ->withData($extra);

    // --- Send to all tokens ---
    $res = $messaging->sendMulticast($message, $FcmUserToken);

    \Log::info("Notification result: " . json_encode([
        'successful' => $res->successes()->count(),
        'failed' => $res->failures()->count(),
        'failures' => $res->failures()->map(function ($f) {
            return [
                'token' => $f->target(),
                'error' => $f->error()->getMessage()
            ];
        }),
    ]));
}


/** update dropdown data download template  */
function downloadTemplate()
{    
    $parameters = Parameter::with('dropdownOptions')->get();

    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Add headers
    $headers = $parameters->pluck('name')->toArray();

    foreach ($headers as $colIndex => $header) {
        $sheet->setCellValueByColumnAndRow($colIndex + 1, 1, $header);
    }

    // Add dropdown options
    foreach ($parameters as $parameter) {
        if ($parameter->type === 'dropdown') {
            $options = $parameter->dropdownOptions->pluck('option')->toArray();
            $col = array_search($parameter->name, $headers) + 1;
            // print_r(implode(',', $options));
             // Ensure options do not exceed Excel's formula length limit
            //  if (strlen(implode(',', $options)) > 1000000) {
            //     $sheet->setCellValueByColumnAndRow($col, 2, "Error:Options to long");
            //     continue;
            // }

            // Create data validation
            $validation = new \PhpOffice\PhpSpreadsheet\Cell\DataValidation();
            $validation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST);
            $validation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_INFORMATION);
            $validation->setAllowBlank(true);
            $validation->setShowInputMessage(true);
            $validation->setShowErrorMessage(true);
            $validation->setShowDropDown(true);
            $validation->setFormula1('"' . implode(',', $options) . '"');

            
            // Apply validation to all rows in this column
            $maxRows = max(1000, count($parameters));

            for ($r = 2; $r <= $maxRows; $r++) {
                $sheet->getCellByColumnAndRow($col, $r)->setDataValidation(clone $validation);
            }
        }
    }

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    // Save the spreadsheet as a CSV file
    // $writer = new \PhpOffice\PhpSpreadsheet\Writer\Csv($spreadsheet);
    // $writer->setDelimiter(',');
    // $writer->setEnclosure('"');
    // $writer->setSheetIndex(0);

    $filename = 'firearms.xlsx';
    $path = public_path('firearm-template/' . $filename);

    // dd($path);

    // Ensure directory exists
    if (!file_exists(dirname($path))) {
        mkdir(dirname($path), 777, true);
    }

    // Remove the file if it already exists
    if (file_exists($path)) {
        unlink($path);
    }

    $writer->save($path);
    return response()->download($path, $filename)->deleteFileAfterSend(true);
}


function downloadAccessoryTemplate()
{
    $parameters = AccessoriesParameters::with('dropdownOptions')->get();
    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Add headers
    $headers = $parameters->pluck('name')->toArray();
    foreach ($headers as $colIndex => $header) {
        $sheet->setCellValueByColumnAndRow($colIndex + 1, 1, $header);
    }

    // Add dropdown options
    foreach ($parameters as $parameter) {
        if ($parameter->type === 'dropdown') {
            $options = $parameter->dropdownOptions->pluck('accessory_option')->toArray();
            $col = array_search($parameter->name, $headers) + 1;

            // print_r(implode(',',$options));

            // Ensure options do not exceed Excel's formula length limit
            // if (strlen(implode(',', $options)) > 100) {
            //     $sheet->setCellValueByColumnAndRow($col, 2, 'Error: Options too long');
            //     continue;
            // }

            // Create data validation
            $validation = new \PhpOffice\PhpSpreadsheet\Cell\DataValidation();
            $validation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST);
            $validation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_INFORMATION);
            $validation->setAllowBlank(true);
            $validation->setShowInputMessage(true);
            $validation->setShowErrorMessage(true);
            $validation->setShowDropDown(true);
            $validation->setFormula1('"' . implode(',', $options) . '"');

            // Apply validation to all rows in this column

            $maxRows = max(1000, count($parameters));
            for ($r = 2; $r <= $maxRows; $r++) {
                $sheet->getCellByColumnAndRow($col, $r)->setDataValidation(clone $validation);
            }
        }
    }

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $filename = 'accessories.xlsx';
    $path = public_path('firearm-template/' . $filename);

    // Ensure directory exists
    if (!file_exists(dirname($path))) {
        mkdir(dirname($path), 777, true);
    }

    // Remove the file if it already exists
    if (file_exists($path)) {
        unlink($path);
    }

    $writer->save($path);
    return response()->download($path, $filename)->deleteFileAfterSend(true);
}








