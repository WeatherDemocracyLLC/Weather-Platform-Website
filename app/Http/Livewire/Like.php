<?php

namespace App\Http\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Post;
use App\Post_likes;

class Like extends Component
{
    public $post;
    public $count;
    public $likedbyme;
    

    protected $listeners = ['refresh-me' => '$refresh'];

    public function mount($post)
    {
        $this->post = $post;
        $this->likedbyme = $post->likedbyme;
    }

    public function like($var = null): void
    {
        $user = Auth::user();
        $data_insert = [
            'user_id' => $user->id,
            'post_id' => $var
        ];
        $postupdate = Post_likes::create($data_insert);
        $this->emit('refresh-me');
    }

    public function dislike($var = null): void
    {
        $user = Auth::user();
        $data_insert = [
            'user_id' => $user->id,
            'post_id' => $var
        ];
        $postupdate = Post_likes::where($data_insert)->delete(); 
        $this->emit('refresh-me');
    }

    public function render()
    {
        $post = $this->post;

        $cres = Post_likes::where(['post_id' => $post->id, 'user_id' => Auth::user()->id])->count();
        if ($cres > 0) {
            $value['likedbyme'] = 1;
            $likedbyme = 1;
        } else {
            $value['likedbyme'] = 0;
            $likedbyme = 0;
        }

        $post->likedbyme = $likedbyme;
        // dd($post);
        return view('livewire.like',['post' => $post]);
    }
}
