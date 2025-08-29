<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"
        integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
</head>
<style>
    .card {
        width: 350px;
        padding: 10px;
        border-radius: 20px;
        background: #fff;
        border: none;
        /* height: 350px; */
        position: relative;
    }

    .container {
        height: 100vh;
    }

    body {
        background: #eee !important;
    }

    .mobile-text {
        color: #989696b8;
        font-size: 15px;
    }

    .form-control {
        margin-right: 12px;
    }

    .form-control:focus {
        color: #495057;
        background-color: #fff;
        border-color: #ff8880;
        outline: 0;
        box-shadow: none;
    }

    button.font-weight-bold.text-danger.cursor {
        background-color: #e20453;
        color: white !important;
        border-radius: 8px;
        border-color: #e20453;
    }

    .cursor {
        cursor: pointer;
    }

    b.text-danger.emailOtp {
        color: blue !important;
    }

    .validOtpError{
        margin-top: 20px;
        color: red;
    }
</style>

<body>
    @if (Session::has('reg_message'))
        <div class="alert alert-info alert-dismissible page_alert">
            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
            <strong>{{ Session::get('reg_message') }}</strong>
        </div>
    @endif
    <div class="d-flex justify-content-center align-items-center container">
        <div class="card py-5 px-3">
            <h5 class="m-0">OTP verification</h5>
            <span class="mobile-text">Enter the code we just send on your email
                <b class="text-danger emailOtp">{{ $user_email }}</b> </span>
                <form action="{{ url('otp-verify-submit') }}" method="post">
                    @csrf
                    @foreach ($errors->all() as $error)

                        <div class="validOtpError">{{ $error }}</div>

                    @endforeach
                    <div id="otp" class="d-flex flex-row mt-5">
                        
                        <input class="m-2 text-center form-control rounded" type="text" name="otp[]" id="first"
                            maxlength="1"  {{($otp_expire == true) ? 'readonly' : 'autofocus'}}/>
                        <input class="m-2 text-center form-control rounded" type="text" name="otp[]" id="second"
                            maxlength="1" {{($otp_expire == true) ? 'readonly' : ''}}/>
                        <input class="m-2 text-center form-control rounded" type="text" name="otp[]" id="third"
                            maxlength="1" {{($otp_expire == true) ? 'readonly' : ''}}/>
                        <input class="m-2 text-center form-control rounded" type="text" name="otp[]" id="fourth"
                            maxlength="1" {{($otp_expire == true) ? 'readonly' : ''}}/>
                        {{-- <input class="m-2 text-center form-control rounded" type="text" id="fifth" maxlength="1" /> 
                        <input class="m-2 text-center form-control rounded" type="text" id="sixth" maxlength="1" />  --}}
                        <input type="hidden" value="{{ $querystring }}" name="user_id">
                        <input type="hidden" value="{{ $user_email }}" name="email">
                    </div>

                    @if ($otp_expire == true)
                        <div class="text-center mt-5" id="resendOtp">
                            <span class="d-block mobile-text">You missed your OTP verification. please resend OTP!!!</span>
                            <button type="submit" id="resend" class="font-weight-bold text-danger cursor">Resend</button>
                        </div>
                    @else
                        <div class="text-center mt-5" id="verifiBtn">
                            <button type="submit" class="font-weight-bold text-danger cursor submitBtn">Submit</button>
                        </div>
                    @endif
                   
                    <span class="timer">
                        <span id="counter"></span>
                    </span>
                </form>
                {{-- <div class="text-center mt-5" id="resend"><span class="d-block mobile-text">Don't receive the
                        code?</span><span class="font-weight-bold text-danger cursor">Resend</span></div> --}}
        </div>
    </div>
