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

        <h1 class="lg:text-2xl text-lg font-extrabold leading-none text-gray-900 tracking-tight mb-5"> Top 5 Meteorologist
        </h1>

        <div class="justify-center lg:space-x-10 lg:space-y-0 space-y-5">

            <div class="space-y-5 flex-shrink-0 lg:w-7/12">
                @if ($metrologistList)
                    @foreach ($metrologistList as $item)
                        <div class="mayorListwrap">
                            <div class="allmayorListing">
                                <div class="mayorProfileWrap">
                                    <a href="{{ url('/user/metrologist-profile')}}/{{$item->id}}">
                                        @if ($item->profile_image != '')
                                            <img class="" src="{{ env('BASE_URL') }}{{$item->profile_image }}">
                                        @else
                                            <img class="" src="{{ env('APP_URL') }}/assets/images/no-image.png">
                                        @endif
                                    </a>
                                </div>
                                <div class="mayorData">
                                    <div class="mayorNUNWrap">
                                        <a href="{{ url('/user/metrologist-profile')}}/{{$item->id}}">
                                            <h5> {{$item->name}} </h5>
                                        </a>
                                            <div class="unlcWrap">
                                                <div class="mUN"> {{ $item->email }}</div>
                                                <div class="locSpanWrap"> <img src="{{env('APP_URL')}}/assets/images/location.svg"> <span
                                                        class="locSpan"> {{$item->city }} </span> </div>
                                                <div class="locSpanWrap"> <i class="fa fa-calendar" aria-hidden="true"></i><span
                                                        class="locSpan"> {{$item->month }} </span> </div>
                                            </div>
                                            <div class="progress">
                                                <div class="progress-bar" role="progressbar" aria-valuenow="{{floor($item->percentage)}}" aria-valuemin="0"
                                                    aria-valuemax="100" style="width:{{floor($item->percentage)}}%">
                                                </div>
                                            </div>
                                            <div class="progressValue">
                                                {{floor($item->percentage)}}%
                                            </div>             
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="mayorListwrap">
                        Meteorologist not found.
                    </div>
                @endif
                
            </div>
        </div>
    </div>
@endsection
