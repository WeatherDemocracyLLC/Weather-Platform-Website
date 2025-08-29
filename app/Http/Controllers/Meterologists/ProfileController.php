<?php

namespace App\Http\Controllers\Meterologists;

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
    public function index()
    {
        $user = Auth::user();
        $postcount = Post::where(['user_id' => $user->id])->count();
        $followers = Followers::where(['followed_id' => $user->id])->count();
        $following = Followers::where(['user_id' => $user->id])->count();
        $user->last_active  = '2022-03-10 13:17:26';
        $user->followers    = $followers;
        $user->following    = $following;
        $user->post_count   = $postcount;
            
        $followedId = Followers::where(['user_id' => $user->id])->pluck('followed_id');

        $result = $followedId->toArray();
            
        array_push($result,$user->id);

        $getpostbyuser = Post::with(array('user','comments' => function($query) {
            $query->with('user');
        }))->whereIn('user_id',$result)->orderBy('id', 'DESC')->get();
        
        // $getpostbyuser = Post::with('user')->orderBy('id', 'DESC')->limit(10)->get();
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

                $finaData[] = $value;
            }
        }else{
            $finaData = '';
            $likedbyme = '';
        }

        $noti = Push_notifications::where(['user_id' => Auth::id()])->limit(30)->orderBy('id', 'DESC')->get();
        $unread_noti_count = Push_notifications::where(['user_id' => Auth::id(), 'status' => null])->count();

        $mayor = Month_mayor::with('mayor')->where(['user_id' => $user->id,'is_mayor' => 1])->orderBy('id', 'desc')->get();
        return view('meterologists.profile', ['user' => $user, 'post' => $finaData, 'likebyme' => $likedbyme, 'mayor' => $mayor, 'noti' => $noti, 'unread_noti_count' => $unread_noti_count]);
    }

    public function web_add_post(Request $request)
    {

        // try {
        //     $user = Auth::user();
        //     $validator_user = Validator::make($request->all(), [
        //         'post_image' => 'required',
        //         'post_image.*' => 'mimes:jpeg,png,jpg,gif,svg',
        //         'description' => 'required',
        //     ]);

        //     if ($validator_user->fails()) {
        //         return response()->json(['success' => false, 'message' => $validator_user->errors()], 400);
        //     }

        //     $data = $request->all();
        //     $post = new Post;
        //     $post->description = $request->input('description');
        //     $post->user_id = $user->id;

        //     $post_images = array();
        //     if (!empty($request->hasfile('post_image'))) {
        //         $path  = array();
        //         if ($image = $request->file('post_image')) {
        //             foreach ($image as $files) {
        //                 $filenameWithExt = $files->getClientOriginalName();
        //                 $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
        //                 $extension = $files->getClientOriginalExtension();
        //                 $mimeType = $files->getClientMimeType();
        //                 $fileNameToStore = str_replace(" ", "-", $filename) . '_' . time() . '.' . $extension;
        //                 $filePath = $files->storeAs('post', $fileNameToStore);

        //                 $post_images[] = $filePath;
        //             }

        //             $post_images = json_encode($post_images, JSON_FORCE_OBJECT);
        //         } else {
        //             $post_images = '';
        //         }
        //     }
        //     $post->post = $post_images;

        //     if ($post->save()) {
        //         return response()->json(['success' => true, 'message' => 'Post created successfully!'], 201);
        //     } else {
        //         return response()->json(['success' => false, 'message' => 'Failed to create post!'], 404);
        //     }
        // } catch (\Exception $e) {
        //     return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        // }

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

        $noti = Push_notifications::where(['user_id' => Auth::id()])->limit(30)->orderBy('id', 'DESC')->get();
        $unread_noti_count = Push_notifications::where(['user_id' => Auth::id(), 'status' => null])->count();

        return view('meterologists.user-edit-profile', ['user' => $user, 'noti' => $noti, 'unread_noti_count' => $unread_noti_count]);
    }

    public function update_profile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'phone' => 'required',
            'location' => 'required',
            // 'about' => 'required',
        ]);

        if ($validator->fails()) {
            return Redirect::back()
                ->withErrors($validator)
                ->withInput($request->input());
        }

        try {
            // dd($request->all());
            $user = Auth::user();
            $user = User::find($user->id);
            $user->name         = $request->name;
            $user->phone        = $request->phone;
            $user->city     = $request->location;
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

        $noti = Push_notifications::where(['user_id' => Auth::id()])->limit(30)->get();
        $unread_noti_count = Push_notifications::where(['user_id' => Auth::id(), 'status' => null])->count();

        $categories = butterflies_types::with('subbutterflies')->where('id',Auth::user()->select_butterfly)->get();

        $categories = $categories->toArray();
        
        if($res){
            return view('meterologists.selfpost',['post_data' => $post_data, 'user' => $user, 'noti' => $noti, 'unread_noti_count' => $unread_noti_count, 'categories' => $categories]);
        }else{
            return redirect('user/profile');
        }
    }

    public function updatepost(Request $request)
    {
        try {
            $res = Post::find($request->post_id)->update([
                'description' => $request->description]);

            return back()->with('success', 'Post updated successfully.');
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

        return view('meterologists.challenge', ['user' => $user, 'listofchallengesbyme' => $listofchallengesbyme, 'listofchallengesforme' => $listofchallengesforme, 'precipitations' => $precipitations, 'date' => $date, 'noti' => $noti, 'unread_noti_count' => $unread_noti_count]);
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

        return view('meterologists.challengeuserlist',compact('metrologistList','user','top5arr','home_mayor','precipitations','categories','noti','unread_noti_count','following'));
    }
}
