<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Lib\Uploader;
use App\Models\User;
use App\Models\Notifications;
use App\Models\DeleteRequest;
use App\Models\PromoCode;
use App\Models\ApiLog;
use Yajra\DataTables\Facades\DataTables;
use Validator;
use hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function userList(Request $request)
    {
        $title = "User List";
        $breadcrumbs = [
            ['name' => $title, 'relation' => 'Current', 'url' => '']
        ];

        if ($request->ajax()) {
            $promoCode = $request->promo_code;
           
            $api_log = new ApiLog();
            $api_log->user_id = 123;
            $api_log->uri = "user list request";
            $api_log->request  = (json_encode($promoCode));
            $api_log->save();
            DB::enableQueryLog();
            $query = User::with('promoCode')->latest();

            if (!empty($promoCode)) {
                $query->whereHas('promoCode', function ($q) use ($promoCode) {
                    $q->where('promo_code', $promoCode);
                });
            }
            $data = $query->get();
            $dblog = DB::getQueryLog();
            $api_log = new ApiLog();
            $api_log->user_id = 123;
            $api_log->uri = "user list request";
            $api_log->request  = (json_encode($$dblog ));
            $api_log->save();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $viewUrl = url('admin/users/view/' . $row->id);
                    $editUrl = url('admin/users/edit/' . $row->id);

                    return '
                        <div class="action-width">
                            <a href="' . $viewUrl . '">
                                <button class="btn btn-primary btn-sm updateData"><i class="icon-eye" aria-hidden="true"></i></button>
                            </a>
                            <a href="' . $editUrl . '">
                                <button class="btn btn-primary btn-sm updateData ml-2"><i class="icon-open" aria-hidden="true"></i></button>
                            </a>
                        </div>';
                })
                ->editColumn('status', function ($row) {
                    $checked = $row->status == 1 ? 'checked="checked"' : '';
                    return '
                        <label class="switch">
                            <input type="checkbox" class="togbtn" data-id="' . $row->id . '" id="togBtn" ' . $checked . '>
                            <div class="slider round">
                                <span class="on">Active</span>
                                <span class="off">Inactive</span>
                            </div>
                        </label>';
                })
                ->editColumn('created_at', function ($row) {
                    return $row->created_at->format('m/d/Y');
                })
                ->rawColumns(['action', 'status'])
                ->make(true);
        }

        $promoCodes = PromoCode::where('status', 1)
            ->select(DB::raw('MAX(id) as id'), 'promo_code', DB::raw('MAX(user_id) as user_id'))
            ->groupBy('promo_code')
            ->get();

        return view('admin.user.index', compact('title', 'breadcrumbs', 'promoCodes'));
    }



    public function status(Request $request)
    {
        $id = $request->id;
        $row = User::whereId($id)->first();
        $row->status = $row->status == 1 ? 0 : 1;
        $row->save();

        return response()->json(['success' => 'User status changed successfully.', 'val' => $row->status]);
    }

    public function viewUser($id)
    {
        $title = "View User";
        $breadcrumbs = [
            ['name' => $title, 'relation' => 'Current', 'url' => '']
        ];

        $user = User::where('id',$id)->with('plans','promoCode')->first();
        // dd($user);
        if ($user) {
            return view('admin/user/view-user', compact('title', 'breadcrumbs', 'user'));
        } else {
            // return abort(404, 'Page not found.');
            return redirect('admin/users-list')->with('error_msg', "user does not exist.");
        }
    }

    public function edit($id)
    {
        $title = "Edit User";
        $breadcrumbs = [
            ['name' => 'Edit User', 'relation' => 'Current', 'url' => '']
        ];

        $user = User::find($id);
        if ($user) {
            return view('admin/user/edit', compact('title', 'breadcrumbs', 'user'));
        } else {
            return redirect('admin/users-list')->with('error_msg', "user does not exist.");
        }
    }

    public function update(Request $request, $id)
    {
        try {

            $validator = Validator::make($request->all(), [
                'user_name' => 'required|max:80',
                'password' => 'nullable|confirmed',
                'country_code' => 'nullable',
                'mobile' => 'nullable|numeric',
                'profile_picture' => 'nullable|mimes:jpeg,png,jpg,gif,svg',
                // 'status' => 'required|in:0,1',
               
            ]);
            if ($validator->fails()) {
                foreach ($validator->messages()->getMessages() as $field_name => $messages) {
                    if (!isset($firstError))
                        $firstError = $messages[0];
                    $error[$field_name] = $messages[0];
                }

                return response()->json(array(
                    'errors' => $validator->messages()
                ), 422);
            } else {

                $user = User::find($id);
                $data = [
                    'user_name' => $request->user_name,
                    // 'email' => $request->email,
                    'country_code' => $request->country_code,
                    'mobile' => $request->mobile,
                    'mobile_number' => str_replace("+", "", $request->country_code) . $request->mobile,
                    // 'status' => $request->status,
                    //'latitude' => $request->latitude,
                    //'longitude' => $request->longitude,
                ];

                if ($request->has('password') && $request->password != NULL) {
                    $data['password'] = Hash::make($data['password']);
                }

                if ($request->hasFile('profile_picture')) {

                    //unlink already exist image
                    if (file_exists($user->profile_picture)) {
                        unlink($user->profile_picture);
                    }

                    $destinationPath = '/uploads/profile/';
                    $responseData = Uploader::doUpload($request->file('profile_picture'), $destinationPath, true);
                    if ($responseData['status'] == "true") {
                        $data['profile_picture'] = $responseData['file'];
                    }
                }


                $affected = $user->update($data);

                if ($affected) {
                    return ['status' => 'true', 'message' => __("User updated successfully.")];
                    
                } else {
                    return ['status' => 'true', 'message' => __("Something went wrong, Please try again!")];
                }

            }
        } catch (\Exception $e) {
            return ['status' => 'false', 'message' => $e->getMessage()];
        }
    } 
   
   
   
    public function deleteFormRequests(){
        try{
        return view('delete_request');
        } catch (\Exception $e) {
            return ['status' => 'false', 'message' => $e->getMessage()];
        }
    }


    public function submitDeleteRequest(Request $request){
        $data = $request->all();
        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required|max:500'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput($request->all());
        }else{
            $user = User::where('email', $request->email)->first();
            
            //dd($data['delete_reason']);
            if(!$user){
                return redirect()->back()->with('message', 'User mail id does not exist.');
            }
            $userId = $user->id;
            $delete_request = DeleteRequest::where('email', $request->email)->first();
            
            if($delete_request){
             $formData['reason'] = $data['message'];
             $result = $delete_request->update($formData);
           //dd($result);
            }else{ 
                // Saving user delete Request data into table
             $formData['user_id'] = $userId;
             $formData['email'] =  $user->email;
             $formData['reason'] = $data['message'];
             
             $deleteRequest = DeleteRequest::create($formData);

            }
        }
        return redirect()->back()->with('message', 'Your Query has been submitted, Thank You!');

    }


    public function deleteRequestslist(Request $request){
        try {
        $title = "Delete Request List";
        $breadcrumbs = [
            ['name' => $title, 'relation' => 'Current', 'url' => '']
        ];

        if ($request->ajax()) {
            $data = DeleteRequest::latest()->get();
            
            $table = DataTables::of($data)

                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<div class="action-width"><button class="btn btn-primary btn-sm updateData"  id="togbtn" data-id=' . $row->user_id . ' data-uid=' . $row->id . '><i class="icon-delete" aria-hidden="true"></i></button></div>';
                    return $btn;
                })
                
                ->addColumn('reason', function ($row) {
                    return '<td>' . $row->reason . '</td>';
                })
                // ->addColumn('view', function ($row) {
                    
                //     return '<td><div class="delete-action-width"><button class="btn btn-primary btn-sm" id="user_delete" data-id=' . $row->user_id . ' data-uid=' . $row->id . '><i class="icon-eye" aria-hidden="true"></i></button></div></td>';

                // })

                ->rawColumns(['action', 'reason' ])
                ->make(true);

            return $table;
        }
        return view('admin/delete_request/index', compact('title', 'breadcrumbs'));
        } catch (\Exception $e) {
            return ['status' => 'false', 'message' => $e->getMessage()];
        }

    }

    public function deleteUserAccount(Request $request)
    {
        try{ 
            $id = $request->id;
            $uid = $request->uid;

           //dd($uid);
            User::whereId($id)->delete();
            DeleteRequest::whereId($uid)->delete();

        return response()->json(['success' => 'User Delete successfully.']);
        } catch (\Exception $e) {
            return ['status' => 'false', 'message' => $e->getMessage()];
        }
    }

    public function brodcast(Request $request){
        try{
            $title = "Brodcast Message";
        $breadcrumbs = [
            ['name' => $title, 'relation' => 'Current', 'url' => '']
        ];
        $users = User::get();
        return view('admin.brodcast' , compact('title', 'breadcrumbs', 'users'));

        }catch (\Exception $e) {
        return ['status' => 'false', 'message' => $e->getMessage()];
        }
    }

    public function submitBrodcast(Request $request){
        try{
            //dd($request);
            $validator = Validator::make($request->all(),[
                'brodcast_message' => 'required',
               
            ]);
    
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput($request->all());
            }

            //dd($request);
        $notification = new Notifications();
        $notification->message = $request->brodcast_message;
        $notification->message_by = 'Admin';

        $notification->save();
    
        return redirect()->back()->with('message', 'Your broadcast notification submitted, Thank You!');

            
        }catch (\Exception $e) {
        return ['status' => 'false', 'message' => $e->getMessage()];
    }
    }
}
