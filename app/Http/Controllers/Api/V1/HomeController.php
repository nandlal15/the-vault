<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\AppSetting;
use Illuminate\Support\Facades\DB;




use Validator;


class HomeController extends Controller
{
    public function getAuthToken(Request $request)
    {
       // dd($request);
        try {
            $data = $request->all();
            $validator = Validator::make($data, [
                'access_token' => 'required',
            ]);

            if ($validator->fails()) {
                $error = $validator->errors()->first();
                return response()->json(['status' => false, 'message' => $error]);
            } else {
                $access_token = 'the_vault_api_access';
                if ($access_token == $request->access_token) {
                    $auth = Setting::select('value')->where('field_name', 'auth_token')->first();
                    return response()->json(['status' => true, 'message' => 'success', 'data' => $auth]);
                } else {
                    return response()->json(['status' => false, 'message' => 'Invailid access token', 'data' => []]);
                }
            }
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => []]);
        }
    }
    public function versionControl()
    {
        try {
            $data = AppSetting::find(1);
            return response()->json(['status' => true, 'message' => 'Get App Version Setting', 'data' => $data]);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => []]);
        }
    }

    //front end only error log checking other wise not need
    public function errorLogCheck(Request $request){
       
            $data = $request->all();

            $validator = Validator::make($data, [
                'error_msg' => 'nullable',
                'response'=>'nullable'
            ]);

            if ($validator->fails()) {
                $error = $validator->errors()->first();
                return response()->json(['status' => false, 'message' => $error]);
            }else{
                $error_msg = $request->error_msg;
                if($error_msg != null && $error_msg != ''){                      
                   DB::table('app_error_logs')->insert([
                    'user_id' => JWTAuth::parseToken()->authenticate()->id,                   
                    'error_msg' => $error_msg,                   
                    'error_msg' => $request->response,                   
                   ]);
                }
                return response()->json(true);
            }       
    }
}
