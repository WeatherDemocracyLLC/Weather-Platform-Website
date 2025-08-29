<div>
    {{-- Do your work, then step back. --}}
    <form class="form-search" action="#">
        <input type="search" name="search" placeholder="Search...." wire:model="searchTerm">
    </form>

    @if (isset($mayor))
        @foreach ($mayor as $item)
            @if ($item)
            <div class="allmayorListing">
                <div class="mayorProfileWrap">
                    <a href="">
                        @if ($item->mayor->profile_image != '')
                        <img class="" src="{{ env('BASE_URL') }}{{$item->mayor->profile_image }}">
                        @else
                        <img class="" src="{{ env('APP_URL') }}/assets/images/no-image.png">
                        @endif
                    </a>
                    <img class="mayorCrown" src="{{env('APP_URL')}}/assets/images/crown.svg">
                </div>
                <div class="mayorData">
                    <div class="mayorNUNWrap">
                        <h5> {{$item->mayor->name}} </h5>
                        <div class="unlcWrap">
                            <div class="mUN">{{$item->mayor->email }}</div>
                            <div class="locSpanWrap"> <img src="{{env('APP_URL')}}/assets/images/location.svg"> <span
                                    class="locSpan"> {{$item->mayor->city }} </span> </div>
                            {{-- <div class="CaldSpanWrap"> <img src="assets/images/calender.svg"> <span class="CaldSpan"> June
                                </span> </div> --}}
                        </div>
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" aria-valuenow="{{$item->vote_accuracy}}" aria-valuemin="0"
                                aria-valuemax="100" style="width:{{$item->vote_accuracymonth_year}}%">
                            </div>
                        </div>
                        <div class="progressValue">
                            {{$item->vote_accuracy}}%
                        </div>
                    </div>
                </div>
            </div>
            @endif        
        @endforeach
    @endif
    
</div>