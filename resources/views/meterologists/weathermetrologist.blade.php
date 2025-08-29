@extends('layouts/meterologists')
@section('pagetitle')
    My Weather Vote
@stop
@section('content')
<style>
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

        <h1 class="lg:text-2xl text-lg font-extrabold leading-none text-gray-900 tracking-tight mb-5"> Weather Meteorologist List
        </h1>

        <div class="lg:flex justify-center lg:space-x-10 lg:space-y-0 space-y-5">

            <div class="space-y-5 flex-shrink-0 lg:w-7/12">

                <div class="mayorListwrap">
                    @livewire('search')
                </div>
            </div>

            <!-- Middle Section End -->

            <!-- Right Sidebar Start -->

            <div class="lg:w-5/12">

            <div class="bg-white shadow-md rounded-md overflow-hidden">
                    <div
                        class="bg-gray-50 dark:bg-gray-800 border-b border-gray-100 flex items-baseline justify-between py-4 px-6 dark:border-gray-800">
                        <h2 class="font-semibold text-lg">User Voter List</h2>
                        <a href="#"> See All</a>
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
