@extends('layouts/front')
@section('pagetitle')
    Login
@stop
@section('content')
    <div class="container inside-top-mar">
        <div class="registerWrap">
            <div class="resLeft">
                <img src="{{ url('assets/front/images/registImg.png') }}">
                <div id="myCarousel" class="carousel slide" data-ride="carousel">

                </div>
            </div>

            <div class="resRight">
                <h4 class="mt-0 logs_title">Forget Password </h4>
                <form action="{{ route('sendotp') }}" method="post" id="loginForm" name="loginForm">
                    @csrf
                    @if (Session::has('reg_message'))
                        <div class="alert alert-info alert-dismissible page_alert">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            <strong>{{ Session::get('reg_message') }}</strong>
                        </div>
                    @endif
                    @if (Session::has('message'))
                        <p class="alert alert-danger" id="alert_box">{{ Session::get('message') }}</p>
                    @endif
                    @if (Session::has('log_message'))
                        <p class="alert alert-success" id="alert_box">{{ Session::get('log_message') }}</p>
                    @endif
                    <div class="alert alert-danger alert-dismissible custom_alert" style="display: none;">
                        <span class="alert_message"></span>
                    </div>
                    <div class="userProfChoose">
                        <label class="radio-inline">
                            <input type="radio" name="user_type" value="2" checked>User
                        </label>
                        <label class="radio-inline">
                            <input type="radio" name="user_type" value="3">Meterologists
                        </label>
                    </div>
                    <div class="form-group">
                        <label>Email Address*</label>
                        <input type="email" id="email" name="email" class="form-control"
                            placeholder="Please enter your email">
                    </div>

                    <a href=" javascript:void(0)" class="btn_apply login_btn">Send OTP</a>

                </form>
            </div>
        </div>
    </div>
    @livewireScripts()

@endsection
@section('js')
    <script type="text/javascript">
        //alert(lang);
        $('.login_btn').on('click', function() {
            var email = $('#email').val();
            var password = $('#password').val();
            var error_message = "";
            if (email == "") {
                error_message = "Please Enter Email";
            } else if (!IsEmail(email)) {
                error_message = "Email must be a valid email address";
            } else if (password == "") {
                error_message = "Please Enter Password";
            }
            //alert(error_message); return false;
            if (error_message != '') {
                $('.custom_alert').css('display', 'block');
                $('.alert_message').text(error_message);
                return false;
            } else {
                $('#loginForm').submit();
            }
        });
    </script>

@endsection
