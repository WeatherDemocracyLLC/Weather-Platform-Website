<div>
    {{-- Do your work, then step back. --}}
    <form class="form-search" action="#">
        <input type="search" name="search" placeholder="Search...." wire:model="searchTerm">
    </form>

    @foreach ($metrologistList as $item)
    <div class="allmayorListing">
        <div class="mayorProfileWrap">
            <a href="{{url('meterologists/user-profile')}}/{{$item->id}}">
                @if ($item->profile_image != '')
                <img class="" src="{{ env('BASE_URL') }}{{$item->profile_image }}">
                @else
                <img class="" src="{{ env('APP_URL') }}/assets/images/no-image.png">
                @endif
            </a>
            {{-- <img class="mayorCrown" src="{{env('APP_URL')}}/assets/images/crown.svg"> --}}
        </div>
        <div class="mayorData">
            <div class="mayorNUNWrap">
                @if (Auth::user()->user_type == 3)
                    <a href="{{url('meterologists/user-profile')}}/{{$item->id}}">
                        <h5> {{$item->name}} </h5>
                    </a>
                @else
                    <a href="{{url('user/user-profile')}}/{{$item->id}}">
                        <h5> {{$item->name}} </h5>
                    </a>
                @endif
               
                <div class="unlcWrap">
                    <div class="locSpanWrap"> 
                        <div class="mUN"> {{ $item->email }}</div>
                        <img src="{{env('APP_URL')}}/assets/images/location.svg"> 
                        <span class="locSpan"> {{$item->city}} </span> 
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach

    {{$metrologistList->links()}}
</div>