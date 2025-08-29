@extends('layouts/meterologists')
@section('pagetitle')
    Setting
@stop
<style>
    p.alert-infomsg {
        padding: 10px;
        color: red;
        font-size: large;
        font-family: initial;
    }

    p.alert-success-msg {
        padding: 10px;
        color: green;
        font-size: large;
        font-family: initial;
    }
    .switch {
        position: relative;
        display: inline-block;
        width: 60px;
        height: 34px;
    }

    .switch {
  position: relative;
  display: inline-block;
  width: 60px;
  height: 34px;
}

.switch input { 
  opacity: 0;
  width: 0;
  height: 0;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  -webkit-transition: .4s;
  transition: .4s;
}

.slider:before {
  position: absolute;
  content: "";
  height: 26px;
  width: 26px;
  left: 4px;
  bottom: 4px;
  background-color: white;
  -webkit-transition: .4s;
  transition: .4s;
}

input:checked + .slider {
  background-color: #2196F3;
}

input:focus + .slider {
  box-shadow: 0 0 1px #2196F3;
}

input:checked + .slider:before {
  -webkit-transform: translateX(26px);
  -ms-transform: translateX(26px);
  transform: translateX(26px);
}

/* Rounded sliders */
.slider.round {
  border-radius: 34px;
}

.slider.round:before {
  border-radius: 50%;
}


