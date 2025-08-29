<div>
    <div class="ptChgPwdWrap">
        <div>
            <h3 class="text-xl mb-2"> Change Password</h3>
            <p>We value your security and strive to provide a safe online experience. To further enhance the protection of your account, we have implemented a Change Password feature. This allows you to update your existing password and create a new one that meets our security requirements.</p>
        </div>
        <div class="bg-white customBgWhite">
            @if (session()->has('error'))
                <p class="alert-infomsg">{{ session('error') }}</p>
            @endif
            @if (session()->has('success'))
                <p class="alert-success-msg">{{ session('success') }}</p>
            @endif
            <form wire:submit.prevent="submit" method="post">
                <div class="grid grid-cols-2 gap-3 lg:p-6 p-4">
                    <div class="col-span-2">
                        <label for=""> Old Password </label>
                        <input wire:model="current_password" type="password" placeholder="" class="shadow-none bg-gray-100" name="current_password">
                        @error('current_password')
                            <p class="alert-msg">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="col-span-2">
                        <label for=""> New Password </label>
                        <input wire:model="new_password" type="password" placeholder="" class="shadow-none bg-gray-100" name="new_password">
                        @error('new_password')
                            <p class="alert-msg">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="col-span-2">
                        <label for=""> Confirm Password </label>
                        <input wire:model="confirm_password" type="password" placeholder="" class="shadow-none bg-gray-100" name="confirm_password">
                        @error('confirm_password')
                            <p class="alert-msg">{{ $message }}</p>
                        @enderror
                    </div>	
                </div> 
                <div class="bg-gray-10 p-6 pt-0 flex justify-end space-x-3">
                    {{-- <button class="p-2 px-4 rounded bg-gray-50 text-red-500 profileCancel"> Cancel </button> --}}
                    <button type="submit" class="button bg-blue-700 profileSave"> Update </button>
                </div>
            </form>
        </div>
    </div>
</div>
