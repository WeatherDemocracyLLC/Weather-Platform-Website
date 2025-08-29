@extends('layouts/user_front')
@section('pagetitle')
Profile
@stop
<style>
    img.post-pics {
        height: 250px;
        width: 300px;
    }

    .commentFileChatSbtWrap {
        display: flex;
        justify-content: space-between;
        padding: 0 20px;
        margin-top: 20px;
    }

    .description {
        margin-left: 10px;
        font-weight: 400;
    }


    /* image profile */

    .profilePdiv {
        grid-column-gap: 0px !important;
        align-items: center !important;
    }

    .bg-gradient-to-tr.from-yellow-600.to-pink-600.p-1.rounded-full.m-0\.5.mr-2.w-56.h-56.relative.overflow-hidden.uk-transition-toggle {
        width: 160px;
        height: 160px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-left: 40px;
    }


    img.bg-gray-200.border-4.border-white.rounded-full.w-full.h-full.dark\:border-gray-900 {
        width: 150px;
        height: 150px;
        border-radius: 50%;
    }

    .carousel-item video {
        width: 100%;
        height: 450px;
    }

/* ------------------- */

    .userName {
        font-size: 15px;
    }

    .p-2.rounded-full.text-black {
        display: flex;
        gap: 6px;
        align-items: flex-start;
    }

    .text-gray-700.py-2.px-3.rounded-md.bg-gray-100.h-full.relative.lg\:ml-5.ml-2.lg\:mr-20.dark\:bg-gray-800.dark\:text-gray-100 .comment {
        font-size: 11px;
        margin-bottom: 0px;
    }

    .text-gray-700.py-2.px-3.rounded-md.bg-gray-100.h-full.relative.lg\:ml-5.ml-2.lg\:mr-20.dark\:bg-gray-800.dark\:text-gray-100 .leading-6 {
        font-size: 14px;
        margin-bottom: 10px;
    }


    .text-gray-700.py-2.px-3.rounded-md.bg-gray-100.h-full.relative.lg\:ml-5.ml-2.lg\:mr-20.dark\:bg-gray-800.dark\:text-gray-100 .leading-6 {
    font-size: 14px;
    margin-bottom: 1px;
}

.userName {
    font-size: 15px !important;
}
.text-gray-700.py-2.px-3.rounded-md.bg-gray-100.h-full.relative.lg\:ml-5.ml-2.lg\:mr-20.dark\:bg-gray-800.dark\:text-gray-100 .comment {
    font-size: 10px;
    margin-bottom: 0px;
    font-style: italic;
}

