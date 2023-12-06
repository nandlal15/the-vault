@include('emails.email_header')
<table align="center" cellpadding="0" cellspacing="0" class="inner-body" style="font-family:Avenir, Helvetica, sans-serif;background-color:#FFFFFF;margin:0 auto;padding:0;width:570px;" width="570">
	<tbody>
		<tr>
			<td class="content-cell" style="font-family:Avenir, Helvetica, sans-serif;padding:35px;">
			<h1 style="font-family:Avenir, Helvetica, sans-serif;color:#2F3133;font-size:19px;font-weight:bold;margin-top:0;text-align:left;">Hello,Admin </h1>
			<p style="font-family:Avenir, Helvetica, sans-serif;color:#74787E;font-size:16px;line-height:1.5em;margin-top:0;text-align:left;">You got a request to delete an account.</p>

			<b style="font-family:Avenir, Helvetica, sans-serif;color:#74787E;font-size:16px;line-height:1.5em;margin-top:0;text-align:left;">From:- {{$email}}</b>
			<p style="font-family:Avenir, Helvetica, sans-serif;color:#74787E;font-size:16px;line-height:1.5em;margin-top:0;text-align:left;">Reason:-{{$reason}} </p>
				
            <p style="font-family:Avenir, Helvetica, sans-serif;color:#74787E;font-size:16px;line-height:1.5em;margin-top:0;text-align:left;">Regards,  <br>{{ env('APP_NAME', 'Hitchup') }}<br />
            </p>                                            
            </td>                                         
        </tr>                                     
    </tbody>
</table>    
@include('emails.email_footer')
