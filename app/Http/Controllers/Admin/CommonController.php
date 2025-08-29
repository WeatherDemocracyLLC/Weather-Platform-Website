<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use App\Orders;
use Validator;
use Response;
use Session;
use Redirect;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\QueryException;
use DB;


class CommonController extends Controller
{
    public function index(){
        if (Auth::check())
        {
            return redirect('/admin/dashboard');
        }
        return view('admin_login');
    }

    public function login(Request $request)
    {
        if(Auth::guard('admin')->attempt(['email' => request('email'), 'password' => request('password'),'user_type'=>'1']))
                {
            session ( [
                    'name' => $request->get ( 'email' )
            ] );
            return Redirect("admin/dashboard");
        } else {
            Session::flash ( 'message', "Invalid Credentials , Please try again." );
            return Redirect::back ();
        }
    }

    public function adminlogout()
    {
        // dd(34);
        Auth::guard('admin')->logout();
        Session::flash ( 'log_message', "Logged out successfully. Please login again" );
        return redirect('/admin');
    }

    public function dashboard()
    {

        return view('admin/dashboard');
    }

    public function home()
    {
        return view('admin/home');
    }
    public function terms_conditions()
    {
        $data= DB::table('pages')
        ->where('page_type','terms_service')
        ->where('user_type',2)
        ->select('pages.content')
        ->get();
      
        return view('admin.terms-conditions')->with('data',$data);
    }
    public function updateterms(Request $request)
    {
        // dd(343);
        try
        {
            DB::table('pages')->update(['content'=>$request->content]);
            Session::flash ('success', "Data has been successfully updated.");
                return redirect('admin/terms-conditions');
        } catch(\Exceptions $e)
        {

            Session::flash ('message', $e->getMessage());
                return redirect('admin/terms-conditions');
        }


    }
    public function userlist(){
        // dd(332);
        try {
            $users = User::where('user_type',2)->get();
            if($users){
                return view('admin.userlist')->with('users',$users);
            }

        } catch (\Exceptions $e) {
            Session::flash ('message', $e->getMessage());
                return redirect('admin/terms-conditions');
        }
    }
    public function metrolist(){
        // dd(332);
        try {
            $metro = User::where('user_type',3)->get();
            if($metro){
                return view('admin.metrologist.metrolist')->with('metro',$metro);
            }

        } catch (\Exceptions $e) {
            Session::flash ('message', $e->getMessage());
                return redirect('admin/terms-conditions');
        }
    }
    public function user_details(Request $request,$id)
    {
        // dd(89);
        $data = [];
        $data['title'] = "Profile Update";
        $data['users'] = User::find($id);
        return view('admin.userupdate',$data);
    }
    public function user_profile_update  (Request $request)
    {
        // dd(34);
        try
        {
            $validation = Validator::make($request->all(), [
                'name' => 'required|max:50|min:3',
                

                'email' => 'required|max:60|regex:/(.*)\.com/i',
                'mobile' => 'required|max:18|min:8',
            ]);
            if ($validation->fails()) {
               // return Redirect::to('/user-details/1')
                 //   ->withMessage( $validation->errors()->first())
                  //  ->withInput($request->input());

                 Session::flash ('message', $validation->errors()->first());
                return redirect('userlist');
            }
            $update = User::where('id',$request->id)->update(['name'=>$request->name,'email'=>$request->email,'mobile'=>$request->mobile]);
            if ($update) {
               Session::flash ('success', "Profile has been successfully updated.");
                return redirect('userlist');
            }else{
                Session::flash ('message', "Oops! Query error.");
                return redirect('userlist');
            }

        } catch(\Exception $e)
        {
                Session::flash ('message', $e->getMessage());
                return redirect('userlist');
        }
    }
    
   



}
