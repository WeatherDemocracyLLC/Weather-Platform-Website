@extends('layouts/user_front')
@section('pagetitle')
Profile
@stop

@section('content')
<div class="container m-auto">
    <h1 class="lg:text-2xl text-lg font-extrabold leading-none text-gray-900 tracking-tight mb-5">Edit Post</h1>
    <div class="justify-center lg:space-x-10 lg:space-y-0 space-y-5">
        <div class="space-y-5 flex-shrink-0">
            <div class="myweathervotewrap">
                <div class="bg-white customBgWhite">
                    @if(session()->has('success'))
                    <div class="alert alert-success">
                        {{ session()->get('success') }}
                    </div>
                    @endif
                    <form action="{{url('user/update-post')}}" method="post">
                        @csrf
                        <input type="hidden" name="post_id" value="{{$post_data->id}}">
                        <div class="grid grid-cols-2 gap-3 lg:p-6 p-4">
                            <div>
                                <label for="">Description*</label>
                                
                                {{--<input type="text" placeholder="description.." class="shadow-none bg-gray-100" name="description"
                                    value="{{$post_data->description}}">--}}
                                    <textarea placeholder="description.." class="shadow-none bg-gray-100" name="description">{{$post_data->description}}</textarea>
                                @error('description')
                                <p class="alert-msg">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            
                            <div class="col-span-2">
                                <label for="">File</label>
                                @php
                                    $images = json_decode($post_data->post);
                                    $video = $post_data->post_video;
                                    // print_r($video);
                                @endphp
                                @if ($images)
                                    @foreach ($images as $item)
                                        <img id="preview-image" src="{{ env('BASE_URL') }}{{$item}}"
                                            alt="preview image" style="max-height: 200px;max-width: 200px;">
                                    @endforeach 
                                @endif

                                @if ($video)
                                    {{-- @foreach ($images as $item) --}}
                                        <div class="carousel-item active">
                                            <video width="320" height="240" controls >
                                                <source src="{{ env('BASE_URL') }}{{$video}}" type="video/mp4">
                                            </video>
                                        </div>
                                    {{-- @endforeach  --}}
                                @endif
                                {{-- --}}
                            </div>
                        </div>
                        <div class="bg-gray-10 p-6 pt-0 flex justify-end space-x-3">
                            {{-- <button class="p-2 px-4 rounded bg-gray-50 text-red-500 profileCancel"> Cancel
                            </button> --}}
                            <button type="submit" class="button bg-blue-700 profileSave"> Update </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection