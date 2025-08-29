@extends('layouts/meterologists')
@section('pagetitle')
    Profile
@stop

@section('content')
<style>
.h2, h2 {
    font-size: 1rem;
}

img#profile_img {
    height: 85px;
    width: 85px;
}

.MayorfollowChatWrap .chat_button {
    color: #fff;
    padding: 10px;
    border-radius: 6px;
    background: none;
    width: 150px;
    border: 1px solid #fff;
    background: linear-gradient(180deg, #FD6759 0%, #FFB556 100%) !important;
}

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

span.username {
    font-weight: 700;
}
.text-gray-700.py-2.px-3.rounded-md.bg-gray-100.h-full.relative.lg\:ml-5.ml-2.lg\:mr-20.dark\:bg-gray-800.dark\:text-gray-100 .comment {
    font-size: 10px;
    margin-bottom: 0px;
    font-style: italic;
}
</style>

<div class="container pro-container m-auto profileContianer">
    <div class="mayorProfilePdiv">
        @if ($notiReq) 
            @if (Auth::user()->profile_status == 1)
                <div class="acceptReq">
                    <span>Respond on freind request.</span>
                    <button class="btn-success reqAccept" data-id="{{$notiReq->id}}" >Accept</button>
                    <button class="btn-danger reqReject" data-id="{{$notiReq->id}}" >Reject</button>
                </div>
            @endif           
            
        @endif
        <div class="mayorProfileBannerWrap">
            <div class="mayorProfilePicWrap">
                <div class="mayorImageCrownWrap">
                    <img  src="{{ env('BASE_URL') }}{{($profile->profile_image != '') ? $profile->profile_image : 'no-image.png'}}"
                        class="mayorImage bg-gray-200 border-4 border-white rounded-full w-full h-full uk-transition-toggle" id="profile_img">
                    <div
                        class="absolute -bottom-3 custom-overly1 flex justify-center pt-4 pb-7 space-x-3 text-2xl text-white uk-transition-slide-bottom-medium">
                        <a href="#" class="hover:text-white">
                            <i class="uil-camera"></i>
                        </a>
                    </div>
                </div>
                <div class="mayorNamePostFollowingWrap">
                    <div class="mayorNameUN">
                        <h2 class="mayorMN"> {{$profile->name}} </h2>
                        {{-- <p class="mayorUN"> @stellajona</p> --}}
                    </div>
                    <div class="mayorPV">
                        <h2 class="mayorPCount"> {{$profile->post_count}} </h2>
                        <p class="mayorPostHead"> Posts </p>
                    </div>
                    <div class="mayorFV">
                        <h2 class="mayorFCount"> {{$profile->following}}</h2>
                        <p class="mayorFollowingHead"> Following </p>
                    </div>
                </div>

                <div class="MayorfollowChatWrap font-semibold space-x-3 text-center text-sm my-2">
                    @livewire('metrologist-follow-unfollow', ['profile' => $profile])
                </div>
            </div>
        </div>
        
        <div class="profTabProfContentWrap">
            <div class="profileTabSectionButton">
                <button class="tablink activePTab" onclick="ouProfileTab(event,'oupHome')">Posts</button>
                {{-- <button class="tablink" onclick="ouProfileTab(event,'oupPosts')">Posts</button> --}}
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
                            <span> {{$profile->name}} </span>
                        </li>
                        <li>
                            <img src="{{ url('assets/front_end/assets/images/mailicon.svg') }}" class="">
                            <span> {{$profile->email}} </span>
                        </li>
                        <li>
                            <img src="{{ url('assets/front_end/assets/images/locationicon.svg') }}" class="">
                            <span> {{$profile->city}} </span>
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
                                <span class="block capitalize font-semibold dark:text-gray-100"> {{$post_list->user->name}} </span>
                            </div>
                        </div>

                        <div>
                            <div id="demo{{$j}}" class="carousel slide" data-ride="carousel">
                                <div class="description">
                                    <p>{{$post_list->description}}</p>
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

                            @livewire('comments',['posts' => $post_list])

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
    
            <div id="oupPhotos" class="otherUserProfie" style="display:none">
                <div class="profileGalleryWrap">
                    <?php 
                        $i = 0;
                    ?>

                    @if (!empty($posts))
                        @foreach ($posts['post'] as $image)

                            @if ((pathinfo($image, PATHINFO_EXTENSION) == 'mp4'))
                                <video width="250" height="250" controls>
                                    <source src="{{ env('BASE_URL') }}{{$image}}" type="video/mp4">
                                </video>
                            @else
                                <img class="post-pics" src="{{ env('BASE_URL') }}{{$image}}" alt="" />
                            @endif                
                            <?php $i++; ?>
                        @endforeach
                    @else
                        <span style="text-align: center">No data found.</span>
                    @endif
                   
                </div> 
            </div>

            <div id="oupMayor" class="otherUserProfie" style="display:none">
                <div class="profileMayorWrap">
                    @if ($mayor->count() > 0)
                    @foreach ($mayor as $item)
                    <div class="mayorList">
                        <div class="tabMayorIcon">
                            <img src="assets/images/crown.svg" class="">
                        </div>
                        <div class="tabCityDurationWrap">
                            <div class="tabCity"> 25 April 2021 - 24 May 2021 </div>
                            <div class="tabDuration"> Madison </div>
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

    <!-- Middle Section End -->

</div>
@endsection