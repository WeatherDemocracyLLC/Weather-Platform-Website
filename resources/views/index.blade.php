<!--<div class="message-wrapper">
    <ul class="messages">
        @foreach ($messages as $message)
            <li class="message clearfix">
                {{-- if message from id is equal to auth id then it is sent by logged in user --}}
                <div class="{{ $message->from == Auth::id() ? 'sent' : 'received' }}">
                    <p>{{ $message->message }}</p>
                    <p class="date">{{ date('d M y, h:i a', strtotime($message->created_at)) }}</p>
                </div>
            </li>
        @endforeach
    </ul>
</div>

<div class="input-text">
    <div class="is_typing">
        <em id="user-is-typing"></em>
    </div>
    <input type="text" name="message" class="submit">
</div>-->

<!--  message-->
{{-- @dd(34) --}}

<div class="px-5 py-4 flex uk-flex-between">

    <a href="#" class="flex items-center space-x-3">
        <div class="w-10 h-10 rounded-full relative flex-shrink-0">
            <img src="{{env('APP_URL')}}/assets/front_end/assets/images/avatars/avatar-1.jpg" alt="" class="h-full rounded-full w-full">
            <span
                class="absolute bg-green-500 border-2 border-white bottom-0 h-3 m-0.5 right-0 rounded-full shadow-md w-3"></span>
        </div>
        <div class="flex-1 min-w-0 relative text-gray-500">
            <h4 class="font-semibold text-black text-lg">{{$userdetails->name}}</h4>

            <p class="font-semibold leading-3 text-green-500 text-sm">is online</p>
        </div>
    </a>

    <a href="#" class="flex hover:text-red-400 items-center leading-8 space-x-2 text-red-500 font-medium">
        <i class="uil-trash-alt"></i> <span class="lg:block hidden"> Delete Conversation </span>
    </a>
</div>

<div class="border-t dark:border-gray-600">

    <div class="lg:p-8 p-4 space-y-5">

        @foreach ($messages as $message)
            @if ($message->from == Auth::id())
                <!-- my message-->
                <div class="flex lg:items-center flex-row-reverse">
                    <div class="w-14 h-14 rounded-full relative flex-shrink-0">
                        <img src="{{env('BASE_URL')}}{{$userdetails->profile_image}}" alt=""
                            class="absolute h-full rounded-full w-full">
                    </div>
                    <div class="text-white py-2 px-3 rounded bg-blue-600 relative h-full lg:mr-5 mr-2 lg:ml-20">
                        <p class="leading-6"> {{ $message->message }}
                            <i class="uil-grin-tongue-wink"></i>
                        </p>
                        <div class="absolute w-3 h-3 top-3 -right-1 bg-blue-600 transform rotate-45"></div>
                    </div>
                </div>

            @else

                <div class="flex lg:items-center">
                    <div class="w-14 h-14 rounded-full relative flex-shrink-0">
                        <img src="{{env('APP_URL')}}/assets/images/avatars/avatar-1.jpg" alt=""
                            class="absolute h-full rounded-full w-full">
                    </div>
                    <div
                        class="text-gray-700 py-2 px-3 rounded bg-gray-100 h-full relative lg:ml-5 ml-2 lg:mr-20 dark:bg-gray-700 dark:text-white">
                        <p class="leading-6"> {{ $message->message }}
                            {{-- <urna class="i uil-heart"></urna> --}}
                            <i class="uil-grin-tongue-wink"> </i>
                        </p>
                        <div class="absolute w-3 h-3 top-3 -left-1 bg-gray-100 transform rotate-45 dark:bg-gray-700">
                        </div>
                    </div>
                </div>



            @endif



        @endforeach


    </div>

    <div class="border-t flex p-6 dark:border-gray-700 customSendBtnWrap" id="input-text">
        <input type="text" id="chatmessage" name="message">
        <div class="flex h-full space-x-2">
            <button type="button" id="member"
                class="bg-blue-600 font-semibold px-6 py-2 rounded-md text-white">Send</button>
        </div>
    </div>

</div>
