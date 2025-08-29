<style>
	.sendCmntWrap
	{
		position:relative;
	}
	
	.sendCmntWrap a
	{
		position: absolute;
		right: 20px;
		top: 50%;
		transform: translateY(-50%);
	}
	
	.sendCmntWrap a svg
	{
		width: 24px;	
	}
</style>

<div>
    <?php $j = 1;?>
    @if (!empty($posts))
        @foreach ($posts as $post_list)
        <div class="bg-white shadow rounded-md dark:bg-gray-900 -mx-2 lg:mx-0">
            <div class="flex justify-between items-center px-4 py-3">
                <div class="flex flex-1 items-center space-x-4">
                    <a href="#">
                        <div class="bg-gradient-to-tr from-yellow-600 to-pink-600 p-0.5 rounded-full">
                            @if ($post_list->user->profile_image != '')
                                <img src="{{env('BASE_URL')}}{{$post_list->user->profile_image}}"
                                    class="bg-gray-200 border border-white rounded-full w-8 h-8">
                            @else
                                <img src="{{env('APP_URL')}}/assets/images/no-image.png"
                                    class="bg-gray-200 border border-white rounded-full w-8 h-8">
                            @endif
                            
                        </div>
                    </a>
                    <span class="block capitalize font-semibold dark:text-gray-100"> {{$post_list->user->name}} </span>
                </div>
                @if (Auth::user()->user_type == 3)
                    <a href="{{url('meterologists/update-post')}}/{{$post_list->id}}"><i class="fa fa-pencil" aria-hidden="true"></i></a>&nbsp;&nbsp;
                @else
                    <a href="{{url('user/update-post')}}/{{$post_list->id}}"><i class="fa fa-pencil" aria-hidden="true"></i></a>&nbsp;&nbsp;
                @endif

                @if (Auth::user()->user_type == 3)
                    <a href="javascript:" class="post_delete" data-postid="{{$post_list->id}}"><i class="fa fa-trash" aria-hidden="true"></i></a>
                @else
                    <a href="javascript:" class="post_delete" data-postid="{{$post_list->id}}"><i class="fa fa-trash" aria-hidden="true"></i></a>
                @endif
            </div>
        
            <div>
                <div id="demo_{{$j}}" class="carousel slide" data-ride="carousel">
                    <div class="description">
                        @php
                            $text = $post_list->description;
                            $pattern = '/(https:\/\/[^\s]+)/';
                            $replacement = '<a href="$1" target="_blank">$1</a>';
                            $processedText = preg_replace($pattern, $replacement, $text);
                        @endphp
                        <p> {!! $processedText !!}</p>
                    </div>
                    <div class="carousel-inner">
                        <?php $i = 1; ?>
                        @if (!empty($post_list->post))
                            @foreach ($post_list->post as $image)
                                <div class="carousel-item {{ ($i==1) ? 'active' : ''}}">
                                    <a href="{{ env('BASE_URL') }}{{$image}}">
                                        <img src="{{ env('BASE_URL') }}{{$image}}" alt="" class="timeline_pic">
                                    </a>
                                </div>
                                <?php $i++; ?>
                            @endforeach
                        @elseif($post_list->post_video)
                            <div class="carousel-item {{ ($i==1) ? 'active' : ''}}">
                                <video width="320" height="240" controls>
                                    <source src="{{ env('BASE_URL') }}{{$post_list->post_video}}" type="video/mp4">
                                </video>
                            </div>
                        @endif
                    </div>
                
                    <a class="carousel-control-prev" href="#demo_{{$j}}" data-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </a>
                    <a class="carousel-control-next" href="#demo_{{$j}}" data-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </a>
                </div>	
            </div>
        
            <div class="py-3 px-4 space-y-3">
                

                @livewire('like',['post' => $post_list])
        
                @livewire('comments',['posts' => $post_list])

            </div>
        </div>
        <?php $j++;?>
        @endforeach
    @else
        <div class="bg-white shadow rounded-md dark:bg-gray-900 -mx-2 lg:mx-0 no-data" style="text-align: center">
            No data found.
        </div>
    @endif
    
</div>
