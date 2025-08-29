@extends('layouts/front')
@section('pagetitle')
Home
@stop
@section('content')
<style>
    div#place {
        margin-left: -85px;
        color: aliceblue;
    }

    .search-icon i {
        position: absolute;
        right: 18px;
    }

    button#click_search {
        margin-bottom: 10px;
    }

    .votes-now {
        display: none;
    }

</style>
<section class="banner-1">
    <div class="container">
        <div class="row">
            <div class="search-icon">
                <div class="two-grid">
                    @livewire('homeweather');
                </div>
            </div>
</section>
<?php //print_r($json);?>
@if (isset($json))
<div class="interactiveMapContainer container wow  fadeInUp p0 animated" data-wow-delay="0.2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInUp;">
    <div class="row">
        <div class="all-container col-12">
            <div class="eight-container">


                <div class="one-grid-container">
                    <div class="newheading">
                        <h2>WEATHER NEWS</h2>
                    </div>
                    
                    @foreach ($json as $item)
                    <?php //print_r($item); ?>
                    @if (isset($item['url']))                    
                        <a href="https://weather.com/{{ $item['url']}}">                       
                          
                            <?php 
                            if(isset($item['seometa'])){
                            ?>
                                <div class="slider-container two-grid-container news1">
                                    <img src="{{ $item['seometa']['og:image']}}">

                                    <div class="slider-content">
                                        <h2><span>{{$item['title']}}</span></h2>
                                        <h3>{{date('l jS \o\f F Y h:i:s A', strtotime($item['createdate']))}}</h3>
                                    </div> 
                                </div>
                            <?php
                                }  
                            ?>
                        </a>
                    @endif
                    @endforeach
                </div>

            </div>
        </div>
    </div>
</div>
@else

@endif
<div class="download-area pt-50  ">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-lg-6 col-md-4 col-sm-12 d-sm-none d-md-block">
                <div class="download_image">
                    <img class="dw  " src="{{ url('assets/front/images/iphon2.png') }}" alt="download_shape">
                    <img class="downloadpos  " src="{{ url('assets/front/images/iphone3.png') }}" alt="download_shape">
                </div>
            </div>
            <div class="col-xl-6 col-lg-6 col-md-8 col-sm-12">
                <div class="feature-box-layout2 d-f">
                    <div class=" ">
                        <div class="translate-bottom-75 opacity-animation transition-150 transition-delay-200">
                            <h2 class="item-title" style="font-weight: 600;
                            font-size: 30px;
                            line-height: 40px;
                            color: #fff;">Embrace the Power of Weather Democracy!</h2>
                            <h3 class="item-title" style="font-size: 25px;">Download Your Amazing App Available Now.</h3>
                        </div>
                        <div class="translate-bottom-75 opacity-animation transition-150 transition-delay-500">
                            <p>Connect with Friends, Engage with the Mayor, and Stay Ahead with Weather Forecast Updates. Your weather journey begins here!  Join us and be a part of a vibrant community where your voice matters. Together, we can make informed decisions and enjoy the beauty of weather, hand in hand with friends and our beloved mayor.</p>

                            <p style="font-size: medium;">Experience Weather Democracy today. It's more than an app. it's a weather revolution!</p>
                        </div>
                        <div class="play-store">
                            <img src="{{ url('assets/front/images/apple.png') }}">
                            <img src="{{ url('assets/front/images/android.png') }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div style="clear:both;"></div>
@livewireScripts()
<script type="text/javascript">
    var latitude;
    var longitude
    if (navigator.geolocation) {
        var APP_URL = {!!json_encode(url('/')) !!}
        navigator.geolocation.getCurrentPosition(function(position) {
            latitude = position.coords.latitude;
            longitude = position.coords.longitude;
            window.livewire.emit('getLatitudeForInput', latitude,
                longitude);
            // call livewire component with the get data of latitude and longitute
        });
    }

    $(document).ready(function() {
        if (latitude != '' && longitude != '') {
            window.livewire.emit('getLatitudeForInput', latitude,
                longitude);
        }
    })
</script>
@endsection