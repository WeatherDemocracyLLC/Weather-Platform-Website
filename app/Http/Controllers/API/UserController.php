<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Validator;
use Response;
use Session;
use Redirect;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\QueryException;
use DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerifyOtp;
use App\Mail\ForgotOtp;
use App\User;
use App\Contactus;
use App\Pages;
use App\{Followers,Push_notifications};
use App\Post;
use App\Post_likes;
use App\Month_mayor;
use App\butterflies_types;
use App\Comment;
use App\weathervote as votemodel;
use App\weathervote;
use App\Alerts;
use App\topMeteorologist;
use PhpParser\Node\Expr\Print_;
use DateTime;
use PhpParser\Node\Stmt\TryCatch;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;
use Pusher\PushNotifications\PushNotifications;
use Pusher\PushNotifications\PusherPushNotifications;
use Pusher\Pusher;


class UserController extends Controller
{
    public function register(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|min:3',
                'email' => 'required|email|unique:users',
                'password' => 'required|min:2|max:16',
                'city' => 'required',
                'user_type' => 'required|numeric',
                'zipcode'   =>  'required',
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => true, 'message' => $validator->messages()->first(), 'code' => 422]);
            } else {
                if ($request->has('email') && $request->email != '') {
                    if (!filter_var($request->input('email'), FILTER_VALIDATE_EMAIL)) {
                        $result['code'] = 400;
                        $result['error'] = true;
                        $result['message'] = "Enter proper email address.";
                        return response()->json($result);
                    }
                }
                if ($request->has('password') && $request->password != '') {
                    if (!filter_var($request->input('password'))) {
                        $result['code'] = 400;
                        $result['error'] = true;
                        $result['message'] = "Please enter a valid password having 8 to 16 characters with atleast one special character,one number and one uppercase character.";
                        return response()->json($result);
                    }
                }
                $user = new User();
                if ($request->user_type == '3') {
                    if (!$request->has('meterologist_docs')) {
                        return response()->json(['error' => true, 'message' => 'Please choose document for verification', 'code' => 422]);
                    }
                    if (request()->meterologist_docs) {
                        $imageName = time() . '.' . request()->meterologist_docs->getClientOriginalExtension();
                        request()->meterologist_docs->move(public_path('uploads/meterologist_docs'), $imageName);
                        $user->meterologist_docs = $imageName;
                    }
                }
                $user->name = $request->input('name');
                $user->email = $request->input('email');
                $user->city = $request->input('city');
                $user->city_lat = $request->input('city_lat');
                $user->city_long = $request->input('city_long');
                $user->state = $request->input('state');
                $user->country = $request->input('country');
                $user->user_type = $request->input('user_type');
                $user->zipcode = $request->input('zipcode');
                $user->status = '2';
                $user->is_verify = 0;
                $user->password = bcrypt($request->input('password'));
                if ($request->has('device_type') && $request->device_type != '') {
                    $user->device_type = $request->device_type;
                    // $user->save();
                }
                if ($request->has('device_token') && $request->device_token != '') {
                    $user->device_token = $request->device_token;
                    // $user->save();
                }

                /* ----------------------------for city code ---------------------------- */

                $weatherkey = env('WEATHER_KEY');
                // dd($weatherkey);
                $city = $request->input('city');
                $url = "http://dataservice.accuweather.com/locations/v1/cities/search?apikey=$weatherkey&q=$city";

                $curl = curl_init($url);
                curl_setopt($curl, CURLOPT_URL, $url);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

                //for debug only!
                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

                $resp = curl_exec($curl);

                $json_response = json_decode($resp);

                curl_close($curl);

                /* -------------------------------------------------------------------- */
                $user->city_code = $json_response[0]->Key;

                /* print_r($user->city_code);
                die("------"); */

                if ($user->save()) {
                    $result['code'] = 200;
                    $result['error'] = false;
                    $result['message'] = "OTP successfully sent on your registered email.";
                    $result['data'] = $user;
                    return response()->json($result);
                } else {
                    $result['code'] = 500;
                    $result['error'] = true;
                    $result['message'] = 'Something Went wrong please try again';
                    return response()->json($result);
                }
            }
        } catch (QueryException $ex) {
            $result['code'] = 400;
            $result['error'] = true;
            $result['message'] = $ex->getMessage();
            return response()->json($result);
        }
    }

    public function get_static_content(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_type' => 'required|numeric',
            ]);
            if ($validator->fails()) {
                return response()->json(['error' => true, 'message' => $validator->messages()->first(), 'code' => 422]);
            }
            $static_data['terms_and_conditions'] = Pages::where('user_type', $request->user_type)->where('page_type', 'terms_service')->first()->content;
            $static_data['privacy_policy'] = Pages::where('user_type', $request->user_type)->where('page_type', 'privacy_policy')->first()->content;
            $result['code'] = 200;
            $result['error'] = false;
            $result['message'] = "Static Data.";
            $result['data'] = $static_data;
            return response()->json($result);
        } catch (QueryException $ex) {
            $result['code'] = 500;
            $result['error'] = true;
            $result['message'] = $ex->getMessage();
            return response()->json($result);
        }
    }

    public function email_verfiy(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'user_type' => 'required|numeric',
            ]);
            if ($validator->fails()) {
                return response()->json(['error' => true, 'message' => $validator->messages()->first(), 'code' => 422]);
            }

            $user_data = User::where(['email' => $request->input('email')])->where(['user_type' => $request->input('user_type')])->first();
            if ($user_data) {
                $rndno = rand(1000, 9999); //OTP generate
                User::where('email', $user_data->email)->update(['verify_otp' => $rndno]);

                
                Mail::to($user_data->email)->send(new VerifyOtp($user_data->name, $rndno));

                $user_data->verify_otp_timestamp = Carbon::now();
                $user_data->save();

                $result['code'] = 200;
                $result['error'] = false;
                $result['message'] = 'OTP sent to registered email-id';
                $result['otp'] = $rndno;
                return response()->json($result);
            } else {
                $result['code'] = 400;
                $result['error'] = true;
                $result['message'] = 'Please try with registered email id';
                return response()->json($result);
            }
        } catch (QueryException $ex) {
            $result['code'] = 500;
            $result['error'] = true;
            $result['message'] = $ex->getMessage();
            return response()->json($result);
        }
    }

    public function verify_otp(Request $request)
    {
        
        try {
            $validator = Validator::make($request->all(), [
                'otp'      => 'required|numeric',
                'email'         => 'required|email',
            ]);
            if ($validator->fails()) {
                return response()->json(['error' => true, 'message' => $validator->messages()->first(), 'code' => 422]);
            } else {
                $check = User::where(['email' => $request->input('email')])->where(['verify_otp' => $request->input('otp')])->first();

                if ($check) {

                    $expiryTime = Carbon::parse($check->verify_otp_timestamp)->addMinutes(1);

                    if(Carbon::now() > $expiryTime->isFuture()){
                        $check->verify_otp = null;
                        $check->save();
                        $result['code'] = 400;
                        $result['error'] = true;
                        $result['message'] = 'Your OTP is exipred, please resend OTP';
                        return response()->json($result);
                        
                    }else{
                        $check->verify_otp = null;
                        $check->status = '1';
                        $check->is_verify = 1;
                        
                        //if(Auth::user()->AauthAcessToken()->delete()){
                            if($check->save()){                                            
                            

                                $result['code'] = 200;
                                $result['error'] = false;
                                $result['token'] = $check->createToken('MyApp')->accessToken;
                                $result['message'] = 'OTP verified successfully';
    
                                
                                return response()->json($result);
                            }
                        //}                      
                        
                        // User::where('email', $check->email)->update(['status' => '1', 'is_verify' => 1]);
                        
                    }

                    
                } else {
                    $result['code'] = 400;
                    $result['error'] = true;
                    $result['message'] = 'Please enter valid OTP';
                    return response()->json($result);
                }
            }
        } catch (QueryException $ex) {
            $result['code'] = 500;
            $result['error'] = true;
            $result['message'] = $ex->getMessage();
            return response()->json($result);
        }
    }

    public function login(Request $request)
    {
        // dd(34);
        try {
            $validator = Validator::make($request->all(), [
                'email'         => 'required|email',
                'password'         => 'required',
                'user_type'         => 'required|numeric',
            ]);
            if ($validator->fails()) {
                return response()->json(['error' => true, 'message' => $validator->messages()->first(), 'code' => 422]);
            } else {
                if (Auth::attempt(['email' => request('email'), 'password' => request('password'), 'user_type' => request('user_type'), 'status' => 1])) {
                    $user = Auth::user();
                    if ($request->has('device_type') && $request->device_type != '') {
                        $user->device_type = $request->device_type;
                        $user->save();
                    }
                    if ($request->has('device_token') && $request->device_token != '') {
                        $user->device_token = $request->device_token;
                        $user->save();
                    }
                    $message = 'Logged in successfully';
                    $base_url = env('APP_URL') . "/public/uploads";
                    $details = User::select('*', DB::raw("'$base_url' as base_url"))->where('users.id', $user->id)->first();
                    $result['code'] = 200;
                    $result['error'] = false;
                    $result['message'] = 'Logged in successfully';
                    // $token = "";
                    // if(Auth::user()->status=='1')
                    // {
                    Auth::user()->AauthAcessToken()->delete();
                    $token =  $user->createToken('MyApp')->accessToken;
                    // }
                    $result['token'] = $token;
                    $result['data'] = $details;
                    $result['status'] = $details->status;
                    return response()->json($result);
                } else {
                    if(Auth::attempt(['email' => request('email'), 'password' => request('password'), 'user_type' => request('user_type'), 'status' => 2])){
                        $result['code'] = 200;
                        $result['error'] = false;
                        $result['message'] = 'Please verify your account!!!';
                        $result['status'] = 2;
                        return response()->json($result);
                    }else{
                        $result['code'] = 400;
                        $result['error'] = true;
                        $result['message'] = 'Invalid Credentials Or Your account is in-active';
                        return response()->json($result);
                    }
                }
            }
        } catch (QueryException $ex) {
            $result['code'] = 500;
            $result['error'] = true;
            $result['message'] = $ex->getMessage();
            return response()->json($result);
        }
    }

    public function forgot_password(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email'         => 'required|email',
                'user_type'         => 'required|numeric',
            ]);
            if ($validator->fails()) {
                return response()->json(['error' => true, 'message' => $validator->messages()->first(), 'code' => 422]);
            } else {
                $user_data = User::where('email', $request->email)->where('user_type', $request->user_type)->first();
                if ($user_data) {
                    $rndno = rand(1000, 9999); //OTP generate
                    User::where('email', $user_data->email)->update(['otp' => $rndno]);
                    Mail::to($user_data->email)->send(new ForgotOtp($user_data->name, $rndno));
                    $result['code'] = 200;
                    $result['error'] = false;
                    $result['message'] = 'OTP sent successfully on registered email-id';
                    $result['otp'] = $rndno;
                    return response()->json($result);
                } else {
                    $result['code'] = 400;
                    $result['error'] = true;
                    $result['message'] = 'Please try with registered email-id';
                    return response()->json($result);
                }
            }
        } catch (QueryException $ex) {
            $result['code'] = 500;
            $result['error'] = true;
            $result['message'] = $ex->getMessage();
            return response()->json($result);
        }
    }

    public function verify_forgot_otp(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'otp'      => 'required|numeric',
                'email'         => 'required|email',
            ]);
            if ($validator->fails()) {
                return response()->json(['error' => true, 'message' => $validator->messages()->first(), 'code' => 422]);
            } else {
                $check = User::where(['email' => $request->input('email')])->where(['otp' => $request->input('otp')])->first();
                if ($check) {
                    $result['code'] = 200;
                    $result['error'] = false;
                    $result['message'] = 'OTP verified successfully';
                    return response()->json($result);
                } else {
                    $result['code'] = 400;
                    $result['error'] = true;
                    $result['message'] = 'Please enter valid OTP';
                    return response()->json($result);
                }
            }
        } catch (QueryException $ex) {
            $result['code'] = 500;
            $result['error'] = true;
            $result['message'] = $ex->getMessage();
            return response()->json($result);
        }
    }

    public function reset_password(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email|max:191',
                'new_password' => 'required|same:confirm_password',
                'confirm_password' => 'required'
            ]);
            if ($validator->fails()) {
                return response()->json(['error' => true, 'message' => $validator->messages()->first(), 'code' => 422]);
            } else {
                $user_data = User::where(['email' => $request->input('email')])->first();
                if ($user_data) {
                    $password = bcrypt($request->new_password);
                    User::where('email', $request->email)
                        ->update(['password' => $password, 'otp' => null]);
                    $result['code'] = 200;
                    $result['error'] = false;
                    $result['message'] = 'Password reset successfully';
                    return response()->json($result);
                } else {
                    $result['code'] = 400;
                    $result['error'] = true;
                    $result['message'] = 'Please try with registered email-id';
                    return response()->json($result);
                }
            }
        } catch (QueryException $ex) {
            $result['code'] = 500;
            $result['error'] = true;
            $result['message'] = $ex->getMessage();
            return response()->json($result);
        }
    }

    public function logout(Request $request)
    {
        try {
            $user = Auth::user();
            if (Auth::check()) {
                Auth::user()->AauthAcessToken()->delete();

                $users = Auth::user();
                $users->device_token = null;
                $users->save();

                $result['code'] = 200;
                $result['error'] = false;
                $result['message'] = 'Logged out successfully';
                return response()->json($result);
            } else {
                $result['code'] = 401;
                $result['error'] = true;
                $result['message'] = 'Unauthenticated';
                return response()->json($result);
            }
        } catch (QueryException $ex) {
            $result['code'] = 500;
            $result['error'] = true;
            $result['message'] = $ex->getMessage();
            return response()->json($result);
        }
    }

    public function weathervoteApi(Request $request)
    {
        try {
            $user = Auth::user();

            $validator = Validator::make($request->all(), [
                'is_temp' => 'required',
                'temp_value' => 'required',
                'precipitation_id' => 'required',
                'weatherdate' => 'required'
            ]);

            $res_weather = minmaxweather($user->city_code);

            $datetime = new DateTime('tomorrow');
            $dateoftommorow =  $datetime->format('Y-m-d');

            $dateaftertommorow = new DateTime('tomorrow + 1day');
            $dateofaftertommorow = $dateaftertommorow->format('Y-m-d');

            if ($validator->fails()) {
                return response()->json(['error' => true, 'message' => $validator->messages()->first(), 'code' => 422]);
            } else {

                if ($request->input('weatherdate') == $dateoftommorow) {
                    if ($request->input('is_temp') == 1) {

                        $max_temprature = round($res_weather->DailyForecasts[1]->Temperature->Maximum->Value);
                        $minueone   = $max_temprature-1;
                        $minuetwo   = $max_temprature-2;
                        $plusone    = $max_temprature+1;
                        $plustwo    = $max_temprature+2;

                        if ($minuetwo <= $request->input('temp_value') && $request->input('temp_value') <= $plustwo) {
                            $vote_accurate = 1;
                        }else{
                            $vote_accurate = 2;
                        }
                    } else {

                        $min_temprature = round($res_weather->DailyForecasts[1]->Temperature->Minimum->Value);
                        $minueone   = $min_temprature-1;
                        $minuetwo   = $min_temprature-2;
                        $plusone    = $min_temprature+1;
                        $plustwo    = $min_temprature+2;

                        if ($minuetwo <= $request->input('temp_value') && $request->input('temp_value') <= $plustwo) {
                            $vote_accurate = 1;
                        }else{
                            $vote_accurate = 2;
                        }
                    }
                } elseif ($request->input('weatherdate') == $dateofaftertommorow) {
                    if ($request->input('is_temp') == 1) {

                        $max_temprature = round($res_weather->DailyForecasts[2]->Temperature->Maximum->Value);
                        $minueone   = $max_temprature-1;
                        $minuetwo   = $max_temprature-2;
                        $plusone    = $max_temprature+1;
                        $plustwo    = $max_temprature+2;

                        if ($minuetwo <= $request->input('temp_value') && $request->input('temp_value') <= $plustwo) {
                            $vote_accurate = 1;
                        }else{
                            $vote_accurate = 2;
                        }
                    } else {

                        $min_temprature = round($res_weather->DailyForecasts[2]->Temperature->Minimum->Value);
                        $minueone   = $min_temprature-1;
                        $minuetwo   = $min_temprature-2;
                        $plusone    = $min_temprature+1;
                        $plustwo    = $min_temprature+2;


                        if ($minuetwo <= $request->input('temp_value') && $request->input('temp_value') <= $plustwo) {
                            $vote_accurate = 1;
                        }else{
                            $vote_accurate = 2;
                        }
                    }
                }

                $weathervote = new votemodel();
                $weathervote->is_temp = $request->input('is_temp');
                $weathervote->temp_value = $request->input('temp_value');
                $weathervote->precipitation_id = $request->input('precipitation_id');
                $weathervote->user_id = $user->id;
                $weathervote->weatherdate = $request->input('weatherdate');


                if ($request->input('weatherdate') == $dateoftommorow) {
                    $weathervote->max_weather = round($res_weather->DailyForecasts[1]->Temperature->Maximum->Value);
                    $weathervote->min_weather = round($res_weather->DailyForecasts[1]->Temperature->Minimum->Value);
                } elseif ($request->input('weatherdate') == $dateofaftertommorow) {
                    $weathervote->max_weather = round($res_weather->DailyForecasts[2]->Temperature->Maximum->Value);
                    $weathervote->min_weather = round($res_weather->DailyForecasts[2]->Temperature->Minimum->Value);
                }

                $weathervote->vote_accurate = $vote_accurate;
                if ($request->input('weatherdate') == $dateoftommorow) {
                    $voteTm = votemodel::where(['weatherdate' => $request->input('weatherdate'), 'user_id' =>  $user->id])->whereDate('created_at', '=', date('Y-m-d'))->count();

                    if ($voteTm > 0) {
                        return response()->json(['success' => true, 'message' => 'You already vote for tommorow!', 'code' => 200]);
                    }
                }

                if ($request->input('weatherdate') == $dateofaftertommorow) {
                    $voteDotm = votemodel::where(['weatherdate' => $request->input('weatherdate'), 'user_id' =>  $user->id])->whereDate('created_at', '=', date('Y-m-d'))->count();

                    if ($voteDotm > 0) {
                        return response()->json(['success' => true, 'message' => 'You already vote for date after tommorow!', 'code' => 200]);
                    }
                }

                if ($weathervote->save()) {

                    $user->points = $user->points + 1;
                    $user->save();

                    $result['code'] = 200;
                    $result['error'] = false;
                    $result['message'] = "Voted Successfully.";
                    $result['data'] = $weathervote;
                    return response()->json($result);
                } else {
                    $result['code'] = 500;
                    $result['error'] = true;
                    $result['message'] = 'Something Went wrong please try again';
                    return response()->json($result);
                }
            }
        } catch (QueryException $ex) {
            $result['code'] = 400;
            $result['error'] = true;
            $result['message'] = $ex->getMessage();
            return response()->json($result);
        }
    }

    public function get_details()
    {
        try {
            $user = Auth::user();

            $userr['id'] = $user->id;
            $userr['name'] = $user->name;
            $userr['mobile'] = $user->mobile;
            $userr['email'] = $user->email;
            $userr['profile_image'] = $user->profile_image;
            return response()->json(['status_code' => 200, 'success' => true, 'message' => 'Your details are as follow', 'data' => $userr]);
        } catch (\Exception $e) {
            return response()->json(['status_code' => 500, 'success' => false, 'message' => $e->getMessage(), 'data' => null]);
        }
    }

    public function update_profile(Request $request)
    {
        try {
            $user = Auth::user();
            $data = array('data' => 'data');

            $validator_user = Validator::make($request->all(), [
                'name' => 'required',
                'phone' => 'required|max:11|min:4',
                'city'  => 'required',
                // 'email' => 'required|string|email|unique:users',
                // 'profile_image' => 'mimes:jpeg,png,jpg',
            ]);

            if ($validator_user->fails()) {
                return response()->json(['success' => false, 'message' => $validator_user->errors()], 400);
            }

            if (isset($request->email)) {
                if ($request->email != $user->email) {
                    $emailVali = Validator::make($request->all(), [
                        'email' => 'required|string|email|unique:users',
                    ]);
                } else {
                    $emailVali = Validator::make($request->all(), [
                        'email' => 'required|string|email',
                    ]);
                }

                if ($emailVali->fails()) {
                    return response()->json(['success' => false, 'message' => $emailVali->errors()], 400);
                }
            }

            $userid = User::find($user->id);
            /* $arr = array(
                'name'  => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
                'city'  => $request->city,
            ); */

            $userid->name  = $request->name;
            $userid->phone = $request->phone;
            // $userid->email = $request->email;
            $userid->city  = $request->city;

            $userid->save();

            if ($userid) {
                $data = User::find($user->id);
                return response()->json(['success' => true, 'message' => 'Profile is updated.', 'data' => $data], 200);
            } else {
                return response()->json(['success' => false, 'message' => 'There is error in updating your profile, Please update after sometime.'], 400);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function updateProfileimage(Request $request)
    {
        $user = Auth::user();
        try {
            $validator_user = Validator::make($request->all(), [
                'profile_image' => 'mimes:jpeg,png,jpg',
            ]);

            if ($validator_user->fails()) {
                return response()->json(['success' => false, 'message' => $validator_user->errors()], 400);
            }

            

            if ($request->hasFile('profile_image')) {
                if ($user->profile_image != '') {
                    if (file_exists(storage_path('app') . '/' . $user->profile_image)) {
                        unlink(storage_path('app') . '/' . $user->profile_image);
                    }
                }

                $files = $request->file('profile_image');
                $filenameWithExt = $files->getClientOriginalName();
                $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                $extension = $files->getClientOriginalExtension();
                $mimeType = $files->getClientMimeType();
                $fileNameToStore = str_replace(" ", "-", $filename) . '_' . time() . '.' . $extension;
                $filePath = $files->storeAs('profile_image', $fileNameToStore);
                $user->profile_image =  $filePath;
            } else {
                $profile_img = $user->profile_image;
                $user->profile_image =  $profile_img;
            }

            if ($user->save()) {
                return response()->json(['success' => true, 'message' => 'Profile updated successfully.', 'data' => $user], 200);
            } else {
                return response()->json(['success' => false, 'message' => 'There is error in updating your profile, Please update after sometime.'], 400);
            }
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function updateProfileimageWeb(Request $request)
    {
        $user = Auth::user();
        try {
            $validator_user = Validator::make($request->all(), [
                'profile_image' => 'required|mimes:jpeg,png,jpg',
            ]);

            if ($validator_user->fails()) {
                // return response()->json(['success' => false, 'message' => $validator_user->errors()], 400);
                return Redirect::back()->withErrors($validator_user->errors());
            }

            // dd($validator_user->errors());

            if ($request->hasFile('profile_image')) {
                if ($user->profile_image != '') {
                    if (file_exists(storage_path('app') . '/profile_image/' . $user->profile_image)) {
                        unlink(storage_path('app') . '/profile_image/' . $user->profile_image);
                    }
                }

                $files = $request->file('profile_image');
                $filenameWithExt = $files->getClientOriginalName();
                $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                $extension = $files->getClientOriginalExtension();
                $mimeType = $files->getClientMimeType();
                $fileNameToStore = str_replace(" ", "-", $filename) . '_' . time() . '.' . $extension;
                $filePath = $files->storeAs('profile_image', $fileNameToStore);
                $user->profile_image =  $filePath;
            } else {
                $profile_img = $user->profile_image;
                $user->profile_image =  $profile_img;
            }

            if ($user->save()) {
                return Redirect::back()->with(['profile_image' => 'Profile picture updated!']);
            } else {
                return Redirect::back()->withErrors('There is error in updating your profile, Please update after sometime.');
            }
        } catch (Exception $e) {
            // return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            return Redirect::back()->withErrors($e->getMessage());
        }
    }

    public function changepassword(Request $request)
    {

        $validator_user = Validator::make($request->all(), [
            'current_password' => 'required',
            'new_password' => 'required|string|min:8|same:confirm_password',
            'confirm_password' => 'required',
        ]);

        if ($validator_user->fails()) {
            return response()->json(['success' => false, 'message' => $validator_user->errors()], 400);
        }


        if (!(Hash::check($request->get('current_password'), Auth::user()->password))) {
            return response()->json(['success' => false, 'message' => 'Your current password does not match.'], 400);
        }

        if (strcmp($request->get('current_password'), $request->get('new_password')) == 0) {
            return response()->json(['success' => false, 'message' => 'New Password cannot be same as your current password.'], 400);
        }
        //Change Password
        $user = Auth::user();
        $user->password = bcrypt($request->get('new_password'));
        $user->save();

        return response()->json(['success' => true, 'message' => 'Password successfully changed!', 'data' => $user], 200);
    }

    public function about_us()
    {
        try {
            $user = Auth::user();
            $about_us = Pages::where('page_type', 'about_us')->get();
            foreach ($about_us as $key => $value) {
                $cont =  $value->content;
            }
            if ($cont) {
                return response()->json(['status_code' => 200, 'success' => true, 'message' => 'about us page', 'data' => $cont]);
            } elseif ($cont = null) {
                return response()->json(['status_code' => 200, 'success' => false, 'message' => 'about not found', 'data' => null]);
            }
        } catch (\Exception $e) {
            return response()->json(['status_code' => 500, 'success' => false, 'message' => $e->getMessage(), 'data' => null]);
        }
    }

    public function posts(Request $request)
    {
        try {
            $user = Auth::user();
            $validator_user = Validator::make($request->all(), [
                'description' => 'required',
            ]);


            if(!isset($request->post_image) && !isset($request->post_video)){
                $validator= Validator::make($request->all(), [
                    'post_image' => 'required',
                    'post_image.*' => 'mimes:jpeg,png,jpg,gif,svg',
                ]);
    
                if ($validator->fails()) {
                    return response()->json(['success' => false, 'message' => 'You can not do blank post, please select image or video!'], 400);
                }
            }

            if(isset($request->post_image)){
                $validator= Validator::make($request->all(), [
                    'post_image' => 'required',
                    'post_image.*' => 'mimes:jpeg,png,jpg,gif,svg',
                ]);
    
                if ($validator->fails()) {
                    return response()->json(['success' => false, 'message' => $validator->errors()], 400);
                }
            }

            if ($validator_user->fails()) {
                return response()->json(['success' => false, 'message' => $validator_user->errors()], 400);
            }


            if(isset($request->post_video)){
                $validator= Validator::make($request->all(), [
                    'post_video' => 'required|mimes:mp4,mov|max:50000',
                ], 
                [
                    'post_video.max' => 'The post video may not be greater than 50 MB.',
                ]);
    
                if ($validator->fails()) {
                    return response()->json(['success' => false, 'message' => $validator->errors()], 400);
                }
            }

            $data = $request->all();

            $post = new Post;
            $post->description = $request->input('description');
            $post->user_id = $user->id;

            $post_images = array();
            if (!empty($request->hasfile('post_image'))) {
                $path  = array();
                if ($image = $request->file('post_image')) {
                    
                    foreach ($image as $files) {
                        $filenameWithExt = $files->getClientOriginalName();
                        $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                        $extension = $files->getClientOriginalExtension();
                        $mimeType = $files->getClientMimeType();
                        $fileNameToStore = str_replace(" ", "-", $filename) . '_' . time() . '.' . $extension;
                        $filePath = $files->storeAs('post', $fileNameToStore);

                        $post_images[] = $filePath;
                    }

                    $post_images = json_encode($post_images, JSON_FORCE_OBJECT);
                } else {
                    $post_images = null;
                }
            }else{
                $post_images = null;
            }

            

            $post_video = array();
            if(isset($request->post_video)){
                if (!empty($request->hasfile('post_video'))) {                    
                    if ($vid = $request->file('post_video')) {
                        // foreach ($image as $files) {
                            $filenameWithExt = $vid->getClientOriginalName();
                            $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                            $extension = $vid->getClientOriginalExtension();
                            $mimeType = $vid->getClientMimeType();
                            $fileNameToStore = str_replace(" ", "-", $filename) . '_' . time() . '.' . $extension;
                            $filePath = $vid->storeAs('post', $fileNameToStore);
    
                            // $post_video[] = $filePath;
                        // }
    
                        // $post_images = json_encode($post_video, JSON_FORCE_OBJECT);
                        $post_video = $filePath;
                    } else {
                        $post_video = null;
                    }
                }
            }else{
                $post_video = null;
            }

            $post->post = $post_images;
            $post->post_video = $post_video;

            // dd($post);

            if ($post->save()) {
                $user->points = $user->points + 1;
                $user->save();
                return response()->json(['success' => true, 'message' => 'Post created successfully!'], 201);
            } else {
                return response()->json(['success' => false, 'message' => 'Failed to create post!'], 404);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function getPostbyuser(Request $request)
    {
        try {
            $validator_user = Validator::make($request->all(), [
                'user_id' => 'required',
            ]);

            if ($validator_user->fails()) {
                return response()->json(['success' => false, 'message' => $validator_user->errors()], 400);
            }

            $getpostbyuser = Post::where(['user_id' => $request->user_id])->orderBy('id', 'DESC')->get();
            $user = User::find($request->user_id);
            $finaData = array();
            $res = array();
            foreach ($getpostbyuser as $key => $value) {
                $value['description'] = $value->description;
                $value['post'] = json_decode($value->post, true);
                $value['count'] = Post_likes::where(['post_id' => $value->id])->count();
                $value['post_comment_count'] = Comment::where(['post_id' => $value->id])->count();
                $cres = Post_likes::where(['post_id' => $value->id, 'user_id' => Auth::user()->id])->count();
                if ($cres > 0) {
                    $value['likedbyme'] = 1;
                } else {
                    $value['likedbyme'] = 0;
                }

                $finaData[] = $value;
            }

            $data = $this->paginate($finaData);

            $res['post'] = $data;
            $res['user'] = $user;

            if (!empty($res)) {
                return response()->json(['success' => true, 'data' => $res, 'message' => 'Post fetched successfully!'], 200);
            } else {
                return response()->json(['success' => false, 'message' => 'Post not found!'], 404);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function getPostimagesbyuser(Request $request)
    {
        try {
            $user = Auth::user();
            $validator_user = Validator::make($request->all(), [
                'user_id' => 'required',
            ]);

            if ($validator_user->fails()) {
                return response()->json(['success' => false, 'message' => $validator_user->errors()], 400);
            }
            $getpostbyuser = Post::select('post')->where(['user_id' =>  $request->user_id])->orderBy('id', 'DESC')->get();
            
            $finalData = array();
            foreach ($getpostbyuser as $key => $value) {
                $data = json_decode($value->post, true);
                /* foreach ($data as $key1 => $value1) {
                    $finaData[] = $value1;
                } */
                if($data != null){
                    for ($i=0; $i < count($data) ; $i++) { 
                        $finalData[] = $data[$i];
                    }
                }
            }

            if (!empty($finalData)) {
                return response()->json(['success' => true, 'post' => $finalData, 'message' => 'Post images fetched successfully!'], 200);
            } else {
                return response()->json(['success' => false, 'message' => 'Post images not found!'], 404);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function homePosts(Request $request)
    {
        $validator_user = Validator::make($request->all(), [
            'user_id' => 'required',
        ]);

        if ($validator_user->fails()) {
            return response()->json(['success' => false, 'message' => $validator_user->errors()], 400);
        }

        try {
            $user = Auth::user();
            $followedId = Followers::where(['user_id' => $user->id])->pluck('followed_id');

            $result = $followedId->toArray();

            array_push($result,$user->id);

            $getpostbyuser = Post::with('user')->whereIn('user_id',$result)->orderBy('id', 'DESC')->get();

            $finaData = array();
            $res = array();
            foreach ($getpostbyuser as $key => $value) {
                $value['description'] = $value->description;
                $value['post'] = json_decode($value->post, true);
                $value['count'] = Post_likes::where(['post_id' => $value->id])->count();
                $value['post_comment_count'] = Comment::where(['post_id' => $value->id])->count();
                $cres = Post_likes::where(['post_id' => $value->id, 'user_id' => Auth::user()->id])->count();

                if ($cres > 0) {
                    $value['likedbyme'] = 1;
                } else {
                    $value['likedbyme'] = 0;
                }

                $finaData[] = $value;
            }

            $user = User::find($request->user_id);
            if (!empty($user)) {
                $user->last_active = '2022-03-10 13:17:26';
            }

            return response()->json(['success' => true, 'post' => $finaData, 'user_detail' =>  $user, 'message' => 'Post fetched successfully!'], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function homePostsPaginate(Request $request)
    {
        /* $validator_user = Validator::make($request->all(), [
            'user_id' => 'required',
        ]);

        if ($validator_user->fails()) {
            return response()->json(['success' => false, 'message' => $validator_user->errors()], 400);
        } */

        try {
            $user = Auth::user();
            /* if( $request->has('user_id') ) {
                $uid = $request->query('user_id');
            }else{
                $uid = $user->id;
            }

            
            $followedId = Followers::where(['user_id' => $uid])->pluck('followed_id');

            $result = $followedId->toArray();

            array_push($result,$user->id);

            // $getpostbyuser = Post::with('user')->whereIn('user_id',$result)->orderBy('id', 'DESC')->get();//paginate(10);
            $getpostbyuser = Post::with('user')->whereIn('user_id',$result)->orderBy('id', 'DESC')->paginate(10); */

            $user = Auth::user();
            $followedId = Followers::where(['user_id' => $user->id])->pluck('followed_id');

            $result = $followedId->toArray();

            array_push($result,$user->id);

            $getpostbyuser = Post::with('user')->whereIn('user_id',$result)->orderBy('id', 'DESC')->get();

            $finaData = array();
            $res = array();
            foreach ($getpostbyuser as $key => $value) {
                // $value['description'] = $value->description;
                $value['post'] = json_decode($value->post, true);
                $value['count'] = Post_likes::where(['post_id' => $value->id])->count();
                $value['post_comment_count'] = Comment::where(['post_id' => $value->id])->count();
                $cres = Post_likes::where(['post_id' => $value->id, 'user_id' => Auth::user()->id])->count();

                if ($cres > 0) {
                    $value['likedbyme'] = 1;
                } else {
                    $value['likedbyme'] = 0;
                }

                $finaData[] = $value;
            }

            $data = $this->paginate($finaData);

            // $user = User::find($uid);

            if (!empty($user)) {
                $user->last_active = '2022-03-10 13:17:26';
            }else{
                $user->last_active = '2022-03-10 13:17:26';
            }

            return response()->json(['success' => true, 'post' => $data, 'user_detail' =>  $user, 'message' => 'Post fetched successfully!'], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function paginate($items, $perPage = 10, $page = null, $options = [])
    {
        /* $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options); */

        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $total = count($items);
        $currentpage = $page;
        $offset = ($currentpage * $perPage) - $perPage ;
        $itemstoshow = array_slice($items , $offset , $perPage);
        return new LengthAwarePaginator($itemstoshow ,$total ,$perPage);
    }

    public function postByid(Request $request)
    {
        $validator_user = Validator::make($request->all(), [
            'post_id' => 'required',
        ]);

        if ($validator_user->fails()) {
            return response()->json(['success' => false, 'message' => $validator_user->errors()], 400);
        }

        try {
            /* $post = Post::with('user')->where('id',$request->post_id)->first();
            $post->post = json_decode($post->post,TRUE);*/

            $getpostbyuser = Post::with('user')->where(['id' => $request->post_id])->first();
            $user = User::find($getpostbyuser->user_id);
            
            $getpostbyuser->post = json_decode($getpostbyuser->post, true);
            $getpostbyuser->count = Post_likes::where(['post_id' => $getpostbyuser->id])->count();
            $getpostbyuser->post_comment_count = Comment::where(['post_id' => $getpostbyuser->id])->count();
            $cres = Post_likes::where(['post_id' => $getpostbyuser->id, 'user_id' => Auth::user()->id])->count();
            if ($cres > 0) {
                $getpostbyuser->likedbyme = 1;
            } else {
                $getpostbyuser->likedbyme = 0;
            }


            return response()->json(['success' => true, 'post' => $getpostbyuser, 'message' => 'Post fetched successfully!'], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function frontuserProfile(Request $request)
    {
        // dd("-----weewerew");
        $validator_user = Validator::make($request->all(), [
            'user_id' => 'required',
        ]);

        if ($validator_user->fails()) {
            return response()->json(['success' => false, 'message' => $validator_user->errors()], 400);
        }

        try {
            $loginuid = $request->user()->id;
            $user = User::where(['id' => $request->user_id])->first();
            $postcount = Post::where(['user_id' => $request->user_id])->count();
            $followers = Followers::where(['followed_id' => $request->user_id,'is_request_accept' => 1])->count();
            $following = Followers::where(['user_id' => $request->user_id,'is_request_accept' => 1])->count();
            $user->last_active  = '2022-03-10 13:17:26';
            $user->followers    = $followers;
            $user->following    = $following;
            $user->post_count   = $postcount;

            $var = followByMeProfile($request->user_id, $loginuid);
            $user->followbyloginuser = $var['followbyme'];
            $user->followbyRequest = $var['followrequest'];

            $follow_request = Push_notifications::where(['user_id' => Auth::user()->id, 'sender_id' => $request->user_id])->first();
            
            if($follow_request){
                if($follow_request->notification_data != null){
                    $follow_request->notification_data = json_decode($follow_request->notification_data,TRUE);
                    $user->followRequestdata = $follow_request;
                }else{
                    $user->followRequestdata = null;
                }                
            }else{
                $user->followRequestdata = null;
            }

            if ($user->select_butterfly != null) {
                $butterflies_types = butterflies_types::select('id','butterflies_title','butterflies_image')->where(['sub_butterflies_type' => 0,'id' => $user->select_butterfly])->first();                
                
                $categories = butterflies_types::with('subbutterflies')->where('id',$butterflies_types->id)->get();
                
            } else {
                $categories = null;
            }
            
            $user->butterflies = $categories;

            return response()->json(['success' => true, 'data' => $user, 'message' => 'User profile fetched successfully!'], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function Typeofuser(Request $request)
    {
        $userS = Auth::user();
        try {
            switch ($request->user_type) {
                case 1:
                    // for user
                    if ($request->search != '') {
                        $user = User::where(['user_type' => 2])->where('name', 'like',  '%' . $request->search . '%')->whereNotIn('id', [$userS->id])->get();
                    } else {
                        $user = User::where(['user_type' => 2])->whereNotIn('id', [$userS->id])->get();
                    }
                    break;
                case 2:
                    // for voter
                    if ($request->search != '') {
                        $userIds = votemodel::distinct('user_id')->pluck('user_id');
                        // $user = User::whereIn('id',$userIds)->get();
                        $user = User::whereIn('id', $userIds)->where('name', 'like',  '%' . $request->search . '%')->whereNotIn('id', [$userS->id])->get();
                    } else {
                        $userIds = votemodel::distinct('user_id')->pluck('user_id');
                        $user = User::whereIn('id', $userIds)->whereNotIn('id', [$userS->id])->get();
                    }

                    break;
                case 3:
                    // for metrologist
                    if ($request->search != '') {
                        $user = User::where(['user_type' => 3])->where('name', 'like',  '%' . $request->search . '%')->whereNotIn('id', [$user->id])->get();
                    } else {
                        $user = User::where(['user_type' => 3])->whereNotIn('id', [$userS->id])->get();
                    }
                    break;
                case 4:
                    // for meyor
                    $mayor_ids = Month_mayor::where(['is_mayor' => 1])->pluck('user_id');
                    if($mayor_ids->count() > 0){
                        $mayor_ids = $mayor_ids->toArray();
                        if ($request->search != '') {
                            $user = User::where('name', 'like',  '%' . $request->search . '%')->whereIn('id', $mayor_ids)->get();
                        } else {

                            $user = User::whereIn('id', $mayor_ids)->get();
                        }
                    }

                    break;
                default:
                    # code...
                    break;
            }

            $data = array();
            foreach ($user as $key => $value) {
                $result = Followers::where(['user_id' => $userS->id, 'followed_id' => $value->id])->first();
                if ($result) {
                    $value->likebyme = true;
                } else {
                    $value->likebyme = false;
                }

                $data[] = $value;
            }
            return response()->json(['success' => true, 'data' => $data, 'message' => 'User fetched successfully!'], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function followByMe($login_uid, $user_id)
    {
        if ($user_id == $login_uid) {
            $res1 = Contact_list::where(['contact_id' => $user_id])->with('user')->get();
            $ids1 = $res1->pluck('user_id')->toArray(); // followers
            $res2 = Contact_list::where(['user_id' => $user_id])->get();
            $ids2 = $res2->pluck('contact_id')->toArray(); // following
            $data = array();
            $i = 0;
        }
        foreach ($res1 as $key => $value) {
            if (in_array($value->user_id, $ids2)) {
                $value['followByMe'] = true;
            } else {
                $value['followByMe'] = false;
            }
            $data[] = $value;
        }
        return $data;
    }

    public function follow_weather_votes(Request $request)
    {
        try {
            $user = User::find($request->user_id);



            $followedId = Followers::where(['user_id' => $request->user_id])->pluck('followed_id');
            $followeduserId = User::where(['city' => $user->city])->pluck('id');

            $result = array_intersect($followedId->toArray(),$followeduserId->toArray());
            $currentDate = date('Y-m-d');

            array_push($result,$user->id);

            $today_votes = votemodel::with(array('user' => function ($query) {
            },'precipitation'))->whereIn('user_id', $result)->whereDate('created_at', $currentDate)->get();



            $finalArray = [];
            foreach ($today_votes as $key => $value) {
                $user_d = User::find($value->user_id);
                $value->user_name = $user_d->name;
                $finalArray[] = $value;
            }

            return response()->json(['success' => true, 'data' => $finalArray, 'message' => 'My votes list fetched successfully!'], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function my_weather_votes_list(Request $request)
    {
        try {
            $user=Auth::user();

            if (isset($request->filter) && $request->filter != '') {
                switch ($request->filter) {
                    case 1:
                        // $query->where('cat_id', $value);
                        $monday = date('Y-m-d', strtotime('monday this week'));
                        // $friday = date('Y-m-d', strtotime('friday this week'));
                        $friday = date('Y-m-d');

                        $vote_count = votemodel::with('precipitation')->where(['user_id' => $user->id])->whereBetween(DB::raw('DATE(weatherdate)'), array($monday, $friday))->count();

                        $vote_accu_count = votemodel::with('precipitation')->where(['user_id' => $user->id, 'vote_accurate' => 1])->whereBetween(DB::raw('DATE(weatherdate)'), array($monday, $friday))->count();

                        if($vote_count > 0 && $vote_accu_count > 0){
                            $percentage = $vote_accu_count/$vote_count * 100;
                        }else{
                            $percentage = 0;
                        }

                        $votes = votemodel::with('precipitation')->where(['user_id' => $user->id])->whereBetween(DB::raw('DATE(weatherdate)'), array($monday, $friday))->get();

                        break;

                    case 2:
                        $currentDate = date('Y-m-d');
                        $previousDate = date('Y-m-d', strtotime('-15 days', strtotime($currentDate)));

                        $vote_count = votemodel::with('precipitation')->where(['user_id' => $user->id])->whereBetween(DB::raw('DATE(weatherdate)'), array($previousDate, $currentDate))->count();

                        $vote_accu_count = votemodel::with('precipitation')->where(['user_id' => $user->id, 'vote_accurate' => 1])->whereBetween(DB::raw('DATE(weatherdate)'), array($previousDate, $currentDate))->count();

                        if($vote_count > 0 && $vote_accu_count > 0){
                            $percentage = $vote_accu_count/$vote_count * 100;
                        }else{
                            $percentage = 0;
                        }

                        $votes = votemodel::with('precipitation')->where(['user_id' => $user->id])->whereBetween(DB::raw('DATE(weatherdate)'), array($previousDate, $currentDate))->get();
                        break;
                    case 3:
                        $monthStartDate = date('Y-m-01');
                        $currentDate = date('Y-m-d');

                        $vote_count = votemodel::with('precipitation')->where(['user_id' => $user->id])->whereBetween(DB::raw('DATE(weatherdate)'), array($monthStartDate, $currentDate))->count();

                        $vote_accu_count = votemodel::with('precipitation')->where(['user_id' => $user->id, 'vote_accurate' => 1])->whereBetween(DB::raw('DATE(weatherdate)'), array($monthStartDate, $currentDate))->count();

                        if($vote_count > 0 && $vote_accu_count > 0){
                            $percentage = $vote_accu_count/$vote_count * 100;
                        }else{
                            $percentage = 0;
                        }

                        $votes = votemodel::with('precipitation')->where(['user_id' => $user->id])->whereBetween(DB::raw('DATE(weatherdate)'), array($monthStartDate, $currentDate))->get();
                        break;
                    default:
                        $votes = votemodel::with('precipitation')->where(['user_id' => $user->id])->orderBy('id', 'DESC')->get();

                }
            }

            return response()->json(['success' => true, 'votes' => $votes, 'percentage' => $percentage, 'message' => 'My votes list fetched successfully!'], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function contact_us(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'          => 'required',
            'phone_number'  => 'required|max:15',
            'email'         => 'required|email',
            'message'       => 'required'

        ]);
        if ($validator->fails()) {
            return response()->json(['error' => true, 'message' => $validator->messages()->first(), 'code' => 400]);
        }

        try {
            $contact = Contactus::create($request->all());
            return response()->json(['success' => true, 'contact' => $contact, 'message' => 'Your message  submitted successfully!'], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /* API for get top 5 users and  top 5 metrologist */
    public function topfiveuser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_type'          => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => true, 'message' => $validator->messages()->first(), 'code' => 400]);
        }

        try {
            if ($request->user_type == 2) {
                $param = 'user';
            } else {
                $param = 'meteorologist';
            }

            $data = User::where(['user_type' => $request->user_type])->orderBy('id', 'DESC')->limit(5)->get();

            if ($request->user_type != 2){
                /* $array_result = array();
                foreach ($data as $key => $value) {

                    $vote_count = votemodel::where(['user_id' => $value->id])->count();

                    $vote_accu_count = votemodel::where(['user_id' => $value->id, 'vote_accurate' => 1])->count();

                    if($vote_count > 0 && $vote_accu_count > 0){
                        $percentage = $vote_accu_count/$vote_count * 100;
                    }else{
                        $percentage = 0;
                    }

                    $value->percentage =  $percentage;
                    $array_result[] = $value;
                } */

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
                    $finalArr[] = $value->metrologist;
                }

                $array_result = $finalArr;
                
            }else{
                $array_result = $data;
            }

            return response()->json(['success' => true, 'data' => $array_result, 'message' => "Top 5 $param fetched successfully!"], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function selectMayor(Request $request)
    {
        try {
            // $month = date('m');
            $month = date("m", strtotime("first day of previous month"));
            $year = date('Y');

            $month_year =  "$year-$month";

            $mayor = Month_mayor::with('mayor')->where(['month_year' => $month_year,'is_mayor' => 1])->orderBy('id', 'desc')->get();

            if ($mayor->count() > 0) {
                return response()->json(['success' => true, 'data' => $mayor], 200);
            } else {
                return response()->json(['success' => true, 'message' => 'data not found' ], 404);
            }

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function me_as_mayor(Request $request)
    {
        $user = Auth::user();
        try {

            $mayor = Month_mayor::with('mayor')->where(['user_id' => $request->user_id,'is_mayor' => 1])->orderBy('id', 'desc')->get();

            if ($mayor->count() > 0) {
                return response()->json(['success' => true, 'data' => $mayor], 200);
            } else {
                return response()->json(['success' => true, 'message' => 'data not found' ], 404);
            }

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function deleteAccount(Request $request)
    {
        //delete_post
        //delete_followers
        //delete_messages
        //delete_post_like
        //delete_post_comment
        //delete_weathervote
        //delete_mayor
        try {

            User::where(['id' => $request->user_id])->delete();
            Post::where(['user_id' => $request->user_id])->delete();
            Post_likes::where(['user_id' => $request->user_id])->delete();
            Comment::where(['user_id' => $request->user_id])->delete();
            Month_mayor::where(['user_id' => $request->user_id])->delete();
            weathervote::where(['user_id' => $request->user_id])->delete();
            Followers::where(['user_id' => $request->user_id])->delete();

            return response()->json(['success' => true, 'message' => "Account deleted successfully."], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function mobilehomemayor()
    {
        try {
            $user = Auth::user();
            $month = date("m", strtotime("first day of previous month"));
            $year = date('Y');
            $month_year =  "$year-$month";

            $mayorthismonth = Month_mayor::where(['month_year' => $month_year, 'is_mayor' =>  1])->first();

            if($mayorthismonth != null){
                $fdata = User::with('mayor')->where(['id' => $mayorthismonth->user_id, 'city' =>  $user->city])->first();
            }else{
                $fdata = '';
            }

            return response()->json(['success' => true, 'mayor' => $fdata, 'message' => "Mayor fetched successfully."], 200);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function push(Request $request)
    {
        // $user = Auth::user();
        try {
            $validator = Validator::make($request->all(), [
                'user_id'   => 'required',
                'title'     => 'required',
                'message'   => 'required',
            ]);
    
            if ($validator->fails()) {
                return response()->json(['error' => true, 'message' => $validator->messages()->first(), 'code' => 400]);
            }

            $fcm_key = env('FCM_KEY');
            $title = ucfirst($request->title);
            $message = $request->message;
            $type = 15;

            $device_token = User::where(['status' => 1])->where('device_token', '!=' ,  null)->pluck('device_token');

            $deviceToken = $device_token->toArray();

            // dd($deviceToken);

            if($deviceToken != ''){
                $arr = array('user_id' => $request->user_id,'notification_type' => 15,'message' => $request->message,'title' => $request->title);
                $res = Alerts::create($arr);

                pushAlert($deviceToken, $message, $title, $fcm_key, $type);
            }

            return response()->json(['success' => true, 'message' => "Alert send successfully."], 200);
        }catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function getAlert()
    {
        $res = Alerts::with(array('user:id,name'))->get();

        if($res){
            return response()->json(['success' => true, 'message' => "Alert fetched successfully.", 'data' => $res], 200);
        }else{
            return response()->json(['success' => false, 'message' => "data not found."], 404);
        }

    }

    public function selectButterfly(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'select_butterfly'  => 'required',
            'user_id'           => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => true, 'message' => $validator->messages()->first(), 'code' => 400]);
        }

        try {
            $userData = User::find($request->user_id);
            $userData->select_butterfly = $request->select_butterfly;
            if($userData->save()){
              // return response()->json(['success' => true, 'message' => "badge type updated successfully."], 200);
                return response()->json(['success' => true, 'message' => "Registered successfully."], 200);
            }else{
                return response()->json(['success' => false, 'message' => "something went wrong."], 500);
            }
        } catch  (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /* public function callback(Request $request)
    {
        $searchQuery = request()->query('code');
        return response()->json(['success' => true, 'message' => $searchQuery], 200);
    } */

    public function profilePrivatestatus(Request $request)
    {
        $id = Auth::user()->id;
        try {
            $userData = User::find($id);

            $userData->profile_status = $request->toggle;
           
            if($userData->save()){
                return response()->json(['success' => true, 'message' => "Profile updated successfully.", 'user' => $userData ], 200);
            }else{
                return response()->json(['success' => false, 'message' => "something went wrong."], 500);
            }
        }  catch  (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function profilePrivatestatusWeb(Request $request)
    {
        $id = Auth::user()->id;
        try {
            $userData = User::find($id);

            $userData->profile_status = $request->toggle;
           
            if($userData->save()){
                return response()->json(['success' => true, 'message' => "Profile updated successfully.", 'user' => $userData ], 200);
            }else{
                return response()->json(['success' => false, 'message' => "something went wrong."], 500);
            }
        }  catch  (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function TryBeamPush(Request $request)
    {
        $pusher = new Pusher(
            env('PUSHER_APP_KEY'),
            env('PUSHER_APP_SECRET'),
            env('PUSHER_APP_ID'),
            [
                'cluster' => env('PUSHER_APP_CLUSTER'),
                'useTLS' => true,
            ]
        );

        $userId = $request->user_id; // replace with the authenticated user's ID
        
        $beams = new PushNotifications(array(
            "instanceId" => env('INSTANCE_ID'),
            "secretKey" => env('SECRET_KEY'),
        ));

        $id = Auth::id();

        (string)$strId = "hello_306";

        $publishResponse = $beams->publishToInterests(
            array($strId),
            array(
              /* "fcm" => array(
                "notification" => array(
                  "title" => "Hi!",
                  "body" => "This is my first Push Notification!"
                )
              ),
              "apns" => array("aps" => array(
                "alert" => array(
                  "title" => "Hi!",
                  "body" => "This is my first Push Notification!"
                )
              )), */
              "web" => array(
                "notification" => array(
                  "title" => "Hi!",
                  "body" => "This is my first Push Notification!"
                )
              )
          ));
        
        print_r($publishResponse);
    }
}
