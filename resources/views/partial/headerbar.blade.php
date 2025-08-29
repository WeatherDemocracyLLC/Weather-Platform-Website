<div class="main_content">
    <!-- Top Header Start -->
    <header>
        <div class="header_inner">
            <div class="left-side">
                <!-- Logo -->
                <div id="logo" class=" uk-hidden@s">
                    <a href="#">
                        <img src="{{ url('assets/front_end/assets/images/logo-mobile.png') }}" alt="">
                        <img src="{{ url('assets/front_end/assets/images/logo-mobile-light.png') }}"
                            class="logo_inverse">
                    </a>
                </div>

                <div class="triger" uk-toggle="target: #wrapper ; cls: sidebar-active">
                    <i class="uil-bars"></i>
                </div>

                <!-- <div class="header_search">
                    <input type="text" placeholder="Search..">
                    <div class="icon-search">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div> -->

            </div>
            <div class="right-side lg:pr-4">
                <!-- upload -->
                    <!-- <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalForm">
                        Add Post
                    </button> -->
                    
                    <!-- Modal -->
                    <div wire:ignore.self class="modal fade" id="modalForm" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Save Post</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div>
                                        <form action="{{url('user/create_post_web')}}" method="post" enctype="multipart/form-data" id="post_form">
                                            @csrf
                                            <div class="customPostWrap">
                                                <img src="{{ env('BASE_URL') }}{{($user->profile_image) ? $user->profile_image : 'no-image.png' }}" class="bg-gray-200 rounded-full w-10 h-10">
                                                <div class="input-group">
                                                    <input type="text" placeholder="Write your content.." class="shadow-none bg-gray-100" name="description" id="description">
                                                </div>
                                            </div>
                                            <span class="text-danger">
                                                <strong class="description"></strong>
                                            </span>
                                            <div class="custom_atyp_wrapper">
                                                <div class="customAddPostTitleWrap">
                                                    Add to your post
                                                </div>
                                                <div class="actionUpladWrapper">
                                                    <div class="customShowUpload">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-image"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                                                        <span> Photo </span>
                                                    </div>
                                                    <div class="input-group customOpctUpload">
                                                        <input type='file' name='post_image[]' id='file' class='form-control' multiple>
                                                    </div>
                                                </div>
                                            </div>
                                            <span class="text-danger">
                                                <strong class="post_image"></strong>
                                            </span>
                                            <div class="customPostBtnWrapper">
                                                <button class="uk-button uk-button-primary modalPostButton" type="submit">Post</button>
                                            </div>
                                        </form>      
                                    </div>
                                </div>            
                            </div>
                        </div>
                    </div>
                <!-- Notification -->

                <a href="#" class="header-links-item">
                    <span class="badge">{{$unread_noti_count}}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                </a>

                {{-- <div uk-drop="mode: click;offset: 4" class="header_dropdown">
                    <h4
                        class="-mt-5 -mx-5 bg-gradient-to-t from-gray-100 to-gray-50 border-b font-bold px-6 py-3">
                        Notification </h4>
                    <ul class="dropdown_scrollbar" data-simplebar>
                        <li>
                            <a href="#">
                                <div class="drop_avatar"> <img
                                        src="{{ url('assets/front_end/assets/images/avatars/avatar-1.jpg') }}"
                                        alt="">
                                </div>
                                <div class="drop_content">
                                    <p> <strong>Adrian Mohani</strong> Lorem ipsum dolor cursus
                                        <span class="text-link"> Adipiscing massa convallis </span>
                                    </p>
                                    <span class="time-ago"> 2 hours ago </span>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <div class="drop_avatar"> <img
                                        src="{{ url('assets/front_end/assets/images/avatars/avatar-2.jpg') }}"
                                        alt="">
                                </div>
                                <div class="drop_content">
                                    <p>
                                        <strong>Stella Johnson</strong> Nonummy nibh euismod
                                        <span class="text-link"> Imperdiet doming </span>
                                    </p>
                                    <span class="time-ago"> 9 hours ago </span>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <div class="drop_avatar"> <img
                                        src="{{ url('assets/front_end/assets/images/avatars/avatar-3.jpg') }}"
                                        alt="">
                                </div>
                                <div class="drop_content">
                                    <p>
                                        <strong>Alex Dolgove</strong> Lorem ipsum dolor cursus
                                        <span class="text-link"> Adipiscing massa convallis </span>
                                    </p>
                                    <span class="time-ago"> 12 hours ago </span>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <div class="drop_avatar"> <img
                                        src="{{ url('assets/front_end/assets/images/avatars/avatar-1.jpg') }}"
                                        alt="">
                                </div>
                                <div class="drop_content">
                                    <p>
                                        <strong>Stella Johnson</strong> Nonummy nibh euismod
                                        <span class="text-link"> Imperdiet doming </span>
                                    </p>
                                    <span class="time-ago"> Yesterday </span>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <div class="drop_avatar"> <img
                                        src="{{ url('assets/front_end/assets/images/avatars/avatar-3.jpg') }}"
                                        alt="">
                                </div>
                                <div class="drop_content">
                                    <p>
                                        <strong>Alex Dolgove</strong> Lorem ipsum dolor cursus
                                        <span class="text-link"> Adipiscing massa convallis </span>
                                    </p>
                                    <span class="time-ago"> 12 hours ago </span>
                                </div>
                            </a>
                        </li>
                    </ul>
                    <a href="#" class="see-all">See all</a>
                </div> --}}

                <div uk-drop="mode: click;offset: 4" class="header_dropdown">
                    <h4
                        class="-mt-5 -mx-5 bg-gradient-to-t from-gray-100 to-gray-50 border-b font-bold px-6 py-3">
                        Notification </h4>
                    <ul class="dropdown_scrollbar" data-simplebar>
                        {{-- {{$noti}} --}}
                        @foreach ($noti as $item)
                        <li data-postid="">
                            <a href="#">
                                {{-- <div class="drop_avatar"> <img
                                        src="{{ url('assets/front_end/assets/images/avatars/avatar-1.jpg') }}"
                                        alt="">
                                </div> --}}
                                <div class="drop_content">
                                    <p>{{$item->message}}
                                        {{-- <span class="text-link"> Adipiscing massa convallis </span> --}}
                                    </p>
                                    {{-- <span class="time-ago"> 2 hours ago </span> --}}
                                </div>
                            </a>
                        </li>                                    
                        @endforeach
                    </ul>
                    {{-- <a href="#" class="see-all">See all</a> --}}
                </div>

                <a href="#">
                    <img src="{{ env('BASE_URL') }}{{($user->profile_image) ? $user->profile_image : 'no-image.png' }}"
                        class="header-avatar" alt="">
                </a>
                <div uk-drop="mode: click;offset:9" class="header_dropdown profile_dropdown border-t">
                    <ul>
                        <li><a href="{{ url('user/profile') }}"> My Profile </a> </li>
                        <li><a href="{{ route('userLogout') }}"> Log Out</a></li>
                    </ul>
                </div>

            </div>
        </div>
    </header>
