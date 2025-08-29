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
.acceptReq {
    margin-bottom: 5px;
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
        <div class="mayorProfileBannerWrapUser">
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
                        <p class="mayorUN"> {{$profile->email}}</p>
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
                    @livewire('user-follow-unfollew', ['user' => $user,'profile' => $profile])
                </div>
            </div>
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
</div>
@endsection