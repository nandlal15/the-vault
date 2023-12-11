@include('emails.email_header')


	<div style='background:#fff; border-radius:15px; margin-top:20px; padding:20px;'>
        <div style='font-size: 16px ; font-style: italic ; background-color: #fff; border-bottom: 1px solid #ccc ; padding-bottom: 0px;text-align: center;padding: 10px 0;border-radius: 12px;'>
            
            @if(setting('site_logo') && file_exists(setting('site_logo')))
            <img style="max-width: 100%;height: 120px;border-radius: 10px;" src="{{url(setting('site_logo'))}}">
            @endif

        </div>
        
        <div style='font-size:14px; padding-top:20px; word-break: break-word;'>

            <h5> Hello Admin, </h5>
            <p>
			You got a request to delete an account.
            </p>

            <p> From : <strong>{{$mail_data['email'] }}</strong></p>

            <p> Reason : <strong>{{$mail_data['message']}}</strong></p>
            <p
                style="font-family:Avenir, Helvetica, sans-serif;color:#74787E;font-size:16px;line-height:1.5em;margin-top:0;text-align:left;">
            </p>

            <p>
                Best Regards, <br>{{ config('app.name') }} Team</br>
            </p>
        </div>
    </div>
@include('emails.email_footer')
