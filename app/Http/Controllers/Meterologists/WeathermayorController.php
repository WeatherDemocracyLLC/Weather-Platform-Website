<?php

namespace App\Http\Controllers\Meterologists;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\User;
use App\Post;
use App\Followers;
use App\Month_mayor;
use App\butterflies_types;
use App\Push_notifications;


class WeathermayorController extends Controller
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
        // select all users except logged in user
        /* $user=Auth::user();
        $postcount = Post::where(['user_id' => $user->id])->count();
        $followers = Followers::where(['followed_id' => $user->id])->count();
        $following = Followers::where(['user_id' => $user->id])->count();
        $user->last_active  = '2022-03-10 13:17:26';
        $user->followers    = $followers;
        $user->following    = $following;
        $user->post_count   = $postcount;

        $top5user = User::where(['user_type' => 2])->orderBy('id','DESC')->limit(5)->get();
        $userlist = array();
        foreach ($top5user as $key => $value) {
            $var = followByMeProfile($value->id, $user->id);
            $value['followbyme'] = $var;
            $userlist[] = $value;
        } */


            $user=Auth::user();
            $postcount = Post::where(['user_id' => $user->id])->count();
            $followers = Followers::where(['followed_id' => $user->id])->count();
            $following = Followers::where(['user_id' => $user->id])->count();
            $user->last_active  = '2022-03-10 13:17:26';
            $user->followers    = $followers;
            $user->following    = $following;
            $user->post_count   = $postcount;
    
            $top5user = User::where(['user_type' => 2])->orderBy('id','DESC')->limit(5)->get();
            $top5arr = array();
            foreach ($top5user as $key => $value) {
                $var = followByMeProfile($value->id, $user->id);
                $value['followbyme'] = $var;
                $top5arr[] = $value;
            }
    
            /* mayor on home page ticket */
            $month = date("m", strtotime("first day of previous month"));
            $year = date('Y');
            $month_year =  "$year-$month";

            // dd($month_year);
    
            $mayorthismonth = Month_mayor::where(['month_year' => $month_year, 'is_mayor' =>  1])->first();
            if($mayorthismonth){
                $home_mayor = User::with('mayor')->where(['id' => $mayorthismonth->user_id, 'city' =>  $user->city])->first();
            }else{
                $home_mayor = '';
            }
            
            $categories = butterflies_types::with('subbutterflies')->where('id',Auth::user()->select_butterfly)->get();
    
            $categories = $categories->toArray();
    
            $noti = Push_notifications::where(['user_id' => Auth::id()])->limit(30)->get();
            $unread_noti_count = Push_notifications::where(['user_id' => Auth::id(), 'status' => null])->count();


            return view('meterologists.weathermayor', ['user' => $user,'userlist' => $top5arr,'home_mayor' => $home_mayor, 'categories' => $categories, 'noti' => $noti, 'unread_noti_count' => $unread_noti_count]);
        // return view('meterologists.weathermayor', ['user' => $user,'userlist' => $userlist]);
        
    }

}
