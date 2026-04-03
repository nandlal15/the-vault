<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\Setting;
use Illuminate\Http\Request;
use Validator;
use App\Lib\Uploader;
use DB;

class SettingController extends Controller
{

    //Manage app version settings
    public function editSetting(Request $request)
    {
        $user = AppSetting::where(['id' => 1])->first();
        $title = "Edit Version Setting";
        $breadcrumbs = [
            ['name' => 'Edit Version Setting', 'relation' => 'Current', 'url' => '']
        ];
        if (!$request->android_version) {
            return view('admin/settings/app-version-setting', compact('title', 'breadcrumbs', 'user'));
        }
        if ($request->ajax() && $request->isMethod('post')) {
            $rules = array(
                'android_version' => 'required',
                'is_maintenance' => 'required',
                'android_force_update' => 'required',
                'ios_version' => 'required',
                'ios_force_update' => 'required', 
                'lookup_url' => 'required',
            );

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return response()->json(array('errors' => $validator->messages()), 422);
            } else {
                $data = [
                    'android_version' => $request->android_version,
                    'ios_version' => $request->ios_version,
                    'android_force_update' => $request->android_force_update,
                    'ios_force_update' => $request->ios_force_update,
                    'is_maintenance' => $request->is_maintenance,
                    'lookup_url'=>$request->lookup_url,
                ];
                \DB::table("app_settings")->where('id', 1)->update($data);
                $result = \DB::table("app_settings")->where(['id' => 1])->first();
                return ['status' => 'true', 'message' => 'App setting updated successfully.'];
            }
        }
        return view('admin/settings/app-version-setting', compact('title', 'breadcrumbs', 'result'));
    }

    //Manage admin panel settings
    // public function manageSetting(Request $request){
    //     $poll_distance = Setting::where('field_name', 'poll_distance')->first();
    //     $map_icon = Setting::where('field_name', 'map_icon')->first();

    //     $title = "Setting";

    //     $breadcrumbs = [
    //         ['name' => 'Setting', 'relation' => 'Current', 'url' => '']
    //     ];

    //     if ($request->ajax() && $request->isMethod('post')) {
    //         $rules = array(
    //             'poll_distance' => 'required|numeric',
    //             'map_icon' => 'nullable|image',
    //         );

    //         $validator = Validator::make($request->all(), $rules);
    //         if ($validator->fails()) {
    //             return response()->json(array('errors' => $validator->messages()), 422);
    //         } else {

    //             if ($request->hasfile('map_icon')) {

    //                 //unlink existing file
    //                 if (file_exists($map_icon['value'])) {
    //                     unlink($map_icon['value']);
    //                 }

    //                 $destinationPath = '/uploads/map_icon/';

    //                 if (!file_exists(public_path($destinationPath))) {
    //                     mkdir(public_path($destinationPath), 0777, true);
    //                 }

    //                 $responseData = Uploader::doUpload($request->file('map_icon'), $destinationPath);
    //                 if ($responseData['status'] == "true") {
    //                     $map_icon->update(['value' => $responseData['file']]);
    //                 }

    //             }

    //             $poll_distance->update(['value' => $request->poll_distance]);

    //             return ['status' => 'true', 'message' => 'Setting updated successfully.'];
    //         }
    //     }
    //     return view('admin/settings/setting', compact('title', 'breadcrumbs', 'poll_distance', 'map_icon'));

    // }

    public function responseJsonConvert(){
        $response ="{\"receipt\":\"{\\\"orderId\\\":\\\"GPA.3384-9086-8952-87784\\\",\\\"packageName\\\":\\\"app.thevault\\\",\\\"productId\\\":\\\"largevaultmonthlyplan\\\",\\\"purchaseTime\\\":1774263431704,\\\"purchaseState\\\":0,\\\"purchaseToken\\\":\\\"gdgmkgdmgdihpbbjldlacbog.AO-J1OzZWR7TJN07qbr2enyEkQc3DJErM-gdGd2VlIw8Z2FLLJsUresJlpiSuLZJlucge9J_Iu9b_bVtOC9LFAZs6YtkN1y1BA\\\",\\\"quantity\\\":1,\\\"autoRenewing\\\":true,\\\"acknowledged\\\":false}\",\"platform\":\"ANDROID\",\"transaction_id\":\"GPA.3384-9086-8952-87784\",\"plan_id\":\"largevaultmonthlyplan\",\"amount\":\"720.0\"}";
       

        // $response ="\"Google\\\\Service\\\\AndroidPublisher\\\\SubscriptionPriceChange\"";
        $data = json_decode($response, true);
        dd($data);
    }
   
}
