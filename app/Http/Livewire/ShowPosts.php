<?php

namespace App\Http\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Post as userPost;
use App\User;

class ShowPosts extends Component
{
    // protected $listeners = ['refreshComponent' => '$refresh'];

    public function render()
    {
        $user = Auth::user();
        $getpostbyuser = userPost::where(['user_id' =>  $user->id])->orderBy('id', 'DESC')->get();
        
        $finaData = array();
        foreach ($getpostbyuser as $key => $value) {
            
            if(!empty($value->post)){
                $value['post'] = json_decode($value->post, true);
                foreach ($value['post'] as $key1 => $value1) {
                    $finaData['post'][] = $value1;
                }
            }

            if(!empty($value->post_video)){                
                $finaData['post'][] = $value->post_video;
            }
        }
        return view('livewire.show-posts', [
            'posts' => $finaData
        ]);
    }
}
