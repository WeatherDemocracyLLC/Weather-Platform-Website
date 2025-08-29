<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Validator;
use App\User;
use App\VoteChallenges;
use App\Push_notifications;
class VotechallengeController extends Controller
{
    

    public function votechallenge(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'competitor_id'                         => 'required|integer',
                'is_temp'                               => 'required',                
                'precipitation_id'                      => 'required',                
                'vote_temp_value'                       => 'required',
                'city'                                  => 'required',
                'city_code'                             => 'required',
                // 'max_weather'                        => 'required',
                // 'min_weather'                        => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => true, 'message' => $validator->messages()->first(), 'code' => 422]);
            }

            $res_weather = minmaxweather($request->city_code);

            $qry =  VoteChallenges::where(['user_id' => Auth::user()->id, 'competitor_id' => $request->competitor_id, 'vote_date' => $request->vote_date])->first();

            if($qry){
                return response()->json(['error' => true, 'message' => 'already submitted your challenge!'],200);
            }

            $vote_cahllenge = new VoteChallenges;
            $vote_cahllenge->user_id                =   Auth::user()->id;
            $vote_cahllenge->competitor_id          =   $request->competitor_id;
            $vote_cahllenge->is_temp                =   $request->is_temp;
            $vote_cahllenge->precipitation_id       =   $request->precipitation_id;
            $vote_cahllenge->vote_temp_value        =   $request->vote_temp_value;
            $vote_cahllenge->max_weather            =   round($res_weather->DailyForecasts[1]->Temperature->Maximum->Value);
            $vote_cahllenge->min_weather            =   round($res_weather->DailyForecasts[1]->Temperature->Minimum->Value);
            $vote_cahllenge->city                   =   $request->city;
            $vote_cahllenge->city_code              =   $request->city_code;
            $vote_cahllenge->vote_date              =   $request->vote_date;