</body>
<script type="text/javascript"
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
    integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    document.addEventListener("DOMContentLoaded", function(event) {
        localStorage.removeItem('remainingTime');
        function OTPInput() {
            const inputs = document.querySelectorAll('#otp > *[id]');
            for (let i = 0; i < inputs.length; i++) {
                inputs[i].addEventListener('keydown', function(event) {
                    if (event.key === "Backspace") {
                        inputs[i].value = '';
                        if (i !== 0) inputs[i - 1].focus();
                    } else {
                        if (i === inputs.length - 1 && inputs[i].value !== '') {
                            return true;
                        } else if (event.keyCode > 47 && event.keyCode < 58) {
                            inputs[i].value = event.key;
                            if (i !== inputs.length - 1) inputs[i + 1].focus();
                            event.preventDefault();
                        } else if (event.keyCode > 64 && event.keyCode < 91) {
                            inputs[i].value = String.fromCharCode(event.keyCode);
                            if (i !== inputs.length - 1) inputs[i + 1].focus();
                            event.preventDefault();
                        }
                    }
                });
            }
        }
        
        var otp_expire = {{$otp_expire}};
        console.log("otp_expire1-------",otp_expire);
        if (otp_expire == 0) {
            OTPInput();
        }

        /* prevent refresh on otp submit button if otp value blank */

        $('.submitBtn').click(function (e){
            
            var first = $('#first').val();
            var second = $('#second').val();
            var third = $('#third').val();
            var fourth = $('#fourth').val();

            if (first == '' && second == '' && third == '' && fourth == '' ) {
                e.preventDefault();
                toastr.error("OTP required!!!");
            }
        });
    });

    /* function countdown() {
        var seconds = 59;

        function tick() {
            var counter = document.getElementById("counter");
            seconds--;
            counter.innerHTML = "OTP expires in 0:" + (seconds < 10 ? "0" : "") + String(seconds);
            if (seconds > 0) {
                setTimeout(tick, 1000);
            } else {
                $('#first').attr('readonly', true);
                $('#second').attr('readonly', true);
                $('#third').attr('readonly', true);
                $('#fourth').attr('readonly', true);
                location.reload();
            }
        }
        tick();
    } */

    function countdown() {
        localStorage.removeItem('remainingTime');
        var remainingTime = 0; // Default remaining time in seconds

        // Check if there is a stored remaining time in localStorage
        if (localStorage.getItem('remainingTime')) {
            remainingTime = parseInt(localStorage.getItem('remainingTime'));
        } else {
            // Set the default remaining time (e.g., 59 seconds)
            remainingTime = 59;
        }

        console.log("remainingTime_1------------",remainingTime);

        function tick() {
            var counter = document.getElementById("counter");
            remainingTime--;

            // Convert remainingTime to minutes and seconds
            var minutes = Math.floor(remainingTime / 60);
            var seconds = remainingTime % 60;

            counter.innerHTML = "OTP expires in " + minutes + ":" + (seconds < 10 ? "0" : "") + seconds;

            // Store the remaining time in localStorage
            console.log("remainingTime_2------------",remainingTime);
            localStorage.setItem('remainingTime', remainingTime);

            if (remainingTime > 0) {
                setTimeout(tick, 1000);
            } else {
                // Handle timer expiration as needed
                $('#first').attr('readonly', true);
                $('#second').attr('readonly', true);
                $('#third').attr('readonly', true);
                $('#fourth').attr('readonly', true);
                location.reload(); // Refresh the page
            }
        }

        tick();
    }

    var otp_expire = {{$otp_expire}};
    console.log("otp_expire2-------",otp_expire);
    if (otp_expire == 0) {
        countdown();
    } 

    $('#resend').click(function(e) {
        e.preventDefault();
        var email = $("input[name='email']").val();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "post",
            url: "{{ url('resend-otp') }}", // need to create this route
            data: {
                email: email
            },
            success: function(data) {

                toastr.success(data.message);
                localStorage.removeItem('remainingTime');
                setTimeout(() => {
                    location.reload();
                }, 2500);
            }
        });
    })

    $('#resend_re').click(function(e) {
        e.preventDefault();
        var email = $("input[name='email']").val();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type: "post",
            url: "{{ url('resend-otp') }}", // need to create this route
            data: {
                email: email
            },
            success: function(data) {

                toastr.success(data.message);
                localStorage.removeItem('remainingTime');
                setTimeout(() => {
                    location.reload();
                }, 2500);
            }
        });
    })
</script>

</html>
