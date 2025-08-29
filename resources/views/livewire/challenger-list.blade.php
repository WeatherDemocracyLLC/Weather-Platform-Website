<div>
    <div class="new_userListWrap">
        <div class="search-result-wrap">
            <div> {{($user->followers) ? $user->followers : 0}} Followers </div></br>
            <form class="form-search" action="#">
                <input type="search" name="search" placeholder="Search...." wire:model="searchTerm">
            </form>
        </div>
    </div>

    <div class="chl-user-list-wrap">
        @if ($user->followers > 0)
            @if ($list)
                @foreach ($list as $item)
                    <div class="chl-user-list openModal" data-user_id="{{$item->id}}">
                        <a href="javascript:" data-toggle="modal" data-target="">
                            @if ($item->profile_image != '')
                                <img src="{{env('BASE_URL')}}{{$item->profile_image}}">
                            @else
                                <img src="{{ env('APP_URL') }}/assets/images/no-image.png">
                            @endif
                            
                            <span> {{$item->name}} </span>
                        </a>
                    </div>						
                @endforeach
            @endif
        @else
            <div class="chl-user-list">
                <span>No data found.</span>
            </div>
        @endif

            {{$list->links()}}
    </div>
</div>
