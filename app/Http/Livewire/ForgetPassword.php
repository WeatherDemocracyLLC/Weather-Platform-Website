<?php

namespace App\Http\Livewire;

use Livewire\Component;
// use App\User;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Mail;
// use App\Mail\VerifyOtp;
// use App\Mail\ForgotOtp;

class ForgetPassword extends Component
{

    public $email;

    public $user_type;

  

    private function resetInput()
    {
        $this->email = null;
        $this->user_type = null;
        
    }
    public function forgetpass(){

        $this->emit('forgetpasslayout');

    }

    public function submit() {
        // $user=Auth::user();
dd($this->email);
        // dd($user);
        // if($user!=null){
            // $validatedData = $this->validate( [
            //     'email' => 'required',
            //     'user_type' => 'required',
                
            // ],
            // [
            //     'email.required' => ' The Email-id is required.',
            //     'user_type.required' => ' The user type is required.'
               
            // ]);

            // $user_data = User::where('email',$this->email)->where('user_type',$this->user_type)->first();
            // dd($user_data);
            // if($user_data)
            // {
            //     $rndno = rand(1000, 9999); //OTP generate
            //     User::where('email',$user_data->email)->update(['otp'=>$rndno]);
            //     Mail::to($user_data->email)->send(new ForgotOtp($user_data->name,$rndno));
            //     // $result['code'] = 200;
            //     // $result['error'] = false;
            //     // $result['message'] = 'Otp sent successfully on registered email-id';
            //     // $result['otp'] = $rndno;
            //     // return response()->json($result);
            // } 
            // else
            // {
            //     // $result['code'] = 400;
            //     // $result['error'] = true;
            //     // $result['message'] = 'Please try with registered email-id';
            //     redirect('/forgetpassword'); 
            //     // return response()->json($result);
            // }
    
            // votemodel::create([
            //     'is_temp'=>$this->is_temp,
            //     'temp_value'=>$this->temp_value,
            //     'precipitation_id'=>$this->precipitation_id,
            //     'user_id'=>$user->id,
            //     'weatherdate'=>Carbon::now()->addDay()
    
            // ]);
            // session()->flash('message', 'Voted successfully.');
            // $this->resetInput();
        // }else{
        //    redirect('/login'); 
        // }

       
        
    }

    public function render()
    {
        return view('livewire.forget-password');
    }

   
}
