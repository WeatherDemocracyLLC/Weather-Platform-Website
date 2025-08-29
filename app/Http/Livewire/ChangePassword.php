<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ChangePassword extends Component
{
    public $current_password;
    public $new_password;
    public $confirm_password;

    private function resetInput()
    {
        $this->current_password = null;
        $this->new_password = null;
        $this->confirm_password = null;
    }

    public function refreshComponent() {
        $this->render();
    }

    public function submit() {
        $user=Auth::user();

        if($user!=null){
            $validatedData = $this->validate( [
                'current_password' => 'required',
                
                'new_password' =>  [
                        'required',
                        'min:8',
                        'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*(_|[^\w])).+$/'
                    ],
                'confirm_password' => 'required|same:new_password',
            ],
            [
                   
                    'new_password.regex' => 'Please enter a valid password having 8 to 16 characters with atleast one special character,one number and one uppercase character.'
                ]

        );

            if (!(Hash::check($this->current_password, Auth::user()->password))) {
                session()->flash('error', 'Your current password does not match!');
            }else{
                $user = Auth::user();
                $user->password = bcrypt($this->new_password);
                $user->save();

                session()->flash('success', 'Password changed successfully.');
            }

            $this->resetInput();
            // return redirect()->to('/user/dashboard');
            // $this->emit('refreshProducts');
            // redirect()->to('/user/dashboard');
        }else{
           redirect('/login'); 
        }
    }

    public function render()
    {
        return view('livewire.change-password');
    }
}
