<?php

namespace App\Http\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Post as userPost;
use App\User;
use Carbon\Carbon;
use Livewire\WithFileUploads;
use PhpParser\Node\Expr\Print_;

class Post extends Component
{
    // use WithFileUploads;
    public $description;
    public $post;


    public function render($user = '')
    {
        $user=Auth::user();
        $getpostbyuser = userPost::where(['user_id' => $user->id])->orderBy('id', 'DESC')->get();
        $user = User::find($user->id);
        $finaData = array();
        $res = array();
        foreach ($getpostbyuser as $key => $value) {
            $value['description'] = $value->description;
            $value['post'] = json_decode($value->post, true);
            $value['post_video'] = $value->post_video;

            $finaData[] = $value;
        }

        $res['post'] = $finaData;
        $res['user'] = $user;

        return view('livewire.post', [
            'posts' => $res['post'], 'user' => $res['user']
        ]);
    }

    private function resetInput()
    {
        $this->description = null;
        $this->post = null;
    }

    public function submit() {
        $user=Auth::user();        
    }
}
