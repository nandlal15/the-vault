@include('emails.email_header')
<table align="center" cellpadding="0" cellspacing="0" class="inner-body" style="font-family:Avenir, Helvetica, sans-serif;background-color:#FFFFFF;margin:0 auto;padding:0;width:570px;" width="570">
	<tbody>
		<tr>
			<td class="content-cell" style="font-family:Avenir, Helvetica, sans-serif;padding:35px;">
				<h1 style="font-family:Avenir, Helvetica, sans-serif;color:#2F3133;font-size:19px;font-weight:bold;margin-top:0;text-align:left;">Hello {{ ucfirst($row->name) }},</h1>
				<p style="font-family:Avenir, Helvetica, sans-serif;color:#74787E;font-size:16px;line-height:1.5em;margin-top:0;text-align:left;">WelCome To  {{config('app.name')}}<br>
					Your Login Credentials are.
				</p>
				<p style="font-family:Avenir, Helvetica, sans-serif;color:#74787E;font-size:16px;line-height:1.5em;margin-top:0;text-align:left;">Mail :- <span style="font-style: italic">{{ $row->email }}</span><br>
					Password :- {{ $password }}
				</p>
            <p style="font-family:Avenir, Helvetica, sans-serif;color:#74787E;font-size:16px;line-height:1.5em;margin-top:0;text-align:left;">Regards,  <br> {{config('app.name')}}<br />
            </p>                                            
            </td>                                         
        </tr>                                     
    </tbody>
</table>    
@include('emails.email_footer')
