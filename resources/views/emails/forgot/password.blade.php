<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Weather Platform | Forgot Password</title>
<style type="text/css">
.header{font-family:Arial;font-size:1.5em;font-weight:bold;color:#121212;}
.txt{font-family:Arial;font-size:0.9em;color:#121212;}
.txt a{font-family:Arial;font-size:0.9em;color:#0000FF;text-decoration:none;}
.txt a:hover{font-family:Arial;font-size:0.9em;color:#0000FF;text-decoration:none;}
.fttxt{font-family:Arial;font-size:0.8em;color:#121212;line-height:18px}
.txt1{font-family:Arial;font-size:0.8em;color:#121212;}
.txt-red{font-family:Arial;font-size:1.2em;color:#ff0000;}
</style>
</head>

<body>
<table width="700" border="0" align="center" cellpadding="0" cellspacing="0" style="border:1px solid #ccc;" class="txt">

<!-- <tr><td height="100" align="center" bgcolor="#fff" style="border-top:4px solid #039be5;"><a href="{{env('APP_URL')}}" target="_blank"><img style="width:100px;" src="{{asset('siteimages/site/logo.png')}}" /></a></td></tr> -->

<tr><td height="10" style="border-top:1px solid #d4d4d4;"></td></tr>

<tr>
<td style=" padding:10px;">Hi {{ucfirst($username)}}</td>
</tr>

<tr>
    
<td style=" padding:10px;"><p>Welcome to Weather Platform!</p>
<p>We have just received a request to reset your password.</p>
<!-- <a href="{{url('change_password')}}"><p>URL: {{$link}}</p></a> -->
<a href="{{$link}}" type="button" style="background-color: #0c457d;color: #fff;height: 24px;width: 200px;border-radius: 9px;border: 1px solid #0c457d;padding: 6px 20px;display: block;margin: 0 auto;text-align: center;line-height: 24px;text-decoration: none;font-size:15px;">Reset Your Password</a>
<p><span class="txt-red">Thank you</span><br />
<strong>Support Team(Weather Platform)</strong></p>
</td>
</tr>

<tr><td>&nbsp;</td></tr>



</table>
<td></td></tr>
 <tr>

</body></html>