@extends('layouts/front')
@section('pagetitle')
Term & Conditions
@stop
@section('content')
<div class="container inside-top-mar">
	<div class="innerwrap otxtWrap">
		
		{!!$details->content!!}

	</div>
</div>
@endsection