</style>
@section('content')
    <div class="container m-auto">

        <h1 class="text-2xl leading-none text-gray-900 tracking-tight mt-3"> Account Setting </h1>
        <ul class="profTab">
            <li class="tablink activeProfTab" onclick="profileTab(event,'ptProfile')"><a href="#">Profile</a></li>
            {{-- <li class="tablink" onclick="profileTab(event,'ptEditProf')"><a href="#">Edit Profile</a></li> --}}
            <li class="tablink" onclick="profileTab(event,'ptChgPwd')"><a href="#">Change Password</a></li>
            <li class="tablink" onclick="profileTab(event,'profilepicTab')"><a href="#">Change Profile Picture</a></li>
            {{-- <li class="tablink" onclick="profileTab(event,'ptChangeCity')"><a href="#">Change City</a></li> --}}
        </ul>


            <div id="ptProfile" class="ProfileMenuTab">
                <div class="ptProfileWrap">
                    <div>
                        <h3 class="text-xl mb-2"> Basic Profile Information</h3>
                        <p> Ready to take your online presence to the next level? We're thrilled to introduce our Profile Update feature, empowering you to shape and showcase your digital persona like never before!</p>
                    </div>
                    <div class="bg-white customBgWhite">
                        @if(session()->has('success'))
                            <div class="alert alert-success">
                                {{ session()->get('success') }}
                            </div>
                        @endif
                        <form action="{{url('meterologists/update-profile')}}" method="post" >
                            @csrf
                            <div class="grid grid-cols-2 gap-3 lg:p-6 p-4">
                                
                                <div>
                                    <label for=""> Name</label>
                                    <input type="text" placeholder="Your Name.." class="shadow-none bg-gray-100" name="name" value="{{$user->name}}">
                                    @error('name')
                                        <p class="alert-msg">{{ $message }}</p>
                                    @enderror
                                </div>
                                {{-- <div>
                                    <label for=""> Last name</label>
                                    <input type="text" placeholder="Your Last Name.." class="shadow-none bg-gray-100">
                                </div> --}}
                                <div>
                                    <label for=""> Mobile Number</label>
                                    <input type="text" placeholder="Your Mobile No.." name="phone" class="shadow-none bg-gray-100" value="{{$user->phone}}">
                                    @error('phone')
                                        <p class="alert-msg">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for=""> Email </label>
                                    <input type="text" placeholder="Your Email.." class="shadow-none bg-gray-100" value="{{$user->email}}" readonly>
                                </div>
                                <div class="col-span-2">
                                    <label for="about">About me</label>  
                                    <textarea id="about" name="about" rows="3" name="about"  class="shadow-none bg-gray-100">{{$user->about}}</textarea>
                                    
                                </div> 
                                <div class="col-span-2">
                                    <label for=""> Location</label>
                                    <input type="text" placeholder="" class="shadow-none bg-gray-100" name="location" value="{{$user->city}}" readonly>
                                    @error('location')
                                        <p class="alert-msg">{{ $message }}</p>
                                    @enderror
                                </div>                                
                            </div> 
                            <div class="bg-gray-10 p-6 pt-0 flex justify-end space-x-3">
                                {{-- <button class="p-2 px-4 rounded bg-gray-50 text-red-500 profileCancel"> Cancel </button> --}}
                                <button type="submit" class="button bg-blue-700 profileSave"> Save </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="ptProfileWrap">
                    <div>
                        <h3 class="text-xl mb-2"> Profile Setting</h3>
                    </div>
                    <div class="bg-white customBgWhite">
                        Make Profile Public/Private
                        <label class="switch">                    
                            <form action="{{url('meterologists/update-profile')}}" method="post">
                                <input type="checkbox" {{(Auth::user()->profile_status == 1) ? 'checked' : ''}} name="profile_setting" class="profile_setting">
                                <span class="slider round"></span>
                            </form>
                        </label>
                    </div>
                </div>
            </div>
            
            {{-- <div id="ptEditProf" class="ProfileMenuTab" style="display:none">
                <div class="ptEditProfWrap">
                    <div>
                        <h3 class="text-xl mb-2"> Profile Details Edit</h3>
                        <p> Lorem ipsum dolor sit amet nibh consectetuer adipiscing elit</p>
                    </div>
                    <div class="bg-white customBgWhite">

                        <div class="grid grid-cols-2 gap-3 lg:p-6 p-4">
                            <div>
                                <label for=""> First name</label>
                                <input type="text" placeholder="Your First Name.." class="shadow-none bg-gray-100">
                            </div>
                            <div>
                                <label for=""> Last name</label>
                                <input type="text" placeholder="Your Last Name.." class="shadow-none bg-gray-100">
                            </div>
                            <div>
                                <label for=""> Mobile Number</label>
                                <input type="text" placeholder="Your Mobile No.." class="shadow-none bg-gray-100">
                            </div>
                            <div class="col-span-2">
                                <label for=""> Location</label>
                                <input type="text" placeholder="" class="shadow-none bg-gray-100">
                            </div>
                        </div> 

                        <div class="bg-gray-10 p-6 pt-0 flex justify-end space-x-3">
                            <button class="p-2 px-4 rounded bg-gray-50 text-red-500 profileCancel"> Cancel </button>
                            <button type="button" class="button bg-blue-700 profileSave"> Update </button>
                        </div>

                    </div>							
                </div>
            </div> --}}

            <div id="profilepicTab" class="ProfileMenuTab" style="display:none">
                <div class="ptProfileWrap">
                    <div>
                        <h3 class="text-xl mb-2"> Basic Profile Picture</h3>
                        {{-- <p> Lorem ipsum dolor sit amet nibh consectetuer adipiscing elit</p> --}}
                    </div>
                    <div class="bg-white customBgWhite">
                        @if(session()->has('profile_image'))
                        <div class="alert alert-success">
                            {{ session()->get('profile_image') }}
                        </div>
                        @endif
                        <form action="{{url('meterologists/update_profile_image')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="grid grid-cols-2 gap-3 lg:p-6 p-4">
                                <div>
                                    <label for=""> Profile Picture</label>
                                    <input type="file" placeholder="" class="shadow-none bg-gray-100" name="profile_image" value="">
                                    @error('profile_image')
                                    <p class="alert-msg">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            <div class="bg-gray-10 p-6 pt-0 flex justify-end space-x-3">
                                <button type="submit" class="button bg-blue-700 profileSave"> Save </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            

            <div id="ptChgPwd" class="ProfileMenuTab" style="display:none">
                @livewire('change-password')
            </div>	

            

            {{-- <div id="ptChangeCity" class="ProfileMenuTab" style="display:none">
                <div class="ptChangeCityWrap">
                    <div>
                        <h3 class="text-xl mb-2"> About State / City</h3>
                        <p> Lorem ipsum dolor sit amet nibh consectetuer adipiscing elit</p>
                    </div>
                    <div class="bg-white customBgWhite">

                        <div class="grid grid-cols-2 gap-3 lg:p-6 p-4">
                            <div>
                                <label for=""> State </label>
                                <select name="speed" id="state">
                                    <option value="state1">State 1 </option>
                                    <option value="state2">State 2</option>
                                    <option value="state3">State 3</option>
                                    <option value="state4">State 4</option>
                                    <option value="state5">State 5</option>
                                </select>
                            </div>
                            <div>
                                <label for=""> City </label>
                                <select name="speed" id="state">
                                    <option value="city1">City 1 </option>
                                    <option value="city2">City 2</option>
                                    <option value="city3">City 3</option>
                                    <option value="city4">City 4</option>
                                    <option value="city5">City 5</option>
                                </select>
                            </div>
                        </div> 

                        <div class="bg-gray-10 p-6 pt-0 flex justify-end space-x-3">
                            <button class="p-2 px-4 rounded bg-gray-50 text-red-500 profileCancel"> Cancel </button>
                            <button type="button" class="button bg-blue-700 profileSave"> Submit </button>
                        </div>

                    </div>							
                </div>
            </div> --}}
    </div>    

@endsection

	