<?php

namespace App\Http\Controllers\Meterologists;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\QueryException;
use App\User;
use App\weathervote;
use App\precipitation;
use App\Post;
use App\Post_likes;
use App\Month_mayor;
use App\Comment;
use App\Followers;
use App\Message;
use Validator;
use Response;
use Session;
use App\butterflies_types;
use App\Push_notifications;
use Redirect;
use App\weathervote as votemodel;

class HomeController extends Controller
{
    public function dashboard(Request $request){
        $user=Auth::user();
        $postcount = Post::where(['user_id' => $user->id])->count();
        $followers = Followers::where(['followed_id' => $user->id])->count();
        $following = Followers::where(['user_id' => $user->id])->count();
        $user->last_active  = '2022-03-10 13:17:26';
        $user->followers    = $followers;
        $user->following    = $following;
        $user->post_count   = $postcount;
        $precipitation = precipitation::get();
        $userip = $request->ip();
        
        $weatherkey=env('WEATHER_KEY');
        $url = "http://dataservice.accuweather.com/locations/v1/cities/ipaddress?apikey=$weatherkey&q=$userip&language=en&details=true";

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        
        //for debug only!
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        
        $resp = curl_exec($curl);
       
        $json_response = json_decode($resp);
        
        $location_key= isset($json_response->Key)?$json_response->Key:'0';
        
        curl_close($curl);

        $url = "http://dataservice.accuweather.com/currentconditions/v1/$location_key?apikey=$weatherkey&details=true";

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        
        //for debug only!
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        
        $resp = curl_exec($curl);
        $weather_result = json_decode($resp);
        curl_close($curl);

        $followedId = Followers::where(['user_id' => $request->user_id])->pluck('followed_id');
        $followeduserId = User::where(['city' => $user->city])->pluck('id');

        $result = array_intersect($followedId->toArray(),$followeduserId->toArray());
        $currentDate = date('Y-m-d');

        array_push($result,$user->id);

        $today_votes = votemodel::with(array('user' => function ($query) {
        },'precipitation'))->whereIn('user_id', $result)->whereDate('created_at', $currentDate)->get();

        // $userlist = User::where('user_type',2)->inRandomOrder()->limit(5)->get();

        $top5user = User::where(['user_type' => 2])->orderBy('id', 'DESC')->limit(5)->get();
        $userlist = array();
        foreach ($top5user as $key => $value) {
            $var = followByMeProfile($value->id, $user->id);
            /* $value['followbyme'] = $var;
            $userlist[] = $value; */

            $value['followbyme'] = $var['followbyme'];
            $value['followrequest'] = $var['followrequest'];
            $userlist[] = $value;
        }

        $noti = Push_notifications::where(['user_id' => Auth::id()])->limit(30)->orderBy('id', 'DESC')->get();
        $unread_noti_count = Push_notifications::where(['user_id' => Auth::id(), 'status' => null])->count();

        return view('meterologists/dashboard',compact('user','precipitation','userlist','today_votes', 'noti', 'unread_noti_count'));
    }

    public function logout(){
        Auth::logout();
        Session::flash ( 'log_message', "Logged out successfully. Please login again" );
        return redirect('/login');
    }

    public function getlatlong(Request $request)
    {
        # get lat long of the user...
        $latrequest=$request->lat;
        $longrequest=$request->long;

        // http://dataservice.accuweather.com/locations/v1/cities/geoposition/search

        $weatherkey=env('WEATHER_KEY');
        $url = "http://dataservice.accuweather.com/locations/v1/cities/geoposition/search?apikey=$weatherkey&q=$latrequest,$longrequest&language=en&details=true";

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        //for debug only!
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $resp = curl_exec($curl);

        $json_response = json_decode($resp);

        $location_key= isset($json_response->Key)?$json_response->Key:'0';

        curl_close($curl);
        $url = "http://dataservice.accuweather.com/currentconditions/v1/$location_key?apikey=$weatherkey&details=true";

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        
        //for debug only!
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        
        $resp = curl_exec($curl);
        $weatherreport = json_decode($resp);
    
        if(isset($weatherreport->Code))
        $weather_result =  '';
        else
        $weather_result =  $weatherreport;
        curl_close($curl);

        return view('meterologists/weathertemp',compact('weather_result'));

    }

    public function weathervote(Request $request)
    {
        try {
            $rules = array(
                'temp' => 'required',
                'temp_value' => 'required',
                'precipitation' => 'required',

            );

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            // if ($request->has('category_id') && $request->category_id != "")
            // {
            //     $category = Category::find($request->category_id);
            // }			
            // else
            // {
            $weathervote = new weathervote();
            // }
            //     if(!empty($category))
            //     {
            $weathervote->weatherdate = now();

            $weathervote->is_temp = $request->temp;
            $weathervote->temp_value = $request->temp_value;
            $weathervote->precipitation_id = $request->precipitation;

            $weathervote->save();

            //     if($request->has('category_id'))
            //     {
            //         Session::flash ('category_message', "Category Updated Successfully.");
            //     }
            //     else
            //     {
            Session::flash('alert_message', "Category Uploaded successfully.");
            //     }				
            return redirect('/user/dashboard');
            // }
        } catch (QueryException $ex) {
            Session::flash('alert_message', $ex->getMessage());
            return redirect('/user/dashboard');
        }
    }

    public function metrologist_list(Request $request)
    {
        $user=Auth::user();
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
        }

        $noti = Push_notifications::where(['user_id' => Auth::id()])->limit(30)->orderBy('id', 'DESC')->get();
        $unread_noti_count = Push_notifications::where(['user_id' => Auth::id(), 'status' => null])->count();
        
        return view('meterologists.weathermetrologist',compact('metrologistList','user','userlist', 'noti', 'unread_noti_count'));
    }

    public function user_list(Request $request)
    {
        $user=Auth::user();
        $postcount = Post::where(['user_id' => $user->id])->count();
        $followers = Followers::where(['followed_id' => $user->id])->count();
        $following = Followers::where(['user_id' => $user->id])->count();
        $user->last_active  = '2022-03-10 13:17:26';
        $user->followers    = $followers;
        $user->following    = $following;
        $user->post_count   = $postcount;
        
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

        if($mayorthismonth){
            $home_mayor = User::with('mayor')->where(['id' => $mayorthismonth->user_id, 'city' =>  $user->city])->first();
        }else{
            $home_mayor = '';
        }
        /* ------------------------- */

        $categories = butterflies_types::with('subbutterflies')->where('id',Auth::user()->select_butterfly)->get();

        $categories = $categories->toArray();

        $noti = Push_notifications::where(['user_id' => Auth::id()])->limit(30)->get();
        $unread_noti_count = Push_notifications::where(['user_id' => Auth::id(), 'status' => null])->count();

        return view('meterologists.weatherUsers',compact('metrologistList','user','top5arr','home_mayor','categories', 'noti', 'unread_noti_count'));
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

        return view('meterologists.user_profile1', ['profile' => $profile, 'user' => $user, 'post' => $finaData, 'likebyme' => $likedbyme, 'mayor' => $mayor, 'categories' => $categories, 'noti' => $noti, 'unread_noti_count' => $unread_noti_count, 'notiReq' => $notiReq]);
    }
}
?>