.profileGalleryWrap img {
    width: 250px;
    height: 250px;
    object-fit: cover;
}
.profileGalleryWrap video {
    width: 250px;
    height: 250px;
    object-fit: cover;
}
</style>
@section('content')
<div class="container pro-container m-auto profileContianer">
    <div class="profilePdiv">
        <div>
            <div class="bg-gradient-to-tr from-yellow-600 to-pink-600 p-1 rounded-full m-0.5 mr-2  w-56 h-56 relative overflow-hidden uk-transition-toggle">
                <img src="{{ env('BASE_URL') }}{{$user->profile_image}}" class="bg-gray-200 border-4 border-white rounded-full w-full h-full dark:border-gray-900">

                {{-- <div class="absolute -bottom-3 custom-overly1 flex justify-center pt-4 pb-7 space-x-3 text-2xl text-white uk-transition-slide-bottom-medium w-full">
                    <a href="#" class="hover:text-white">
                        <i class="uil-camera"></i>
                    </a>
                </div> --}}
            </div>
        </div>

        <div class="profileHeaderPDiv">
            <h2 class="profileUserName">{{$user->name}}</h2>
            {{-- <p class="user_name"> @stellajona</p>
            <p class="lg:text-left mb-2 text-center  dark:text-gray-100"> Nam liber tempor cum soluta nobis eleifend
                option congue nihil imperdiet
                doming id quod mazim placerat facer possim assum</p>

            <div class="flex font-semibold mb-3 space-x-2  dark:text-gray-10">
                <a href="#">Travailing</a> , <a href="#">Sports</a> , <a href="#">Movies</a>
            </div> --}}

            <div class="fllwPostWrapper">
                <div class="postValTxtWrap"> {{$user->post_count}} <strong class="postTxt">Posts</strong></div>
                <div class="postValTxtWrap"> {{$user->followers}} <strong class="postTxt">Followers</strong></div>
                <div class="postValTxtWrap"> {{$user->following}} <strong class="postTxt">Following</strong></div>
            </div>
        </div>
    </div>

    <div class="profTabProfContentWrap">
        <div class="profileTabSectionButton">
            <button class="tablink activePTab" onclick="ouProfileTab(event,'oupHome')">Home</button>
            <button class="tablink" onclick="ouProfileTab(event,'oupPosts')">Posts</button>
            <button class="tablink" onclick="ouProfileTab(event,'oupPhotos')">Photos</button>
            <button class="tablink" onclick="ouProfileTab(event,'oupMayor')">Mayor</button>
            <button class="tablink" onclick="ouProfileTab(event,'oupAbout')">About</button>
        </div>
    </div>

    <div class="ProfileContentWrapper">
        <div id="oupHome" class="otherUserProfie">

            <div class="profileHomeWrap">
                <ul>
                    <li>
                        <img src="{{ url('assets/front_end/assets/images/usericon.svg') }}" class="">
                        <span>{{ucfirst($user->name)}}</span>
                    </li>
                    <li>
                        <img src="{{ url('assets/front_end/assets/images/mailicon.svg') }}" class="">
                        <span>{{$user->email}}</span>
                    </li>
                    <li>
                        <img src="{{ url('assets/front_end/assets/images/locationicon.svg') }}" class="">
                        <span> {{ucfirst($user->city)}} </span>
                    </li>
                    <li>
                            @php
                                $ip = request()->ip();
                                $geoip = geoip($ip);
                                $timezone = $geoip->timezone;
                            @endphp
                            <img src="{{ url('assets/front_end/assets/images/lastactivityicon.svg') }}" class="">
                            <span> Last active {{ $user->last_seen->setTimezone($timezone)->format('d M Y h.i.s A') }} </span>
                        </li>
                </ul>
            </div>
            <?php $j = 1; ?>
            @if (!empty($post))
                @foreach ($post as $post_list)
                    <div class="bg-white shadow rounded-md dark:bg-gray-900 -mx-2 lg:mx-0">
                        <div class="flex justify-between items-center px-4 py-3">
                            <div class="flex flex-1 items-center space-x-4">
                                <a href="#">
                                    <div class="bg-gradient-to-tr from-yellow-600 to-pink-600 p-0.5 rounded-full">
                                        @if ($post_list->user->profile_image != '')
                                        <img src="{{env('BASE_URL')}}{{$post_list->user->profile_image}}" class="bg-gray-200 border border-white rounded-full w-8 h-8">
                                        @else
                                        <img src="{{env('APP_URL')}}/assets/images/no-image.png" class="bg-gray-200 border border-white rounded-full w-8 h-8">
                                        @endif

                                    </div>
                                </a>
                                <span class="block capitalize font-semibold dark:text-gray-100"> {{$post_list->user->name}}
                                </span>
                            </div>
                        </div>

                        <div>
                            <div id="demo{{$j}}" class="carousel slide" data-ride="carousel">
                                <div class="description">
                                    @php
                                        $text = $post_list->description;
                                        $pattern = '/(https:\/\/[^\s]+)/';
                                        $replacement = '<a href="$1" target="_blank">$1</a>';
                                        $processedText = preg_replace($pattern, $replacement, $text);
                                    @endphp
                                    <p> {!! $processedText !!}</p>
                                </div>
                                <div class="carousel-inner">
                                    <?php $i = 1; ?>
                                        @if (!empty($post_list->post))
                                            @foreach ($post_list->post as $image)
                                                <div class="carousel-item {{ ($i==1) ? 'active' : ''}}">
                                                    <a href="{{ env('BASE_URL') }}{{$image}}">
                                                        <img src="{{ env('BASE_URL') }}{{$image}}" alt="" class="timeline_pic">
                                                    </a>
                                                </div>
                                                <?php $i++; ?>
                                            @endforeach
                                        @elseif($post_list->post_video)
                                            <div class="carousel-item {{ ($i==1) ? 'active' : ''}}">
                                                <video width="320" height="240" controls >
                                                    <source src="{{ env('BASE_URL') }}{{$post_list->post_video}}" type="video/mp4">
                                                </video>
                                            </div>
                                        @endif                                       
                                </div>

                                <a class="carousel-control-prev" href="#demo{{$j}}" data-slide="prev">
                                    <span class="carousel-control-prev-icon"></span>
                                </a>
                                <a class="carousel-control-next" href="#demo{{$j}}" data-slide="next">
                                    <span class="carousel-control-next-icon"></span>
                                </a>
                            </div>
                        </div>

                        <div class="py-3 px-4 space-y-3">
                            @livewire('like',['post' => $post_list])

                            @livewire('comments',['posts' => $post_list, 'tz' => $tz])

                        </div>
                    </div>
                    <?php $j++; ?>
                @endforeach
            @else
            <div class="bg-white shadow rounded-md dark:bg-gray-900 -mx-2 lg:mx-0 no-data" style="text-align: center">
                No data found.
            </div>
            @endif
        </div>

        <div id="oupPosts" class="otherUserProfie" style="display: none;">
            @livewire('post')
        </div>

        <div id="oupPhotos" class="otherUserProfie" style="display:none">
            @livewire('show-posts')
        </div>

        <div id="oupMayor" class="otherUserProfie" style="display:none">
            <div class="profileMayorWrap">
                @if ($mayor->count() > 0)
                    @foreach ($mayor as $item)
                        <div class="mayorList">
                            <div class="tabMayorIcon">
                                <img src="{{ env('APP_URL') }}assets/images/crown.svg" class="">
                            </div>

                            <div class="tabCityDurationWrap">
                                <div class="tabCity"> {{$item->month_year}} </div>
                                <div class="tabDuration"> {{$user->city}} </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="tabMayorIcon" style="text-align: center">
                        No data found.
                    </div>
                @endif
            </div>
        </div>

        <div id="oupAbout" class="otherUserProfie" style="display:none">
            <div class="profileAboutWrap">
                <h3> About </h3>
                <div class="profileHomeWrap">
                    <ul>
                        <li>
                            <img src="{{ url('assets/front_end/assets/images/usericon.svg') }}" class="">
                            <span>{{ucfirst($user->name)}}</span>
                        </li>
                        <li>
                            <img src="{{ url('assets/front_end/assets/images/mailicon.svg') }}" class="">
                            <span>{{$user->email}}</span>
                        </li>
                        <li>
                            <img src="{{ url('assets/front_end/assets/images/locationicon.svg') }}" class="">
                            <span> {{ucfirst($user->city)}} </span>
                        </li>
                        <li>
                            @php
                                $ip = request()->ip();
                                $geoip = geoip($ip);
                                $timezone = $geoip->timezone;
                            @endphp
                            <img src="{{ url('assets/front_end/assets/images/lastactivityicon.svg') }}" class="">
                            <span> Last active {{ $user->last_seen->setTimezone($timezone)->format('d M Y h.i.s A') }} </span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection