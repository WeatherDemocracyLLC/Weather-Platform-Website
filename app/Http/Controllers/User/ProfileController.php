<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\User;
use Validator;
use App\Post;
use App\Followers;
use Redirect;
use App\Post_likes;
use App\Month_mayor;
use App\VoteChallenges;
use App\precipitation;
use App\butterflies_types;
use App\topMeteorologist;
use App\Push_notifications;

class ProfileController extends Controller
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
    public function index(Request $request)
    {
        $user = Auth::user();
        $postcount = Post::where(['user_id' => $user->id])->count();
        $followers = Followers::where(['followed_id' => $user->id])->count();
        $following = Followers::where(['user_id' => $user->id])->count();
        // $user->last_active  = '2022-03-10 13:17:26';
        $user->followers    = $followers;
        $user->following    = $following;
        $user->post_count   = $postcount;
            
        $followedId = Followers::where(['user_id' => $user->id])->pluck('followed_id');

        $result = $followedId->toArray();
            
        array_push($result,$user->id);

        $getpostbyuser = Post::with(array('user','comments' => function($query) {
            $query->with('user');
        }))->whereIn('user_id',$result)->orderBy('id', 'DESC')->limit(15)->get();
        
        // $getpostbyuser = Post::with('user')->orderBy('id', 'DESC')->limit(10)->get();

        // dd($getpostbyuser);

        $url = 'http://ip-api.com/json/'.$request->ip();
        $tz = file_get_contents($url);
        $tz = json_decode($tz,true)['timezone'];

        if($getpostbyuser->count() > 0){
            $finaData = array();
            $res = array();
            foreach ($getpostbyuser as $key => $value) {
                $value['description'] = $value->description;
                $value['post'] = json_decode($value->post, true);

                $cres = Post_likes::where(['post_id' => $value->id, 'user_id' => Auth::user()->id])->count();
                if ($cres > 0) {
                    $value['likedbyme'] = 1;
                    $likedbyme = 1;
                } else {
                    $value['likedbyme'] = 0;
                    $likedbyme = 0;
                }

                $value['tz'] = $tz;

                $finaData[] = $value;
            }
        }else{
            $finaData = '';
            $likedbyme = '';
        }

        // dd($finaData);

        $mayor = Month_mayor::with('mayor')->where(['user_id' => $user->id,'is_mayor' => 1])->orderBy('id', 'desc')->get();

        $categories = butterflies_types::with('subbutterflies')->where('id',Auth::user()->select_butterfly)->get();

        $categories = $categories->toArray();

        $noti = Push_notifications::where(['user_id' => Auth::id()])->limit(30)->get();
        $unread_noti_count = Push_notifications::where(['user_id' => Auth::id(), 'status' => null])->count();

        // var_dump($user->last_seen);

        return view('user.profile', ['user' => $user, 'post' => $finaData, 'likebyme' => $likedbyme, 'mayor' => $mayor, 'categories' => $categories, 'noti' => $noti, 'unread_noti_count' => $unread_noti_count,'tz' => $tz]);
    }

    public function web_add_post(Request $request)
    {
        try {
            $user = Auth::user();
            $validator_user = Validator::make($request->all(), [
                'post_image' => 'required',
                'post_image.*' => 'mimes:jpeg,png,jpg,mp4',
                'description' => 'required',
            ],[
                'post_image.*.mimes' => 'Invalid file type. Only JPEG, PNG, JPG, and MP4 files are allowed.',
            ]);

            if ($validator_user->fails()) {
                return response()->json(['success' => false, 'message' => $validator_user->errors()], 400);
            }

            $data = $request->all();
            $post = new Post;
            $post->description = $request->input('description');
            $post->user_id = $user->id;

            
            if (!empty($request->hasfile('post_image'))) {
                if ($image = $request->file('post_image')) {
                    $post_images = array();
                    $post_video = array();

                    foreach ($image as $files) {
                        $filenameWithExt = $files->getClientOriginalName();
                        $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                        $extension = $files->getClientOriginalExtension();
                        $mimeType = $files->getClientMimeType();
                        $fileNameToStore = str_replace(" ", "-", $filename) . '_' . time() . '.' . $extension;
                        $filePath = $files->storeAs('post', $fileNameToStore);

                        if($mimeType == "video/mp4"){
                            $post_video = $filePath;
                        }else{
                            $post_video     = '';
                        }

                        if($mimeType == "image/jpeg" || $mimeType == "image/png" || $mimeType == "image/jpg"){
                            // echo "jdjjjabjsbn";
                            $post_images[] = $filePath;
                            $post_images = json_encode($post_images, JSON_FORCE_OBJECT);
                        }else{
                            $post_images    = '';
                        }
                    }
                } else {
                    $post_images    = '';
                    $post_video     = '';
                }
            }
           
            $post->post = $post_images;
            $post->post_video = $post_video;

            if ($post->save()) {
                return response()->json(['success' => true, 'message' => 'Post created successfully!'], 201);
            } else {
                return response()->json(['success' => false, 'message' => 'Failed to create post!'], 404);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function edit_profile(Request $request)
    {
        $user = Auth::user();
        $postcount = Post::where(['user_id' => $user->id])->count();
        $followers = Followers::where(['followed_id' => $user->id])->count();
        $following = Followers::where(['user_id' => $user->id])->count();
        $user->last_active  = '2022-03-10 13:17:26';
        $user->followers    = $followers;
        $user->following    = $following;
        $user->post_count   = $postcount;

        $noti = Push_notifications::where(['user_id' => Auth::id()])->limit(30)->get();
        $unread_noti_count = Push_notifications::where(['user_id' => Auth::id(), 'status' => null])->count();

        return view('user.user-edit-profile', ['user' => $user, 'noti' => $noti, 'unread_noti_count' => $unread_noti_count]);
    }

    public function update_profile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            // 'phone' => 'required',
            'location' => 'required',
            // 'about' => 'required',
        ]);
        
        if ($validator->fails()) {
            return Redirect::back()
            ->withErrors($validator)
            ->withInput($request->input());
        }
        
        // dd($request->all());
        try {
            $user = Auth::user();
            // $user = User::find($user->id);
            $user->name         = $request->name;
            $user->phone        = $request->phone;
            $user->location     = $request->location;
            // $user->about        = $request->about;

            if ($user->save()) {
                return Redirect::back()->with(['success' => 'Profile updated!']);
            }
        } catch (\Exception $e) {
            return Redirect::back()->with(['error' => $e->getMessage()]);
        }
    }

    public function changepassword(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'new_password' => 'required|string|min:8|same:confirm_password',
            'confirm_password' => 'required',
        ]);

        if ($validator->fails()) {
            return Redirect::back()
                ->withErrors($validator);
        }

        try {
            if (!(Hash::check($request->get('current_password'), Auth::user()->password))) {
                //return response()->json(['success' => false, 'message' =>'Your current password does not match.'],400);
                return Redirect::back()->with('error', 'Your current password does not match.');
            }

            if (strcmp($request->get('current_password'), $request->get('new_password')) == 0) {
                // return response()->json(['success' => false, 'message' =>'New Password cannot be same as your current password.'],400);
                return Redirect::back()->with('error', 'New Password cannot be same as your current password.');
            }
            //Change Password
            $user = Auth::user();
            $user->password = bcrypt($request->get('new_password'));
            $user->save();

            // return response()->json(['success' => true, 'message' =>'Password successfully changed!', 'data' => $user],200);
            return Redirect::back()->with('success', 'Password successfully changed!');
        } catch (\Throwable $th) {
            return Redirect::back()
                ->withErrors($validator);
        }
    }

    public function showpost($post_id)
    {
        $user = Auth::user();
        $post_data = Post::find($post_id);
        $res = Post::where(['id' => $post_id, 'user_id' => $user->id])->first();

        $categories = butterflies_types::with('subbutterflies')->where('id',Auth::user()->select_butterfly)->get();

        $categories = $categories->toArray();


        $noti = Push_notifications::where(['user_id' => Auth::id()])->limit(30)->get();
        $unread_noti_count = Push_notifications::where(['user_id' => Auth::id(), 'status' => null])->count();


        if($res){
            return view('user.selfpost',['post_data' => $post_data, 'user' => $user, 'categories' => $categories, 'noti' => $noti, 'unread_noti_count' => $unread_noti_count]);
        }else{
            return redirect('user/profile');
        }
    }

    public function updatepost(Request $request)
    {
        try {
            $res = Post::find($request->post_id)->update([
                'description' => $request->description]);

            // return back()->with('success', 'Post updated successfully.');
            return redirect('/user/profile')->with('success', 'Post updated successfully.'); 
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function challenge(Request $request)
    {
        $user = Auth::user();
        $postcount = Post::where(['user_id' => $user->id])->count();
        $followers = Followers::where(['followed_id' => $user->id])->count();
        $following = Followers::where(['user_id' => $user->id])->count();
        $user->last_active  = '2022-03-10 13:17:26';
        $user->followers    = $followers;
        $user->following    = $following;
        $user->post_count   = $postcount;

        $listofchallengesbyme = VoteChallenges::with(array('precipitation','compititor' => function($query){
            $query->select('id','email','name','profile_image');
        },'precipitation_compititor'))->where(['user_id' => Auth::user()->id])->orderBy('id','DESC')->get();

        $listofchallengesforme = VoteChallenges::with(array('precipitation','compititor1' => function($query){
            $query->select('id','email','name','profile_image');
        }))->where(['competitor_id' => Auth::user()->id])->orderBy('id','DESC')->get();

        $precipitations = precipitation::get();

        $date = date('Y-m-d');

        $noti = Push_notifications::where(['user_id' => Auth::id()])->limit(30)->get();
        $unread_noti_count = Push_notifications::where(['user_id' => Auth::id(), 'status' => null])->count();

        // dd($listofchallengesbyme);

        return view('user.challenge', ['user' => $user, 'listofchallengesbyme' => $listofchallengesbyme, 'listofchallengesforme' => $listofchallengesforme, 'precipitations' => $precipitations, 'date' => $date, 'noti' => $noti, 'unread_noti_count' => $unread_noti_count]);
    }

    public function challenge_vote_details(Request $request)
    {
        if($request->challengeId != ''){
            $listofchallengesbyme = VoteChallenges::with(array('precipitation','compititor' => function($query){
                $query->select('id','email','name','profile_image');
            },'precipitation_compititor'))->where(['user_id' => Auth::user()->id, 'id' => $request->challengeId])->orderBy('id','DESC')->first();
        }

        return response()->json(['success' => true, 'message' => 'data fetched successfully!','data' => $listofchallengesbyme], 200);        
    }

    public function challengeuserlist(Request $request)
    {
        $user=Auth::user();
        $postcount = Post::where(['user_id' => $user->id])->count();
        $followers = Followers::where(['followed_id' => $user->id])->count();
        $following = Followers::where(['user_id' => $user->id])->count();
        // dd($following);
        $user->last_active  = '2022-03-10 13:17:26';
        $user->followers    = $followers;
        $user->following    = $following;
        $user->post_count   = $postcount;

        // dd($user);
        
        $top5user = User::where(['user_type' => 3])->orderBy('id','DESC')->limit(5)->get();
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

            $mayorthismonth = Month_mayor::where(['month_year' => $month_year, 'is_mayor' =>  1])->first();
            
            if($mayorthismonth != null){
                $home_mayor = User::with('mayor')->where(['id' => $mayorthismonth->user_id, 'city' =>  $user->city])->first();
            }else{
                $home_mayor = '';
            }        
        /* ------------------------- */

            $precipitations = precipitation::get();

            // dd($precipitations->toArray());

            if ($user->select_butterfly != null) {
                $butterflies_types = butterflies_types::select('id','butterflies_title','butterflies_image')->where(['sub_butterflies_type' => 0,'id' => $user->select_butterfly])->first();                
                
                $categories = butterflies_types::with('subbutterflies')->where('id',$butterflies_types->id)->get();
                
            } else {
                $categories = null;
            }
            
            $user->butterflies = $categories;

            $noti = Push_notifications::where(['user_id' => Auth::id()])->limit(30)->get();
            $unread_noti_count = Push_notifications::where(['user_id' => Auth::id(), 'status' => null])->count();

            $following = $user->following;

        return view('user.challengeuserlist',compact('metrologistList','user','top5arr','home_mayor','precipitations','categories','noti','unread_noti_count','following'));
    }


    public function user_profile($id)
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


        $postcount = Post::where(['user_id' => $user->id])->count();
        $followers = Followers::where(['followed_id' => $user->id])->count();
        $following = Followers::where(['user_id' => $user->id])->count();
        $user->last_active  = '2022-03-10 13:17:26';
        $user->followers    = $followers;
        $user->following    = $following;
        $user->post_count   = $postcount;
            
        $followedId = Followers::where(['user_id' => $id])->pluck('followed_id');

        $result = $followedId->toArray();
            
        array_push($result,$user->id);

        $getpostbyuser = Post::with(array('user','comments' => function($query) {
            $query->with('user');
        }))->where('user_id',$id)->orderBy('id', 'DESC')->limit(15)->get();
        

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

        return view('user.user_profile1', ['profile' => $profile, 'user' => $user, 'post' => $finaData, 'likebyme' => $likedbyme, 'mayor' => $mayor, 'categories' => $categories, 'noti' => $noti, 'unread_noti_count' => $unread_noti_count, 'notiReq' => $notiReq]);
    }

    
    public function deletePost(Request $request)
    {
        try {
            // dd($request->all());
            $post = Post::where(['id' => $request->_post_id])->delete();

            return response()->json(['success' => true, 'message' => 'Post deleted successfully.'], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 409);
        }
    }


    public function topfiveuser(Request $request)
    {
        $user = Auth::user();
        $postcount = Post::where(['user_id' => $user->id])->count();
        $followers = Followers::where(['followed_id' => $user->id])->count();
        $following = Followers::where(['user_id' => $user->id])->count();
        $user->last_active  = '2022-03-10 13:17:26';
        $user->followers    = $followers;
        $user->following    = $following;
        $user->post_count   = $postcount;
        
        try {
            $previous_month = date('m', strtotime('-1 month'));
            $year = date('Y');
            $data = topMeteorologist::with('metrologist')->where(['month_year' => "$year-$previous_month"])->orderBy('number_of_accurate_votes', 'DESC')->limit(5)->get();

            if($data->isNotEmpty()){
                $data = $data;
            }else{
                $previous_month = date('m', strtotime('-1 month'));
                $year = date('Y');
                $data = topMeteorologist::with('metrologist')->orderBy('number_of_accurate_votes', 'DESC')->limit(5)->get();
            }

            $finalArr = array();

            foreach ($data as $key => $value) {
                $value['metrologist']['percentage'] = $value['vote_accuracy'];
                $value['metrologist']['month'] = $value['month_year'];
                $finalArr[] = $value->metrologist;
            }

            $array_result = $finalArr;


            $categories = butterflies_types::with('subbutterflies')->where('id',Auth::user()->select_butterfly)->get();

            $categories = $categories->toArray();

            $noti = Push_notifications::where(['user_id' => Auth::id()])->limit(30)->get();
            $unread_noti_count = Push_notifications::where(['user_id' => Auth::id(), 'status' => null])->count();


            return view('user.topweathermetrologist', ['user' => $user,'metrologistList' => $array_result, 'categories' => $categories, 'noti' => $noti, 'unread_noti_count' => $unread_noti_count]);

            // return response()->json(['success' => true, 'data' => $array_result, 'message' => "Top 5 $param fetched successfully!"], 201);
        } catch (\Exception $e) {
            // return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
