<div>
    {{-- In work, do what you enjoy. --}}
    @foreach ($top5user as $top5)
        <div class="divide-gray-300 divide-gray-50 divide-opacity-50 divide-y px-4 dark:divide-gray-800 dark:text-gray-100">
            <div class="flex items-center justify-between py-3">
                <div class="flex flex-1 items-center space-x-4">
                    @if ($top5->user_type == 3)
                        <a href="{{url('/user/metrologist-profile')}}/{{$top5->id}}">
                    @else
                        <a href="{{url('/user/user-profile')}}/{{$top5->id}}">
                    @endif
                    
                        <img src="{{ env('BASE_URL') }}{{($top5->profile_image != '') ? $top5->profile_image : 'no-image.png'}}"
                            class="bg-gray-200 rounded-full w-10 h-10">
                    </a>
                    <div class="flex flex-col">
                        {{-- <a href="{{url('/user/user-profile')}}/{{$top5->id}}"> --}}
                        @if ($top5->user_type == 3)
                            <a href="{{url('/user/metrologist-profile')}}/{{$top5->id}}">
                        @else
                            <a href="{{url('/user/user-profile')}}/{{$top5->id}}">
                        @endif
                            <span class="block capitalize font-semibold"> {{$top5->name}} </span>
                        </a>
                            <span class="block capitalize text-sm"> {{$top5->city}} </span>                                        
                    </div>
                </div>
                @livewire('following-button', ['top5' => $top5], key($top5->id))
            </div>
        </div>
    @endforeach
</div>
