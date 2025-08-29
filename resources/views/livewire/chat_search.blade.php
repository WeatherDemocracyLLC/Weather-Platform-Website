
<div>
    {{-- The whole world belongs to you --}}
    <div class="fullChatWrapper">
        <div class="lChatSearch">
            <input type="text" placeholder="Search..."  wire:model="searchTerm">
            <i class="icon-material-outline-search"></i>
        </div>
        <div class="userChatListWrap">

            @foreach ($users_list as $userlist)
            <div class="user" id="{{ $userlist->id }}">
                <div class="userImg"> <img src="{{env('BASE_URL')}}{{($userlist->profile_image) ? $userlist->profile_image : 'no-image.png' }}"> </div>
                <div class="userNameMsgWrap">
                    <div class="userNameTimeWrap">
                        <div class="userName"> {{ $userlist->name }} </div>
                        {{-- {{$userlist->last_message->message}} --}}
                        
                        {{-- <div class="userTime"> 01:10PM </div> --}}
                    </div>
                    <div class="userMsg">
                        @php 
                            $value1 = App\Message::where(['from' => Auth::id(),'to' => $userlist->id])->orderBy('id','DESC')->first();
                            $value2 = App\Message::where(['to' => Auth::id(), 'from' => $userlist->id])->orderBy('id','DESC')->first();
                            
                            if($value1 > $value2){
                                $lastMsg = $value1->message;
                                $type = $value1->message_type;
                            }
                            
                            if($value2 > $value1){
                                $lastMsg = $value2->message;
                                $type = $value2->message_type;
                            }
                        @endphp
                        
                        @if (isset($lastMsg))
                            @if ($type == 1)
                                {{$lastMsg}}                                
                            @else
                            
                                <img src=" {{ env('BASE_URL') }}{{$lastMsg}}" style="height: 35px; width: 35px;">
                            @endif
                        @else
                        
                        @endif
                    </div>
                </div>
            </div>
            @endforeach

        </div>
    </div>
</div>
