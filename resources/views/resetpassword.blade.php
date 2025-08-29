@extends('layouts/front')
@section('pagetitle')
    Login
@stop
@section('content')
<style>
    .men{
        color:red;
    }
</style>
    <div class="container inside-top-mar">
        <div class="registerWrap">
            <div class="resLeft">
                <img src="{{ url('assets/front/images/registImg.png') }}">
                <div id="myCarousel" class="carousel slide" data-ride="carousel">
                    <!-- Indicators -->
                    {{-- <ol class="carousel-indicators">
                        <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
                        <li data-target="#myCarousel" data-slide-to="1"></li>
                        <li data-target="#myCarousel" data-slide-to="2"></li>
                    </ol> --}}

                    <!-- Wrapper for slides -->
                    {{-- <div class="carousel-inner">
                        <div class="item active">
                            <div class="resUserReview">
                                <h4> John Smith </h4>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt
                                    ut labore et dolore magna aliqua.</p>
                            </div>
                        </div>

                        <div class="item">
                            <div class="resUserReview">
                                <h4> Steve Brandon </h4>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt
                                    ut labore et dolore magna aliqua.</p>
                            </div>
                        </div>

                        <div class="item">
                            <div class="resUserReview">
                                <h4> Lina Atra </h4>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt
                                    ut labore et dolore magna aliqua.</p>
                            </div>
                        </div>
                    </div> --}}
                </div>
            </div>

            <div class="resRight">
                @if($errors->any())
                	@foreach ($errors->all() as $error)
                		<div class="alert alert-danger" id="success-alert">{{ $error }}</div>
                	@endforeach
                @endif
                {{-- @if(session('reg_message'))
                	<div class="alert alert-danger">{{ session('reg_message') }}</div>
                @endif --}}
                @if(session('message'))
                	<div class="alert alert-success">{{ session('message') }}</div>
                @endif
                <h4 class="mt-0 logs_title">Password Reset</h4>
              
                <form action="{{ route('reset_password') }}" method="post" id="loginForm" name="loginForm">
                    @csrf
                    
                    <div class="form-group">
                        <label>New Password <span class="men"><b>*</b></span></label>
                        <input type="password" id="password" name="password" class="form-control"
                            placeholder="Please enter your new password">
                    </div>
                    <div class="form-group">
                         <label>Confirm Password <span class="men"><b>*</b></span></label>
                        <input type="hidden" name="email" class="form-control" value="{{ $email }}">
                        <input type="password" id="confirm_password" name="password_confirmation" class="form-control"
                            placeholder="Please enter confirm password">
                    </div>

                    <input class="btn_apply login_btn" type="submit">Password Reset
                </form>
            </div>
        </div>
    </div>
@livewireScripts()

@endsection
@section('js')
    {{-- <script type="text/javascript">
        //alert(lang);
        $('.login_btn').on('click', function() {
            var new_password = $('#new_password').val();
            var confirm_password = $('#confirm_password').val();
            var error_message = "";
            if (new_password == "") {
                error_message = "Please Enter new password";
            }
            if (confirm_password == "") {
                error_message = "Please Enter Confirm password";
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
    </script> --}}
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var successAlert = document.getElementById('success-alert');
    
        // Hide the alert after 5 seconds (5000 milliseconds)
        setTimeout(function() {
            successAlert.style.display = 'none';
        }, 5000);
    
        // You can also hide the alert when the user clicks on it
        successAlert.addEventListener('click', function() {
            successAlert.style.display = 'none';
        });
    });
    </script>

@endsection
