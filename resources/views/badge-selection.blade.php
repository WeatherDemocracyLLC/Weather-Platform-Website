@extends('layouts/front')
@section('pagetitle')
    Register
@stop
@section('content')
    <style>
        .plan input {
            display: none;
        }

        .plan label {
            position: relative;
            color: #000;
            background-color: #aaa;
            font-size: 26px;
            text-align: center;
            height: auto;
            display: block;
            cursor: pointer;
            -webkit-box-sizing: border-box;
            -moz-box-sizing: border-box;
            box-sizing: border-box;
            border-radius: 4px;
            display: flex;
            flex-direction: column;
            padding: 20px 10px;
        }

        .plan input:checked+label:after {
            content: "\2713";
            width: 28px;
            height: 28px;
            line-height: 28px;
            border-radius: 100%;
            background-color: #38779B;
            z-index: 999;
            position: absolute;
            bottom: 10px;
            right: 10px;
            font-size: 18px;
            font-weight: 700;
            color: #fff;
        }

        section.plan {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            grid-column-gap: 30px;
        }

        span.titleInLabel {
            margin-bottom: 20px;
            font-size: 18px;
            font-family: sans-serif;
        }

        .speices_header_wrap h2 {
            font-size: 25px;
            margin-bottom: 0;
        }

        .plan label.bg1 {
            background-color: #E9F7FF;
        }

        .plan label.bg2 {
            background-color: #FFF3E9;
        }

        .plan label.bg3 {
            background-color: #FFEAE7;
        }

        .plan label.bg4 {
            background-color: #FCE5FC;
        }

        .plan label.bg5 {
            background-color: #E9EEFF;
        }

        .badge_form_submit {
            margin-top: 40px;
            display: flex;
            justify-content: center;
            margin-bottom: 40px;
        }

        .badge_form_submit button {
            color: #fff;
            width: 22%;
            height: 55px;
            background: linear-gradient(180deg, #3279E3 0%, #32C9DB 100%);
            outline: none;
            border: none;
            border-radius: 50px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 17px;
        }
    </style>

    <div class="container inside-top-mar">

        <div class="row">
            <div class="col-md-12">
                <div class="speices_header_wrap">
                    <h2> Butterfly Speices </h2>
                    <p> Select any one of them: </p>
                </div>
                @if ($message = Session::get('reg_message'))
                    <div class="alert alert-info alert-block">
                        <button type="button" class="close" data-dismiss="alert">×</button>
                        <strong>{{ $message }}</strong>
                    </div>
                @endif

                @if ($errors->any())
                    @foreach ($errors->all() as $error)
                        <div class="alert alert-danger alert-block alert-default-danger" style="padding: 5px 20px;margin-bottom: 5px;">{{ $error }}</div>
                    @endforeach
                @endif


                <form class="speices_form_wrap" action="{{ url('select-butterfly') }}" method="post">
                    <section class="plan">
						@php
							$i = 1;
						@endphp
						@foreach ($butterflies_types as $item)
							<span>
								<input type="radio" name="select_butterfly" id="sp{{$i}}" value="{{$item->id}}">
								<label class="free-label four col bg1" for="sp{{$i}}">
									<span class="titleInLabel"> {{$item->butterflies_title}} </span>
									<span class="imgInLabel">
										<img src="{{env('APP_URL')}}/{{$item->butterflies_image}}">
									</span>
								</label>
							</span>
							@php	
								$i++;
							@endphp
						@endforeach
                        
                        {{-- <span>
							<input type="radio" name="select_butterfly" id="sp2" value="2">
							<label class="basic-label four col bg2" for="sp2">
								<span class="titleInLabel"> Zebra Longwing </span>
								<span class="imgInLabel"> 
									<img src="https://webmobril.org/weather_platform/assets/front/images/btf2.png"> 
								</span>								
							</label>
						</span>
						<span>
							<input type="radio" name="select_butterfly" id="sp3" value="3">
							<label class="premium-label four col bg3" for="sp3">
								<span class="titleInLabel"> Emerald Swallowtail </span>
								<span class="imgInLabel"> 
									<img src="https://webmobril.org/weather_platform/assets/front/images/btf3.png"> 
								</span>									
							</label>
						</span>
						<span>
							<input type="radio" name="select_butterfly" id="sp4" value="4">
							<label class="premium-label four col bg4" for="sp4">
								<span class="titleInLabel"> Blue Clipper </span>
								<span class="imgInLabel"> 
									<img src="https://webmobril.org/weather_platform/assets/front/images/btf4.png"> 
								</span>									
							</label>
						</span>
						<span>
							<input type="radio" name="select_butterfly" id="sp5" value="5">
							<label class="premium-label four col bg5" for="sp5">
								<span class="titleInLabel"> Monarch </span>
								<span class="imgInLabel"> 
									<img src="https://webmobril.org/weather_platform/assets/front/images/btf5.png"> 
								</span>									
							</label>
						</span> --}}
                    </section>
                    @csrf
                    <input type="hidden" name="user_id" id="user_id" value="{{ $user->id }}">
                    <div class="badge_form_submit">
                        <button type="submit"> Proceed </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

@endsection
@section('js')
    <script>
        function testInput(event) {
            var value = String.fromCharCode(event.which);
            var pattern = new RegExp(/[a-zåäö ]/i);
            return pattern.test(value);
        }

        $(document).ready(function() {
            $('input[type="radio"]').click(function() {
                if ($(this).attr('id') == 'mete') {
                    $("#show-me").attr("hidden", false);
                }

                if ($(this).attr('id') == 'user') {
                    $("#show-me").attr("hidden", true);
                }
            });


            var autocomplete;
            var options = {
                types: ['(cities)'],
            };

            var input = document.getElementById('city');
            var autocomplete = new google.maps.places.Autocomplete(input, options);

            autocomplete.addListener('place_changed', function() {
                var place = autocomplete.getPlace();
                // place variable will have all the information you are looking for.
                /* console.log("autocomplete----------->>",place.geometry['location'].lat(),"----------------------",place.geometry['location'].lng());
                console.log("autocomplete----------->>",place); */
                $('#city_lat').val(place.geometry['location'].lat());
                $('#city_long').val(place.geometry['location'].lng());
                /* document.getElementById("latitude").value = place.geometry['location'].lat();
                document.getElementById("longitude").value = place.geometry['location'].lng(); */
            });
        });
    </script>
    <script type="text/javascript">
        $('.reg_btn').on('click', function() {
            var name = $('#name').val().trim();
            var email = $('#email').val().trim();
            var password = $('#password').val().trim();
            var confirm_password = $('#confirm_password').val().trim();
            var error_message = "";
            if (name == '') {
                error_message = "Please Enter Name";
            } else if (name != '' && name.length > 35) {
                error_message = "Please Enter Name Less than 35 characters";
            } else if (email == "") {
                error_message = "Please Enter Email";
            } else if (!IsEmail(email)) {
                error_message = "Email must be a valid email address";
            } else if (password == "") {
                error_message = "Please Enter Password";
            } else if (confirm_password == "") {
                error_message = "Please Enter Confirm Password";
            } else if (password != confirm_password) {
                error_message = "Password Not Matched";
            } else if ($("#terms").prop('checked') != true) {
                error_message = "Please Accept and Terms Condition";
            }
            //alert(error_message);
            if (error_message != '') {
                $('.custom_alert').css('display', 'block');
                $('.alert_message').text(error_message);
                return false;
            } else {
                $('#registerForm').submit();
            }
        });
    </script>
@endsection
