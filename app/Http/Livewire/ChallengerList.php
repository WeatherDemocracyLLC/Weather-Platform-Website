<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\User;
use App\Followers;

class ChallengerList extends Component
{

    public $user;
    public $searchTerm;
    use WithPagination;

    public function mount($user)
    {
        $this->user = $user;
    }


    public function render()
    {

        $followers = Followers::where(['followed_id' => $this->user->id,'is_request_accept' => 1])->count();
        $following = Followers::where(['user_id' => $this->user->id,'is_request_accept' => 1])->count();
        $this->user->followers    = $followers;
        $this->user->following    = $following;

        $searchTerm = '%'.$this->searchTerm.'%';
        $followerList = Followers::where(['followed_id' => $this->user->id,'is_request_accept' => 1])->pluck('user_id');
        if ($followerList) {
            $this->list = User::select('id','name','email','profile_image','city','user_type')->where('name', 'like', $searchTerm)->whereIn('id', $followerList)->paginate(10);
        }else{
            $this->list = '';
        }
        // dd($this->user);
        return view('livewire.challenger-list',['list' => $this->list, 'user' => $this->user]);
    }
}
