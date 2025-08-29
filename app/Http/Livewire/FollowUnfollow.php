<?php

namespace App\Http\Livewire;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Followers;
use App\User;


class FollowUnfollow extends Component
{
    public $top5user;

    protected $listeners = ['refreshComponent' => '$refresh'];

    public function mount($top5user)
    {
        $this->top5user = $top5user;
    }

    public function submit()
    {
        
    }

    public function render()
    {
        // dd($this->top5user);
        return view('livewire.follow-unfollow',['top5user' => $this->top5user]);
    }
}
