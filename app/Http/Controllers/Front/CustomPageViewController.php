<?php
namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Http\Requests;
use DB;
use Mail;
use Validator;
use App\Models\Pages;
use App\Models\Admin;
use App\Models\EmailTemplate;
use App\Models\Setting;
use App\Models\DeleteRequest;
use App\Models\User;

class CustomPageViewController extends Controller
{

    public function showPages($slug)
    {
        $row = Pages::where(['slug'=>$slug])->first();
        if ($row) {
            $slugTitle = ucwords(str_replace("-"," ",$slug));
            return view('front/pages/index', compact('row','slugTitle'));
        }
    }


    public function support(){
        $adminData = Admin::select('email')->find(1);
        return view('support', compact('adminData'));
    }


    public function submitSupportForm(Request $request){

        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required|max:500'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput($request->all());
        }
        // $request = $request->all();  

        $admin_mail = env('MAIL_USERNAME','no-reply@vualtgurad.app');

        $user = User::where('email',$request->email)->where('user_name',$request->name)->where('status',1)->where('is_deleted',0)->first();

        if(!$user && $user == '' && $user == null){
            return redirect()->back()->with('message', 'User MailId does not exist.');
        }

        $delete_request = new DeleteRequest();
        $delete_request->user_id = $user->id;
        $delete_request->name = $request->name;
        $delete_request->email = $request->email;        
        $delete_request->reason = $request->message;
        $delete_request->save();

        $mail_data = [
            'email' => $request['email'],
            'message' => $request['message'],
        ];                       

        $email_subject = "Delete account request";
        Mail::send('emails.delete_account_mail',  ['mail_data' => $mail_data], function ($message) use ($email_subject, $admin_mail) {
            $message->to("rahul@yopmail.com")->subject($email_subject);
        });
                


        return redirect()->back()->with('message', 'Your Query has been submitted, Thank You!');
    }

   

}
