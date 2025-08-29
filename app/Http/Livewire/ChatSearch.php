<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\User;
use App\Followers;
use Illuminate\Support\Facades\Auth;
class ChatSearch extends Component
{
    public $searchTerm;
    public $user;
    public $last_msg;

    public function render()
    {
        $users = Auth::user();
        $searchTerm = '%'.$this->searchTerm.'%';

        // $followedId = Followers::where(['user_id' => $users->id])->orWhere(['followed_id' => $users->id])->pluck('followed_id');
        $followedId = Followers::where(['user_id' => $users->id])->orWhere(['followed_id' => $users->id])->whereNotIn('user_id', [Auth::id()])->whereNotIn('followed_id', [Auth::id()])->pluck('followed_id');

        // dd($followedId);
        
        $this->user = User::with(['lastMessage' => function($qry){
            $qry->where('from',Auth::id());
        }])->whereIn('id',$followedId)->where('name', 'like', $searchTerm)->orderBy('id', 'DESC')->get();

        return view('livewire.chat_search',['users_list' => $this->user]);
    }
}