            if($vote_cahllenge->save()){
                $userData = User::find($request->competitor_id);
                $title = "You have received a new challenge from ".Auth::user()->name;
                $fcm_key = env('FCM_KEY');
                $type = 6;

                $push = new Push_notifications;
                $push->user_id              = $request->competitor_id;
                $push->message              = $title;
                // $push->notification_data    = json_encode($data);
                $push->notification_type    = 6;
                $push->sender_id            = null;
                $push->save();

                $data = array(['user_type' => Auth::user()->user_type]);

                $badge = Push_notifications::where(['user_id' => $request->competitor_id, 'status' => null])->count();
                sendPushnotification($userData->device_token, $title, $message = 'Received new challenge!', $fcm_key, $type, $data, $userData->device_type,$badge);


                return response()->json(['success' => true, 'message' => 'data saved successfully!','data' => $vote_cahllenge], 200);
            }
        } catch  (\Exception $e) {
            return response()->json(['success' => false,'message' => $e->getMessage()], 500);
        }
    }


    public function votechallengeWeb(Request $request)
    {
        try {

            $city_data = explode(",",$request->city);
            $city       = $city_data[0];
            $state      = $city_data[1];
            $country    = $city_data[2];

            $weatherkey = env('WEATHER_KEY');

            $url = "http://dataservice.accuweather.com/locations/v1/cities/search?apikey=$weatherkey&q=$city";

            $curl = curl_init($url);
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

            $resp = curl_exec($curl);
            $json_response = json_decode($resp);
            curl_close($curl);

            /* -------------------------------------------------------------------- */
            $city_code = $json_response[0]->Key;


            $request->request->add(['city_code' => $city_code]); //add request
            $request->request->add(['city' => $city]); //add request


            $validator = Validator::make($request->all(), [
                'competitor_id'                         => 'required|integer',
                'is_temp'                               => 'required',                
                'precipitation_id'                      => 'required',                
                'vote_temp_value'                       => 'required',
                'city'                                  => 'required',
                'city_code'                             => 'required',
                // 'max_weather'                        => 'required',
                // 'min_weather'                        => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => true, 'message' => $validator->messages()->first(), 'code' => 422]);
            }



            $res_weather = minmaxweather($request->city_code);

            $qry =  VoteChallenges::where(['user_id' => Auth::user()->id, 'competitor_id' => $request->competitor_id, 'vote_date' => $request->vote_date])->first();

            if($qry){
                return response()->json(['error' => true, 'message' => 'already submitted your challenge!'],200);
            }

            $vote_cahllenge = new VoteChallenges;
            $vote_cahllenge->user_id                =   Auth::user()->id;
            $vote_cahllenge->competitor_id          =   $request->competitor_id;
            $vote_cahllenge->is_temp                =   $request->is_temp;
            $vote_cahllenge->precipitation_id       =   $request->precipitation_id;
            $vote_cahllenge->vote_temp_value        =   $request->vote_temp_value;
            $vote_cahllenge->max_weather            =   round($res_weather->DailyForecasts[1]->Temperature->Maximum->Value);
            $vote_cahllenge->min_weather            =   round($res_weather->DailyForecasts[1]->Temperature->Minimum->Value);
            $vote_cahllenge->city                   =   $request->city;
            $vote_cahllenge->city_code              =   $request->city_code;
            $vote_cahllenge->vote_date              =   date('Y-m-d', strtotime(date('Y-m-d') . ' +1 day'));

            if($vote_cahllenge->save()){
                return response()->json(['success' => true, 'message' => 'data saved successfully!','data' => $vote_cahllenge], 200);
            }
        } catch  (\Exception $e) {
            return response()->json(['success' => false,'message' => $e->getMessage()], 500);
        }
    }

    public function challengebymelist(Request $request)
    {
        try {
            $data = VoteChallenges::with(array('precipitation','compititor' => function($query){
                $query->select('id','email','name','profile_image');
            },'precipitation_compititor'))->where(['user_id' => Auth::user()->id])->orderBy('id', 'DESC')->get();
            return response()->json(['success' => true, 'message' => 'data fetched successfully!','data' => $data], 200);
        } catch  (\Exception $e) {
            return response()->json(['success' => false,'message' => $e->getMessage()], 500);
        }
    }

    public function challengebyfriendslist(Request $request)
    {
        try {
            $data = VoteChallenges::with(array('precipitation','compititor1' => function($query){
                $query->select('id','email','name','profile_image');
            },'precipitation_compititor'))->where(['competitor_id' => Auth::user()->id])->orderBy('id', 'DESC')->get();

            if ($data->count() > 0) {
                return response()->json(['success' => true, 'message' => 'data fetched successfully!','data' => $data], 200);
            } else {
                return response()->json(['success' => false, 'message' => 'data not found!'], 404);
            }
            
        } catch  (\Exception $e) {
            return response()->json(['success' => false,'message' => $e->getMessage()], 500);
        }
    }

    function minmaxweather($city_code)
    {
        try {
            $userip = $_SERVER['REMOTE_ADDR'];

            $weatherkey = env('WEATHER_KEY');
            
            $url = "https://dataservice.accuweather.com/forecasts/v1/daily/5day/$city_code?apikey=$weatherkey&language=en-us&details=true&metric=true";

            $curl = curl_init($url);
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

            //for debug only!
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

            $resp = curl_exec($curl);
            $weather_result = json_decode($resp);
            // dd($weather_result);
            curl_close($curl);

            return $weather_result;
        } catch (\Exception $e) {
            return response()->json(['success' => false,'message' => $e->getMessage()], 500);
        }
    }

    public function challengeAccept(Request $request)
    {
       try {
            // dd($request->all());

            $validator = Validator::make($request->all(), [
                'challenge_id'                          => 'required|integer',
                'vote_temp_value_by_competitor'         => 'required',
                'is_temp_by_competitor'                 => 'required',
                'precipitation_id_by_competitor'        => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => true, 'message' => $validator->messages()->first(), 'code' => 422]);
            }

            $res = VoteChallenges::find($request->challenge_id);

            if($res->is_challenge_accept == 1){
                return response()->json(['success' => true, 'message' => 'You already accepted!'], 202);
            }

            $res->vote_temp_value_by_competitor     =   $request->vote_temp_value_by_competitor;
            $res->is_challenge_accept               =   1;
            $res->is_temp_by_competitor             =   $request->is_temp_by_competitor;
            $res->precipitation_id_by_competitor    =   $request->precipitation_id_by_competitor;

            if($res->save()) {
                /* 
                    1 => user
                    2 => competitor
                    3 => tie
                    4 => no one
                */
                if($res->is_temp){
                    if($res->min_weather == $request->vote_temp_value_by_competitor){
                        $res->is_vote_accurate = 1;
                        $res->vote_challenge_status = 2;
                        $user = User::find($res->competitor_id);
                    }elseif($res->min_weather == $res->vote_temp_value){
                        $res->is_vote_accurate = 0;
                        $res->vote_challenge_status = 1;
                        $user = User::find($res->user_id);
                    }elseif($res->vote_temp_value == $res->vote_temp_value_by_competitor || $res->min_weather == $res->vote_temp_value){
                        $res->is_vote_accurate = 1;
                        $res->vote_challenge_status = 3;
                    }else{
                        $res->is_vote_accurate = 0;
                        $res->vote_challenge_status = 4;
                    }
                }else{
                    if($res->max_weather == $request->vote_temp_value_by_competitor){
                        $res->is_vote_accurate = 1;
                        $res->vote_challenge_status = 2;
                        $user = User::find($res->competitor_id);
                    }elseif($res->max_weather == $res->vote_temp_value){
                        $res->is_vote_accurate = 0;
                        $res->vote_challenge_status = 1;
                        $user = User::find($res->user_id);
                    }elseif($res->vote_temp_value == $res->vote_temp_value_by_competitor || $res->max_weather == $res->vote_temp_value){
                        $res->is_vote_accurate = 1;
                        $res->vote_challenge_status = 3;
                    }else{
                        $res->is_vote_accurate = 0;
                        $res->vote_challenge_status = 4;
                    }
                }

                if(isset($user)){
                    $user->points = $user->points + 5;
                    $user->save();
                }

                if($res->save()){
                    return response()->json(['success' => true, 'message' => 'Challenge accepted successfully!','data' => $res], 200);
                }
            }
            
            
        } catch (\Exception $e) {
            return response()->json(['success' => false,'message' => $e->getMessage()], 500);
        }
    }
}
