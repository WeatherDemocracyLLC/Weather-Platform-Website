<div>
    <div class="border-t pt-4 space-y-4 dark:border-gray-600">
        @if (isset($posts))
            @foreach ($posts->comments as $item)
                <div class="flex">
                    <div class="w-10 h-10 rounded-full relative flex-shrink-0">
                        <img src="{{ env('BASE_URL') }}{{isset($item->user->profile_image) ? $item->user->profile_image : 'no-image.png'}}" alt="" class="absolute h-full rounded-full w-full">
                    </div>
                    <div
                        class="text-gray-700 py-2 px-3 rounded-md bg-gray-100 h-full relative lg:ml-5 ml-2 lg:mr-20  dark:bg-gray-800 dark:text-gray-100">
                        @if (isset($item->user))
                            <span class="username">{{$item->user->name}}</span>
                        @else
                            
                        @endif                        
                        <p class="leading-6">{{$item->comment}}</p>
                        <p class="comment">{{$item->created_at->setTimezone($posts->tz)->format('Y-m-d H:i')}}</p>
                        <div class="absolute w-3 h-3 top-3 -left-1 bg-gray-100 transform rotate-45 dark:bg-gray-800">
                    </div>
                    </div>
                </div>
            @endforeach 
        @else
            
        @endif        
    </div>
    
    <div class="bg-gray-100 bg-gray-100 rounded-full rounded-md relative dark:bg-gray-800 sendCmntWrap">
        <form wire:submit.prevent="submit" method="post">
            <div class="commentFileChatSbtWrap">
                <input type="text" wire:model="comment" placeholder="Add your Comment.." class="bg-transparent max-h-10 shadow-none">
                <button> 
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </div>

        </form>
    </div>
    @error('comment')
        <p class="alert-msg">{{ $message }}</p>
    @enderror
</div>
