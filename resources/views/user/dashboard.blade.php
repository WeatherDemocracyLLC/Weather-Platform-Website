
@extends('layouts/user_front')
@section('pagetitle')
    Dashboard
@stop
@section('content')
<style>
    input.followButton.requested {
    background: #80808082 !important;
}
.weatherImage img {
    width: 80%;
    margin: auto;
}
#power{
        color: rgb(240, 85, 20);
    }
</style>
    <div class="container m-auto">
        {{-- {{$all_notification}} --}}
        {{-- <h1 class="lg:text-2xl text-lg font-extrabold leading-none text-gray-900 tracking-tight mb-5"> Feed </h1> --}}
        <div class="lg:flex justify-center lg:space-x-10 lg:space-y-0 space-y-5">
            <!-- Middle Section Start -->
            <div class="space-y-5 flex-shrink-0 lg:w-7/12">
                <!-- post 1-->
                <div class="bgMainColor bg-white shadow rounded-md dark:bg-gray-900 -mx-2 lg:mx-0">
                    <!-- post header-->
                    <div class="topPat flex justify-between items-center px-4 py-3">
                        <div class="flex flex-1 items-center space-x-4">
                            <a href="#">
                                <div class="bg-gradient-to-tr from-yellow-600 to-pink-600 p-0.5 rounded-full">
                                    <img src="{{ env('BASE_URL') }}{{($user->profile_image) ? $user->profile_image : 'no-image.png' }}"
                                        class="bg-gray-200 border border-white rounded-full w-8 h-8">
                                </div>
                            </a>
                            <span class="block capitalize font-semibold dark:text-gray-100"> {{ $user->name }} </span>
                        </div>

                    </div>

                    <div class="midboxWrapper" id="weathertemp">
                        
                    </div>
                    

                    <div class="voteWrap">
                        {{-- <div class="voteHighLowWrapper">
                            You can only vote for {{$user->city}} city.
                        </div> --}}
                        <div class="voteWeatherHeader"> Vote for {{$user->city}} Weather </div>
                        <div class="voteSectionButton">
                            <button class="tablink activeVote" onclick="voteWeather(event,'viewVotes')">View Votes</button>
                            <button class="tablink" onclick="voteWeather(event,'tomorrow')">Tomorrow</button>
                            <button class="tablink" onclick="voteWeather(event,'dat')">Day After Tomorrow</button>
                        </div>
                        <div class="voteContentWrapper">
                            <div id="viewVotes" class="weekday">
                                <div class="voteHeadSeeAllWrap">
                                    <div class="voteTabHead">
                                        Today voted Temprature
                                    </div>
                                    {{-- <div class="seeall">
                                        See all
                                    </div> --}}
                                </div>
                                @foreach ($today_votes as $item)
                                    <div class="personVoteWrap">
                                        <div class="personVote">
                                            <div class="personName">{{$item->user->name}} </div>
                                            <div class="personGuessTempReportWrap">
                                                <span class="highTempSpan">{{($item->is_temp == 0) ? 'High Temp' : 'Low Temp'}} - {{$item->temp_value}} </span>
                                                <span class="weatherSpan"> {{$item->precipitation->precipitation_name}} </span>
                                            </div>
                                        </div>
                                        <div class="weatherImage">
                                            <img src="{{ url('/') }}/{{$item->precipitation->preciptions_img}}">
                                        </div>
                                    </div>
                                @endforeach     
                                                           
                            </div>

                            <div id="tomorrow" class="weekday" style="display:none">
                                <div class="voteTomorrowWrapper">
                                    
                                    <div class="voteHighLowWrapper">
                                        Select High or Low Temprature
                                    </div>
                                </div>
                                <div class="alert alert-danger custom_alert" style="display: none;">
                                    <span class="alert_message"></span>
                                </div>
                                @livewire('weathervote')
                            </div>

                            <div id="dat" class="weekday" style="display:none">
                                <div class="voteTomorrowWrapper">
                                    <div class="voteHighLowWrapper">
                                        Select High or Low Temprature
                                    </div>
                                </div>
                                @livewire('weathervotenextday')
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Middle Section End -->

            <!-- Right Sidebar Start -->
            
            <div class="lg:w-5/12">
                <div class="bg-white shadow-md rounded-md overflow-hidden">
                    <div
                        class="bg-gray-50 dark:bg-gray-800 border-b border-gray-100 flex items-baseline justify-between py-4 px-6 dark:border-gray-800">
                        <h2 class="font-semibold text-lg">Meteorologist List</h2>
                        <a href="{{url('user/metrologist-list')}}"> See All</a>
                    </div>
                    
                    @livewire('follow-unfollow', ['top5user' => $top5arr])
                </div>
                
                @if ($home_mayor)
                <div class="mt-5">
                    <div class="bg-white overflow-hidden">
                        <div class="bg-gray-50 border-b py-4 px-6">
                            <h2 class="font-semibold text-lg">Mayor Of the Barcelona</h2>
                        </div>
                        <div class="mayorWrap">
                            <span class="mayorImgCrownWrap">
                                <a href="javascript:">
                                    <img src="{{ env('BASE_URL') }}{{($home_mayor->profile_image) ? $home_mayor->profile_image : 'no-image.png' }}"
                                        class="mayorImage bg-gray-200 rounded-full w-10 h-10">
                                </a>
                                <img class="mayorCrown" src="{{ url('assets/front_end/assets/images/crown.svg') }}">
                            </span>
                        </div>
                        <div class="mayorNamecityWrap">
                            <span class="mayorName"> {{$home_mayor->name}} </span> is the Mayor of the <span
                                class="mayorCity"> {{$home_mayor->city}} City </span>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
@endsection
