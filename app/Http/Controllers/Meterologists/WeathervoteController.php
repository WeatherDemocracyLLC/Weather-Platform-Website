<?php

namespace App\Http\Controllers\Meterologists;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\User;
use App\weathervote as votemodel;
use App\Post;
use App\Followers;
use App\Push_notifications;

class WeathervoteController extends Controller
{
    
     /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }


    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        
        $user=Auth::user();
        $postcount = Post::where(['user_id' => $user->id])->count();
        $followers = Followers::where(['followed_id' => $user->id])->count();
        $following = Followers::where(['user_id' => $user->id])->count();
        $user->last_active  = '2022-03-10 13:17:26';
        $user->followers    = $followers;
        $user->following    = $following;
        $user->post_count   = $postcount;

        $noti = Push_notifications::where(['user_id' => Auth::id()])->limit(30)->orderBy('id', 'DESC')->get();
        $unread_noti_count = Push_notifications::where(['user_id' => Auth::id(), 'status' => null])->count();

        return view('meterologists.weathervote', ['user' => $user, 'noti' => $noti, 'unread_noti_count' => $unread_noti_count]);
    }
}
