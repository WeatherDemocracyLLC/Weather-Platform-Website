<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use App\weathervote;
use App\precipitation;
use App\Post;
use App\Post_likes;
use App\Month_mayor;
use App\butterflies_types;
use App\Comment;
use App\Followers;
use App\Push_notifications;
use App\Message;
use Validator;
use Response;
use Session;
use Redirect;
use App\weathervote as votemodel;
use DB;
use \Crypt;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\QueryException;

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
        $user = Auth::user();

        if($user->select_butterfly == null){
            return redirect('badge-selection?user=' . Crypt::encryptString($user->id));
        }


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
        //dd($weather_result);
        curl_close($curl);


        $top5user = User::where(['user_type' => 3])->orderBy('id','DESC')->limit(5)->get();
        $top5arr = array();
        foreach ($top5user as $key => $value) {
            $var = followByMeProfile($value->id, $user->id);
            // $value['followbyme'] = $var;
            $value['followbyme'] = $var['followbyme'];
            $value['followrequest'] = $var['followrequest'];
            $top5arr[] = $value;
        }

        $followedId = Followers::where(['user_id' => $request->user_id])->pluck('followed_id');
        $followeduserId = User::where(['city' => $user->city])->pluck('id');

        $result = array_intersect($followedId->toArray(),$followeduserId->toArray());
        $currentDate = date('Y-m-d');

        array_push($result,$user->id);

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

        // $butterflies_types = butterflies_types::select('id','butterflies_title','butterflies_image')->where(['sub_butterflies_type' => 0,'id' => $user->select_butterfly])->first();                

        $categories = butterflies_types::with('subbutterflies')->where('id',Auth::user()->select_butterfly)->get();

        $categories = $categories->toArray();

        $today_votes = votemodel::with(array('user' => function ($query) {
        },'precipitation'))->whereIn('user_id', $result)->whereDate('created_at', $currentDate)->get();

        $noti = Push_notifications::where(['user_id' => Auth::id()])->limit(30)->orderBy('id', 'DESC')->get();
        $unread_noti_count = Push_notifications::where(['user_id' => Auth::id(), 'status' => null])->count();
        
        
        return view('user/dashboard',compact('user','precipitation','top5arr','today_votes','home_mayor', 'categories', 'noti', 'unread_noti_count'));
    }


    public function weeklyForcast(Request $request)
    {
        $ip = $request->ip();

        $weatherkey=env('WEATHER_KEY');

        // $url = "http://dataservice.accuweather.com/forecasts/v1/daily/10day/$cityKey?apikey==$weatherkey&metric=true&details=true";
        $url = "http://dataservice.accuweather.com/locations/v1/cities/geoposition/search?apikey=$weatherkey&q=$request->lat,$request->long&language=en&details=true";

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

        $url = "http://dataservice.accuweather.com/forecasts/v1/daily/10day/$location_key?apikey=$weatherkey&metric=true&details=false";
        // $url = "http://dataservice.accuweather.com/locations/v1/cities/geoposition/search?apikey=$weatherkey&q=$request->lat,$request->long&language=en&details=true";

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        
        //for debug only!
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        
        $resp = curl_exec($curl);
        $json_response = json_decode($resp);
        curl_close($curl);

        $today = date('j F');
        $dt = date('Y-m-d');
        $seventhdate = date( "Y-m-d", strtotime( "$dt +7 day" ) );
        $seventhdatef = date("j F", strtotime($seventhdate));

        $noti = Push_notifications::where(['user_id' => Auth::id()])->limit(30)->get();
        $unread_noti_count = Push_notifications::where(['user_id' => Auth::id(), 'status' => null])->count();

        return response()->json(['success' => true,'data' => $json_response, 'today' => $dt, 'lastdate' => $seventhdate , 'noti' => $noti, 'unread_noti_count' => $unread_noti_count], 200);
    }

    public function weeklyDaysForcast()
    {
        $user=Auth::user();

        $postcount = Post::where(['user_id' => $user->id])->count();
        $followers = Followers::where(['followed_id' => $user->id])->count();
        $following = Followers::where(['user_id' => $user->id])->count();
        $user->last_active  = '2022-03-10 13:17:26';
        $user->followers    = $followers;
        $user->following    = $following;
        $user->post_count   = $postcount;
        $precipitation = precipitation::get();


        $categories = butterflies_types::with('subbutterflies')->where('id',Auth::user()->select_butterfly)->get();
        $categories = $categories->toArray();
        $today = date('j F');
        $dt = date('Y-m-d');
        $seventhdate = date( "Y-m-d", strtotime( "$dt +7 day" ) );
        $seventhdatef = date("j F", strtotime($seventhdate));

        $noti = Push_notifications::where(['user_id' => Auth::id()])->limit(30)->get();
        $unread_noti_count = Push_notifications::where(['user_id' => Auth::id(), 'status' => null])->count();

        return view('user/weekly_weather',compact('user','categories','today','seventhdatef','noti', 'unread_noti_count'));
    }

    public function weeklyDaysForcastMeterologists()
    {
        $user=Auth::user();


        $postcount = Post::where(['user_id' => $user->id])->count();
        $followers = Followers::where(['followed_id' => $user->id])->count();
        $following = Followers::where(['user_id' => $user->id])->count();
        $user->last_active  = '2022-03-10 13:17:26';
        $user->followers    = $followers;
        $user->following    = $following;
        $user->post_count   = $postcount;
        $precipitation = precipitation::get();


        $categories = butterflies_types::with('subbutterflies')->where('id',Auth::user()->select_butterfly)->get();
        $categories = $categories->toArray();
        $today = date('j F');
        $dt = date('Y-m-d');
        $seventhdate = date( "Y-m-d", strtotime( "$dt +7 day" ) );
        $seventhdatef = date("j F", strtotime($seventhdate));

        $noti = Push_notifications::where(['user_id' => Auth::id()])->limit(30)->get();
        $unread_noti_count = Push_notifications::where(['user_id' => Auth::id(), 'status' => null])->count();

        return view('meterologists.weekly_weather',compact('user','categories','today','seventhdatef','noti', 'unread_noti_count'));
    }

    public function getlatlong(Request $request)
    {
        // echo 'ss'; die;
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
        //dd($weatherreport);
        if(isset($weatherreport->Code))
        $weather_result =  '';
        else
        $weather_result =  $weatherreport;
        curl_close($curl);

        return view('user/weathertemp',compact('weather_result'));
    }

    public function logout(){
        Auth::logout();
        Session::flash ( 'log_message', "Logged out successfully. Please login again" );
        return redirect('/login');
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
        $user->last_active  = $user->last_seen;
        $user->followers    = $followers;
        $user->following    = $following;
        $user->post_count   = $postcount;
        
        $top5user = User::where(['user_type' => 2])->whereNotIn('id', [Auth::id()])->orderBy('id','DESC')->limit(5)->get();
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

        return view('user.weathermetrologist',compact('metrologistList','user','top5arr','home_mayor','categories', 'noti' , 'unread_noti_count'));
    }

    public function user_list(Request $request)
    {
        $user=Auth::user();
        $postcount = Post::where(['user_id' => $user->id])->count();
        $followers = Followers::where(['followed_id' => $user->id])->count();
        $following = Followers::where(['user_id' => $user->id])->count();
        $user->last_active  = $user->last_seen;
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

        return view('user.weatherUsers',compact('metrologistList','user','top5arr','home_mayor','categories', 'noti', 'unread_noti_count'));
    }
}
