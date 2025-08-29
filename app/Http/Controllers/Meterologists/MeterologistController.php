<?php

namespace App\Http\Controllers\Meterologists;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\User;
use App\Followers;
use App\Post;
use App\Post_likes;
use App\Comment;
use App\weathervote;
use App\Month_mayor;
use App\butterflies_types;
use DateTime;
use App\Push_notifications;
class MeterologistController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {
        
        $user = Auth::user();
        $profile = User::find($id);
        $postcount = Post::where(['user_id' => $id])->count();
        $followers = Followers::where(['followed_id' => $id])->count();
        $following = Followers::where(['user_id' => $id])->count();
        $profile->last_active  = '2022-03-10 13:17:26';
        $profile->followers    = $followers;
        $profile->following    = $following;
        $profile->post_count   = $postcount;
            
        // $followedId = Followers::where(['user_id' => $id])->pluck('followed_id');

        $getpostbyuser = Post::with(array('user','comments' => function($query) {
            $query->with('user');
        }))->where('user_id',$id)->orderBy('id', 'DESC')->get();

        $var = followByMeProfile($id, $user->id);

        $profile->followbyloginuser = $var;

        $finaData = array();
        $res = array();

        if($getpostbyuser->count() > 0){
            $finaData = array();
            $res = array();
            foreach ($getpostbyuser as $key => $value) {
                $value['description'] = $value->description;
                $value['post'] = json_decode($value->post, true);

                $cres = Post_likes::where(['post_id' => $value->id, 'user_id' => $id])->count();
                if ($cres > 0) {
                    $value['likedbyme'] = 1;
                    $likedbyme = 1;
                } else {
                    $value['likedbyme'] = 0;
                    $likedbyme = 0;
                }

                $finaData[] = $value;
            }
        }else{
            $finaData = '';
            $likedbyme = '';
        }

        /* $getpostbyuser = Post::select('post')->where(['user_id' =>  $id])->orderBy('id', 'DESC')->get();
        $imgData = array();
        foreach posts($getpostbyuser as $key => $value) {
            $value['post'] = json_decode($value->post, true);
            foreach ($value['post'] as $key1 => $value1) {
                $imgData[] = $value1;
            }
        } */

        $getpostbyuser = Post::where(['user_id' =>  $id])->orderBy('id', 'DESC')->get();
        
        $imgData = array();
        foreach ($getpostbyuser as $key => $value) {
            
            if(!empty($value->post)){
                $value['post'] = json_decode($value->post, true);
                foreach ($value['post'] as $key1 => $value1) {
                    $imgData['post'][] = $value1;
                }
            }

            if(!empty($value->post_video)){                
                $imgData['post'][] = $value->post_video;
            }
        }
        
        $mayor = Month_mayor::with('mayor')->where(['user_id' => $id,'is_mayor' => 1])->orderBy('id', 'desc')->get();

        $categories = butterflies_types::with('subbutterflies')->where('id',Auth::user()->select_butterfly)->get();

        $categories = $categories->toArray();

        $noti = Push_notifications::where(['user_id' => Auth::id()])->limit(30)->get();
        $unread_noti_count = Push_notifications::where(['user_id' => Auth::id(), 'status' => null])->count();

        $notiReq = Push_notifications::where(['user_id' => Auth::id(), 'sender_id' => $id])->first();

        $var = followByMeProfile($id, Auth::id());

        $param = $var['followrequest'];

        $user->followbyme       = $var['followbyme'];
        $user->followRequest    = $param;

        if($user->user_type!=2){
            return view('meterologists.profile1', ['user' => $user, 'post' => $finaData, 'likebyme' => $likedbyme, 'profile' => $profile, 'mayor' => $mayor, 'posts' => $imgData, 'categories' => $categories, 'noti' => $noti, 'unread_noti_count' => $unread_noti_count, 'notiReq' => $notiReq]);
        }

         else{
            return view('meterologists.profile2', ['user' => $user, 'post' => $finaData, 'likebyme' => $likedbyme, 'profile' => $profile, 'mayor' => $mayor, 'posts' => $imgData, 'categories' => $categories, 'noti' => $noti, 'unread_noti_count' => $unread_noti_count, 'notiReq' => $notiReq]);
         }
        
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
