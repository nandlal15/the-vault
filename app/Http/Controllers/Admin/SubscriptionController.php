<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubscriptionPlan;

class SubscriptionController extends Controller
{


   /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
  

    public function index(Request $request)
    {
        $title = 'SubscriptionPlan';
          $breadcrumbs = [
            ['name' => $title, 'relation' => 'Current', 'url' => '']
        ]; 
        $data = SubscriptionPlan::where('status',1)->get(); 

        // dd($data);
        return view('admin.subscription.index',compact('data', 'title' ,'breadcrumbs'));
    }

    public function deactivate($id){
        try {
            $user = Department::whereId($id)->first();
            $user->status = 0;
            $user->save();
            Session::flash('success', 'Department deactivated succesfully');
            return redirect()->back(); 
        }catch(\Exception $e){
             $msg = $e->getMessage();
             \Session::flash('warning', $msg);
             return redirect()->back()->withInput();
        } 

    }

      public function activate($id){
        try {
            $user = Department::whereId($id)->first();
            $user->status = 1;
            $user->save();
            Session::flash('success', 'Department activated succesfully');
            return redirect()->back(); 
        }catch(\Exception $e){
             $msg = $e->getMessage();
             \Session::flash('warning', $msg);
             return redirect()->back()->withInput();
        }

    }
   
    
    public function editSubscriptionPlan($id)
    {
       try{
            $title = "Edit subscription plan";
            $data= SubscriptionPlan::find($id);
            return view('admin.subscription.edit',compact('title','data')); 
       }catch(\Exception $e){
             $msg = $e->getMessage();
             \Session::flash('warning', $msg);
             return redirect()->back()->withInput();
       } 
    }

    public function updateSetting(Request $request)
    {
     try{
            $title = "Setting Update";
            $validator = Validator::make($request->all(), [
                'app_name'              => 'nullable',
                'app_logo'              => 'nullable',
                'ios_version'           => 'nullable',
                'ios_force_update'      => 'nullable|in:1,0',
                'android_force_update'  => 'nullable|in:1,0',
                'android_version'       => 'nullable',
                'auth_tokenc'           => 'nullable',
                'welcome_text'          => 'nullable'  
            ]);
            if($validator->fails()) {
                return redirect()->back()->withInput()->withErrors($validator->errors());
            }else{
         
                $setting = Setting::whereId($request->id)->first();
                
                $setting->app_name = $request->has('app_name') ? $request->get('app_name') : $setting->app_name;
                $setting->maintenance = $request->has('maintenance') ? $request->get('maintenance') : $setting->maintenance;
                $setting->ios_version = $request->has('ios_version') ? $request->get('ios_version') : $setting->ios_version;
                $setting->ios_force_update = $request->has('ios_force_update') ? $request->get('ios_force_update') : $setting->ios_force_update;
                
                $setting->android_version = $request->has('android_version') ? $request->get('android_version') : $setting->android_version;
                $setting->android_force_update = $request->has('android_force_update') ? $request->get('android_force_update') : $setting->android_force_update;
                $setting->auth_token = $request->has('auth_token') ? $request->get('auth_token') : $setting->auth_token;
                $setting->welcome_text = $request->has('welcome_text') ? $request->get('welcome_text') : $setting->welcome_text;

                if($request->file('app_logo')){
                    $imagePath = $request->file('app_logo');
                    $imageName = time().'.'.$imagePath->extension();
                    $request->app_logo->move(public_path('uploads/admin_profile/'), $imageName);
                    $setting->app_logo = 'public/uploads/admin_profile/'.$imageName;
                  }
                $setting->save();
                Session::flash('success', 'Settings update successfully');
                return redirect()->route('setting'); 
            }
        }
        catch (\Exception $e) {
            $response['status'] = false;
            $response['message'] = $e->getMessage();
            return response()->json($response);
        }

    }
}
