<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use App\Mail\VerifyOtp;
use App\Mail\ForgotOtp;
use Carbon\Carbon;
use Validator;
use Response;
use Session;
use Redirect;
use Cart;
use DB;
use App\User;
use App\About;
use App\Post;
use App\Post_likes;
use App\Month_mayor;
use App\Comment;
use App\weathervote;
use App\Followers;
use App\Message;
use App\page_contents;

class CommonController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function register(Request $request)
    {
        // dd($request->all());
        try {
            $city_data = explode(",", $request->city);
            $city       = (isset($city_data[0]) ? $city_data[0] : null);
            $state      = (isset($city_data[1]) ? $city_data[1] : null);;
            $country    = (isset($city_data[2]) ? $city_data[2] : null);;

            // echo "<pre>"; print_r($request->all()); die;
            $validator = Validator::make(
                $request->all(),
                [
                    'name' => 'required',
                    'email' => 'required|email|unique:users,email,',
                    'password' =>  [
                        'required',
                        'min:8',
                        'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*(_|[^\w])).+$/'
                    ],
                    'city' => 'required',
                    'confirm_password' => 'required|same:password'

                ],
                [
                    'password.required' => 'Password field is Required.',
                    //  'password.min' => 'Please enter a valid password having minimum 8 characters length.',
                    'password.regex' => 'Please enter a valid password having 8 to 16 characters with atleast one special character,one number and one uppercase character.'
                ]
            );

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }

            $weatherkey = env('WEATHER_KEY');
            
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
            $city_code = $json_response[0]->Key;

            $users = new User();
            $users->name        = $request->name;
            $users->user_type   = $request->optradio;
            $users->email       = $request->email;
            $users->city        = $city;
            $users->state       = $state;
            $users->country     = $country;
            $users->city_code   = $city_code;
            $users->city_lat    = $request->city_lat;
            $users->city_long   = $request->city_long;
            $users->status      = '2';
            $users->is_approve  = 2;
            if ($request->has('password') && $request->password != '') {
                $users->password = bcrypt($request->password);
            }

            if (isset($request->meterologist_docs)) {
                if (!$request->has('meterologist_docs')) {
                    return response()->json(['error' => true, 'message' => 'Please choose document for verification', 'code' => 422]);
                }
                if (request()->meterologist_docs) {
                    $meterologist_docs = $request->file('meterologist_docs');
                    $meterologist_docs_name = $meterologist_docs->getClientOriginalName();
                    $imageName = time() . '.' . $meterologist_docs_name;
                    request()->meterologist_docs->move(public_path('uploads/meterologist_docs'), $imageName);
                    $users->meterologist_docs = $imageName;
                }
            }

            $rndno = rand(1000, 9999); //OTP generate

            if ($users->save()) {
                // Mail::to($users->email)->send(new UserReg($users));
                
                $user_data = User::where('email', $users->email)->first();
                $user_data->verify_otp = $rndno;
                $user_data->verify_otp_timestamp = Carbon::now();
                $user_data->save();

                Mail::to($users->email)->send(new VerifyOtp($users->name, $rndno));
                Session::flash('reg_message', "Please verify the OTP!");
                return redirect('/otp-verify?user=' . Crypt::encryptString($users->id) . '&otp=' . Crypt::encryptString($rndno));
            }
        } catch (\Exception $ex) {
            Session::flash('reg_message', $ex->getMessage());
            return redirect('/register');
        }
    }

    public function resendOtp(Request $request)
    {
        $rndno = rand(1000, 9999); //OTP generate

        try {
            $user_data = User::where('email', $request->email)->first();
            $user_data->verify_otp = $rndno;
            $user_data->verify_otp_timestamp = Carbon::now();
            $user_data->save();
            Mail::to($request->email)->send(new VerifyOtp($request->name, $rndno));
            
            return response()->json(['success' => true, 'message' => "OTP resend on your register email!"], 200); 
        } catch (QueryException $ex) {
            $result['code'] = 500;
            $result['error'] = true;
            $result['message'] = $ex->getMessage();
            return response()->json($result);
        }  
    }

    public function otpverifySubmit(Request $request)
    {
        try {
            $array_count = count($request->otp);
            if ($array_count == 4) {
                $otp = implode("", $request->otp);
            } else {
                $otp = '';
            }

            $requestData = array('otp' => $otp, 'email' => $request->email);

            $validator = Validator::make($requestData, [
                'otp'      => 'required|numeric',
                'email'         => 'required|email',
            ]);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                $check = User::where(['email' => $request->input('email')])->where(['verify_otp' => $requestData['otp']])->first();

                if ($check) {

                    User::where('email', $request->email)->update(['status' => '1', 'verify_otp' => null]);

                    $user = Auth::loginUsingId($check->id);
                    Auth::user()->AauthAcessToken()->delete();
                    $token =  $user->createToken('MyApp')->accessToken;
                    $result['token'] = $token;

                    Session::flash('reg_message', "Please select the butterfly for complete signup!");

                    return redirect('badge-selection?user=' . Crypt::encryptString($check->id));
                } else {
                    /* $result['code'] = 400;
                    $result['error'] = true;
                    $result['message'] = 'Please enter valid OTP';
                    return response()->json($result); */

                    return back()->withErrors('Please enter valid OTP')->withInput();
                }
            }
        } catch (QueryException $ex) {
            $result['code'] = 500;
            $result['error'] = true;
            $result['message'] = $ex->getMessage();
            return response()->json($result);
        }
    }
    public function otpverifyForgot(Request $request)
    {
        try {
            $array_count = count($request->otp);
            if ($array_count == 4) {
                $otp = implode("", $request->otp);
            } else {
                $otp = '';
            }
      //dd($request->input('email'));
            $requestData = array('otp' => $otp, 'email' => $request->email);

            $validator = Validator::make($requestData, [
                'otp'      => 'required|numeric',
                'email'         => 'required|email',
            ]);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                $check = User::where(['email' => $request->input('email')])->where(['otp' => $requestData['otp']])->first();
              //dd($request->input('email'));
                if ($check) {

                    User::where('email', $request->email)->update(['status' => '1', 'otp' => null]);

                    $user = Auth::loginUsingId($check->id);
                    Auth::user()->AauthAcessToken()->delete();
                    $token =  $user->createToken('MyApp')->accessToken;
                    $result['token'] = $token;

                   /* Session::flash('reg_message', "Please select the butterfly for complete signup!");*/
                   $data = page_contents::first();
                return redirect('/resetpassword?email='.Crypt::encryptString($request->email))->with(['email' => $check->email, 'data' => $data]);

                    //return redirect('/login');
                } else {
                   

                    return back()->withErrors('Please enter valid OTP')->withInput();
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

    public function do_login(Request $request)
    {
        if (Auth::attempt(['email' => request('email'), 'password' => request('password'), 'user_type' => request('user_type')])) {
            $user_type = Auth::user()->user_type;
            if ($user_type == '2') {
                $uid = Auth::user()->id;
                $udetails = User::find($uid);

                if ($udetails->status == 2) {
                    return redirect('/otp-verify?user=' . Crypt::encryptString($udetails->id) . '&otp=' . Crypt::encryptString($udetails->verify_otp));
                } else if($udetails->select_butterfly == null){
                    return redirect('/badge-selection?user=' . Crypt::encryptString($uid));
                }else {
                    return redirect('/user/dashboard');
                }

                /* if ($udetails->select_butterfly == null) {
                    return redirect('/badge-selection?user=' . Crypt::encryptString($uid));
                } else {
                    return redirect('/user/dashboard');
                } */
            } else {
                return redirect('/meterologists/dashboard');
            }
        } else {
            Session::flash('message', "Invalid Credentials , Please try again.");
            return Redirect::back();
        }
    }

    public function forgot_password(Request $request)
    {
        $data = page_contents::first();
        $welcome_section = About::where(['title' => 'welcome_section'])->first();
        return view('forgetpassword',compact('data','welcome_section'));
    }

    public function sendotp(Request $request)
    {
        try {
        // dd($request->all());
            $validator = Validator::make($request->all(), [
                'email'         => 'required|email',
                'user_type'     => 'required|numeric',
            ]);
            if ($validator->fails()) {
                return response()->json(['error' => true, 'message' => $validator->messages()->first(), 'code' => 422]);
            } else {
                // $email = Crypt::decryptString($request->email);

                $user_data = User::where('email', $request->email)->where('user_type', $request->user_type)->first();
                // dd($user_data);
                if ($user_data) {
                    $email = $user_data->email;
                    $rndno = rand(1000, 9999); //OTP generate
                    User::where('email', $user_data->email)->update(['otp' => $rndno]);
                    Mail::to($user_data->email)->send(new ForgotOtp($user_data->name, $rndno));
                    $data = page_contents::first();
                    
                    // return view('send_otp', compact('email','data'));
                    return redirect()->to('send_otp?email='.Crypt::encryptString($request->email).'&user_type='.$request->user_type);
                    // return redirect('/verifyotp');

                } else {
                    Session::flash('message', "Please try with registered email-id.");
                    return Redirect::back();
                }
            }
        } catch (QueryException $ex) {
            Session::flash('message', "Invalid Credentials , Please try again.");
            return Redirect::back();
        }
    }

    public function send_otp(Request $request)
    {
        if ($request->has('email')) {
            $qry = $request->query('email');
            $querystring = Crypt::decryptString($qry);
        }
       //dd($querystring);
        $user = User::where('email',$querystring)->first();
        //dd($user);
        $user_email = $user->email;

        $expiryTime = Carbon::parse($user->verify_otp_timestamp)->addMinutes(1);

        if(Carbon::now() > $expiryTime->isFuture()){
            $otp_expire = 1;
        }else{
            $otp_expire = 0;
        }

        // die("otp_expire");

        $data = page_contents::first();
        return view('otp_forgot', compact('querystring', 'user_email', 'otp_expire'));
    }

    public function verifyotp(Request $request)
    {
        // dd(34);
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'verifyotp'     => 'required|numeric',
            'email'         => 'required|email',
        ]);
        if ($validator->fails()) {
            // dd()
            return response()->json(['error' => true, 'message' => $validator->messages(), 'code' => 422]);
        } else {
            $check = User::where(['email' => $request->input('email')])->where(['otp' => $request->input('verifyotp')])->first();

            // dd($check);
            if ($check) {
                // $result['code'] = 200;
                // $result['error'] = false;
                // $result['message'] = 'Otp verified successfully';
                // return response()->json($result);
                // $email = $request->input('email');
                // return view('resetpassword',compact('email'));
                $data = page_contents::first();
                return redirect('/resetpassword?email='.Crypt::encryptString($request->email))->with(['email' => $check->email, 'data' => $data]);
            } else {
                // $result['code'] = 400;
                // $result['error'] = true;
                // $result['message'] = 'Please enter valid OTP';
                // return response()->json($result);
                
                Session::flash('reg_message', "Please enter valid OTP");
                $email = $request->input('email');
                $data = page_contents::first();
                return view('verifyotp', compact('email','data'));
            }
        }
    }
    // reset_password_view
    public function reset_password_view(Request $request)
    {
        $email = Session::get('email');
        $email = Crypt::decryptString($request->input('email'));
        $data = page_contents::first();
        $welcome_section = About::where(['title' => 'welcome_section'])->first();
        return view('resetpassword', compact('email','data','welcome_section'));
    }

    public function reset_password(Request $request)
    {
        // try
        // {
          $validator = Validator::make($request->all(), [
            'email' => 'required',
            'password' =>  [
                'required',
                'min:8',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*(_|[^\w])).+$/'
            ],
            'password_confirmation' => 'required|same:password'
        ], [
            'password.required' => 'Password field is Required.',
            'password.regex' => 'Please enter a valid password having 8 to 16 characters with atleast one special character,one number and one uppercase character.'
        ]

    );
        if ($validator->fails()) {
            // Session::flash('reg_message',$validator->messages());
            return redirect()->back()->withErrors($validator->messages()->first());;
        } else {

            $user_data = User::where(['email' => $request->input('email')])->first();
            if ($user_data) {
                $password = bcrypt($request->password);
                User::where('email', $request->email)
                    ->update(['password' => $password, 'otp' => null]);
                Session::flash('reg_message', "Password reset successfully.");
                $data = page_contents::first();
                $welcome_section = About::where(['title' => 'welcome_section'])->first();
                return redirect('/login')->with('data','welcome_section');
            } else {
                // $result['code'] = 400;
                // $result['error'] = true;
                // $result['message'] = 'Please try with registered email-id';
                Session::flash('reg_message', "OTP is expired.");
                $welcome_section = About::where(['title' => 'welcome_section'])->first();
                return redirect('/forgot_password')->with('data','welcome_section');
                
                // return response()->json($result);
            }
        }
        // }
        // catch(QueryException $ex){ 
        //     // $result['code'] = 500;
        //     // $result['error'] = true;
        //     // $result['message'] = $ex->getMessage();
        //     // return response()->json($result);
        //     Session::flash('reg_message', $ex->getMessage());
        //     return redirect('/forgot_password');
        // }
    }

    public function reset_password_page($token, Request $request)
    {
        $tokenData = \DB::table('password_resets')
            ->where('token', $token)->first();

        if ($tokenData) {
            $user = $request->email;
            $welcome_section = About::where(['title' => 'welcome_section'])->first();
            return view('front.change_password', compact('token', 'user','welcome_section'));
        } else {
            Session::flash('message', "Token not valid or may be expired please try again.");
            return redirect('/login');
        }
    }
}
