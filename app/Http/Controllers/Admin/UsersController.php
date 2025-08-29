<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\User;
use App\Models\PassportToken;
use App\Http\Controllers\Controller;
use App\Http\Requests\AddUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Support\Facades\Redirect;
use Exception;
use Illuminate\Support\Facades\Session;

class UsersController extends Controller
{
    public function index(){
 
        try{

            $users = User::where('user_type',2)->get();

            return view('admin.admin.user.user_list')->withUsers($users);

        }catch(Exception $e){

            return redirect()->back()
                ->withErrors($e->getMessage());
        }
    }

   

    public function deleteUser($id){

        try{
            
            $user = User::where('id', $id)->first();
            
            if(isset($user)){
            
                $user->delete();
                
                $message = "User Deleted Successfully!";

                return redirect()->back()->withMessage($message);
            }
            
            else{
                
                return redirect()->back()->withErrors("User could not be deleted!");
            }

        }catch(Exception $e){

            return redirect()->back()
                ->withErrors($e->getMessage());
        }
    }



    public function userDeactive(Request $request, $id)
    {
        try {
            if (User::where('id', $id)->update(['status' => 2])) {
                Session::flash('success', "Status has beed successfully changed.");

                if (User::find($id)->user_type == 2) {
                    return redirect('admin/users-list');
                } 
            }
        } catch (\Exception $e) {
            Session::flash('message', $e->getMessage());
            return redirect()->back();
        }
    }

    public function userActive(Request $request, $id)
    {

        try {
            if (User::where('id', $id)->update(['status' => 1])) {
                Session::flash('success', "Status has beed successfully changed.");
                if (User::find($id)->user_type == 2) {
                    return redirect('admin/users-list');
                }  
            }
        } catch (\Exception $e) {
            Session::flash('message', $e->getMessage());
            return redirect('users');
    }  
}
}
