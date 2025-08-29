<?php

namespace App\Http\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Followers;
use App\User;


class UsersFollowUnfollow extends Component
{
    public $userlist;
    protected $listeners = ['refresh-me' => '$refresh'];

    public function mount($userlist)
    {
        $this->userlist = $userlist;
    }

    public function follow($var = null)
    {
        $user = Auth::user();
        /* $data = array('user_id' => $user->id, 'followed_id' => $var);
        $res = Followers::create($data); */

        if($this->userlist->profile_status == 1){
            $data = array('user_id' => $user->id, 'followed_id' => $var, 'is_request_accept' => 2);

        }else{
            $data = array('user_id' => $user->id, 'followed_id' => $var, 'is_request_accept' => 1);
        }

        $res = Followers::create($data); 
        
        // $this->emit('refresh-me');
    }

    public function unfollow($var = null)
    {
        $user = Auth::user();
        $data = array('user_id' => $user->id, 'followed_id' => $var);
        $res = $res = Followers::where(['user_id' => $user->id, 'followed_id' => $var])->delete();
    
        // $this->emit('refresh-me');
    }

    public function render()
    {
        $user = Auth::user();
        $var = followByMeProfile($this->userlist->id, $user->id);
        // $this->userlist->followbyme = $var['followrequest'];
        $this->userlist->followbyme     = $var['followbyme'];
        $this->userlist->followrequest  = $var['followrequest'];
        $res = $this->userlist;
        // dd($res);
        return view('livewire.users-follow-unfollow',['userlist' => $res]);
    }
}
