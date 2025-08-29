<div class="temp">
    <div id="place">
        {{$full_address}}
    </div>
    <h2>
        @if (!empty($weather_result))
            <span id="orgTemp">{{ $weather_result[0]->Temperature->Metric->Value }}</span>
        @endif
        <sup>0</sup>
    </h2>
    <p style="color: rgb(240, 85, 20);">Powered by Accuweather</p>
</div>
<div class="temp-icon">
    <img src="{{ url('assets/front/images/Partially_cloud.svg') }}">
</div>

</div>

    <input type="search" placeholder="Search Location" id="city">

<div class="banner-con">
    <div class="ww-details">

        <div class="three-grid">

            @if (!empty($weather_result))            
                <div class="three-column">

                    <h3>{{ $weather_result[0]->Wind->Speed->Metric->Value }}km/h </h3>

                    <img src="{{ url('assets/front/images/snowflake.svg') }}">
                </div>
            @endif


            @if (!empty($weather_result))            
                <div class="three-column">

                    <h3>UV-{{ $weather_result[0]->UVIndex }} </h3>

                    <img src="{{ url('assets/front/images/sunny_day.svg') }}">
                </div>
            @endif

            @if (!empty($weather_result))
                <div class="three-column">

                    <h3> {{ $weather_result[0]->Precip1hr->Metric->Value }}mm</h3>

                    <img src="{{ url('assets/front/images/wind.svg') }}">
                </div>
            @endif

        </div>
    </div>
</div>
</div>