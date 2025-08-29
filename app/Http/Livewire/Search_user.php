<?php

namespace App\Http\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use App\User;
use App\Followers;

class Search_user extends Component
{
    public $searchTerm;
    public $mayor;
    use WithPagination;


    public function follow($var = null)
    {
        $user = Auth::user();
        $data = array('user_id' => $user->id, 'followed_id' => $var);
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
        $searchTerm = '%'.$this->searchTerm.'%';
        $this->metrologistList = User::where(['user_type' => 2])
                                // ->where('name', 'like', $searchTerm)
                                ->Where('email', 'like', $searchTerm)
                                ->whereNotIn('user_type',[1,3])
                                ->whereNotIn('id',[Auth::id()])
                                // ->except([Auth::id()])
                                ->paginate(10);
        return view('livewire.search_user',['metrologistList' => $this->metrologistList]);
    }
}
