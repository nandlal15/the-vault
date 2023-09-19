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


        $email_data['link']         = '<h2>Hello,</h2>';
        $email_data['link']         = '<p>This mail is from ' . $request->email . '(' . $request->name . ')</p>';
        $email_data['link']         .= '<p>'. $request->message .'</p>';


    	$maildata = EmailTemplate::where('slug', '=', 'contact-us')->first();
    	if($maildata){
            $setting         = Setting::pluck('value','field_name');
    		$site_email      = $setting['site_email'];
            $site_title      = $setting['site_title'];
            $message         = str_replace(explode(",",$maildata->keywords), $email_data,$maildata->content);
            $subject         = 'Contact Us';

            Mail::send('email.email', array('data'=>$message), function($message) use ($site_email, $request, $subject, $site_title){
                $message->from($site_email);
                $message->to($site_email, $site_title)->subject($subject);
            });
    	}


        return redirect()->back()->with('message', 'Your Query has been submitted, Thank You!');
    }

   

}
