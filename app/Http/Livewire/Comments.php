<?php

namespace App\Http\Livewire;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use App\Post;
use App\Post_likes;
use App\Comment;


class Comments extends Component
{
    public $posts;
    public $comment;
    public $tz;

    protected $listeners = ['refresh-me' => '$refresh'];

    public function mount($posts)
    {
        $this->posts = $posts;
        /* $this->tz = $tz;
        dd($this->tz); */
    }

    
    public function submit() {
        $user=Auth::user();

        if($user!=null){
            $validatedData = $this->validate( [
                'comment' => 'required',
            ]);

            // dd($this->posts);
            
            $post_comment = new Comment();
            $post_comment->post_id = $this->posts->id;
            $post_comment->user_id = $user->id;
            $post_comment->comment = $this->comment;
            $post_comment->save();

            // session()->flash('success', 'Password changed successfully.');

            $this->resetInput();
            $this->emit('refresh-me');
        }
    }

    private function resetInput()
    {
        $this->comment = null;
    }

    public function render()
    {
        $posts = $this->posts;

        $post_comment = Comment::where('post_id', $posts->id)->get();

        // dd($post_comment);

        return view('livewire.comments',['posts' => $post_comment]);
    }
}
