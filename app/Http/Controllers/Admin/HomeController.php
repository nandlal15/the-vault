<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\User;
use App\Lib\Uploader;
use Auth;
use Hash;
use Validator;
use DataTables;
use DB;

class HomeController extends Controller
{
   
    public function index()
    {
        $users = User::count();
        $title = "Dashboard";
        $breadcrumbs = [
            ['name' => 'Dashboard', 'relation' => 'Current', 'url' => '', 'icon' => 'fa fa-dashboard']
        ];

        return view('admin.home.dashboard', compact('title', 'breadcrumbs', 'users'));
    }

    public function profile(Request $request)
    {
        $title = "Profile";
        $breadcrumbs = [
            ['name' => 'Profile', 'relation' => 'Current', 'url' => '']
        ];
        $date = date('Y-m-d h:i:s', time());
        $data = Admin::find(Auth::guard('admin')->user()->id);
        if ($request->ajax() && $request->isMethod('post')) {
            try {
                $validator = Validator::make($request->all(), [
                    'name'              => 'required|max:45',
                    'profile_picture'     => 'nullable|mimes:jpeg,png,jpg,gif,svg'
                ]);
                if ($validator->fails()) {
                    foreach ($validator->messages()->getMessages() as $field_name => $messages) {
                        if (!isset($firstError))
                            $firstError = $messages[0];
                        $error[$field_name] = $messages[0];
                    }

                    return response()->json(array('errors' => $validator->messages()), 422);
                } else {

                   $data->name = $request->name;
                   if($request->file('profile_picture')){
                    
                        $image = $request->file('profile_picture');
                        $random = rand(111111, 999999);
                        $imageName = time() . '.' . $image->extension();
                        $image->move(public_path('/uploads/admin/'), $imageName);

                    
                    $data->profile_picture = '/uploads/admin/' . $imageName;
                    $data->save();
                   }
                    // $formData = ['name' => $request->get('name')];
                    // if ($request->hasFile('profile_picture')) {
                    //     if ($request->file('profile_picture')->isValid()) {
                    //         $path = "/uploads/admin/";

                    //         if (!file_exists(public_path($path))) {
                    //             mkdir(public_path($path), 0777, true);
                    //         }

                    //         //unlink already exist image
                    //         if (file_exists($data->profile_picture)) {
                    //             unlink($data->profile_picture);
                    //         }

                    //         $responseData =  Uploader::doUpload($request->file('profile_picture'), $path, false);
                    //         $formData['profile_picture'] = $responseData['file'];
                    //     }
                    // }
                    // $data->update($formData);


                    return ['status' => 'true', 'message' => __("Profile updated successfully.")];
                }
            } catch (\Exception $e) {
                return ['status' => 'false', 'message' => $e->getMessage()];
            }
        }
        return view('admin.home.profile', compact('title', 'breadcrumbs', 'data'));
    }

    public function  changePassword(Request $request)
    {
        $title = "Change Password";
        $breadcrumbs = [
            ['name' => 'Change Password', 'relation' => 'Current', 'url' => '']
        ];
        if ($request->ajax() && $request->isMethod('post')) {

            try {
                $validator = Validator::make($request->all(), [
                    'current_password'      => 'required|max:45',
                    'new_password'          => 'required|max:45|min:8|same:confirm_password',
                    'confirm_password'      => 'required|max:45|min:8'
                ]);
                if ($validator->fails()) {
                    foreach ($validator->messages()->getMessages() as $field_name => $messages) {
                        if (!isset($firstError))
                            $firstError = $messages[0];
                        $error[$field_name] = $messages[0];
                    }

                    return response()->json(array('errors' => $validator->messages()), 422);
                } else {
                    $data = Admin::find(Auth::guard('admin')->user()->id);
                    if (Hash::check($request->get('current_password'), $data->password)) {
                        $data->update(['password' => Hash::make($request->get('new_password'))]);

                        return ['status' => 'true', 'message' => __("Password updated successfully.")];
                    } else {

                        return ['status' => 'false', 'message' => __("Current password does't match.")];
                    }
                }
            } catch (\Exception $e) {
                return ['status' => 'false', 'message' => $e->getMessage()];
            }
        }
        return view('admin.home.change_password', compact('title', 'breadcrumbs'));
    }
}
