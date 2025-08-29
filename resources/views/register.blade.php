@extends('layouts/front')
@section('pagetitle')
Register
@stop
@section('content')
<div class="container inside-top-mar">
	<div class="registerWrap">
		<div class="resLeft">
			<img src="{{url('assets/front/images/registImg.png')}}">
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
				</div>--}}
			</div>
		</div> 

		<div class="resRight">
			<h4 class="mt-0 logs_title">Create An <span class="resSpan">Account</span></h4>
			<form action="{{route('saveUser')}}" method="post" name="registerForm" id="registerForm" enctype="multipart/form-data">
				@if(Session::has('reg_message'))
				<div class="alert alert-info alert-dismissible page_alert">
					<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
					<strong>{{ Session::get('reg_message') }}</strong>
				</div>
				@endif
				<div class="alert alert-danger alert-dismissible custom_alert" style="display: none;">
					<span class="alert_message"></span>
				</div>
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
				@csrf
				<div class="userProfChoose">
					<label class="radio-inline">
						<input type="radio" name="optradio" checked value="2" id="user">User
					</label>
					<label class="radio-inline">
						<input type="radio" name="optradio" value="3" id="mete">Meteorologist
					</label>
				</div>
				<div class="form-group">
					<label>Name*</label>
					<input type="text" class="form-control" id="name" name="name" placeholder="Enter your name">
				</div>
				<div class="form-group">
					<label>Email Address*</label>
					<input type="email" class="form-control" id="email" name="email" placeholder="Enter your email">
				</div>
				<div class="form-group">
					<label>Password*</label>
					<div class="input-group">
						<input type="password" class="form-control" id="password" name="password" placeholder="Enter your password">
						<div class="input-group-append">
							<button class="btn btn-light" type="button" id="show-password">
								<i class="fas fa-eye"></i>
							</button>
						</div>
					</div>
				</div>
				<div class="form-group">
					<label>Confirm Password*</label>
					<div class="input-group">
						<input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Enter confirm password">
						<div class="input-group-append">
							<button class="btn btn-light" type="button" id="show-confirm-password">
								<i class="fas fa-eye"></i>
							</button>
						</div>
					</div>
				</div>
				<div class="form-group">
					<label>Enter City</label>
					<input type="text" pattern="[A-Za-z]" class="form-control" id="city" name="city"
						placeholder="Enter your City">
					<input type="hidden" value=""  id="city_lat" name="city_lat">
					<input type="hidden" value=""  id="city_long" name="city_long">
				</div>
				<div class="form-group" id="show-me" hidden="true">
					<label>Certification</label>
					<input type="file" class="form-control" name="meterologist_docs">
				</div>
				<label class="checkbox-inline resCheckboxLabel">
					<input type="checkbox" value="1" id="terms" class="terms"><span><a href="https://weatherdemocracy.com/term_conditions" target="blank">Accept Terms and Condition</a></span>
				</label>
				<a href="javascript:void(0);" class="btn_apply reg_btn">Sign Up</a>

				<div class="resQues"> Already have an account <a href="{{route('Login')}}"> Login? </a> </div>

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
		if($(this).attr('id') == 'mete') {
			$("#show-me").attr("hidden",false);
		}

		if($(this).attr('id') == 'user') {
			$("#show-me").attr("hidden",true);
		}
	});


	var autocomplete;
	var options = {
		types: ['(cities)'],
	};

	var input = document.getElementById('city');
	var autocomplete = new google.maps.places.Autocomplete(input,options);
	
	autocomplete.addListener('place_changed', function () {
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
	$('.reg_btn').on('click',function(){
    var name          = $('#name').val().trim();
    var email         = $('#email').val().trim();
    var password      = $('#password').val().trim();
    var confirm_password      = $('#confirm_password').val().trim();
    var error_message = "";
    if(name=='')
    {
      error_message = "Please Enter Name";
    }
    else if(name!='' && name.length > 35)
    {
      error_message = "Please Enter Name Less than 35 characters";
    }
    else if(email=="")
    {
      error_message = "Please Enter Email";
    }
    else if(!IsEmail(email))
    {
      error_message = "Email must be a valid email address";
    }
    else if(password=="")
    {
      error_message = "Please Enter Password";
    }
    else if(confirm_password=="")
    {
      error_message = "Please Enter Confirm Password";
    }
    else if(password!=confirm_password)
    {
      error_message = "Password Not Matched";
    }
    else if($("#terms").prop('checked') != true){
	    error_message = "Please Accept and Terms Condition";
	}
    //alert(error_message);
    if(error_message!='')
    {
      $('.custom_alert').css('display','block');
      $('.alert_message').text(error_message);
	  var errors = $('.alert_message')
        if (errors.length) {
            $(document).scrollTop(0)
        }
      return false;
    }
    else
    {
      $('#registerForm').submit();
    }
  });
</script>
<script>
	document.addEventListener('DOMContentLoaded', function() {
		var passwordInput = document.getElementById('password');
		var confirmInput = document.getElementById('confirm_password');
		var showPasswordButton = document.getElementById('show-password');
		var showConfirmPasswordButton = document.getElementById('show-confirm-password');
	
		showPasswordButton.addEventListener('click', function() {
			if (passwordInput.type === 'password') {
				passwordInput.type = 'text';
				showPasswordButton.innerHTML = '<i class="fas fa-eye-slash"></i>';
			} else {
				passwordInput.type = 'password';
				showPasswordButton.innerHTML = '<i class="fas fa-eye"></i>';
			}
		});
	
		showConfirmPasswordButton.addEventListener('click', function() {
			if (confirmInput.type === 'password') {
				confirmInput.type = 'text';
				showConfirmPasswordButton.innerHTML = '<i class="fas fa-eye-slash"></i>';
			} else {
				confirmInput.type = 'password';
				showConfirmPasswordButton.innerHTML = '<i class="fas fa-eye"></i>';
			}
		});
	});
	</script>
@endsection