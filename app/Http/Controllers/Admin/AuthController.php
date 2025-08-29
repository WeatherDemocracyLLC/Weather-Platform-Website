<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use Exception;
use App\User;
use App\Models\Notification;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use App\Mail\ForgotPassword;
use Carbon\Carbon;
use Response;
use Illuminate\Support\Facades\Mail;


class AuthController extends Controller
{
    public function index(){
        
        try{
        
            $countUsers = User::query()->where('user_type', 2)->count();
            $countMetrologists = User::where(['user_type' => 3])->count();
                
            return view('admin.admin.admin_dashboard')
                ->withCountUsers($countUsers)
                ->withCountMetrologists($countMetrologists);

        }catch(Exception $e){
            dd($e->getMessage());
            return redirect()->back()
                ->withErrors($e->getMessage());
        }
    }
	
	public function loginPage(){

        return view('admin.admin.auth.login');

    }

    public function login(Request $request)
    {

        try{

            $rules = array(
                'email' => 'required|email',
                'password' => 'required|'
            );


            $remember_me = $request->has('remember') ? true : false;

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                
                return Redirect::to('/')
                    ->withErrors("Email and Password is required to login.")
                    ->withInput(Request::get('password'));
            } 

            else {

                $userdata = array(
                    'email' => $request->get('email'),
                    'password' => $request->get('password'),
                );

                if (Auth::attempt($userdata, $remember_me)) {

                    if(auth()->user()->user_type !=1){

                        Auth::logout();
                        return redirect()->back()
                            ->withErrors("Forbidden! You do not have permission to access this route.");
                    }

                    return Redirect::to('admin/dashboard');

                } else {

                    return Redirect::to('/admin')
                        
                        ->withErrors("The credentials do not match our records");
                }

            }
            
        }catch(Exception $e){

            return redirect()->back()
                ->withErrors($e->getMessage());
        }
    }

    public function logout(Request $request) {

        Auth::logout();

        return Redirect::to('/admin')->withMessage('Logged out successfully.');
    }




    ######### Forgot Password ########################


    public function forgotPassword(){

        return view('admin.admin.auth.forgot_password');

    }

    public function saveForgotPassword(Request $request)
    {

       
        try {
            $rules = array(
                'email' => 'required|email',
            );

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {

                $user = User::where('email', $request->email)->first();
               
        
                if ($user) {
                    $token = Str::random(60);
                   
                    $link = url('/') . '/admin/password/' . $token . '?email=' . base64_encode($user->email);
                    
                    \DB::table('password_resets')->insert([
                        'email' => $request->email,
                        'token' => $token,
                        'created_at' => Carbon::now()
                    ]);
                    Mail::to($user->email)->send(new ForgotPassword($user->name, $link));
                    Session::flash('log_message', "Password reset link sent to your email id successfully.");
                return redirect()->back();
                } else {
                   
                    Session::flash('message', "Email id not exist please try with registered mail id.");
                    return redirect('/admin/admin/change_password');
                }
            }
        } catch (QueryException $ex) {
            Session::flash('message', $ex->getMessage());
            return redirect('/admin/admin/change_password');
        }
    }




    public function changePassword()
    { 
    return view('admin.admin.auth.change_password');    
    } 

    public function saveChangePassword(Request $request)
    {   
        //Validate input
        $validator = Validator::make($request->all(), [
            
            'password' => 'required',
        ]);

        //check if payload is valid before moving on
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $password = $request->password;
        
        $email = $request->email;

        $user = User::where('email',$email)->first();
     
        if ($user) {
            $user->password = bcrypt($password);
            $user->update(); //or $user->save();
            \DB::table('password_resets')->where('email', $user->email)
                ->delete();
            Session::flash('message', 'Password Changed successfully');
            return redirect('/admin');
        } else {
            Session::flash('message', 'Network error please try again.');
            return redirect('/admin');
        }
    }


    public function resetPasswordByToken($token, Request $request)
     {
       
 //dd($request);
        $tokenData = \DB::table('password_resets')
            ->where('token', $token)->first();

        if ($tokenData) {
            $email = $request->email;
           
            return view('admin.admin.auth.change_password', compact('token', 'email'));
        } else {
            Session::flash('message', "Token not valid or may be expired please try again.");
            return redirect('/login');
        }
    }
}
