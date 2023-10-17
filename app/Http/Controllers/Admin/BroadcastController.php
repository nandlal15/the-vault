<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB; 
use Carbon\Carbon; 
use App\Models\User; 
use App\Models\Admin; 
use App\Models\Notification;
use Illuminate\Support\Facades\Mail;
use Hash;
use Illuminate\Support\Str;
use App\Mail\BroadcastMail;
use Illuminate\Support\Facades\Crypt;
use JWTAuth;
use Datatables;
use Illuminate\Support\Facades\Validator;


class BroadcastController extends Controller
{
   
    public function index()    
    {
        $title = "Broadcast Message";
        $breadcrumbs = [
            ['name' => $title, 'relation' => 'Current', 'url' => '']
        ];
        // $breadcum = [$this->title => 'Broadcast Notification'];
        $data = User::select( 'id', 'user_name', 'email')->orderBy('id', 'desc')->get();
        return view('admin.broadcast',compact('data','title','breadcrumbs'));
    }

    public function userIndex(Request $request)
    {
        $title = "Broadcast Message";
        $breadcrumbs = [
            ['name' => $title, 'relation' => 'Current', 'url' => '']
        ];
            if ($request->ajax()) {
            $data = User::select( 'id', 'name', 'email')->orderBy('id', 'desc')->get();
            $table =  Datatables::of($data)

            ->addIndexColumn()
            ->addColumn('action', function($row){   
                $btn = '<input type="checkbox" id="user" class="disbl" name="selectedId[]" value="' . $row->id . '">';
                return $btn;    
            })
            ->rawColumns(['action','status'])
            ->make(true);
            
            return $table;
        }
        return view('Admin.users.userInfo', compact('breadcrumbs'));
    }

    public function broadcast_notification(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required',
            'title' => 'required',
            'type' => 'required_without:users',
            'users' => 'required_if:type,==,0',
        ],[
            'required_if' => 'The :attribute field is required.',
        ]);    
        if ($validator->fails()) {
            return  \Redirect::back()->withErrors($validator->errors());
        }else{
            $ids="";
            if($request->type == "1"){
                // dd($request->message);
                $ids = User::where('status', 1)->pluck('id')->toarray();
                foreach($ids as $id){
                    Notification::create([
                        'user_id' => $id,
                        'title' => $request->title,                    
                        'sender_name' => "Admin",
                        'description' => $request->message,
                    ]);
                }
            }else{
               
                $ids = User::whereIn('id',$request->users)->where('status', 1)->pluck('id')->toarray();
                foreach($request->users as $user){
                    Notification::create([
                        'user_id' => $user,
                        'title' => $request->title,
                        'image' => 'public/assets/common/images/Login Logo@3x.png',
                        'sender_name' => "the vault",
                        'description' => $request->message,
                    ]);
                }                
            }

                //   echo '<pre>';print_r($ids);exit;  
            $value = [
                'user_id' => $ids ,
                'title' =>  $request->title,
                "description" =>  $request->message,
                "image" => url('public/assets/common/images/Login Logo@3x.png'),
                // "ids" =>  $ids,
                "action" => "adminNotification",
                "type" => "admin_notification",
                'sender_name' => "Admin",
                "amount" => 0,
            ];
              $notif =  Notification::sendNotification($to_user,$type,$title,$message,$value);
            
            return back()->with('success', 'Notification send successfully'); 
            
            // return redirect()->route('broadcast-notification')->with('message', 'Message sent successfully.');
        }
    }

    public function select_user(Request $request, $id)
    {          
        $validate = Validator::make($request->all(), [
            'q' => 'required',
        ]);          
        if ($validate->fails()) {
            return response()->json(['status' => false , 'error' => $validate->messages()], 200);
        }        
        if($request->has('q')){
            $search = $request->q;
            $user =User::select("id", "name" , 'email')
                    ->where('email', 'LIKE', "%$search%")->where('user_role',"USER")->whereNotIn('id',$search)
                    ->get();
        }
        return response()->json($user);
    }
}
    
