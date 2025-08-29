<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use App\Pages;
use App\Followers;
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

class Meteorologist extends Controller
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
                    if (!filter_var($request->input('email'))) {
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
                        $user->meterologist_docs = 'uploads/meterologist_docs/'.$imageName;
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
                $user->is_approve = 2;
                $user->password = bcrypt($request->input('password'));
                if ($request->has('device_type') && $request->device_type != '') {
                    $user->device_type = $request->device_type;
                    // $user->save();
                }
                if ($request->has('device_token') && $request->device_token != '') {
                    $user->device_token = $request->device_token;
                    // $user->save();
                }

                $weatherkey = env('WEATHER_KEY');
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

                if ($user->save()) {
                    $result['code'] = 200;
                    $result['error'] = false;
                    $result['message'] = "Registered Successfully.";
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

    public function login(Request $request)
    {
        // dd(343);
        try {
            $validator = Validator::make($request->all(), [
                'email'         => 'required|email',
                'password'         => 'required',
                'user_type'         => 'required|numeric',

            ]);
            if ($validator->fails()) {
                return response()->json(['error' => true, 'message' => $validator->messages()->first(), 'code' => 422]);
                // dd(34);
            } else {
                if (Auth::attempt(['email' => request('email'), 'password' => request('password'), 'user_type' => request('user_type'), 'status' => 1, 'is_approve' => 1])) {
                    // dd(43);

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
                    $base_url = env('APP_URL') . "/public/uploads/meterologist_docs/";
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
                    
                    // dd("asdsdadd");
                    if (Auth::attempt(['email' => request('email'), 'password' => request('password'), 'user_type' => request('user_type'), 'status' => 2, 'is_approve' => 2])) {
                        $result['code'] = 400;
                        $result['error'] = true;
                        $result['message'] = 'Please verify your account!!!';
                        $result['status'] = 2;
                        return response()->json($result);
                    } elseif (Auth::attempt(['email' => request('email'), 'password' => request('password'), 'user_type' => request('user_type'), 'status' => 1, 'is_approve' => 2])){
                        $result['code'] = 400;
                        $result['error'] = true;
                        $result['message'] = "Thank you for your interest in our platform. We want to inform you that your account is currently under verification!!!";
                        $result['status'] = 2;
                        return response()->json($result);
                    }else {
                        $result['code'] = 400;
                        $result['error'] = true;
                        $result['message'] = 'Invalid Credentials Or Your account is in-active!!!';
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


    public function email_verfiy(Request $request)
    {
        // dd(343);
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'user_type' => 'required|numeric',
            ]);
            if ($validator->fails()) {
                return response()->json(['error' => true, 'message' => $validator->messages()->first(), 'code' => 422]);
            }

            $user_data = User::where(['email' => $request->input('email')])->where(['user_type' => $request->input('user_type')])->first();
            // dd($user_data);
            if ($user_data) {
                $rndno = rand(1000, 9999); //OTP generate
                User::where('email', $user_data->email)->update(['verify_otp' => $rndno]);
                Mail::to($user_data->email)->send(new VerifyOtp($user_data->name, $rndno));
                $result['code'] = 200;
                $result['error'] = false;
                $result['message'] = 'Otp sent to registered email-id';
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
                    User::where('email', $request->email)->update(['status' => '1']);
                    $result['code'] = 200;
                    $result['error'] = false;
                    $result['message'] = 'Otp verified successfully';
                    $user = Auth::loginUsingId($check->id);
                    Auth::user()->AauthAcessToken()->delete();
                    $token =  $user->createToken('MyApp')->accessToken;
                    $result['token'] = $token;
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
                    $result['message'] = 'Otp sent successfully on registered email-id';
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
                    $result['message'] = 'Otp verified successfully';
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
        // dd(343);
        try {
            $user = Auth::user();
            if (Auth::check()) {
                Auth::user()->AauthAcessToken()->delete();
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

    //show all vote in user 
    public function view_vote(Request $request)
    {
        try {
            $user = Auth::user();
            $followedId = Followers::where(['user_id' => $user->id, 'is_request_accept' => 1])->pluck('followed_id');
            $followeduserId = User::where(['city' => $user->city])->pluck('id');
            
            // $result = array_intersect($followedId->toArray(), $followeduserId->toArray());
            
            $result = $followedId->toArray();


            $currentDate = date('Y-m-d');
            
            array_push($result, $user->id);

            $weathervote = DB::table('weathervotes')
                ->join('users', 'users.id', '=', 'weathervotes.user_id')
                ->join('precipitations', 'precipitations.id', '=', 'weathervotes.precipitation_id')
                ->orderBy('weathervotes.id', 'DESC')
                ->select('weathervotes.id as weathervoteid', 'users.name', 'weathervotes.weatherdate', 'users.city', 'precipitations.precipitation_name', 'users.profile_image', 'precipitations.preciptions_img', 'weathervotes.temp_value', DB::raw('(CASE WHEN weathervotes.is_temp =0 THEN "Low" ELSE "High" END) AS is_temp'))->whereIn('users.id', $result)->get();


            $data = [];
            $data['Today'] = [];
            $data['Tomorrow'] = [];
            $data['Day after Tomorrow'] = [];
            foreach ($weathervote as $key => $value) {
                # code...
                // print_r($value);
                $curr_date = strtotime(date("Y-m-d"));
                $the_date = strtotime(date('Y-m-d', strtotime($value->weatherdate)));
                //   echo 'curr date '.date("Y-m-d").'<br>';
                //    echo 'the date '.date('Y-m-d',strtotime($date)).'<br>';     
                $diff = floor(($the_date - $curr_date) / (60 * 60 * 24));

                switch ($diff) {
                    case 0:
                        // return "Today";
                        $data['Today'][] = $value;
                        break;
                    case 1:
                        // return "Yesterday";
                        $data['Tomorrow'][] = $value;

                        break;
                    case 2:
                        // return "Yesterday";
                        $data['Day after Tomorrow'][] = $value;

                        break;
                        //  default:
                        //      // return $diff." Days ago";
                        //      $data['old days'][] = $value;
                }
            }    

            if ($weathervote) {
                $result['code'] = 200;
                $result['error'] = false;
                $result['message'] = "View all Vote lists";
                $result['data'] = $data;
                return response()->json($result);
            } else {
                $result['code'] = 500;
                $result['error'] = true;
                $result['message'] = 'Something Went wrong please try again';
                return response()->json($result);
            }
        } catch (QueryException $ex) {
            $result['code'] = 400;
            $result['error'] = true;
            $result['message'] = $ex->getMessage();
            return response()->json($result);
        }
    }
}
