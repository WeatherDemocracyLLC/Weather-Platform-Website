@extends('layouts/front')
@section('pagetitle')
Contact Us
@stop
@section('content')
<style>
input.col4.first {
    width: 100%;
}
</style>
<div class="container inside-top-mar">
	<div class="innerwrap">
	
		<section class="section1 clearfix">
			<div class="textcenter">
				 
				<h2>Drop Us a Mail</h2>
			</div>
		</section>
	
		<section class="section2 clearfix">
			<div class="col2 column1 first">
				{{-- <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2773037.0516941547!2d-123.12484735946003!3d47.254842973530195!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x5485e5ffe7c3b0f9%3A0x944278686c5ff3ba!2sWashington%2C%20USA!5e0!3m2!1sen!2sin!4v1622131495660!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe> --}}
				<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d175016.66896270507!2d-74.14847696810604!3d40.620565701200135!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2sin!4v1686819800636!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
			</div>
			<div class="col2 column2 last"> 
				@if(session('success'))
					<div class="alert alert-success">{{session('success')}}</div></br>
				@endif
				<div class="sec2contactform">
					<h3 class="sec2frmtitle">Want to Know More? Drop Us a Mail</h3>
					<form action="{{url('contact-us')}}" method="post">
						@csrf
						<div class="clearfix">
							<input class="col4 first" type="text" placeholder="FirstName" name="name" value="{{old('name')}}" required>
							@error('name')
								<p class="help-block">{{ $message }}</p>
							@enderror
							<!-- <input class="col2 last" type="text" placeholder="LastName">
							@error('exercise_type')
								<p class="help-block">{{ $message }}</p>
							@enderror -->
						</div>
						<div class="clearfix">
							<input  class="col2 first" type="Email" placeholder="Email" name="email" value="{{old('email')}}" required>
							@error('email')
								<p class="help-block">{{ $message }}</p>
							@enderror
							<input class="col2 last" type="text" placeholder="Contact Number" name="phone_number" value="{{old('phone_number')}}" required>
							@error('phone_number')
								<p class="help-block">{{ $message }}</p>
							@enderror
						</div>
						<div class="clearfix">
							<textarea id="" cols="30" rows="7" name="message">{{old('message')}}</textarea>
							@error('message')
								<p class="help-block">{{ $message }}</p>
							@enderror
						</div>

						<!-- Google reCaptcha v2 -->
						{!! htmlFormSnippet() !!}
						@if($errors->has('g-recaptcha-response'))
						  <div>
							 <small class="text-danger">{{ $errors->first('g-recaptcha-response') }}</small>
						  </div>
						@endif
						
						<div class="clearfix"><input type="submit" value="Send"></div>


						
						
						  </form>
					</form>
				</div>
			</div>
		</section>
	
	</div>
</div>

@endsection