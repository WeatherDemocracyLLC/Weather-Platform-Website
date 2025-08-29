 <link href="https://kit-pro.fontawesome.com/releases/v5.15.3/css/pro.min.css" rel="stylesheet">
 <style>
    .attachWrap {
        position: relative;
    }

    .attachWrap .chatUplFile {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        opacity: 0;
        height: 100%;
    }

    img#blah {
        width: 200px;
        height: 200px;
    }

    div#chat-back {
        background: beige;
    }

    .custompostscroll {
        height: 200px;
        overflow-y: scroll;
    }

    img.cvr {
        width: 40px;
        height: 40px;
        border-radius: 50%;
    }

    span.ddtt {
        font-size: x-small;
        font-style: italic;
        color: grey;
    }

span.pending {
    display: inline-block;
    font-weight: 700;
    height: 19px;
    width: 19px;
    line-height: 19px;
    text-align: center;
    color: #fff;
    font-size: 11px;
    background: rgba(13, 69, 113, 1);
    border-radius: 50%;
    position: relative;
    margin: 0 0 0 -4px;
    top: -2px;
}
 </style>
 <div class="rChatHeaderWrap">
     <div class="rightChatUserWrap">
         <div class="ruserImg">
             @if ($userdetails->profile_image)
                 <img src="{{ env('BASE_URL') }}/{{ $userdetails->profile_image }}">
             @else
                 <img src="{{ env('BASE_URL') }}/no-image.png">
             @endif
             
         </div>
         <div class="rUserNameOnlineWrap">
             <div class="rUserName"> {{ $userdetails->name }} </div>
            
                @if(date("Y-m-d", strtotime($userdetails->last_seen)) == date("Y-m-d", strtotime(now())))
                    <span class="onlineColor"> </span><div class="rUserOnline">Online</div>
                @else
                    <span class="text-secondary">Offline</span>
                @endif
         </div>
     </div>
 </div>

 <div class="converWrapper">
     @foreach ($messages as $message)
         @if ($message->from == Auth::id())
             <div class="converRight">
                 @if (Auth::user()->profile_image)
                     <div class="converImg"> <img src="{{ env('BASE_URL') }}{{ Auth::user()->profile_image }}"> </div>
                 @else
                     <img class="cvr" src="{{ env('BASE_URL') }}/no-image.png">
                 @endif

                 @if ($message->message_type == 1)
                     <div class="converMsgBox"> {{ $message->message }} <span class="ddtt">{{ $message->created_at->setTimezone($timezone)->format('Y-m-d H:i') }}</span></div>
                 @else
                     <div class="converMsgBox"><a class="imageBox" data-fancybox="imageBox_{{$message->id}}" data-src="{{ env('BASE_URL') }}{{ $message->message }}"><img src="{{ env('BASE_URL') }}{{ $message->message }}"></a><span class="ddtt">{{ $message->created_at->setTimezone($timezone)->format('Y-m-d H:i:s') }}</span></div>
                 @endif

             </div>
         @else
             <div class="converLeft">

                 @if ($userdetails->profile_image)
                     <div class="converImg"> <img src="{{ env('BASE_URL') }}{{ $userdetails->profile_image }}"> </div>
                 @else
                     <img class="cvr" src="{{ env('BASE_URL') }}/no-image.png">
                 @endif
                 @if ($message->message_type == 1)
                     <div class="converMsgBox"> {{ $message->message }} <span class="ddtt">{{ $message->created_at->setTimezone($timezone)->format('Y-m-d H:i') }}</span></div>
                 @else
                     <div class="converMsgBox"><a class="imageBox" data-fancybox="imageBox_{{$message->id}}" data-src="{{ env('BASE_URL') }}{{ $message->message }}"> <img src="{{ env('BASE_URL') }}{{ $message->message }}"></a><span class="ddtt">{{ $message->created_at->setTimezone($timezone)->format('Y-m-d H:i:s') }}</span> </div>
                 @endif
             </div>
         @endif
     @endforeach

     <div id="chat-back">
         <span class="close" style="display: none;">&times;</span>
         <img id="blah" src="http://placehold.it/180" alt="your image" style="display: none;" />
     </div>
 </div>

