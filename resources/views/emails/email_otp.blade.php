@include('emails.email_header')

<!-- <div style=' width:700px; margin:0 auto'> -->
    <div
        style='background:#fff; border:#888 solid 1px; border-radius:15px; margin-top:20px; padding:20px; box-shadow:0 0 8px #999'>
        <div
            style='font-size: 16px ; font-style: italic ; background-color: #fff; border-bottom: 1px solid #ccc ; padding-bottom: 0px;text-align: center;padding: 10px 0;border-radius: 12px;'>
            @if(setting('site_logo') && file_exists(setting('site_logo')))
            <img style="max-width: 100%;height: 120px;border-radius: 10px;" src="{{url(setting('site_logo'))}}">
            @endif

        </div>
        <div style='font-size:14px; padding-top:20px; word-break: break-word;'>

            <h5> Dear User, </h5>
            <p>
                We appreciate your interest in the {{env('APP_NAME','The Vault')}} and welcome you to our community. To
                ensure the security of
                your account, we require you to complete the OTP (One-Time Password) verification process.
            </p>

            <p> OTP : <strong>{{$mail_data['otp'] }}</strong></p>

            <p> Please use this OTP to verify your account.

                If you have any questions or need assistance, don't hesitate to contact our support team at
                {{ env('MAIL_USERNAME',"")}}.
            </p>

            <p
                style="font-family:Avenir, Helvetica, sans-serif;color:#74787E;font-size:16px;line-height:1.5em;margin-top:0;text-align:left;">
            </p>

            <p>
                Best Regards, <br>The {{ env('APP_NAME', 'The Vault') }} Team</br>
            </p>




        </div>
    </div>
<!-- </div> -->
<!-- <table align="center" cellpadding="0" cellspacing="0" class="inner-body" style="font-family:Avenir, Helvetica, sans-serif;background-color:#FFFFFF;margin:0 auto;padding:0;width:570px;" width="570">
	<tbody>
		<tr>
			<td class="content-cell" style="font-family:Avenir, Helvetica, sans-serif;padding:35px;">
				<h1 style="font-family:Avenir, Helvetica, sans-serif;color:#2F3133;font-size:19px;font-weight:bold;margin-top:0;text-align:left;">Hello,
					{{$mail_data['email']}} </h1>
				
				<p style="font-family:Avenir, Helvetica, sans-serif;color:#74787E;font-size:16px;line-height:1.5em;margin-top:0;text-align:left;">OTP : {{$mail_data['otp']}}
				</p>
				<p style="font-family:Avenir, Helvetica, sans-serif;color:#74787E;font-size:16px;line-height:1.5em;margin-top:0;text-align:left;"> 
				</p>
				
				 
            <p style="font-family:Avenir, Helvetica, sans-serif;color:#74787E;font-size:16px;line-height:1.5em;margin-top:0;text-align:left;">Regards,  <br> {{config('app.name')}}<br />
            </p>                                            
            </td>                                         
        </tr>                                     
    </tbody> -->
<!-- </table>     -->
@include('emails.email_footer')
