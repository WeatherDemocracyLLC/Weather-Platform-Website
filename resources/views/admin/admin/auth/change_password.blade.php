<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Weather Forget Password</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" rel="stylesheet">
</head>

<style>
  .form-gap {
    padding-top: 70px;
}
.panel-default{
  margin-top: 100px;
}
</style>
<body style="background-color: darkgray;">
<div class="form-gap"></div>
<div class="container">
  <div class="row">
    <div class="col-md-3"></div>
    <div class="col-md-6">
            <div class="panel panel-default">
              <div class="panel-body">
                <div class="text-center">
                  <h3 style="margin-top: 9px;"><i class="fa fa-lock fa-4x"></i></h3>
                  <h2 class="text-center">Change Password?</h2>
                  <div class="panel-body">
    
                    <form id="register-form" role="form" autocomplete="off" class="form" method="post" action="{{route('Admin.ChangePassword')}}">
                      @if(Session::has('message'))
                      <p class="alert alert-danger" id="alert_box">{{ Session::get('message') }}</p>
                      @endif
                      @if(Session::has('log_message'))
                      <p class="alert alert-success" id="alert_box">{{ Session::get('log_message') }}</p>
                      @endif
                      @if ($errors->any())
                         <div class="alert alert-danger alert-dismissible page_alert">
                           <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                             <ul>
                                 @foreach ($errors->all() as $error)
                                     <li>{{ $error }}</li>
                                 @endforeach
                             </ul>
                         </div>
                      @endif
                        <div class="alert alert-danger alert-dismissible custom_alert" style="display: none;">
                           <span class="alert_message"></span>
                        </div> 
                       @csrf
                      <div class="form-group">
                        <div class="input-group">
                          <span class="input-group-addon"><i class="glyphicon glyphicon-envelope color-blue"></i></span>
                          <input id="email" name="email" placeholder="Email address" class="form-control"  type="email">
                        </div>
                      </div>

                      <div class="form-group">
                        <div class="input-group">
                          <span class="input-group-addon"><i class="fa fa-eye color-blue" id="togglePassword"></i></span>
                          <input id="password" name="password" placeholder="New Password*" class="form-control"  type="password">
                        </div>
                      </div>

                       <div class="form-group">
                        <div class="input-group">
                          <span class="input-group-addon"><i class="fa fa-eye color-blue" id="toggleConfirmPassword"></i></span>
                          <input id="confirm_password" name="password" placeholder="Re-Type Password " class="form-control"  type="password">
                        </div>
                      </div>

                      <div class="form-group">
                        <input name="recover-submit" class="btn btn-lg btn-primary btn-block" value="Change Password" type="submit" id="submit" name="submit">
                      <!--  <button type="submit" id="submit" name="submit">Submit</button> -->
                      </div>
                      
                      <input type="hidden" class="hide" name="token" id="token" value=""> 
                    </form>
    
                  </div>
                </div>
              </div>
            </div>
          </div>
  </div>
  <div class="col-md-3"></div>
</div>
<script>
    const togglePassword = document.querySelector('#togglePassword');
    const toggleConfirmPassword = document.querySelector('#toggleConfirmPassword');
    const password = document.querySelector('#password');
    const confirmpassword = document.querySelector('#confirm_password');

    togglePassword.addEventListener('click', function(e) {
        // toggle the type attribute
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        // toggle the eye slash icon
        this.classList.toggle('fa-eye-slash');
    });

    toggleConfirmPassword.addEventListener('click', function(e) {
        // toggle the type attribute
        const type = confirmpassword.getAttribute('type') === 'password' ? 'text' : 'password';
        confirmpassword.setAttribute('type', type);
        // toggle the eye slash icon
        this.classList.toggle('fa-eye-slash');
    });
</script>
</body>
</html>