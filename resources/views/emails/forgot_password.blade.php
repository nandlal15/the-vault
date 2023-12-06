@include('emails.email_header')
<div style=' width:700px; margin:0 auto'>
    <div
        style='background:#fff; border:#888 solid 1px; border-radius:15px; margin-top:20px; padding:20px; box-shadow:0 0 8px #999'>
        <div
            style='font-size: 16px ; font-style: italic ; background-color: #fff; border-bottom: 1px solid #ccc ; padding-bottom: 0px;text-align: center;padding: 10px 0;border-radius: 12px;'>
            @if(setting('site_logo') && file_exists(setting('site_logo')))
            <img style="max-width: 100%;height: 120px;border-radius: 10px;" src="{{url(setting('site_logo'))}}">
            @endif

        </div>
        <div style='font-size:14px; padding-top:20px; word-break: break-word;'>

            <h6> Dear User, </h6>
            <p>
                We appreciate your interest in the {{env('APP_NAME','The Vault')}} and welcome you to our community. To
                ensure the security of
                your account, we require you to complete the OTP (One-Time Password) verification process to reset your password.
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
</div>
@include('emails.email_footer')
