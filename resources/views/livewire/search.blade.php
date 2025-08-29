<style>
.mayorListwrap a img {
    width: 70px;
    height: 57px;
    border-radius: 65%;
    object-fit: cover;
}
</style>
<div>
    {{-- Do your work, then step back. --}}
    <form class="form-search" action="#">
        <input type="search" name="search" placeholder="Search...." wire:model="searchTerm">
    </form>

    @foreach ($metrologistList as $item)
    <div class="allmayorListing">
        <div class="mayorProfileWrap">
            <!-- <a href="{{ url('/user/metrologist-profile')}}/{{$item->id}}"> -->
                @if (Auth::user()->user_type == 3)
                    <a href="{{url('meterologists/metrologist-profile')}}/{{$item->id}}">
                        
                @else
                    <a href="{{url('user/metrologist-profile')}}/{{$item->id}}">
                        
                @endif
                @if ($item->profile_image != '')
                    <img class="" src="{{ env('BASE_URL') }}{{$item->profile_image }}">
                @else
                    <img class="" src="{{ env('APP_URL') }}/assets/images/no-image.png">
                @endif
            </a>
        </div>
        <div class="mayorData">
            <div class="mayorNUNWrap">
                <!-- <a href="{{ url('/user/metrologist-profile')}}/{{$item->id}}"> -->
                    @if (Auth::user()->user_type == 3)
                    <a href="{{url('meterologists/metrologist-profile')}}/{{$item->id}}">
                        
                @else
                    <a href="{{url('user/metrologist-profile')}}/{{$item->id}}">
                        
                @endif
                    <h5> {{$item->name}} </h5>
                </a>
                    <div class="unlcWrap">
                        <div class="mUN"> {{ $item->email }}</div>
                        <div class="locSpanWrap"> <img src="{{env('APP_URL')}}/assets/images/location.svg"> <span
                                class="locSpan"> {{$item->city }} </span> </div>
                    </div>
                    {{-- <div class="progress">
                        <div class="progress-bar" role="progressbar" aria-valuenow="70" aria-valuemin="0"
                            aria-valuemax="100" style="width:70%">
                        </div>
                    </div> --}}
                    {{-- <div class="progressValue">
                        70%
                    </div> --}}                
            </div>
        </div>
    </div>
    @endforeach

    {{$metrologistList->links()}}
</div>