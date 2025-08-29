@extends('layouts/meterologists')
@section('pagetitle')
    Dashboard
@stop
@section('content')
<style>
.voteSubmit {
    color: #fff;
    background: linear-gradient(180deg, #FD6759 0%, #FFB556 100%) !important;
    padding: 10px 0;
    border-radius: 50px;
    width: 40%;
    font-size: 20px;
}

a.user_vote {
    color: #67666b !important;
    text-decoration: inherit;
}

.followButton.following {
    background: linear-gradient(180deg, #FD6759 0%, #FFB556 100%) !important;
    color: #fff !important;
}
</style>
    <div class="container m-auto">
        <h1 class="lg:text-2xl text-lg font-extrabold leading-none text-gray-900 tracking-tight mb-5"> Feed </h1>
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
                            <span class="block capitalize font-semibold dark:text-gray-100"> {{$user->name}} </span>
                        </div>
                    </div>

                    <div class="midboxWrapper" id="weathertemp">
  
                    </div>



                    <div class="voteWrap">
                        <div class="voteWeatherHeader"> Vote for Weather </div>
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
                                    <div class="seeall">
                                        See all
                                    </div>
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
                                        You can only vote for {{$user->city}} city.
                                    </div>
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
                        <h2 class="font-semibold text-lg">User List</h2>
                        <a href="{{url('meterologists/user-list')}}"> See All</a>
                    </div>

                    <div
                        class="divide-gray-300 divide-gray-50 divide-opacity-50 divide-y px-4 dark:divide-gray-800 dark:text-gray-100">
                        @foreach ($userlist as $key => $value)
                            <div class="flex items-center justify-between py-3">
                                <div class="flex flex-1 items-center space-x-4">
                                    <a href="javascript:">
                                        <img src="{{ env('BASE_URL') }}{{($value->profile_image) ? $value->profile_image : 'no-image.png' }}"
                                            class="bg-gray-200 rounded-full w-10 h-10">
                                    </a>
                                    <div class="flex flex-col">
                                        <a class="user_vote" href="javascript:">
                                            <span class="block capitalize font-semibold">{{ $value->name }} </span>
                                            <span class="block capitalize text-sm"> {{ $value->city }}</span>
                                        </a>
                                    </div>
                                </div>

                                @livewire('users-follow-unfollow', ['userlist' => $value])
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Sidebar End -->

        </div>

    </div>
@endsection
