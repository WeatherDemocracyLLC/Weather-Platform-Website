 <div>
    <div class="flex space-x-4 lg:font-bold">
        <div class="p-2 rounded-full text-black">
            @if ($post->likedbyme == 1)
                <button wire:click="dislike({{ $post->id }})" class="inline-flex space-x-2 text-green-400 hover:text-green-500 focus:outline-none focus:ring-0">
            @else
                <button wire:click="like({{ $post->id }})" class="inline-flex space-x-2 focus:outline-none focus:ring-0">
            @endif
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="22" height="22"
                    class="dark:text-gray-100">
                    <path
                        d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 01-3 0v-6zM6 10.333v5.43a2 2 0 001.106 1.79l.05.025A4 4 0 008.943 18h5.416a2 2 0 001.962-1.608l1.2-6A2 2 0 0015.56 8H12V4a2 2 0 00-2-2 1 1 0 00-1 1v.667a4 4 0 01-.8 2.4L6.8 7.933a4 4 0 00-.8 2.4z">
                    </path>
                </svg>
            </button>  
            @if ($post->likedbyme)
                <div>Liked @if ($post->likes_count > 1)
                    and {{$post->likes_count - 1}} others
                @else
                    
                @endif </div>
            @else
                <div>@if ($post->likes_count > 1)
                    and {{$post->likes_count - 1}}  others
                @else
                    @if ($post->likes_count > 0)
                        {{$post->likes_count}}
                    @endif                    
                @endif </div>
            @endif                                  
        </div>
    </div>
</div>
