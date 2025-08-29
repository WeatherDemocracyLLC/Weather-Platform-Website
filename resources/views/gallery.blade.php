@extends('layouts/front')
@section('pagetitle')
Gallery
@stop
@section('content')
<section class="inside-top-mar">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<div>
					<h2>Gallery</h2>
					{{-- <p>Lorem Ipsum is simply dummy text of the printing and typesetting has been the industry's standard dummy text ever sinceLorem Ipsum is simply dummy text of the printing and typesetting has been the industry's standard dummy text ever sinceLorem</p>				 --}}
				</div>
			</div>
		</div>
	</div>
</section>

<section id="portfolio" class="bg-light thrid-gray-right inside-top-margin">
   <div class="">
		<p><section class="img-gallery-magnific">
			@foreach ($image as $item)
				<div class="magnific-img">
					<a class="image-popup-vertical-fit" href="{{env('APP_URL')}}{{$item->image}}" title="9.jpg">
						<img src="{{env('APP_URL')}}{{$item->image}}" alt="9.jpg" />
						<i class="fa fa-search-plus" aria-hidden="true"></i>
					</a>
				</div>
			@endforeach			
		</section>
		<div class="clear"></div>
	</p>

</div>
</section>
@endsection