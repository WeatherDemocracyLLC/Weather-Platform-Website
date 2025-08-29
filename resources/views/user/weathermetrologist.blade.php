@extends('layouts/user_front')
@section('pagetitle')
    My Weather Vote
@stop
@section('content')
<style>
input.followButton.requested {
    background-color: #80808069 !important;
}
</style>
    <div class="container m-auto">

        <h1 class="lg:text-2xl text-lg font-extrabold leading-none text-gray-900 tracking-tight mb-5"> Weather Meteorologist List
        </h1>

        <div class="lg:flex justify-center lg:space-x-10 lg:space-y-0 space-y-5">

            <div class="space-y-5 flex-shrink-0 lg:w-7/12">

                <div class="mayorListwrap">

                    {{-- <form class="form-search" action="#"> --}}
                        @livewire('search')
                        {{-- <button type="submit" class="locationD"><img class="mtlSearch"
                                src="{{env('APP_URL')}}/assets/images/search.svg"></button> --}}
                    {{-- </form> --}}

                    
                    
                </div>
            </div>

            <!-- Middle Section End -->

            <!-- Right Sidebar Start -->

            <div class="lg:w-5/12">

                <div class="bg-white shadow-md rounded-md overflow-hidden">

                    <div
                        class="bg-gray-50 dark:bg-gray-800 border-b border-gray-100 flex items-baseline justify-between py-4 px-6 dark:border-gray-800">
                        <h2 class="font-semibold text-lg">Users List</h2>
                        <a href="{{url('user/user-list')}}"> See All</a>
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

            <!-- Right Sidebar End -->
        </div>
    </div>
@endsection
